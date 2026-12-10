
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>État disciplinaire - {{ $classe->nom }}</title>

    <style>
        @page {
            margin: 10mm 10mm 12mm 10mm;
        }

        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 9px;
            color: #000;
            margin: 0;
        }

        .en-tete {
            width: 100%;
            margin-bottom: 15px;
        }

        .bloc-gauche {
            float: left;
            width: 40%;
            text-align: center;
            font-size: 8px;
            font-weight: bold;
            line-height: 1.5;
        }

        .bloc-centre {
            float: left;
            width: 20%;
            text-align: center;
        }

        .bloc-droite {
            float: right;
            width: 40%;
            text-align: center;
            font-size: 8px;
            font-weight: bold;
            line-height: 1.5;
        }

        .clear {
            clear: both;
        }

        .devise {
            font-family: "Times New Roman";
            font-style: italic;
        }

        .space-head {
            padding: 2px 0;
        }

        .titre {
            text-align: center;
            margin: 12px 0;
            padding: 7px 0;
            border-top: 1.5px solid #000;
            border-bottom: 1.5px solid #000;
        }

        .titre h2 {
            margin: 0 0 5px;
            font-size: 13px;
            text-transform: uppercase;
        }

        .titre p {
            margin: 2px 0;
            font-size: 10px;
            font-weight: bold;
        }

        .infos {
            width: 100%;
            margin-bottom: 10px;
        }

        .infos td {
            border: none;
            padding: 3px;
            font-size: 9px;
        }

        table.discipline {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .discipline th,
        .discipline td {
            border: 1px solid #000;
            padding: 6px 4px;
            text-align: center;
            vertical-align: middle;
        }

        .discipline th {
            background-color: #eaeaea;
            font-size: 8px;
            font-weight: bold;
        }

        .discipline td {
            font-size: 8.5px;
        }

        .discipline .nom {
            text-align: left;
            width: 25%;
            text-transform: uppercase;
        }

        .total {
            background-color: #eaeaea;
            font-weight: bold;
        }

        .signatures {
            width: 100%;
            margin-top: 35px;
        }

        .signatures td {
            width: 50%;
            border: none;
            text-align: center;
            font-size: 9px;
            font-weight: bold;
            vertical-align: top;
            height: 65px;
        }

        .footer {
            margin-top: 15px;
            text-align: center;
            font-size: 8px;
            font-style: italic;
        }
    </style>
</head>

<body>

    {{-- EN-TÊTE OFFICIEL --}}
    <div class="en-tete">

        <div class="bloc-gauche">
            <div class="space-head">REPUBLIQUE DU CAMEROUN</div>
            <div class="devise">Paix-Travail-Patrie</div>
            <div class="space-head">MINISTERE DES ENSEIGNEMENTS SECONDAIRES</div>

            <div class="space-head">
                {{ strtoupper($school->nom ?? 'ETABLISSEMENT SCOLAIRE') }}
            </div>

            @if (!empty($school->slogan))
                <div class="devise">{{ $school->slogan }}</div>
            @endif

            <div class="space-head" style="font-weight: normal;">
                {{ $school->adresse ?? '' }} —
                {{ $school->telephone ?? '' }}
            </div>
        </div>

        <div class="bloc-centre">
            @if (
                $school &&
                $school->logo &&
                file_exists(public_path($school->logo))
            )
                <img src="{{ public_path($school->logo) }}"
                    style="max-height: 50px; max-width: 70px;">
            @else
                <div style="border: 1px solid #000; padding: 10px; font-weight: bold;">
                    {{ $school->code_ecole ?? 'LOGO' }}
                </div>
            @endif
        </div>

        <div class="bloc-droite">
            <div class="space-head">REPUBLIC OF CAMEROON</div>
            <div class="devise">Peace-Work-Fatherland</div>
            <div class="space-head">MINISTRY OF SECONDARY EDUCATION</div>

            <div class="space-head">
                {{ strtoupper($school->english_name ?? 'SCHOOL COMPLEX') }}
            </div>

            @if (!empty($school->english_slogan))
                <div class="devise">{{ $school->english_slogan }}</div>
            @endif

            <div class="space-head" style="font-weight: normal;">
                {{ $school->email ?? '' }}
            </div>
        </div>

        <div class="clear"></div>
    </div>


    {{-- TITRE --}}
    <div class="titre">
        <h2>ÉTAT RÉCAPITULATIF DES DONNÉES DISCIPLINAIRES</h2>

        <p>
            CLASSE : {{ strtoupper($classe->nom) }}
            |
            TRIMESTRE : {{ strtoupper($trimester->nom) }}
        </p>

        <p>
            ANNÉE SCOLAIRE :
            {{ $annee->nom ?? $annee->libelle ?? '' }}
        </p>
    </div>


    {{-- TABLEAU DISCIPLINAIRE --}}
    @php
        $fields = [
            'retards' => 'Retards (h)',
            'absences' => 'Absences',
            'suspensions' => 'Suspensions',
            'avertissements' => 'Avertissements',
            'blames' => 'Blâmes',
            'exclusions' => 'Exclusions (j)',
        ];

        $totals = array_fill_keys(array_keys($fields), 0);
    @endphp

    <table class="discipline">
        <thead>
            <tr>
                <th style="width: 4%;">N°</th>
                <th style="width: 25%;">NOM ET PRÉNOM(S)</th>

                @foreach ($fields as $field => $label)
                    <th>{{ $label }}</th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            @forelse ($enrollments as $enrollment)

                @php
                    $suivi = $enrollment->suivi;

                    $suivi = $suivi instanceof \Illuminate\Database\Eloquent\Collection
                        ? $suivi->first()
                        : $suivi;
                @endphp

                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td class="nom">
                        {{ $enrollment->eleve->nom ?? '' }}
                        {{ $enrollment->eleve->prenom ?? '' }}
                    </td>

                    @foreach ($fields as $field => $label)
                        @php
                            $value = $suivi ? ($suivi->$field ?? 0) : 0;
                            $totals[$field] += $value;
                        @endphp

                        <td>{{ $value }}</td>
                    @endforeach
                </tr>

            @empty
                <tr>
                    <td colspan="8">
                        Aucune donnée disponible pour cette classe.
                    </td>
                </tr>
            @endforelse

            @if ($enrollments->isNotEmpty())
                <tr class="total">
                    <td colspan="2">TOTAL</td>

                    @foreach ($fields as $field => $label)
                        <td>{{ $totals[$field] }}</td>
                    @endforeach
                </tr>
            @endif

        </tbody>
    </table>


    {{-- SIGNATURES --}}
    <table class="signatures">
        <tr>
            <td>
                LE SURVEILLANT GÉNÉRAL
            </td>

            <td>
                LE CHEF D'ÉTABLISSEMENT
            </td>
        </tr>
    </table>

    <div class="footer">
        Document généré par AcademiaPro.
    </div>

</body>
</html>
