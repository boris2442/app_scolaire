<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Tableau d'Honneur</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: "DejaVu Sans", Arial, Helvetica, sans-serif;
            color: #091a45;
        }

        .certificate-page {
            position: relative;
            width: 297mm;
            height: 210mm;
            overflow: hidden;
            page-break-after: always;
        }

        .certificate-page:last-child {
            page-break-after: auto;
        }

        /* Image de fond */
        .bg-template {
            position: absolute;
            top: 0;
            left: 0;
            width: 297mm;
            height: 210mm;
            z-index: 1;
        }

        .overlay-layer {
            position: relative;
            z-index: 10;
            width: 297mm;
            height: 210mm;
        }

        /* =====================================
           LOGO DE L'ETABLISSEMENT
        ===================================== */

        /* .school-logo-box {
            position: absolute;
            top: 4.2%;
            left: 50%;
            width: 14mm;
            height: 14mm;
            margin-left: -7mm;
            text-align: center;
            z-index: 15;
        } */


.school-logo-box {
    position: absolute;
    top: 7.2%;
    left: 50%;
    width: 14mm;
    height: 14mm;
    margin-left: -7mm;
    text-align: center;
    z-index: 15;
}





      .school-logo-img {
    width: 14mm;
    height: 14mm;
}

        /* =====================================
           NOMS DE L'ETABLISSEMENT
        ===================================== */
.school-name-en,.school-name-fr {
    position: absolute;
    top: 26%;
    width: 35%;
    text-align: center;
    font-size: 5.5pt;
    font-weight: bold;
    text-transform: uppercase;
    color: #12285e;
    line-height: 1.05;
    z-index: 15;
}

.school-name-fr {
    left: 6%;
}

.school-name-en {
    right: 6%;
}

        /* =====================================
           STYLE GENERAL DES VARIABLES
        ===================================== */

        .field {
            position: absolute;
            font-size: 10.5pt;
            font-weight: bold;
            color: #091a45;
            line-height: 1.15;
            white-space: nowrap;
        }

        /* =====================================
           1. NOM ET PRENOM DE L'ELEVE
           Après : Le Chef d'établissement certifie...
        ===================================== */

        .student-fullname {
            top: 44.5%;
            left: 61%;
            max-width: 33%;
            font-size: 10.5pt;
        }

        /* =====================================
           2. DATE ET LIEU DE NAISSANCE
           Ligne : né(e) le ... à ...
        ===================================== */

        .birth-date {
            top: 51%;
            left: 20%;
        }

        .birth-place {
            top: 51%;
            left: 45%;
        }

        /* =====================================
           3. CLASSE ET ANNEE SCOLAIRE
           Ligne : en classe de ... au cours...
        ===================================== */

        .class-name {
            top: 57.5%;
            left: 23%;
        }

        .school-year {
            top: 58%;
            left: 70%;
        }

        /* =====================================
           4. TRIMESTRE, RANG ET EFFECTIF
           Ligne : pour le ... a obtenu le rang...
        ===================================== */

        .period-name {
            top: 64%;
            left: 17%;
        }

        .rank-value {
            top: 64%;
            left: 52%;
        }

        .total-students {
            top: 64%;
            left: 83%;
        }

        /* =====================================
           5. MENTION
           Ligne : avec la mention...
        ===================================== */

        .mention-value {
            top: 69.5%;
            left: 26%;
            font-size: 10pt;
        }

        /* =====================================
           6. VILLE ET DATE DE SIGNATURE
           Ligne : Fait à ... , le ...
        ===================================== */

        .done-at {
            top: 78%;
            left: 19%;
            font-size: 10.5pt;
        }

        .done-date {
            top: 78%;
            left: 36%;
            font-size: 10.5pt;
        }
    </style>
</head>

<body>

    @php
        $bgPath = str_replace('\\', '/', public_path('images/thonneur.jpeg'));

        $defaultLogo = str_replace('\\', '/', public_path('images/logoeducation.jpeg'));

        $logoPath = null;

        if (!empty($school->logo)) {
            $candidate = str_replace('\\', '/', public_path(ltrim($school->logo, '/')));

            if (file_exists($candidate)) {
                $logoPath = $candidate;
            }
        }

        if (!$logoPath && file_exists($defaultLogo)) {
            $logoPath = $defaultLogo;
        }

        $nomEtsFr = $school->nom_fr ?? ($school->nom ?? ($school->name ?? ''));

        $nomEtsEn = $school->english_name ?? '';

        $nomTrimestre = $trimester->nom ?? 'Deuxième Trimestre';

        $anneeScolaire = $actifYear->libelle ?? ($actifYear->nom ?? '2025-2026');

        $villeEtablissement = $school->sub_division;

        $dateSignature = $date_signature ?? now()->format('d/m/Y');
    @endphp

    @foreach ($results as $student)
        @php
            $nomEleve = $student->nom ?? '';

            $prenomEleve = $student->prenom ?? '';

            $dateNaissance = $student->date_naissance ?? '—';

            $lieuNaissance = $student->lieu_naissance ?? '—';

            $moyenneEleve = (float) ($student->moyenne ?? 0);

            $positionEleve = $student->rang ?? null;

            $nombreEleves = $student->effectif_classe ?? ($student->effectif ?? null);

            $rangFormate = $positionEleve ? ((int) $positionEleve === 1 ? '1er' : $positionEleve . 'e') : '—';

            if ($moyenneEleve === 20) {
                $mention = 'Parfait (' . number_format($moyenneEleve, 2, ',', ' ') . '/20)';
            } 
              
            elseif ($moyenneEleve <= 19) {
                $mention = 'Encouragements (' . number_format($moyenneEleve, 2, ',', ' ') . '/20)';
            } 
            elseif ($moyenneEleve <= 18) {
                $mention = 'Tres bien (' . number_format($moyenneEleve, 2, ',', ' ') . '/20)';
            } 
              
            elseif ($moyenneEleve <= 16) {
                $mention = 'Bien (' . number_format($moyenneEleve, 2, ',', ' ') . '/20)';
            } 
              
            else  {
                $mention = 'Assez Bien (' . number_format($moyenneEleve, 2, ',', ' ') . '/20)';
            } 
            

            $prenomFormate = mb_convert_case(mb_strtolower($prenomEleve, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
        @endphp

        <div class="certificate-page">

            {{-- IMAGE DE FOND --}}
            @if (file_exists($bgPath))
                <img src="{{ $bgPath }}" class="bg-template" alt="Fond Tableau d'Honneur">
            @endif

            <div class="overlay-layer">

                {{-- LOGO DE L'ETABLISSEMENT --}}
                @if ($logoPath)
                    <div class="school-logo-box">
                        <img src="{{ $logoPath }}" class="school-logo-img" alt="Logo École">
                    </div>
                @endif

                {{-- NOM FRANÇAIS --}}
                @if (!empty($nomEtsFr))
                    <div class="school-name-fr">
                        {{ strtoupper($nomEtsFr) }}
                    </div>
                @endif

                {{-- NOM ANGLAIS --}}
                @if (!empty($nomEtsEn))
                    <div class="school-name-en">
                        {{ strtoupper($nomEtsEn) }}
                    </div>
                @endif

                {{-- NOM COMPLET DE L'ELEVE --}}
                <div class="field student-fullname">
                    {{ trim(strtoupper($nomEleve) . ' ' . $prenomFormate) }}
                </div>

                {{-- DATE DE NAISSANCE --}}
                <div class="field birth-date">
                    {{ $dateNaissance }}
                </div>

                {{-- LIEU DE NAISSANCE --}}
                <div class="field birth-place">
                    {{ $lieuNaissance }}
                </div>

                {{-- CLASSE --}}
                <div class="field class-name">
                    {{ $classe->nom ?? '' }}
                </div>

                {{-- ANNEE SCOLAIRE --}}
                <div class="field school-year">
                    {{ $anneeScolaire }}
                </div>

                {{-- TRIMESTRE --}}
                <div class="field period-name">
                    {{ $nomTrimestre }}
                </div>

                {{-- RANG --}}
                <div class="field rank-value">
                    {{ $rangFormate }}
                </div>

                {{-- EFFECTIF TOTAL --}}
                <div class="field total-students">
                    {{ $nombreEleves ?? '—' }}
                </div>

                {{-- MENTION --}}
                <div class="field mention-value">
                    {{ $mention }}
                </div>

                {{-- VILLE --}}
                <div class="field done-at">
                    {{ $villeEtablissement }}
                </div>

                {{-- DATE DE SIGNATURE --}}
                <div class="field done-date">
                    {{-- {{ $dateSignature }} --}}
                </div>

            </div>

        </div>
    @endforeach

</body>

</html>
