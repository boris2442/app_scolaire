<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Inscription;
use App\Models\School;
use App\Models\SuiviDisciplinaire;
use App\Models\Trimestre;
use App\Services\ScolariteService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DisciplineController extends Controller
{
    protected $scolarite;

    public function __construct(ScolariteService $scolarite)
    {
        $this->scolarite = $scolarite;
    }

    public function index()
    {
        $annee = $this->scolarite->getactifYear();

        // On récupère directement toutes les classes (ou filtrées selon ton besoin)
        $classes = Classe::all();

        $trimesters = $annee->trimestres;

        // On passe $classes à la vue à la place de $niveaux
        return view('pages.discipline.select', compact('classes', 'trimesters'));
    }

    public function saisie(Request $request)
    {
        $request->validate([
            'classe_id' => 'required',
            'trimestre_id' => 'required',
        ]);

        // 1. Récupération des objets nécessaires pour la vue
        $classe = Classe::findOrFail($request->classe_id);
        $trimester = Trimestre::findOrFail($request->trimestre_id);

        // 2. Récupération des inscriptions triées par nom et prénom
        $enrollments = Inscription::where('classe_id', $request->classe_id)
            ->where('annee_scolaire_id', $this->scolarite->getactifYear()->id)
            ->with(['eleve', 'suivi' => function ($query) use ($request) {
                $query->where('trimestre_id', $request->trimestre_id);
            }])
            // On joint la table 'eleves' pour accéder à ses colonnes
            ->join('eleves', 'inscriptions.eleve_id', '=', 'eleves.id')
            // On trie sur les colonnes de la table jointe
            ->orderBy('eleves.nom', 'asc')
            ->orderBy('eleves.prenom', 'asc')
            // On sélectionne uniquement les colonnes de la table inscriptions
            // pour éviter d'écraser les attributs du modèle Inscription
            ->select('inscriptions.*')
            ->get();

        // 3. Passage des variables à la vue
        return view('pages.discipline.saisie', compact('enrollments', 'classe', 'trimester'));
    }

    // 3. Enregistrement en masse (Le cœur du système)
    public function store(Request $request)
    {
        // 1. Validation stricte
        $request->validate([
            'classe_id' => 'required|exists:classes,id',
            'trimestre_id' => 'required|exists:trimestres,id',
            'data' => 'required|array',
        ]);
        // dd($request->data);

        try {
            DB::transaction(function () use ($request) {
                foreach ($request->data as $enrollmentId => $values) {

                    // Vérifier si au moins une valeur est différente de 0 ou null
                    // Si tout est à zéro, on peut choisir de supprimer l'enregistrement existant
                    // pour garder la base propre.
                    $hasData = collect($values)->filter(fn ($v) => ! empty($v))->isNotEmpty();

                    if ($hasData) {
                        SuiviDisciplinaire::updateOrCreate(
                            [
                                'inscription_id' => $enrollmentId,
                                'trimestre_id' => $request->trimestre_id,
                            ],
                            [
                                'retards' => $values['retards'] ?? 0,
                                'absences' => $values['absences'] ?? 0,
                                'suspensions' => $values['suspensions'] ?? 0,
                                'avertissements' => $values['avertissements'] ?? 0,
                                'blames' => $values['blames'] ?? 0,
                                'exclusions' => $values['exclusions'] ?? 0,
                            ]
                        );
                    } else {
                        // Optionnel : Si l'utilisateur efface tout, on supprime l'entrée
                        SuiviDisciplinaire::where('inscription_id', $enrollmentId)
                            ->where('trimestre_id', $request->trimestre_id)
                            ->delete();
                    }
                }
            });

            return back()->with('success', 'Données disciplinaires enregistrées avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Une erreur est survenue lors de l\'enregistrement : '.$e->getMessage()]);
        }
    }









public function impression(Request $request)
{
    $request->validate([
        'classe_id' => 'required|exists:classes,id',
        'trimestre_id' => 'required|exists:trimestres,id',
    ]);

    $annee = $this->scolarite->getactifYear();

    $classe = Classe::findOrFail($request->classe_id);
    $trimester = Trimestre::findOrFail($request->trimestre_id);
    $school = School::first();

    $enrollments = Inscription::where('classe_id', $classe->id)
        ->where('annee_scolaire_id', $annee->id)
        ->with([
            'eleve',
            'suivi' => function ($query) use ($trimester) {
                $query->where('trimestre_id', $trimester->id);
            }
        ])
        ->join('eleves', 'inscriptions.eleve_id', '=', 'eleves.id')
        ->orderBy('eleves.nom')
        ->orderBy('eleves.prenom')
        ->select('inscriptions.*')
        ->get();

    return view('pages.discipline.impression', compact(
        'enrollments',
        'classe',
        'trimester',
        'school'
    ));
}


public function exporterPdf(Request $request)
{
    $request->validate([
        'classe_id' => 'required|exists:classes,id',
        'trimestre_id' => 'required|exists:trimestres,id',
    ]);

    $annee = $this->scolarite->getactifYear();

    $classe = Classe::findOrFail($request->classe_id);
    $trimester = Trimestre::findOrFail($request->trimestre_id);
    $school = School::first();

    $enrollments = Inscription::where('classe_id', $classe->id)
        ->where('annee_scolaire_id', $annee->id)
        ->with([
            'eleve',
            'suivi' => function ($query) use ($trimester) {
                $query->where('trimestre_id', $trimester->id);
            }
        ])
        ->join('eleves', 'inscriptions.eleve_id', '=', 'eleves.id')
        ->orderBy('eleves.nom')
        ->orderBy('eleves.prenom')
        ->select('inscriptions.*')
        ->get();

    $pdf = Pdf::loadView('pages.discipline.pdf', compact(
        'enrollments',
        'classe',
        'trimester',
        'school',
        'annee'
    ))->setPaper('a4', 'landscape');

    return $pdf->download('etat-disciplinaire.pdf');
}

}
