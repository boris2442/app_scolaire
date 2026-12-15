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
            color: #101f38;
            background: #ffffff;
        }

        .page {
            page-break-after: always;
        }

        .page:last-child {
            page-break-after: auto;
        }

        /* 2 colonnes x 5 lignes : 10 cartes CR80 par feuille A4. */
        table.sheet {
            width: 100%;
            table-layout: fixed;
            border-collapse: separate;
            border-spacing: 2mm 1.15mm;
            margin: 0 auto;
        }

        td.card-cell {
            width: 50%;
            padding: 0;
            text-align: center;
            vertical-align: middle;
        }

        .card {
            position: relative;
            width: 85.6mm;
            height: 54mm;
            margin: 0 auto;
            overflow: hidden;
            border: 0.9pt solid #102f5c;
            border-radius: 2.1mm;
            background: #ffffff;
            page-break-inside: avoid;
        }

        .card-watermark {
            position: absolute;
            z-index: 0;
            right: 2.2mm;
            top: 21mm;
            width: 22mm;
            height: 22mm;
            opacity: 0.075;
            text-align: center;
        }

        .card-watermark img {
            width: 100%;
            height: 100%;
        }

        .card-inner {
            position: relative;
            z-index: 1;
            width: 100%;
            height: 100%;
            padding: 0.8mm 1mm 0.7mm;
        }

        table {
            border-collapse: collapse;
        }

        /* En-tête institutionnel bilingue avec le logo à gauche. */
        table.identity-header {
            width: 100%;
            height: 8.1mm;
            table-layout: fixed;
        }

        td.logo-cell {
            width: 12mm;
            padding: 0 0.6mm 0 0;
            vertical-align: middle;
            text-align: center;
        }

        .school-logo {
            width: 10.3mm;
            height: 8mm;
            text-align: center;
        }

        .school-logo img {
            max-width: 10.3mm;
            max-height: 8mm;
        }

        td.official-cell {
            width: 43%;
            padding: 0 0.7mm;
            vertical-align: middle;
            text-align: center;
        }

        td.official-cell.english {
            border-left: 0.7pt solid #102f5c;
        }

        .republic-title {
            font-size: 3.65pt;
            font-weight: bold;
            line-height: 1.08;
            white-space: nowrap;
            color: #0c2346;
        }

        .motto {
            margin-top: 0.25mm;
            font-size: 3.25pt;
            font-style: italic;
            line-height: 1.05;
            white-space: nowrap;
            color: #172b49;
        }

        .ministry {
            margin-top: 0.35mm;
            font-size: 3.15pt;
            font-weight: bold;
            line-height: 1.08;
            text-transform: uppercase;
        }

        .school-heading {
            height: 4.7mm;
            padding: 0.1mm 0 0.35mm;
            text-align: center;
            border-bottom: 0.85pt solid #102f5c;
            overflow: hidden;
        }

        .school-name {
            font-family: "DejaVu Serif", serif;
            font-size: 5.3pt;
            font-weight: bold;
            line-height: 1.08;
            text-transform: uppercase;
            white-space: nowrap;
            color: #102f5c;
        }

        .school-english-name {
            margin-top: 0.1mm;
            font-size: 3.45pt;
            font-weight: bold;
            line-height: 1.05;
            text-transform: uppercase;
            white-space: nowrap;
            color: #183b68;
        }

        .card-title {
            height: 4.25mm;
            margin: 0.45mm 0 0.35mm;
            padding: 0.65mm 0.7mm 0.45mm;
            border-radius: 1.35mm;
            background: #123665;
            color: #ffffff;
            text-align: center;
            font-size: 5.15pt;
            font-weight: bold;
            line-height: 1.2;
            white-space: nowrap;
            letter-spacing: 0.08pt;
        }

        /* Photo à gauche, renseignements de l'élève à droite. */
        table.student-content {
            width: 100%;
            height: 26.2mm;
            table-layout: fixed;
        }

        td.photo-cell {
            width: 22mm;
            padding: 0.45mm 1.1mm 0.25mm 0;
            vertical-align: middle;
        }

        .photo-frame {
            width: 20.5mm;
            height: 25.1mm;
            border: 0.85pt solid #173c70;
            border-radius: 1.25mm;
            overflow: hidden;
            background: #f4f6fa;
            text-align: center;
        }

        .photo-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        td.details-cell {
            padding: 0.15mm 0 0.1mm 0;
            vertical-align: middle;
        }

        table.details-table {
            width: 100%;
            table-layout: fixed;
            font-size: 3.65pt;
            line-height: 1.08;
        }

        .details-table tr {
            height: 2.82mm;
        }

        .details-table td {
            padding: 0.08mm 0.2mm;
            vertical-align: middle;
        }

        .detail-label {
            width: 48%;
            color: #102f5c;
            font-weight: bold;
            white-space: nowrap;
        }

        .detail-label .en {
            font-style: italic;
            font-weight: normal;
        }

        .detail-value {
            width: 52%;
            color: #111111;
            font-size: 3.8pt;
            font-weight: bold;
            white-space: nowrap;
            overflow: hidden;
        }

        /* Pied de carte : avertissement et espace réservé à la signature/cachet. */
        table.card-footer {
            width: 100%;
            height: 6.2mm;
            table-layout: fixed;
            border-top: 0.85pt solid #102f5c;
        }

        td.warning-cell {
            width: 65%;
            padding: 0.45mm 0.7mm 0 0;
            vertical-align: middle;
            text-align: left;
        }

        .warning-fr,
        .warning-en {
            font-family: "DejaVu Serif", serif;
            font-size: 3.1pt;
            font-style: italic;
            line-height: 1.25;
            color: #111111;
        }

        .warning-en {
            margin-top: 0.35mm;
            color: #142d50;
        }

        td.signature-cell {
            width: 35%;
            padding: 0.25mm 0 0 0.8mm;
            vertical-align: middle;
            text-align: center;
            border-left: 0.8pt solid #102f5c;
        }

        .head-school-fr {
            font-size: 3.45pt;
            font-weight: bold;
            line-height: 1.05;
            text-transform: uppercase;
        }

        .head-school-en {
            margin-top: 0.15mm;
            font-size: 3pt;
            font-weight: bold;
            line-height: 1.05;
            text-transform: uppercase;
        }

        .signature-box {
            height: 2.3mm;
            margin-top: 0.35mm;
            border: 0.65pt solid #173c70;
            border-radius: 0.8mm;
            font-family: "DejaVu Serif", serif;
            font-size: 3pt;
            font-style: italic;
            line-height: 2.1mm;
            color: #142d50;
        }

        .pagination {
            position: fixed;
            right: 2mm;
            bottom: 0.5mm;
            font-size: 6pt;
            color: #64748b;
        }

        .page-number:before {
            content: counter(page);
        }
    </style>
</head>
<body>
    @php
        /* DomPDF reçoit des chemins locaux pour éviter les dépendances aux URL distantes. */
        $toPublicFileUri = static function ($relativePath) {
            if (!$relativePath) {
                return null;
            }

            $relativePath = ltrim(str_replace('\\', '/', (string) $relativePath), '/');
            $absolutePath = public_path($relativePath);

            return is_file($absolutePath)
                ? 'file://' . str_replace('\\', '/', $absolutePath)
                : null;
        };

        $logoSrc = $toPublicFileUri($etablissement->logo ?? null);
        $maleSrc = $toPublicFileUri('images/defaultpicture.png');
        $femaleSrc = $toPublicFileUri('images/defaultPictureF.png');

        $schoolName = trim((string) ($etablissement->nom ?? 'Établissement scolaire'));
        $schoolEnglishName = trim((string) ($etablissement->english_name ?? ''));
    @endphp

    @foreach ($chunks as $chunk)
        @php
            $rows = $chunk->values()->chunk(2);
        @endphp

        <div class="page">
            <table class="sheet">
                @for ($rowIndex = 0; $rowIndex < 5; $rowIndex++)
                    @php
                        $pair = $rows->get($rowIndex, collect());
                    @endphp
                    <tr>
                        @for ($columnIndex = 0; $columnIndex < 2; $columnIndex++)
                            @php
                                $student = $pair->get($columnIndex);
                            @endphp
                            <td class="card-cell">
                                @if ($student)
                                    @php
                                        $classeNom = $classe->nom ?? '—';

                                        $sexUpper = mb_strtoupper(trim((string) ($student->sexe ?? '')));
                                        $isFemale = in_array($sexUpper, ['F', 'FEMALE', 'FEMININ', 'FÉMININ'], true);

                                        $photoSrc = $toPublicFileUri($student->photo ?? null)
                                            ?: ($isFemale ? $femaleSrc : $maleSrc);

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

                                    <div class="card">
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
                                                        <div class="ministry">MINISTÈRE DES ENSEIGNEMENTS<br>SECONDAIRES</div>
                                                    </td>
                                                    <td class="official-cell english">
                                                        <div class="republic-title">REPUBLIC OF CAMEROON</div>
                                                        <div class="motto">Peace – Work – Fatherland</div>
                                                        <div class="ministry">MINISTRY OF SECONDARY<br>EDUCATION</div>
                                                    </td>
                                                </tr>
                                            </table>

                                            <div class="school-heading">
                                                <div class="school-name">{{ \Illuminate\Support\Str::limit(mb_strtoupper($schoolName), 58, '…') }}</div>
                                                @if ($schoolEnglishName !== '')
                                                    <div class="school-english-name">{{ \Illuminate\Support\Str::limit(mb_strtoupper($schoolEnglishName), 68, '…') }}</div>
                                                @endif
                                            </div>

                                            <div class="card-title">CARTE D’IDENTITÉ SCOLAIRE / SCHOOL IDENTITY CARD</div>

                                            <table class="student-content">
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
                                                                <td class="detail-label">Nom / <span class="en">Name</span></td>
                                                                <td class="detail-value">: {{ \Illuminate\Support\Str::limit($nom ?: '—', 23, '…') }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="detail-label">Prénom(s) / <span class="en">First name(s)</span></td>
                                                                <td class="detail-value">: {{ \Illuminate\Support\Str::limit($prenom ?: '—', 20, '…') }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="detail-label">Matricule / <span class="en">Reg. No.</span></td>
                                                                <td class="detail-value">: {{ \Illuminate\Support\Str::limit($matricule, 19, '…') }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="detail-label">Classe / <span class="en">Class</span></td>
                                                                <td class="detail-value">: {{ \Illuminate\Support\Str::limit($classeNom, 18, '…') }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="detail-label">Date de naissance / <span class="en">Date of birth</span></td>
                                                                <td class="detail-value">: {{ $dateNaissance }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="detail-label">Lieu de naissance / <span class="en">Place of birth</span></td>
                                                                <td class="detail-value">: {{ \Illuminate\Support\Str::limit($lieuNaissance, 19, '…') }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="detail-label">Père / <span class="en">Father</span></td>
                                                                <td class="detail-value">: {{ \Illuminate\Support\Str::limit($father, 19, '…') }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="detail-label">Mère / <span class="en">Mother</span></td>
                                                                <td class="detail-value">: {{ \Illuminate\Support\Str::limit($mother, 19, '…') }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="detail-label">Tél. parent / <span class="en">Parent phone</span></td>
                                                                <td class="detail-value">: {{ \Illuminate\Support\Str::limit($parentPhone, 17, '…') }}</td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </table>

                                            <table class="card-footer">
                                                <tr>
                                                    <td class="warning-cell">
                                                        <div class="warning-fr">Cette carte est strictement personnelle et ne doit pas être prêtée.</div>
                                                        <div class="warning-en">This card is strictly personal and must not be lent.</div>
                                                    </td>
                                                    <td class="signature-cell">
                                                        <div class="head-school-fr">Le Chef d’établissement</div>
                                                        <div class="head-school-en">The Principal</div>
                                                        <div class="signature-box">Signature et Cachet</div>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                @endif
                            </td>
                        @endfor
                    </tr>
                @endfor
            </table>

            <div class="pagination">Page <span class="page-number"></span></div>
        </div>
    @endforeach
</body>
</html>
