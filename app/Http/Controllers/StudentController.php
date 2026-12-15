<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentRequest;
use App\Imports\StudentImport;
use App\Models\Classe;
use App\Models\Inscription;
use App\Models\School;
use App\Models\Student;
use App\Models\Year;
use App\Services\ScolariteService;
use App\Services\StudentAnalyticsService;
use Barryvdh\DomPDF\PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    protected $scolarite;

    // On injecte le service via le constructeur pour l'avoir partout
    public function __construct(ScolariteService $scolarite)
    {
        $this->scolarite = $scolarite;
    }

    public function index(Request $request, StudentAnalyticsService $analytics)
    {
        $anneeId = $request->input('annee_id');
        $actifYear = $anneeId
            ? Year::findOrFail($anneeId)
            : Year::where('est_active', true)->first();

        $stats = $analytics->getFullDashboardStats($actifYear->id);

        // MODIFICATION ICI : On charge directement la classe (plus de relation niveau)
        $query = Student::whereHas('inscriptions', function ($q) use ($actifYear) {
            $q->where('annee_scolaire_id', $actifYear->id);
        })->with(['inscriptions' => function ($q) use ($actifYear) {
            $q->where('annee_scolaire_id', $actifYear->id)->with('classe');
        }]);

        // MODIFICATION DU FILTRE : Remplacement du filtre par niveau_id par un filtre par classe_id (ou adapté selon tes besoins)
        if ($request->filled('classe_id')) {
            $query->whereHas('inscriptions', function ($q) use ($request) {
                $q->where('classe_id', $request->classe_id);
            });
        }

        // $students = $query->latest()->paginate(5)->withQueryString();
        $students = $query
            ->join('inscriptions', 'eleves.id', '=', 'inscriptions.eleve_id')
            ->join('classes', 'inscriptions.classe_id', '=', 'classes.id')
            ->orderBy('classes.nom', 'asc')
            ->orderBy('eleves.nom', 'asc')
            ->orderBy('eleves.prenom', 'asc')
            ->select('eleves.*')
            ->paginate(25)
            ->withQueryString();

        // On récupère directement la liste des classes pour les filtres de la vue
        $classes = Classe::all();

        return view('pages.students.index', compact('students', 'classes', 'actifYear', 'stats'));
    }

    private function getKpis($actifYearId)
    {
        // On récupère les IDs des élèves inscrits cette année pour filtrer nos stats
        $stats = Inscription::where('annee_scolaire_id', $actifYearId)
            ->join('eleves', 'inscriptions.eleve_id', '=', 'eleves.id')
            ->selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN eleves.sexe = 'M' THEN 1 ELSE 0 END) as garcons,
            SUM(CASE WHEN eleves.sexe = 'F' THEN 1 ELSE 0 END) as filles,
            SUM(CASE WHEN inscriptions.statut = 'actif' THEN 1 ELSE 0 END) as confirmes
        ")
            ->first();

        return [
            'total' => $stats->total ?? 0,
            'garcons' => $stats->garcons ?? 0,
            'filles' => $stats->filles ?? 0,
            'confirmes' => $stats->confirmes ?? 0,
            'pourcentage_filles' => $stats->total > 0 ? round(($stats->filles / $stats->total) * 100) : 0,
        ];
    }
    // public function create()

    // {
    //     //afficher le sexe

    //     $actifYear = Year::where('est_active', true)->first();
    //     $niveaux = Niveau::with('classes')->get();
    //     // On récupère les sexes depuis la structure de la BD
    //     $sexes = Student::getSexeOptions();
    //     return view('pages.students.create', compact('actifYear', 'niveaux', 'sexes'));
    // }

    public function create()
    {
        // Récupérer l'année active
        $actifYear = Year::where('est_active', true)->first();

        // On récupère directement la liste des classes (plus de niveaux)
        $classes = Classe::all();

        // On récupère les sexes depuis la structure de la BD
        $sexes = Student::getSexeOptions();

        return view('pages.students.create', compact('actifYear', 'classes', 'sexes'));
    }

    public function store(StudentRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {

            $directory = public_path('photos_eleves');

            if (! file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            $filename = uniqid().'.'.$request->file('photo')->getClientOriginalExtension();

            $request->file('photo')->move($directory, $filename);

            $data['photo'] = 'pictures_eleves/'.$filename;
        }

        // On récupère le résultat de la transaction (qui sera notre objet $student)

        $student = DB::transaction(function () use ($data, $request) {

            $newStudent = Student::create([
                'nom' => strtoupper($data['nom']),
                'prenom' => $data['prenom'],
                'date_naissance' => $data['date_naissance'],
                'sexe' => $data['sexe'],
                'lieu_naissance' => $data['lieu_naissance'] ?? null,
                'telephone_parent' => $data['telephone_parent'] ?? null,
                'adresse' => $data['adresse'] ?? 'Non renseigné',
                'photo' => $data['photo'] ?? null,
                'est_actif' => true,
                // 'matricule'        => $data['matricule'] ?? null,
                'name_father' => $data['name_father'] ?? null,
                'name_mother' => $data['name_mother'] ?? null,
            ]);

            $actifYear = $this->scolarite->getactifYear();

            // UTILISATION DE LA NOUVELLE FONCTION DE MATRICULE
            Student::generateAndAssignStudent($newStudent, $actifYear->id);

            Inscription::create([
                'eleve_id' => $newStudent->id,
                'classe_id' => $request->classe_id,
                'annee_scolaire_id' => $actifYear->id,
                'date_inscription' => now(),
                'est_redoublant' => $request->has('est_redoublant'),
            ]);

            return $newStudent;
        });

        // Maintenant, $student est parfaitement défini ici
        return redirect()->route('admin.students.index')
            ->with('success', "Inscription réussie ! Matricule : {$student->matricule}");
    }

    /**
     * Affiche le dossier complet d'un élève.
     */
    /**
     * Affiche le dossier complet d'un élève.
     *
     * @param  Student  $student
     */
    public function show($id)
    {
        // On charge les inscriptions, l'année scolaire et la classe (sans la relation 'niveau')
        $student = Student::with(['inscriptions.classe', 'inscriptions.annee_scolaire'])
            ->findOrFail($id);

        return view('pages.students.show', compact('student'));
    }

    public function edit($id)
    {
        $student = Student::with('inscriptions')->findOrFail($id);

        // Utilisation du service
        $actifYear = $this->scolarite->getactifYear();
        $enrollmentNow = $this->scolarite->getClasseActuelle($student->id);

        // On récupère directement les classes (plus de niveaux)
        $classes = Classe::all();
        $sexes = Student::getSexeOptions();

        return view('pages.students.edit', compact(
            'student',
            'actifYear',
            'classes',
            'sexes',
            'enrollmentNow'
        ));
    }

    public function update(StudentRequest $request, $id)
    {
        $student = Student::findOrFail($id);
        $data = $request->validated();

        $oldPhotoPath = $student->photo;
        $newPhotoPath = null;

        try {
            DB::transaction(function () use ($data, $request, $student, &$newPhotoPath) {
                if ($request->hasFile('photo')) {
                    $directory = public_path('photos_eleves');
                    if (! file_exists($directory)) {
                        mkdir($directory, 0755, true);
                    }

                    $file = $request->file('photo');
                    $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
                    $filename = Str::uuid().'.'.$extension;

                    $file->move($directory, $filename);
                    $newPhotoPath = 'photos_eleves/'.$filename;
                    $data['photo'] = $newPhotoPath;
                }

                $student->update([
                    'nom' => strtoupper($data['nom']),
                    'prenom' => $data['prenom'],
                    'date_naissance' => $data['date_naissance'],
                    'sexe' => $data['sexe'],
                    'lieu_naissance' => $data['lieu_naissance'] ?? $student->lieu_naissance,
                    'telephone_parent' => $data['telephone_parent'] ?? $student->telephone_parent,
                    'adresse' => $data['adresse'] ?? $student->adresse,
                    'photo' => $data['photo'] ?? $student->photo,
                    'name_father' => $data['name_father'] ?? $student->name_father,
                    'name_mother' => $data['name_mother'] ?? $student->name_mother,
                ]);

                $actifYear = Year::where('est_active', true)->first();
                if ($actifYear) {
                    $enrollment = Inscription::where('eleve_id', $student->id)
                        ->where('annee_scolaire_id', $actifYear->id)
                        ->first();

                    if ($enrollment) {
                        $enrollment->update(['classe_id' => $request->classe_id]);
                    }
                }
            });

            // Supprime l'ancienne photo uniquement après succès de la transaction
            if ($newPhotoPath && $oldPhotoPath && $oldPhotoPath !== $newPhotoPath) {
                $fullOldPath = public_path($oldPhotoPath);
                if (is_file($fullOldPath)) {
                    @unlink($fullOldPath);
                }
            }

            Log::info('Student updated', [
                'student_id' => $student->id,
                'photo_updated' => (bool) $newPhotoPath,
                'user_id' => auth()->id(),
            ]);

            return redirect()
                ->route('admin.students.show', $student->id)
                ->with('success', "Le dossier de {$student->nom} a été mis à jour.");
        } catch (\Throwable $e) {
            if ($newPhotoPath && is_file(public_path($newPhotoPath))) {
                @unlink(public_path($newPhotoPath));
            }

            Log::error('Student update failed', [
                'student_id' => $student->id,
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->withErrors(['photo' => "Impossible d'enregistrer la photo ou les modifications."]);
        }
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        // On archive l'élève
        $student->delete();

        return redirect()->route('admin.students.index')
            ->with('success', "L'élève {$student->nom} a été déplacé dans la corbeille.");
    }

    // Afficher uniquement les élèves supprimés
    public function trashed()
    {
        $archiveStudents = Student::onlyTrashed()
            ->orderByDesc('deleted_at')
            ->paginate(10);

        return view('pages.students.trashed', compact('archiveStudents'));
    }

    // Restaurer un élève
    public function restore($id)
    {
        // On utilise withTrashed() pour pouvoir trouver l'élève même s'il est "supprimé"
        $student = Student::withTrashed()->findOrFail($id);
        $student->restore();

        return redirect()->route('admin.students.index')
            ->with('success', "Le dossier de {$student->nom} a été restauré avec succès.");
    }

    // Suppression définitive (Optionnel)
    public function forceDelete($id)
    {
        $student = Student::withTrashed()->findOrFail($id);
        $student->forceDelete(); // Ici, la ligne est réellement effacée de la BD

        return redirect()->back()->with('success', "L'élève a été définitivement supprimé.");
    }

    public function imprimer(Request $request)
    {
        // 1. Validation : on s'assure qu'une classe est bien fournie
        $request->validate([
            'classe_id' => 'required|exists:classes,id',
        ]);

        $actifYear = Year::where('est_active', true)->first();
        // Récupération des infos de l'école
        $school = School::first();

        // 2. Récupération des données filtrées (plus de relation niveau)
        $students = Student::whereHas('inscriptions', function ($q) use ($request, $actifYear) {
            $q->where('classe_id', $request->classe_id)
                ->where('annee_scolaire_id', $actifYear->id);
        })->with(['inscriptions' => function ($q) use ($actifYear) {
            $q->where('annee_scolaire_id', $actifYear->id)->with('classe');
        }])
            ->orderBy('nom', 'asc')
            ->orderBy('prenom', 'asc')
            ->get();

        // Récupération de la classe pour le titre du document (sans with('niveau'))
        $classe = Classe::findOrFail($request->classe_id);

        // 3. Génération du PDF
        $pdf = \PDF::loadView('pages.students.pdf.list', compact('students', 'classe', 'actifYear', 'school'));

        // 4. Téléchargement ou affichage
        $fileName = Str::slug('liste eleves '.$classe->nom).'.pdf';

        return $pdf->download($fileName);

    }

    // Dans ton Contrôleur
    public function importer(Request $request)
    {
        $request->validate([
            'fichier_excel' => 'required|mimes:xlsx,xls,csv',
            'classe_id' => 'required|exists:classes,id',
            'annee_id' => 'required|exists:annee_scolaires,id', // Note bien le nom du champ du formulaire : 'annee_id'
        ]);

        try {
            // Ordre strict : Classe d'abord, Année ensuite
            Excel::import(
                new StudentImport($request->classe_id, $request->annee_id),
                $request->file('fichier_excel')
            );

            return redirect()->back()->with('success', 'Importation réussie !');
        } catch (\Exception $e) {
            dd('Erreur critique : '.$e->getMessage());
        }
    }

    // public function printCards(Request $request)
    // {
    //     $request->validate([
    //         'classe_id' => ['required', 'integer', 'exists:classes,id'],
    //     ]);

    //     $anneeId = $request->input('annee_id');
    //     $actifYear = $anneeId
    //         ? Year::findOrFail($anneeId)
    //         : Year::where('est_active', true)->firstOrFail();

    //     $classe = Classe::findOrFail($request->classe_id);

    //     $students = Student::whereHas('inscriptions', function ($q) use ($actifYear, $classe) {
    //         $q->where('annee_scolaire_id', $actifYear->id)
    //             ->where('classe_id', $classe->id);
    //     })
    //         ->with(['inscriptions' => function ($q) use ($actifYear, $classe) {
    //             $q->where('annee_scolaire_id', $actifYear->id)
    //                 ->where('classe_id', $classe->id)
    //                 ->with('classe');
    //         }])
    //         ->orderBy('nom')
    //         ->orderBy('prenom')
    //         ->get();

    //     if ($students->isEmpty()) {
    //         return back()->withErrors(['classe_id' => "Aucun élève dans {$classe->nom} pour cette année."]);
    //     }

    //     $etablissement = School::first();
    //     $chunks = $students->chunk(10);

    //     // 3. Génération du PDF
    //     $pdf = \PDF::loadView(
    //         'pages.students.pdf.cards-pdf',
    //         compact('chunks', 'actifYear', 'classe', 'etablissement')
    //     )->setPaper('a4', 'portrait');

    //     // 4. Téléchargement
    //     $fileName = Str::slug('cartes '.$classe->nom).'.pdf';

    //     return $pdf->download($fileName);
    // }




//     public function printCards(Request $request)
// {
//     $request->validate([
//         'classe_id' => ['required', 'integer', 'exists:classes,id'],
//         'annee_id' => ['nullable', 'integer'],
//     ]);

//     $anneeId = $request->input('annee_id');

//     $actifYear = $anneeId
//         ? Year::findOrFail($anneeId)
//         : Year::where('est_active', true)->firstOrFail();

//     $classe = Classe::findOrFail($request->input('classe_id'));

//     // whereHas filtre les élèves sans charger inutilement toutes leurs inscriptions.
//     // La classe affichée dans la carte est celle qui vient d'être sélectionnée.
//     $students = Student::query()
//         ->whereHas('inscriptions', function ($query) use ($actifYear, $classe) {
//             $query->where('annee_scolaire_id', $actifYear->id)
//                 ->where('classe_id', $classe->id);
//         })
//         ->orderBy('nom')
//         ->orderBy('prenom')
//         ->get();
//         // dd($students);

//     if ($students->isEmpty()) {
//         return back()->withErrors([
//             'classe_id' => "Aucun élève dans {$classe->nom} pour cette année.",
//         ]);
//     }

//     $etablissement = School::query()->first();
//     $chunks = $students->chunk(10);

//     $pdf = \PDF::loadView(
//         'pages.students.pdf.cards-pdf',
//         compact('chunks', 'actifYear', 'classe', 'etablissement')
//     )->setPaper('a4', 'portrait');

//     $fileName = Str::slug('cartes ' . $classe->nom) . '.pdf';

//     return $pdf->download($fileName);
// }





// public function printCards(Request $request)
// {
//     $validated = $request->validate([
//         'classe_id' => ['required', 'integer', 'exists:classes,id'],
//         'annee_id' => ['nullable', 'integer'],
//     ]);

//     $actifYear = !empty($validated['annee_id'])
//         ? Year::findOrFail($validated['annee_id'])
//         : Year::where('est_active', true)->firstOrFail();

//     $classe = Classe::findOrFail($validated['classe_id']);

//     // Un élève est retenu s'il possède une inscription dans la classe et l'année sélectionnées.
//     $students = Student::query()
//         ->whereHas('inscriptions', function ($query) use ($actifYear, $classe) {
//             $query->where('annee_scolaire_id', $actifYear->id)
//                 ->where('classe_id', $classe->id);
//         })
//         ->orderBy('nom')
//         ->orderBy('prenom')
//         ->get();

//     if ($students->isEmpty()) {
//         return back()->withErrors([
//             'classe_id' => "Aucun élève dans {$classe->nom} pour cette année scolaire.",
//         ]);
//     }

//     // Diagnostic utile : permet de vérifier combien d'élèves passent réellement le filtre.
//     \Log::info('Génération des cartes scolaires', [
//         'classe_id' => $classe->id,
//         'annee_scolaire_id' => $actifYear->id,
//         'nombre_eleves' => $students->count(),
//     ]);

//     $etablissement = School::query()->first();

//     // Chaque groupe de 10 élèves correspond à une feuille A4 (2 colonnes x 5 lignes).
//     $chunks = $students->chunk(10);

//     $pdf = \PDF::loadView(
//         'pages.students.pdf.cards-pdf',
//         compact('chunks', 'actifYear', 'classe', 'etablissement')
//     )->setPaper('a4', 'portrait');

//     $fileName = Str::slug('cartes ' . $classe->nom) . '.pdf';

//     return $pdf->download($fileName);
// }




public function printCards(Request $request)
{
    $validated = $request->validate([
        'classe_id' => ['required', 'integer', 'exists:classes,id'],
        'annee_id'  => ['nullable', 'integer'],
    ]);

    $actifYear = !empty($validated['annee_id'])
        ? Year::findOrFail($validated['annee_id'])
        : Year::where('est_active', true)->firstOrFail();

    $classe = Classe::findOrFail($validated['classe_id']);

    // On sélectionne uniquement les colonnes réellement utilisées sur la carte.
    // whereHas vérifie l'inscription sans dupliquer un élève dans le résultat.
    $students = Student::query()
        ->select([
            'id',
            'matricule',
            'nom',
            'prenom',
            'photo',
            'date_naissance',
            'sexe',
            'lieu_naissance',
            'telephone_parent',
            'name_father',
            'name_mother',
        ])
        ->whereHas('inscriptions', function ($query) use ($actifYear, $classe) {
            $query->where('annee_scolaire_id', $actifYear->id)
                ->where('classe_id', $classe->id);
        })
        ->orderBy('nom')
        ->orderBy('prenom')
        ->get();

    if ($students->isEmpty()) {
        return back()->withErrors([
            'classe_id' => "Aucun élève dans {$classe->nom} pour cette année scolaire.",
        ]);
    }

    // Diagnostic : une page A4 peut contenir au maximum 10 vraies cartes.
    // Ce journal permet de distinguer un effectif de 5 élèves d'un défaut de rendu PDF.
    $chunks = $students->chunk(10)->values();

    \Log::info('Impression des cartes scolaires', [
        'classe_id'          => $classe->id,
        'annee_scolaire_id'  => $actifYear->id,
        'nombre_eleves'      => $students->count(),
        'nombre_pages_prevu' => $chunks->count(),
        'cartes_par_page'    => $chunks->map(fn ($chunk) => $chunk->count())->values()->all(),
    ]);

    $etablissement = School::query()->first();

    $pdf = \PDF::loadView(
        'pages.students.pdf.cards-pdf',
        compact('chunks', 'actifYear', 'classe', 'etablissement')
    )->setPaper('a4', 'portrait');

    $fileName = Str::slug('cartes ' . $classe->nom) . '.pdf';

    return $pdf->download($fileName);
}
}
