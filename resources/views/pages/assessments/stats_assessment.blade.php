
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <style>
        @page {
            margin: 30px 35px;
        }

        body {
            font-family: sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #1e293b;
        }

        /* IDENTITÉ DE L'ÉTABLISSEMENT */
        .school-header {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .school-header td {
            vertical-align: middle;
        }

        .school-logo {
            width: 75px;
            text-align: center;
        }

        .school-logo img {
            width: 65px;
            height: 65px;
        }

        .school-identity {
            text-align: center;
        }

        .school-name {
            font-size: 17px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0 0 3px;
        }

        .school-slogan {
            font-size: 10px;
            font-style: italic;
            margin: 2px 0;
        }

        .school-detail {
            font-size: 10px;
            margin: 2px 0;
        }

        .separator {
            border: 0;
            border-top: 1px solid #334155;
            margin: 12px 0;
        }

        /* TITRE ET RÉFÉRENCES */
        .document-title {
            text-align: center;
            font-size: 17px;
            text-transform: uppercase;
            margin: 12px 0 8px;
        }

        .academic-info {
            text-align: center;
            font-size: 11px;
            margin: 3px 0;
        }

        /* INFORMATIONS PÉDAGOGIQUES */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
            margin-bottom: 18px;
        }

        .info-table td {
            width: 50%;
            padding: 7px 9px;
            border: 1px solid #cbd5e1;
            font-size: 11px;
        }

        /* TABLEAU DES STATISTIQUES */
        .stats-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .stats-table th,
        .stats-table td {
            border: 1px solid #475569;
            text-align: center;
        }

        .stats-table thead th {
            padding: 8px 4px;
            font-size: 10px;
            background-color: #e2e8f0;
            font-weight: bold;
        }

        .stats-table .group-header {
            background-color: #cbd5e1;
            font-size: 10px;
            padding: 9px 3px;
        }

        .stats-table tbody td {
            padding: 10px 4px;
            font-size: 11px;
        }

        .stats-table .sub-header {
            font-size: 9px;
        }

        /* MOYENNE GÉNÉRALE */
        .average-box {
            margin-top: 18px;
            padding: 10px;
            border: 1px solid #cbd5e1;
            text-align: center;
            font-size: 13px;
        }

        .average-value {
            font-size: 16px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    {{-- IDENTITÉ DE L'ÉTABLISSEMENT --}}
    <table class="school-header">
        <tr>
            <td class="school-identity">
                <h2 class="school-name">
                    {{ $school->nom ?? __('stats_assessment.default_school') }}
                </h2>

                @if ($school && $school->slogan)
                    <p class="school-slogan">{{ $school->slogan }}</p>
                @endif

                @if ($school && $school->adresse)
                    <p class="school-detail">{{ $school->adresse }}</p>
                @endif

                <p class="school-detail">
                    @if ($school && $school->telephone)
                        {{ __('stats_assessment.tel') }} : {{ $school->telephone }}
                    @endif

                    @if ($school && $school->email)
                        | Email : {{ $school->email }}
                    @endif
                </p>

                <p class="school-detail">
                    {{ $school->sub_division ?? '' }}
                    {{ $school && $school->department ? ' - ' . $school->department : '' }}
                    {{ $school && $school->region ? ' - ' . $school->region : '' }}
                </p>
            </td>
        </tr>
    </table>

    <hr class="separator">

    {{-- TITRE DU DOCUMENT --}}
    <h2 class="document-title">
        {{ __('stats_assessment.title') }}
    </h2>

    {{-- RÉFÉRENCES ACADÉMIQUES --}}
    <p class="academic-info">
        <strong>{{ __('stats_assessment.school_year') }} :</strong>
        {{ $evaluation->anneeScolaire->libelle ?? __('stats_assessment.in_progress') }}
    </p>

    <p class="academic-info">
        <strong>{{ __('stats_assessment.term') }} :</strong>
        {{ $evaluation->sequence->trimestre->nom ?? 'N/A' }}

        &nbsp;&nbsp;|&nbsp;&nbsp;

        <strong>{{ __('stats_assessment.sequence') }} :</strong>
        {{ $evaluation->sequence->nom ?? 'N/A' }}
    </p>

    {{-- INFORMATIONS PÉDAGOGIQUES --}}
    <table class="info-table">
        <tr>
            <td>
                <strong>{{ __('stats_assessment.class') }} :</strong>
                {{ $evaluation->classe->nom ?? 'N/A' }}
            </td>
            <td>
                <strong>{{ __('stats_assessment.section') }} :</strong>
                {{ $evaluation->classe->section ?? ' ' }}
            </td>
        </tr>

        <tr>
            <td>
                <strong>{{ __('stats_assessment.subject') }} :</strong>
                {{ $evaluation->matiere->nom ?? 'N/A' }}
            </td>
            <td>
                <strong>{{ __('stats_assessment.teacher') }} :</strong>
                {{ $evaluation->enseignant->user->name ?? 'N/A' }}
            </td>
        </tr>

        <tr>
            <td>
                <strong>{{ __('stats_assessment.print_date') }} :</strong>
                {{ $date_impression }}
            </td>
            <td>
                <strong>{{ __('stats_assessment.doc_type') }} :</strong>
                {{ __('stats_assessment.doc_type_value') }}
            </td>
        </tr>
    </table>

    {{-- SUIVI DE LA PROGRESSION DU PROGRAMME --}}
    <table class="stats-table">
        <thead>
            <tr>
                <th colspan="3" class="group-header">{{ __('stats_assessment.syllabus_progress') }}</th>
                <th colspan="3" class="group-header">{{ __('stats_assessment.performances') }}</th>
                <th colspan="3" class="group-header">{{ __('stats_assessment.pass_rate') }}</th>
            </tr>

            <tr>
                <th class="sub-header">NLP<br><i>({{ __('stats_assessment.planned') }})</i></th>
                <th class="sub-header">NLF<br><i>({{ __('stats_assessment.assessed') }})</i></th>
                <th class="sub-header">{{ __('stats_assessment.rate') }}</th>

                <th>{{ __('stats_assessment.boys') }}</th>
                <th>{{ __('stats_assessment.girls') }}</th>
                <th>Total</th>

                <th>{{ __('stats_assessment.boys_pct') }}</th>
                <th>{{ __('stats_assessment.girls_pct') }}</th>
                <th>Total (%)</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>{{ $stats['lecons_totales'] }}</td>
                <td>{{ $stats['lecons_faites'] }}</td>
                <td>{{ $stats['taux_progression'] }}%</td>
                <td><strong>{{ $stats['garcons_reussite'] }}</strong> / {{ $stats['garcons_count'] }}</td>
                <td><strong>{{ $stats['filles_reussite'] }}</strong> / {{ $stats['filles_count'] }}</td>
                <td><strong>{{ $stats['reussite_globale'] }}</strong> / {{ $stats['total'] }}</td>
                <td>{{ $stats['garcons_taux'] }}%</td>
                <td>{{ $stats['filles_taux'] }}%</td>
                <td><strong>{{ $stats['taux_reussite'] }}%</strong></td>
            </tr>
        </tbody>
    </table>

    {{-- MOYENNE GÉNÉRALE --}}
    <div class="average-box">
        {{ __('stats_assessment.class_average') }} :
        <span class="average-value">{{ $stats['moyenne'] }} / 20</span>
    </div>

</body>
</html>
