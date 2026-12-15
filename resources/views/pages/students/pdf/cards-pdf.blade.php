<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Cartes d'identité scolaires</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 4mm 5mm;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            font-family: "DejaVu Sans", sans-serif;
            color: #10213b;
            background: #fff;
        }

        /* Une feuille contient au maximum 10 cartes : 2 colonnes x 5 lignes. */
        .sheet-page {
            /* width: 100%;
            page-break-after: always;
            page-break-inside: avoid; */
            position: relative;
            width: 200mm;
            height: 280mm;
            page-break-after: always;
            page-break-inside: auto;
        }

        .sheet-page:last-child {
            /* page-break-after: auto; */
            page-break-after: auto;
        }

        table.sheet-table {
            width: 100%;
            table-layout: fixed;
            border-collapse: separate;
            border-spacing: 1.5mm 0.65mm;
            margin: 0;
            page-break-inside: avoid;
        }

        .sheet-table tr.card-row {
            height: 55.2mm;
            page-break-inside: avoid;
        }

        .sheet-table td.card-cell {
            width: 50%;
            height: 55.2mm;
            padding: 0;
            text-align: center;
            vertical-align: middle;
            page-break-inside: avoid;
        }



        .card-position {
            position: absolute;
            width: 85.6mm;
            height: 54mm;
            margin: 0;
            padding: 0;
        }





        .id-card {
            /* position: relative;
            display: block;
            width: 85.6mm;
            height: 54mm;
            margin: 0 auto;
            overflow: hidden;
            border: 0.9pt solid #102f5c;
            border-radius: 2.1mm;
            background: #fff;
            page-break-inside: avoid; */



            position: relative;
            display: block;
            width: 85.6mm;
            height: 54mm;
            margin: 0;
            overflow: hidden;
            border: 0.9pt solid #102f5c;
            border-radius: 2.1mm;
            background: #fff;
            page-break-inside: avoid;
        }

        .card-watermark {
            position: absolute;
            z-index: 0;
            right: 2.5mm;
            top: 26mm;
            width: 23mm;
            height: 22mm;
            opacity: 0.075;
            text-align: center;
        }

        .card-watermark img {
            width: 100%;
            height: 100%;
        }

        /* .card-inner {
            position: relative;
            z-index: 1;
            width: 100%;
            height: 100%;
            padding: 0.55mm 0.9mm 0.45mm;
        } */



        .card-inner {
            position: relative;
            z-index: 1;
            width: 100%;
            height: 100%;
            padding: 0.55mm 0.9mm 0.45mm;
            text-align: left;
            /* Annule le center de .card-cell */
        }

        table {
            border-collapse: collapse;
        }

        /* En-tête bilingue : logo à gauche, institutions côte à côte. */
        table.identity-header {
            width: 100%;
            height: 7.5mm;
            table-layout: fixed;
        }

        td.logo-cell {
            width: 11mm;
            padding: 0 0.4mm 0 0;
            vertical-align: middle;
            text-align: center;
        }

        .school-logo {
            width: 10mm;
            height: 7.3mm;
            margin: 0 auto;
            text-align: center;
        }

        .school-logo img {
            max-width: 10mm;
            max-height: 7.3mm;
        }

        td.official-cell {
            width: 44%;
            padding: 0 0.4mm;
            vertical-align: middle;
            text-align: center;
        }

        td.official-cell.english {
            border-left: 0.7pt solid #102f5c;
        }

        .republic-title {
            font-size: 3.65pt;
            font-weight: bold;
            line-height: 1.1;
            white-space: nowrap;
            color: #0c2346;
        }

        .motto {
            margin-top: 0.2mm;
            font-size: 3.25pt;
            font-style: italic;
            line-height: 1.05;
            white-space: nowrap;
        }

        .ministry {
            margin-top: 0.25mm;
            font-size: 3.15pt;
            font-weight: bold;
            line-height: 1.08;
            text-transform: uppercase;
        }

        .school-heading {
            height: 4.4mm;
            padding: 0.1mm 0 0.25mm;
            text-align: center;
            border-bottom: 0.85pt solid #102f5c;
            overflow: hidden;
        }

        .school-name {
            font-family: "DejaVu Serif", serif;
            font-size: 5.1pt;
            font-weight: bold;
            line-height: 1.08;
            text-transform: uppercase;
            white-space: nowrap;
            color: #102f5c;
        }

        .school-english-name {
            margin-top: 0.1mm;
            font-size: 3.35pt;
            font-weight: bold;
            line-height: 1.05;
            text-transform: uppercase;
            white-space: nowrap;
            color: #183b68;
        }

        .card-title {
            height: 4mm;
            margin: 0.35mm 0 0.15mm;
            padding: 0.5mm 0.5mm 0.3mm;
            border-radius: 1.25mm;
            background: #123665;
            color: #fff;
            text-align: center;
            font-size: 5pt;
            font-weight: bold;
            line-height: 1.2;
            white-space: nowrap;
        }

        .year-line {
            height: 2.4mm;
            margin: 0 auto 0.1mm;
            text-align: center;
            color: #102f5c;
            font-size: 4.05pt;
            font-weight: bold;
            line-height: 2.3mm;
            white-space: nowrap;
        }

        /* La photo reste à gauche ; le tableau d'informations occupe la largeur restante. */
        table.student-content {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
        }

        /* La première colonne est réservée à la photo ; la seconde prend le reste. */
        /* td.photo-cell {
            width: 24.5mm;
            padding: 0.25mm 1mm 0.2mm 0;
            vertical-align: middle;
        } */



        td.photo-cell {
            width: 26%;
            /* Juste la taille de la photo (20.5mm) + petite marge */
            padding: 0.25mm 1.5mm 0.2mm 0;
            vertical-align: middle;
        }

        .photo-frame {
            width: 20.5mm;
            height: 24.2mm;
            border: 0.85pt solid #173c70;
            border-radius: 1.2mm;
            overflow: hidden;
            background: #f4f6fa;
            text-align: center;
        }

        .photo-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* td.details-cell {
            padding: 0.05mm 0 0.05mm 0;
            vertical-align: middle;
        } */


        td.details-cell {
            width: 74%;
            padding: 0;
            vertical-align: middle;
            text-align: left;
        }

        table.details-table {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            font-size: 3.9pt;
            line-height: 1.08;
        }

        .details-table tr {
            height: 2.45mm;
        }

        .details-table td {
            height: auto;
            /* Laisse DomPDF calculer sans écraser */
            padding: 0.12mm 0.1mm;
            vertical-align: middle;
            text-align: left;
        }

        .detail-label {
            width: 44%;
            color: #102f5c;
            font-weight: bold;
            white-space: nowrap;
        }

        .detail-label .en {
            font-style: italic;
            font-weight: normal;
        }

        .detail-value {
            width: 56%;
            padding-left: 0.4mm;
            color: #111;
            font-size: 4pt;
            font-weight: bold;
            white-space: nowrap;
            overflow: hidden;
        }

        table.card-footer {
            width: 100%;
            height: 5.3mm;
            table-layout: fixed;
            border-top: 0.85pt solid #102f5c;
        }

        td.warning-cell {
            width: 65%;
            padding: 0.25mm 0.55mm 0 0;
            vertical-align: middle;
            text-align: left;
        }

        .warning-fr,
        .warning-en {
            font-family: "DejaVu Serif", serif;
            font-size: 3pt;
            font-style: italic;
            line-height: 1.2;
            color: #111;
        }

        .warning-en {
            margin-top: 0.2mm;
            color: #142d50;
        }

        td.signature-cell {
            width: 35%;
            padding: 0.15mm 0 0 0.55mm;
            vertical-align: middle;
            text-align: center;
            border-left: 0.8pt solid #102f5c;
        }

        .head-school-fr {
            font-size: 3.35pt;
            font-weight: bold;
            line-height: 1.05;
            text-transform: uppercase;
        }

        .head-school-en {
            margin-top: 0.1mm;
            font-size: 2.9pt;
            font-weight: bold;
            line-height: 1.05;
            text-transform: uppercase;
        }

        .signature-box {
            height: 2.1mm;
            margin-top: 0.2mm;
            border: 0.6pt solid #173c70;
            border-radius: 0.7mm;
            font-family: "DejaVu Serif", serif;
            font-size: 2.9pt;
            font-style: italic;
            line-height: 2mm;
            color: #142d50;
        }
    </style>
</head>

<body>
    @php
        /* DomPDF utilise des chemins locaux pour les images de l'établissement et des élèves. */
        $toPublicFileUri = static function ($relativePath) {
            if (!$relativePath) {
                return null;
            }

            $relativePath = ltrim(str_replace('\\', '/', (string) $relativePath), '/');
            $absolutePath = public_path($relativePath);

            return is_file($absolutePath) ? 'file://' . str_replace('\\', '/', $absolutePath) : null;
        };

        $logoSrc = $toPublicFileUri($etablissement->logo ?? null);
        $maleSrc = $toPublicFileUri('images/defaultpicture.png');
        $femaleSrc = $toPublicFileUri('images/defaultPictureF.png');

        $schoolName = trim((string) ($etablissement->nom ?? 'Établissement scolaire'));
        $schoolEnglishName = trim((string) ($etablissement->english_name ?? ''));
        $yearLabel = trim((string) ($actifYear->libelle ?? ($actifYear->nom ?? ($actifYear->annee ?? ''))));
    @endphp

  


    @foreach ($chunks as $chunk)
        <div class="sheet-page">

            @foreach ($chunk->values() as $index => $student)
                @php
                    $columnIndex = $index % 2;
                    $rowIndex = (int) floor($index / 2);

                    $left = $columnIndex === 0 ? 10.4 : 104;
                    $top = $rowIndex * 56;

                    $classeNom = $classe->nom ?? '—';

                    $sexRaw = trim((string) ($student->sexe ?? ''));
                    $sexUpper = mb_strtoupper($sexRaw);

                    $isFemale = in_array($sexUpper, ['F', 'FEMALE', 'FEMININ', 'FÉMININ'], true);

                    $sexLabel = $isFemale
                        ? 'Féminin / Female'
                        : (in_array($sexUpper, ['M', 'MALE', 'MASCULIN'], true)
                            ? 'Masculin / Male'
                            : ($sexRaw !== ''
                                ? $sexRaw
                                : '—'));

                    $photoSrc = $toPublicFileUri($student->photo ?? null) ?: ($isFemale ? $femaleSrc : $maleSrc);

                    $dateNaissance = $student->date_naissance
                        ? \Carbon\Carbon::parse($student->date_naissance)->format('d/m/Y')
                        : '—';

                    $nom = mb_strtoupper(trim((string) ($student->nom ?? '')));
                    $prenom = trim((string) ($student->prenom ?? ''));
                    $matricule = trim((string) ($student->matricule ?? '')) ?: '—';
                    $lieuNaissance = trim((string) ($student->lieu_naissance ?? '')) ?: '—';
                    $father = trim((string) ($student->name_father ?? '')) ?: '—';
                    $mother = trim((string) ($student->name_mother ?? '')) ?: '—';
                    $parentPhone = trim((string) ($student->telephone_parent ?? '')) ?: '—';
                @endphp

                <div class="card-position" style="left: {{ $left }}mm; top: {{ $top }}mm;">

                    <div class="id-card">

                        @if ($logoSrc)
                            <div class="card-watermark">
                                <img src="{{ $logoSrc }}" alt="">
                            </div>
                        @endif

                        <div class="card-inner">

                            <table class="identity-header">
                                <tr>
                                    <td class="logo-cell">
                                        @if ($logoSrc)
                                            <div class="school-logo">
                                                <img src="{{ $logoSrc }}" alt="Logo de l'établissement">
                                            </div>
                                        @endif
                                    </td>

                                    <td class="official-cell">
                                        <div class="republic-title">RÉPUBLIQUE DU CAMEROUN</div>
                                        <div class="motto">Paix – Travail – Patrie</div>
                                        <div class="ministry">
                                            MINISTÈRE DES ENSEIGNEMENTS<br>SECONDAIRES
                                        </div>
                                    </td>

                                    <td class="official-cell english">
                                        <div class="republic-title">REPUBLIC OF CAMEROON</div>
                                        <div class="motto">Peace – Work – Fatherland</div>
                                        <div class="ministry">
                                            MINISTRY OF SECONDARY<br>EDUCATION
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <div class="school-heading">
                                <div class="school-name">
                                    {{ \Illuminate\Support\Str::limit(mb_strtoupper($schoolName), 58, '…') }}
                                </div>

                                @if ($schoolEnglishName !== '')
                                    <div class="school-english-name">
                                        {{ \Illuminate\Support\Str::limit(mb_strtoupper($schoolEnglishName), 68, '…') }}
                                    </div>
                                @endif
                            </div>

                            <div class="card-title">
                                CARTE D’IDENTITÉ SCOLAIRE / SCHOOL IDENTITY CARD
                            </div>

                            <div class="year-line">
                                ANNÉE SCOLAIRE / SCHOOL YEAR :
                                {{ $yearLabel !== '' ? $yearLabel : '—' }}
                            </div>

                            <table class="student-content">
                                <colgroup>
                                    <col style="width: 24.5mm;">
                                    <col>
                                </colgroup>

                                <tr>
                                    <td class="photo-cell">
                                        <div class="photo-frame">
                                            @if ($photoSrc)
                                                <img src="{{ $photoSrc }}" alt="Photo de l'élève">
                                            @endif
                                        </div>
                                    </td>

                                    <td class="details-cell">
                                        <table class="details-table">

                                            <tr>
                                                <td class="detail-label">
                                                    Nom / <span class="en">Name</span>
                                                </td>
                                                <td class="detail-value">
                                                    : {{ \Illuminate\Support\Str::limit($nom ?: '—', 50, '…') }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td class="detail-label">
                                                    Prénom(s) / <span class="en">First name(s)</span>
                                                </td>
                                                <td class="detail-value">
                                                    : {{ \Illuminate\Support\Str::limit($prenom ?: '—', 50, '…') }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td class="detail-label">
                                                    Matricule / <span class="en">Reg. No.</span>
                                                </td>
                                                <td class="detail-value">
                                                    : {{ \Illuminate\Support\Str::limit($matricule, 18, '…') }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td class="detail-label">
                                                    Classe / <span class="en">Class</span>
                                                </td>
                                                <td class="detail-value">
                                                    : {{ \Illuminate\Support\Str::limit($classeNom, 17, '…') }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td class="detail-label">
                                                    Date naissance / <span class="en">Date of birth</span>
                                                </td>
                                                <td class="detail-value">
                                                    : {{ $dateNaissance }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td class="detail-label">
                                                    Lieu naissance / <span class="en">Place of birth</span>
                                                </td>
                                                <td class="detail-value">
                                                    : {{ \Illuminate\Support\Str::limit($lieuNaissance, 50, '…') }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td class="detail-label">
                                                    Sexe / <span class="en">Gender</span>
                                                </td>
                                                <td class="detail-value">
                                                    : {{ \Illuminate\Support\Str::limit($sexLabel, 19, '…') }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td class="detail-label">
                                                    Père / <span class="en">Father</span>
                                                </td>
                                                <td class="detail-value">
                                                    : {{ \Illuminate\Support\Str::limit($father, 50, '…') }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td class="detail-label">
                                                    Mère / <span class="en">Mother</span>
                                                </td>
                                                <td class="detail-value">
                                                    : {{ \Illuminate\Support\Str::limit($mother, 50, '…') }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td class="detail-label">
                                                    Tél. parent / <span class="en">Parent phone</span>
                                                </td>
                                                <td class="detail-value">
                                                    : {{ \Illuminate\Support\Str::limit($parentPhone, 30, '…') }}
                                                </td>
                                            </tr>

                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <table class="card-footer">
                                <tr>
                                    <td class="warning-cell">
                                        <div class="warning-fr">
                                            Cette carte est strictement personnelle
                                            et ne doit pas être prêtée.
                                        </div>

                                        <div class="warning-en">
                                            This card is strictly personal and must
                                            not be lent.
                                        </div>
                                    </td>

                                    <td class="signature-cell">
                                        <div class="head-school-fr">
                                            Le Chef d’établissement
                                        </div>

                                        <div class="head-school-en">
                                            The Principal
                                        </div>

                                        <div class="signature-box">
                                            Signature et Cachet
                                        </div>
                                    </td>
                                </tr>
                            </table>

                        </div>
                    </div>

                </div>
            @endforeach

        </div>
    @endforeach

</body>

</html>
