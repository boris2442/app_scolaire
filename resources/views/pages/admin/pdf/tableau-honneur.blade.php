<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Tableau d'Honneur</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 8mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            background-color: #ffffff;
            font-family: "DejaVu Serif", Georgia, "Times New Roman", serif;
            color: #152238;
        }

        .sheet {
            position: relative;
            width: 100%;
            border: 2pt solid #152238;
            padding: 2mm;
            background-color: #fbf9f5;
            page-break-after: always;
        }

        .sheet:last-child {
            page-break-after: auto;
        }

        .inner-border {
            position: relative;
            border: 0.8pt solid #b38b3d;
            padding: 5.5mm 9.5mm;
            min-height: 176mm;
        }

        /* Filigrane centré à l'intérieur de la carte */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 82mm;
            height: 82mm;
            margin-top: -41mm;
            margin-left: -41mm;
            text-align: center;
            z-index: 1;
        }

        .watermark img {
            width: 80mm;
            height: 80mm;
            opacity: 0.5;
               /* opacity: 0.055; */
        }

        .content {
            position: relative;
            z-index: 5;
        }

        /* En-tête bilingue : FR à gauche, Logo au centre, EN à droite */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            line-height: 1.9;
            table-layout: fixed;
            font-family: "DejaVu Sans", Arial, sans-serif;
        }

        .col-left {
            width: 41%;
            text-align: center;
            vertical-align: top;
        }

        .col-center {
            width: 18%;
            text-align: center;
            vertical-align: middle;
        }

        .col-right {
            width: 41%;
            text-align: center;
            vertical-align: top;
        }

        .gov-title {
            font-size: 7.8pt;
            font-weight: bold;
            letter-spacing: 0.4pt;
            text-transform: uppercase;
            color: #152238;
            line-height: 1.25;
        }

        .gov-motto {
            font-family: "DejaVu Serif", Georgia, serif;
            font-size: 7.4pt;
            font-style: italic;
            color: #475569;
            margin: 0.8mm 0 1.2mm 0;
        }

        .gov-sub {
            font-size: 6.7pt;
            font-weight: bold;
            text-transform: uppercase;
            color: #1e293b;
            line-height: 1.28;
        }

        .gold-divider {
            width: 24mm;
            border-top: 0.9pt solid #b38b3d;
            margin: 1.6mm auto;
        }

        .school-name {
            font-size: 8.1pt;
            font-weight: bold;
            letter-spacing: 0.3pt;
            text-transform: uppercase;
            color: #152238;
            line-height: 1.25;
        }

        .logo-img {
            width: 22mm;
            height: 22mm;
        }

        /* Titre et période sous l'en-tête */
        .title-zone {
            text-align: center;
            margin-top: 4.5mm;
            margin-bottom: 4.5mm;
        }

        .main-title {
            margin: 0;
            font-size: 25.5pt;
            font-weight: bold;
            letter-spacing: 2.5pt;
            text-transform: uppercase;
            color: #152238;
            line-height: 1.12;
        }

        .title-ornament {
            width: 102mm;
            border-top: 1pt solid #b38b3d;
            margin: 2mm auto;
        }

        .period-text {
            font-family: "DejaVu Sans", Arial, sans-serif;
            font-size: 8.6pt;
            font-weight: bold;
            letter-spacing: 0.9pt;
            text-transform: uppercase;
            color: #334155;
        }

        /* Formule officielle classique */
        .body-zone {
            width: 92%;
            margin: 3.5mm auto 5mm auto;
            text-align: center;
        }

        .certify-line {
            font-family: "DejaVu Serif", Georgia, serif;
            font-size: 10.8pt;
            font-style: italic;
            color: #475569;
            margin-bottom: 2.2mm;
        }

        .student-name {
            font-size: 19pt;
            font-weight: bold;
            letter-spacing: 0.8pt;
            color: #152238;
            display: inline-block;
            padding: 1mm 8mm 1.8mm 8mm;
            border-bottom: 1pt solid #b38b3d;
            margin-bottom: 3.5mm;
        }

        .statement {
            font-family: "DejaVu Serif", Georgia, serif;
            font-size: 11.2pt;
            line-height: 1.9;
            /* line-height: 1.65; */
            color: #1e293b;
            font-style: italic;
        }

        .val-bold {
            font-weight: bold;
            color: #152238;
        }

        .val-mention {
            font-weight: bold;
            letter-spacing: 0.5pt;
            text-transform: uppercase;
            color: #9b7429;
        }

        /* Pied : Lieu, date et signature */
        .sign-zone {
            width: 92%;
            margin: 5mm auto 0 auto;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .sign-date {
            width: 55%;
            vertical-align: bottom;
            padding-bottom: 2mm;
            font-family: "DejaVu Serif", Georgia, serif;
            font-style: italic;
            font-size: 10.2pt;
            color: #1e293b;
        }

        .sign-authority {
            width: 45%;
            vertical-align: top;
            text-align: center;
            font-family: "DejaVu Sans", Arial, sans-serif;
        }

        .authority-label {
            font-size: 9.2pt;
            font-weight: bold;
            letter-spacing: 0.3pt;
            color: #152238;
            padding-bottom: 1.2mm;
            border-bottom: 0.7pt solid #64748b;
            display: inline-block;
            min-width: 48mm;
        }

        .authority-space {
            height: 14mm;
        }
    </style>
</head>

<body>

    @php
        // Conversion Base64 pour garantir l'affichage du logo et du filigrane dans DomPDF
        $logoBase64 = null;
        $candidates = [];

        if (!empty($school->logo)) {
            $candidates[] = public_path(ltrim($school->logo, '/'));
            $candidates[] = storage_path('app/public/' . ltrim($school->logo, '/'));
        }
        $candidates[] = public_path('images/logoeducation.jpeg');
        $candidates[] = public_path('images/logo.png');

        foreach ($candidates as $path) {
            if ($path && file_exists($path)) {
                $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                $mime = $ext === 'png' ? 'image/png' : 'image/jpeg';
                $logoBase64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
                break;
            }
        }

        $nomEtsFr = $school->nom_fr ?? ($school->nom ?? ($school->name ?? 'LYCÉE BILINGUE DE BANGOU'));
        $nomEtsEn = $school->english_name ?? ($school->nom_en ?? ($school->nom_fr ?? ($school->nom ?? 'GBHS BANGOU')));

        $regionFr = $school->region ?? '';
        $departementFr = $school->department ?? '';
        $regionEn = $school->english_region ?? '';
        $departementEn = $school->english_department ?? '';

        $nomTrimestre = $trimester->nom ?? '';
        // dd($nomTrimestre);
        $anneeScolaire = $actifYear->libelle ?? ($actifYear->nom ?? '2025-2026');
        $villeEtablissement = $school->sub_division ?? 'Bangou';
        $dateSignature = $date_signature ?? now()->format('d/m/Y');

        $formatBirthDate = static function ($value): string {
            if (empty($value)) {
                return '—';
            }
            if ($value instanceof \DateTimeInterface) {
                return $value->format('d/m/Y');
            }
            $str = trim((string) $value);
            if (preg_match('/^\d{4}-\d{2}-\d{2}/', $str)) {
                $dt = \DateTime::createFromFormat('Y-m-d', substr($str, 0, 10));
                if ($dt !== false) {
                    return $dt->format('d/m/Y');
                }
            }
            return $str;
        };
    @endphp

    @foreach ($results as $student)
        @php
            $nomEleve = $student->nom ?? '';
            $prenomEleve = $student->prenom ?? '';
            $prenomFormate =
                $prenomEleve !== ''
                    ? mb_convert_case(mb_strtolower($prenomEleve, 'UTF-8'), MB_CASE_TITLE, 'UTF-8')
                    : '';
            $nomComplet = trim(mb_strtoupper($nomEleve, 'UTF-8') . ' ' . $prenomFormate);
            if ($nomComplet === '') {
                $nomComplet = '—';
            }

            $dateNaissance = $formatBirthDate($student->date_naissance ?? null);
            $lieuNaissance = !empty($student->lieu_naissance) ? $student->lieu_naissance : '—';
            $nomClasse = $classe->nom ?? ($student->classe_nom ?? '—');

            $moyenneEleve = (float) ($student->moyenne ?? 0);
            $moyenneFormatee = number_format($moyenneEleve, 2, ',', ' ') . ' / 20';

            $positionEleve = $student->rang ?? null;
            $nombreEleves = $student->effectif_classe ?? ($student->effectif ?? null);

            if (!empty($positionEleve) && (int) $positionEleve > 0) {
                $posInt = (int) $positionEleve;
                $rangFormate = $posInt === 1 ? '1er' : $posInt . 'e';
            } else {
                $rangFormate = '—';
            }

            $rangComplet =
                !empty($nombreEleves) && $rangFormate !== '—' ? $rangFormate . ' / ' . $nombreEleves : $rangFormate;

            if ($moyenneEleve >= 18) {
                $mentionLibelle = 'Excellent';
            } elseif ($moyenneEleve >= 16) {
                $mentionLibelle = 'Très Bien';
            } elseif ($moyenneEleve >= 14) {
                $mentionLibelle = 'Bien';
            } elseif ($moyenneEleve >= 12) {
                $mentionLibelle = 'Assez Bien';
            } else {
                $mentionLibelle = 'Encouragements';
            }
        @endphp

        <div class="sheet">
            <div class="inner-border">

                @if ($logoBase64)
                    <div class="watermark">
                        <img src="{{ $logoBase64 }}" alt="">
                    </div>
                @endif

                <div class="content">

                    <table class="header-table">
                        <tr>
                            <td class="col-left">
                                <div class="gov-title">RÉPUBLIQUE DU CAMEROUN</div>
                                <div class="gov-motto">Paix – Travail – Patrie</div>
                                <div class="gov-sub">MINISTÈRE DES ENSEIGNEMENTS SECONDAIRES</div>
                                <div class="gov-sub">DÉLÉGATION RÉGIONALE DE {{ $regionFr }}</div>
                                <div class="gov-sub">DÉLÉGATION DÉPARTEMENTALE DES {{ $departementFr }}</div>
                                <div class="gold-divider"></div>
                                <div class="school-name">{{ mb_strtoupper($nomEtsFr, 'UTF-8') }}</div>
                            </td>

                            <td class="col-center">
                                @if ($logoBase64)
                                    <img src="{{ $logoBase64 }}" class="logo-img" alt="Logo">
                                @endif
                            </td>

                            <td class="col-right">
                                <div class="gov-title">REPUBLIC OF CAMEROON</div>
                                <div class="gov-motto">Peace – Work – Fatherland</div>
                                <div class="gov-sub">MINISTRY OF SECONDARY EDUCATION</div>
                                <div class="gov-sub">{{ $regionEn }} REGIONAL DELEGATION</div>
                                <div class="gov-sub">{{ $departementEn }} DIVISIONAL DELEGATION</div>
                                <div class="gold-divider"></div>
                                <div class="school-name">{{ mb_strtoupper($nomEtsEn, 'UTF-8') }}</div>
                            </td>
                        </tr>
                    </table>

                  <div class="title-zone">
    <h1 class="main-title">
        {{ $isAnglophone ? 'HONOUR ROLL' : "TABLEAU D'HONNEUR" }}
    </h1>

    <div class="title-ornament"></div>

    <div class="period-text">
        {{ $isAnglophone
            ? match (strtolower($trimester->nom ?? '')) {
                'premier trimestre' => 'First Term',
                'deuxième trimestre', 'deuxieme trimestre' => 'Second Term',
                'troisième trimestre', 'troisieme trimestre' => 'Third Term',
                default => $nomTrimestre,
            }
            : $nomTrimestre }}
        &bull;
        {{ $isAnglophone ? 'Academic Year' : 'Année scolaire' }}
        {{ $anneeScolaire }}
    </div>
</div>


                    <div class="body-zone">
                        <div class="certify-line">
                            {{ $isAnglophone
                                ? 'The undersigned Head of School hereby certifies that the student:'
                                : "Le Chef d'établissement soussigné certifie que l'élève :" }}
                        </div>

                        <div class="student-name">{{ $nomComplet }}</div>

                        <div class="statement">
                            @if ($isAnglophone)
                                Born on <span class="val-bold">{{ $dateNaissance }}</span>
                                in <span class="val-bold">{{ $lieuNaissance }}</span>,
                                enrolled in Form <span class="val-bold">{{ $nomClasse }}</span>,
                                is hereby recognized and placed on the
                                <span class="val-bold">Honour Roll</span>,
                                in recognition of academic achievements and the quality
                                of work throughout the
                                <span class="val-bold">{{ $nomTrimestre }}</span>.
                                The student obtained an average of
                                <span class="val-bold">{{ $moyenneFormatee }}</span>,
                                ranking <span class="val-bold">{{ $rangComplet }}</span>,
                                with the distinction
                                <span class="val-mention">{{ $mentionLibelle }}</span>.
                            @else
                                Né(e) le <span class="val-bold">{{ $dateNaissance }}</span>
                                à <span class="val-bold">{{ $lieuNaissance }}</span>,
                                élève en classe de <span class="val-bold">{{ $nomClasse }}</span>,
                                est distingué(e) et inscrit(e) au
                                <span class="val-bold">Tableau d'Honneur</span>
                                en reconnaissance de ses résultats scolaires et de la qualité
                                de son travail au cours du
                                <span class="val-bold">{{ $nomTrimestre }}</span>.
                                Il/Elle a obtenu une moyenne de
                                <span class="val-bold">{{ $moyenneFormatee }}</span>,
                                se classant <span class="val-bold">{{ $rangComplet }}</span>,
                                avec la mention
                                <span class="val-mention">{{ $mentionLibelle }}</span>.
                            @endif
                        </div>
                    </div>


                    <table class="sign-zone">
                        <tr>
                            <td class="sign-date">
                                {{ $isAnglophone ? 'Done at' : 'Fait à' }}
                                {{ $villeEtablissement }},
                                {{ $isAnglophone ? 'on' : 'le' }}
                                {{ $dateSignature }}
                            </td>

                            <td class="sign-authority">
                                <div class="authority-label">
                                    {{ $isAnglophone ? 'The Head of School' : "Le Chef d'établissement" }}
                                </div>
                                <div class="authority-space"></div>
                            </td>
                        </tr>
                    </table>

                </div>
            </div>
        </div>
    @endforeach

</body>

</html>
