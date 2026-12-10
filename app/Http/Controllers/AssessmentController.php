<?php

namespace App\Http\Controllers;

use App\Models\Affectation;
use App\Models\Assessment;
use App\Models\Inscription;
use App\Models\Lesson;
use App\Models\Note;
use App\Models\School;
use App\Models\Sequence;
use App\Services\ScolariteService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AssessmentController extends Controller
{
    protected $scolarite;

    protected $actifYear;

    public function __construct(ScolariteService $scolarite)
    {
        $this->scolarite = $scolarite;
        $this->actifYear = $this->scolarite->getactifYear();
    }

    public function index()
    {
        $enseignant = auth()->user()->enseignant;

        if (! $enseignant) {
            return back()->with('error', 'Action impossible : profil enseignant non trouvé.');
        }

        // 1. Récupérer les séquences de l'année active (utilise $this->actifYear)
        $sequences = Sequence::whereHas('trimestre', function ($query) {
            $query->where('annee_scolaire_id', $this->actifYear->id);
        })->get();

        // 2. Affectations de l'enseignant
        // FILTRE AJOUTÉ ICI : annee_scolaire_id sur les affectations
        $affectations = $enseignant->affectations()
            ->where('annee_scolaire_id', $this->actifYear->id)
            ->with(['matiere', 'classe'])
            ->whereHas('classe.matieres', function ($query) {
                $query->whereColumn('matieres.id', 'affectations.matiere_id');
            })
            ->get();

        // 3. Évaluations filtrées STRICTEMENT sur l'année active
        $evaluations = Assessment::with(['classe', 'matiere', 'sequence'])
            ->where('enseignant_id', $enseignant->id)
            ->whereHas('sequence.trimestre', function ($query) {
                $query->where('annee_scolaire_id', $this->actifYear->id);
            })
            ->latest()
            ->get();

        return view('pages.assessments.index', [
            'evaluations' => $evaluations,
            'sequences' => $sequences,
            'actifYear' => $this->actifYear,
            'affectations' => $affectations,
        ]);
    }

    public function saisie($id, ScolariteService $scolariteService)
    {
        $evaluation = Assessment::with(['classe', 'matiere', 'sequence'])->findOrFail($id);

        // --- VERIFICATION DE CLOTURE ---
        $sequence = $evaluation->sequence;

        // 🔒 SECURITE : Vérifie que la séquence appartient à l'année active
        $scolariteService->validateSequence($sequence);

        if ($sequence->is_closed || ($sequence->submission_deadline && now()->greaterThan($sequence->submission_deadline))) {
            return redirect()->route('admin.evaluations.index')
                ->with('error', 'La saisie des notes pour cette évaluation est verrouillée (séquence clôturée ou date limite dépassée).');
        }
        //

        // Conservé : la table 'inscriptions' utilise bien annee_scolaire_id
        $enrollments = Inscription::where('classe_id', $evaluation->classe_id)
            ->where('annee_scolaire_id', $this->actifYear->id)
            ->with('eleve')
            ->join('eleves', 'inscriptions.eleve_id', '=', 'eleves.id')
            ->orderBy('eleves.nom', 'asc')
            ->orderBy('eleves.prenom', 'asc')
            ->select('inscriptions.*')
            ->get();

        $notesExistantes = Note::where('evaluation_id', $id)
            ->get()
            ->mapWithKeys(function ($item) {
                return [(int) $item->inscription_id => $item];
            });

        // Retrait de 'annee_scolaire_id' qui n'existe pas dans la table 'lecons'
        // $lecons = Lesson::where('enseignant_id', $evaluation->enseignant_id)
        //     ->where('matiere_id', $evaluation->matiere_id)
        //     ->where('classe_id', $evaluation->classe_id)
        //     ->orderBy('ordre')
        //     ->get();

        $lecons = Lesson::where('matiere_id', $evaluation->matiere_id)
            ->where('classe_id', $evaluation->classe_id)
            ->orderBy('ordre')
            ->get();

        $leconsEvalueesIds = $evaluation->lecons()->pluck('lecons.id')->toArray();

        // dd([
        //     'enseignant_evaluation' => $evaluation->enseignant_id,
        //     'matiere_evaluation' => $evaluation->matiere_id,
        //     'classe_evaluation' => $evaluation->classe_id,

        //     'lecons_matiere' => Lesson::where('matiere_id', $evaluation->matiere_id)->count(),

        //     'lecons_matiere_classe' => Lesson::where('matiere_id', $evaluation->matiere_id)
        //         ->where('classe_id', $evaluation->classe_id)
        //         ->count(),

        //     'lecons_trois_conditions' => $lecons->count(),

        //     'exemples_lecons' => Lesson::where('matiere_id', $evaluation->matiere_id)
        //         ->get(['id', 'enseignant_id', 'matiere_id', 'classe_id', 'titre']),
        // ]);

        return view('pages.assessments.saisie', compact('evaluation', 'enrollments', 'notesExistantes', 'lecons', 'leconsEvalueesIds'));
    }

    public function store(Request $request, ScolariteService $scolariteService)
    {

        $enseignant = auth()->user()->enseignant;

        if (! $enseignant) {
            return back()->with('error', 'Action impossible : profil enseignant non trouvé.');
        }

        // --- VERIFICATION DE CLOTURE ---
        $sequence = Sequence::findOrFail($request->sequence_id);
        // 🔒 SECURITE : Bloque si la séquence est hors de l'année scolaire active
        $scolariteService->validateSequence($sequence);

        if ($sequence->is_closed) {
            return back()->with('error', "Impossible de créer une évaluation : la période pour la {$sequence->nom} est clôturée par l'administration.");
        }

        if ($sequence->submission_deadline && now()->greaterThan($sequence->submission_deadline)) {
            return back()->with('error', "Impossible de créer une évaluation : la date limite de saisie pour la {$sequence->nom} est dépassée.");
        }

        $affectation = Affectation::findOrFail($request->affectation_id);

        // ICI : On cherche si cette évaluation existe déjà pour ne pas perdre les notes
        $evaluation = Assessment::firstOrCreate(
            [
                'sequence_id' => $request->sequence_id,
                'classe_id' => $affectation->classe_id,
                'matiere_id' => $affectation->matiere_id,
                'enseignant_id' => $enseignant->id,
                'annee_scolaire_id' => $this->actifYear->id, // <--- AJOUTE ÇA ICI
                // On ne met pas 'titre' ou 'date' ici car ils peuvent varier
            ],
            [
                'titre' => $request->titre,
                'date_evaluation' => now(),
            ]
        );

        return redirect()->route('admin.evaluations.saisie', ['id' => $evaluation->id])
            ->with('success', 'Session d\'évaluation prête !');

    }

    // public function bulkStoreNotes(Request $request, $id, ScolariteService $scolariteService)
    // {
    //     $evaluation = Assessment::findOrFail($id);

    //     // --- VERIFICATION DE CLOTURE ---
    //     $sequence = $evaluation->sequence;
    //     // 🔒 SECURITE : Contrôle de cohérence de l'année active
    //     $scolariteService->validateSequence($sequence);
    //     if ($sequence->is_closed || ($sequence->submission_deadline && now()->greaterThan($sequence->submission_deadline))) {
    //         return redirect()->route('admin.evaluations.index')
    //             ->with('error', 'Enregistrement refusé : la période de saisie pour cette séquence est fermée.');
    //     }

    //     // 1. Synchroniser les leçons cochées (même si aucune n'est cochée, ça nettoie)
    //     $evaluation->lecons()->sync($request->input('lesson_ids', []));

    //     // 2. On vérifie qu'on a bien reçu le tableau 'notes'
    //     if (! $request->has('notes')) {
    //         return redirect()->back()->with('error', 'Aucune note n’a été envoyée, mais les leçons ont été mises à jour.');
    //     }

    //     foreach ($request->notes as $enrollmentId => $donnees) {
    //         if (isset($donnees['valeur']) && $donnees['valeur'] !== '') {
    //             if ($donnees['valeur'] > 20 || $donnees['valeur'] < 0) {
    //                 return back()->with('error', 'Attention : Une note doit être comprise entre 0 et 20.');
    //             }

    //             Note::updateOrCreate(
    //                 [
    //                     'evaluation_id' => $evaluation->id,
    //                     'inscription_id' => $enrollmentId,
    //                 ],
    //                 [
    //                     'valeur' => $donnees['valeur'],
    //                     'observation' => $donnees['observation'] ?? null,
    //                 ]
    //             );
    //         }
    //     }

    //     // return redirect()->route('admin.evaluations.index')
    //     //     ->with('success', 'Félicitations ! Les notes et les leçons évaluées ont été enregistrées.');
    //     return redirect()->back()->with('success', 'Félicitations ! Les notes et les leçons évaluées ont été enregistrées. Vous pouvez maintenant télécharger les statistiques de cette évaluation.');
    // }

    public function bulkStoreNotes(Request $request, $id, ScolariteService $scolariteService)
    {
        $evaluation = Assessment::findOrFail($id);

        // 1. Vérification de la période de saisie
        $sequence = $evaluation->sequence;

        $scolariteService->validateSequence($sequence);

        if (
            $sequence->is_closed ||
            ($sequence->submission_deadline &&
                now()->greaterThan($sequence->submission_deadline))
        ) {
            return redirect()->route('admin.evaluations.index')
                ->with('error', 'Enregistrement refusé : la période de saisie pour cette séquence est fermée.');
        }

        // 2. Validation obligatoire des leçons
        $validated = $request->validate([
            'lesson_ids' => ['required', 'array', 'min:1'],

            'lesson_ids.*' => [
                'required',
                'integer',
                Rule::exists('lecons', 'id')
                    ->where('matiere_id', $evaluation->matiere_id)
                    ->where('classe_id', $evaluation->classe_id),
            ],

            'notes' => ['nullable', 'array'],
            'notes.*.valeur' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'notes.*.observation' => ['nullable', 'string'],
        ], [
            'lesson_ids.required' => 'Veuillez sélectionner les leçons évaluées avant d’enregistrer les notes.',
            'lesson_ids.min' => 'Vous devez sélectionner au moins une leçon évaluée.',
            'lesson_ids.*.exists' => 'Une des leçons sélectionnées ne correspond pas à cette évaluation.',
            'notes.*.valeur.numeric' => 'Les notes doivent être numériques.',
            'notes.*.valeur.min' => 'Une note ne peut pas être inférieure à 0.',
            'notes.*.valeur.max' => 'Une note ne peut pas dépasser 20.',
        ]);

        // 3. Vérification des inscriptions concernées
        $noteIds = array_keys($request->input('notes', []));

        if (! empty($noteIds)) {
            $inscriptionsValides = Inscription::whereIn('id', $noteIds)
                ->where('classe_id', $evaluation->classe_id)
                ->where('annee_scolaire_id', $this->actifYear->id)
                ->count();

            if ($inscriptionsValides !== count($noteIds)) {
                return back()->with('error', 'Certaines inscriptions ne correspondent pas à cette classe ou à cette année scolaire.');
            }
        }

        // 4. Enregistrement sécurisé dans une transaction
        DB::transaction(function () use ($evaluation, $validated) {

            // Synchroniser les leçons évaluées
            $evaluation->lecons()->sync($validated['lesson_ids']);

            // Enregistrer les notes
            foreach ($validated['notes'] ?? [] as $enrollmentId => $donnees) {

                if (
                    isset($donnees['valeur']) &&
                    $donnees['valeur'] !== ''
                ) {
                    Note::updateOrCreate(
                        [
                            'evaluation_id' => $evaluation->id,
                            'inscription_id' => $enrollmentId,
                        ],
                        [
                            'valeur' => $donnees['valeur'],
                            'observation' => $donnees['observation'] ?? null,
                        ]
                    );
                }
            }
        });

        return back()->with(
            'success',
            'Félicitations ! Les leçons évaluées et les notes ont été enregistrées avec succès.'
        );
    }

    // /////////////// les diffferents statistiques a gerer pour les impressions

    // private function calculateStats($evaluation)
    // {
    //     $notes = $evaluation->notes()->with('inscription.eleve')->get();

    //     $total = $notes->count();
    //     $reussites = $notes->filter(fn ($n) => $n->valeur >= 10);

    //     $garcons = $notes->filter(fn ($n) => $n->inscription->eleve->sexe === 'M');
    //     $filles = $notes->filter(fn ($n) => $n->inscription->eleve->sexe === 'F');

    //     $garconsCount = $garcons->count();
    //     $garconsReussite = $garcons->where('valeur', '>=', 10)->count();

    //     $fillesCount = $filles->count();
    //     $fillesReussite = $filles->where('valeur', '>=', 10)->count();

    //     // Progression des leçons
    //     // $totalLeconsPrevues = Lesson::where('enseignant_id', $evaluation->enseignant_id)
    //     //     ->where('matiere_id', $evaluation->matiere_id)
    //     //     ->where('classe_id', $evaluation->classe_id)
    //     //     ->count();
    //     $totalLeconsPrevues = Lesson::where('matiere_id', $evaluation->matiere_id)
    //         ->where('classe_id', $evaluation->classe_id)
    //         ->count();

    //     $leconsEvalueesIds = Assessment::where('enseignant_id', $evaluation->enseignant_id)
    //         ->where('matiere_id', $evaluation->matiere_id)
    //         ->where('classe_id', $evaluation->classe_id)
    //         ->where('annee_scolaire_id', $evaluation->annee_scolaire_id)
    //         ->with('lecons')
    //         ->get()
    //         ->flatMap(fn ($eval) => $eval->lecons->pluck('id'))
    //         ->unique()
    //         ->count();

    //     $tauxProgression = $totalLeconsPrevues > 0
    //         ? number_format(($leconsEvalueesIds / $totalLeconsPrevues) * 100, 2)
    //         : 0;

    //     return [
    //         'total' => $total,
    //         'moyenne' => $total > 0 ? number_format($notes->avg('valeur'), 2) : 0,
    //         'reussite_globale' => $reussites->count(),
    //         'taux_reussite' => $total > 0 ? number_format(($reussites->count() / $total) * 100, 2) : 0,

    //         'garcons_count' => $garconsCount,
    //         'garcons_reussite' => $garconsReussite,
    //         'garcons_taux' => $garconsCount > 0 ? number_format(($garconsReussite / $garconsCount) * 100, 1) : 0,

    //         'filles_count' => $fillesCount,
    //         'filles_reussite' => $fillesReussite,
    //         'filles_taux' => $fillesCount > 0 ? number_format(($fillesReussite / $fillesCount) * 100, 1) : 0,

    //         'lecons_faites' => $leconsEvalueesIds,
    //         'lecons_totales' => $totalLeconsPrevues,
    //         'taux_progression' => $tauxProgression,
    //     ];
    // }

    private function calculateStats($evaluation)
    {
        $notes = $evaluation->notes()->with('inscription.eleve')->get();

        $total = $notes->count();
        $reussites = $notes->filter(fn ($n) => $n->valeur >= 10);

        $garcons = $notes->filter(fn ($n) => $n->inscription->eleve->sexe === 'M');
        $filles = $notes->filter(fn ($n) => $n->inscription->eleve->sexe === 'F');

        $garconsCount = $garcons->count();
        $garconsReussite = $garcons->where('valeur', '>=', 10)->count();

        $fillesCount = $filles->count();
        $fillesReussite = $filles->where('valeur', '>=', 10)->count();

        // Total des leçons prévues pour cette matière et cette classe
        $totalLeconsPrevues = Lesson::where('matiere_id', $evaluation->matiere_id)
            ->where('classe_id', $evaluation->classe_id)
            ->count();

        // Leçons évaluées par cet enseignant durant l'année scolaire
        $leconsEvalueesIds = Assessment::where('enseignant_id', $evaluation->enseignant_id)
            ->where('matiere_id', $evaluation->matiere_id)
            ->where('classe_id', $evaluation->classe_id)
            ->where('annee_scolaire_id', $evaluation->annee_scolaire_id)
            ->with('lecons')
            ->get()
            ->flatMap(fn ($eval) => $eval->lecons->pluck('id'))
            ->unique()
            ->count();

        $tauxProgression = $totalLeconsPrevues > 0
            ? number_format(($leconsEvalueesIds / $totalLeconsPrevues) * 100, 2)
            : 0;

        return [
            'total' => $total,
            'moyenne' => $total > 0 ? number_format($notes->avg('valeur'), 2) : 0,
            'reussite_globale' => $reussites->count(),
            'taux_reussite' => $total > 0 ? number_format(($reussites->count() / $total) * 100, 2) : 0,

            'garcons_count' => $garconsCount,
            'garcons_reussite' => $garconsReussite,
            'garcons_taux' => $garconsCount > 0 ? number_format(($garconsReussite / $garconsCount) * 100, 1) : 0,

            'filles_count' => $fillesCount,
            'filles_reussite' => $fillesReussite,
            'filles_taux' => $fillesCount > 0 ? number_format(($fillesReussite / $fillesCount) * 100, 1) : 0,

            'lecons_faites' => $leconsEvalueesIds,
            'lecons_totales' => $totalLeconsPrevues,
            'taux_progression' => $tauxProgression,
        ];
    }

    // public function telechargerStats($id)
    // {
    //     $school = School::first();
    //     // On charge les relations nécessaires (plus de .niveau sur la classe)
    //     // $evaluation = Assessment::with(['classe', 'matiere', 'enseignant.user', 'anneeScolaire'])->findOrFail($id);

    //     $evaluation = Assessment::with([
    //         'classe',
    //         'matiere',
    //         'enseignant.user',
    //         'anneeScolaire',
    //         'sequence.trimestre',
    //     ])->findOrFail($id);

    //     // App::setLocale(
    //     //     $evaluation->classe->section === 'Anglophone' ? 'en' : 'fr'
    //     // );

    //     $stats = $this->calculateStats($evaluation);

    //     $data = [
    //         'evaluation' => $evaluation,
    //         'stats' => $stats,
    //         'date_impression' => now()->format('d/m/Y à H:i'),
    //         'school' => $school,
    //     ];

    //     $pdf = Pdf::loadView('pages.assessments.stats_assessment', $data)
    //         ->setPaper('a4', 'portrait');

    //     return $pdf->download(str('Statistiques '.$evaluation->matiere->nom)->slug('_').'.pdf');
    // }




    public function telechargerStats($id)
{
    $school = School::first();

    $evaluation = Assessment::with([
        'classe',
        'matiere',
        'enseignant.user',
        'anneeScolaire',
        'sequence.trimestre',
    ])->findOrFail($id);

    $stats = $this->calculateStats($evaluation);

    $section = strtolower(trim($evaluation->classe->section ?? ''));
    $locale = $section === 'anglophone' ? 'en' : 'fr';
    $previousLocale = app()->getLocale();

    app()->setLocale($locale);

    try {
        $data = [
            'evaluation' => $evaluation,
            'stats' => $stats,
            'date_impression' => now()->format('d/m/Y à H:i'),
            'school' => $school,
        ];

        $pdf = Pdf::loadView('pages.assessments.stats_assessment', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download(str('Statistiques '.$evaluation->matiere->nom)->slug('_').'.pdf');
    } finally {
        app()->setLocale($previousLocale);
    }
}
}
