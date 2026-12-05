<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'AcademiaPro | Logiciel de Gestion Scolaire & Suivi Académique ') }}</title>
    <meta name="description"
        content="AcademiaPro est la solution tout-en-un pour les établissements scolaires : gestion des notes, calcul automatique des moyennes, imports Excel et génération rapide des bulletins PDF.">
    <meta name="keywords"
        content="gestion scolaire, bulletins de notes, calcul moyennes, logiciel école, gestion élèves, Cameroun, AcademiaPro">
    <meta name="author" content="AcademiaPro">
    <meta name="robots" content="index, follow">

    <!-- Canonical URL -->
    <link rel="canonical" href="https://myacademiapro.com">
    <!-- Open Graph / Facebook / WhatsApp / LinkedIn -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://myacademiapro.com">
    <meta property="og:title" content="AcademiaPro | Simplifiez la Gestion Académique de votre Établissement">
    <meta property="og:description"
        content="Saisie des notes, calculs automatisés, gestion des absences et impression des bulletins en quelques clics.">
    <meta property="og:image" content="https://myacademiapro.com/images/logo.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:locale" content="fr_FR">

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="https://myacademiapro.com">
    <meta name="twitter:title" content="AcademiaPro | Logiciel de Gestion Scolaire">
    <meta name="twitter:description"
        content="Découvrez AcademiaPro : la plateforme moderne de gestion des notes et bulletins scolaires.">
    <meta name="twitter:image" content="https://myacademiapro.com/images/logo.png">

    <!-- Favicon & Touch Icons -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/logo.png') }}">




    <script>
        (function() {
            // Force 'light' par défaut si aucun choix n'est enregistré dans localStorage
            const theme = localStorage.getItem('color-theme') || 'light';
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>





<body class="antialiased min-h-screen flex flex-col bg-background text-foreground">

    <!-- ===================================================== -->
    <!-- HEADER -->
    <!-- ===================================================== -->

    


    <header class="sticky top-0 z-50 border-b border-border bg-background/95 backdrop-blur">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="h-16 flex items-center justify-between gap-3">

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="flex items-center gap-2 shrink-0">
                <img src="{{ asset('images/logo.png') }}"
                     alt="AcademiaPro"
                     class="h-10 w-auto">
            </a>

            {{-- Navigation desktop --}}
            <nav class="hidden md:flex items-center gap-7">
                <a href="#fonctionnalites"
                   class="text-sm font-medium text-muted-foreground hover:text-primary transition">
                    Fonctionnalités
                </a>

                <a href="#public"
                   class="text-sm font-medium text-muted-foreground hover:text-primary transition">
                    Pour qui ?
                </a>

                <a href="#avantages"
                   class="text-sm font-medium text-muted-foreground hover:text-primary transition">
                    Gain de temps
                </a>

                <a href="#contact"
                   class="text-sm font-medium text-muted-foreground hover:text-primary transition">
                    Contact
                </a>
            </nav>

            {{-- Actions toujours visibles, même sur mobile --}}
            <div class="flex items-center gap-2 shrink-0">

                @auth
                    <a href="{{ route('after.login.page') }}"
                       class="inline-flex items-center gap-2 rounded-lg bg-primary px-3 sm:px-4 py-2.5 text-xs sm:text-sm font-semibold text-primary-foreground hover:opacity-90 transition">
                        <x-lucide-layout-dashboard class="w-4 h-4" />
                        <span>Espace gestion</span>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       data-turbo="true"
                       class="inline-flex items-center gap-2 rounded-lg bg-primary px-3 sm:px-4 py-2.5 text-xs sm:text-sm font-semibold text-primary-foreground hover:opacity-90 transition">
                        <x-lucide-log-in class="w-4 h-4" />
                        <span>Se connecter</span>
                    </a>
                @endauth

                {{-- Menu mobile : uniquement les liens de navigation --}}
                <details class="relative md:hidden">
                    <summary
                        class="list-none cursor-pointer inline-flex items-center justify-center w-10 h-10 rounded-lg border border-border bg-card hover:bg-secondary transition">
                        <x-lucide-menu class="w-5 h-5" />
                    </summary>

                    <nav class="absolute right-0 top-12 w-56 rounded-xl border border-border bg-card p-2 shadow-xl">
                        <a href="#fonctionnalites"
                           class="flex items-center rounded-lg px-3 py-3 text-sm hover:bg-secondary transition">
                            Fonctionnalités
                        </a>

                        <a href="#public"
                           class="flex items-center rounded-lg px-3 py-3 text-sm hover:bg-secondary transition">
                            Pour qui ?
                        </a>

                        <a href="#avantages"
                           class="flex items-center rounded-lg px-3 py-3 text-sm hover:bg-secondary transition">
                            Gain de temps
                        </a>

                        <a href="#contact"
                           class="flex items-center rounded-lg px-3 py-3 text-sm hover:bg-secondary transition">
                            Contact
                        </a>
                    </nav>
                </details>
            </div>
        </div>
    </div>
</header>





    <main class="flex-grow">

        <!-- ===================================================== -->
        <!-- HERO -->
        <!-- ===================================================== -->

        <section id="accueil" class="relative overflow-hidden">

            <div class="absolute inset-0 hero-grid text-primary opacity-[0.045] pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-20 lg:pt-24 lg:pb-28">

                <div class="grid lg:grid-cols-2 gap-14 lg:gap-16 items-center">

                    <!-- Text -->
                    <div class="relative z-10 space-y-7">

                        <h1 class="text-4xl sm:text-5xl lg:text-[58px] font-bold tracking-tight leading-[1.12]">

                            Toute la gestion de votre établissement,

                            <span class="text-primary">au même endroit.</span>

                        </h1>

                        <p class="text-base sm:text-lg text-muted-foreground leading-relaxed max-w-xl">

                            Des inscriptions aux résultats scolaires, en passant par les emplois du temps, les bulletins
                            et la discipline, AcademiaPro vous accompagne dans la gestion quotidienne de votre
                            établissement <strong> <i>(colleges, lycee,CES)</i> </strong>.

                        </p>

                        <div class="flex flex-col sm:flex-row gap-3 pt-2">

                            <a href="#contact"
                                class="inline-flex items-center justify-center gap-2 px-7 py-3.5 bg-primary text-primary-foreground rounded-lg font-semibold shadow-lg shadow-primary/20 hover:opacity-90 transition">

                                Demander une démonstration

                                <x-lucide-arrow-right class="w-4 h-4" />

                            </a>

                            <a href="#fonctionnalites"
                                class="inline-flex items-center justify-center gap-2 px-7 py-3.5 border border-border bg-card rounded-lg font-semibold hover:bg-secondary transition">

                                Découvrir les fonctionnalités

                                <x-lucide-arrow-down class="w-4 h-4" />

                            </a>

                        </div>

                        <div class="flex flex-wrap items-center gap-x-6 gap-y-3 pt-3 text-sm text-muted-foreground">

                            <div class="flex items-center gap-2">
                                <x-lucide-check-circle class="w-4 h-4 text-primary" />
                                Gestion centralisée
                            </div>

                            <div class="flex items-center gap-2">
                                <x-lucide-check-circle class="w-4 h-4 text-primary" />
                                Suivi pédagogique
                            </div>

                            <div class="flex items-center gap-2">
                                <x-lucide-check-circle class="w-4 h-4 text-primary" />
                                Documents scolaires
                            </div>

                        </div>

                    </div>


                    <!-- Product Preview -->
                    <div class="relative">

                        <div class="absolute -inset-5 bg-primary/10 rounded-[32px] blur-2xl"></div>

                        <div class="relative bg-card border border-border rounded-2xl shadow-2xl overflow-hidden">

                            <div class="flex items-center justify-between px-5 py-4 border-b border-border">

                                <div class="flex items-center gap-3">

                                    <div
                                        class="w-9 h-9 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                                        <x-lucide-layout-dashboard class="w-5 h-5" />
                                    </div>

                                    <div>
                                        <p class="text-sm font-bold">AcademiaPro</p>
                                        <p class="text-xs text-muted-foreground">Espace de gestion</p>
                                    </div>

                                </div>

                                <span class="w-2.5 h-2.5 bg-green-500 rounded-full"></span>

                            </div>

                            <div class="p-5 sm:p-7 space-y-5">

                                <div>
                                    <p class="text-sm text-muted-foreground">Tableau de bord</p>
                                    <h3 class="text-xl font-bold mt-1">Vue d'ensemble</h3>
                                </div>

                                <div class="grid grid-cols-2 gap-3">

                                    <div class="bg-secondary/60 rounded-xl p-4">
                                        <div class="flex items-center justify-between">
                                            <x-lucide-users class="w-5 h-5 text-primary" />
                                            <span class="text-xs text-muted-foreground">Élèves</span>
                                        </div>
                                        <p class="text-2xl font-bold mt-3">Effectifs</p>
                                        <p class="text-xs text-muted-foreground mt-1">Suivi des inscriptions</p>
                                    </div>

                                    <div class="bg-secondary/60 rounded-xl p-4">
                                        <div class="flex items-center justify-between">
                                            <x-lucide-graduation-cap class="w-5 h-5 text-primary" />
                                            <span class="text-xs text-muted-foreground">Classes</span>
                                        </div>
                                        <p class="text-2xl font-bold mt-3">Niveaux</p>
                                        <p class="text-xs text-muted-foreground mt-1">Organisation scolaire</p>
                                    </div>

                                    <div class="bg-secondary/60 rounded-xl p-4">
                                        <div class="flex items-center justify-between">
                                            <x-lucide-file-text class="w-5 h-5 text-primary" />
                                            <span class="text-xs text-muted-foreground">Documents</span>
                                        </div>
                                        <p class="text-lg font-bold mt-3">Bulletins</p>
                                        <p class="text-xs text-muted-foreground mt-1">Édition et impression</p>
                                    </div>

                                    <div class="bg-secondary/60 rounded-xl p-4">
                                        <div class="flex items-center justify-between">
                                            <x-lucide-chart-no-axes-combined class="w-5 h-5 text-primary" />
                                            <span class="text-xs text-muted-foreground">Résultats</span>
                                        </div>
                                        <p class="text-lg font-bold mt-3">Statistiques</p>
                                        <p class="text-xs text-muted-foreground mt-1">Suivi des performances</p>
                                    </div>

                                </div>

                                <div class="border border-border rounded-xl p-4 space-y-3">

                                    <div class="flex items-center justify-between">
                                        <p class="text-sm font-semibold">Gestion des activités scolaires</p>
                                        <x-lucide-arrow-up-right class="w-4 h-4 text-muted-foreground" />
                                    </div>

                                    <div class="flex items-center gap-3 text-sm text-muted-foreground">
                                        <span class="w-2 h-2 bg-primary rounded-full"></span>
                                        Administration des élèves
                                    </div>

                                    <div class="flex items-center gap-3 text-sm text-muted-foreground">
                                        <span class="w-2 h-2 bg-primary rounded-full"></span>
                                        Suivi des évaluations
                                    </div>

                                    <div class="flex items-center gap-3 text-sm text-muted-foreground">
                                        <span class="w-2 h-2 bg-primary rounded-full"></span>
                                        Organisation de la vie scolaire
                                    </div>

                                </div>

                            </div>

                            <div
                                class="px-5 py-3 bg-secondary/50 border-t border-border flex items-center justify-between text-xs text-muted-foreground">
                                <span>AcademiaPro</span>
                                <span>Gestion scolaire</span>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- ===================================================== -->
        <!-- INTRODUCTION -->
        <!-- ===================================================== -->

        <section class="border-y border-border bg-secondary/40 py-16">

            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">

                <span class="text-primary text-xs font-bold uppercase section-label">
                    Une gestion mieux organisée
                </span>

                <h2 class="text-3xl sm:text-4xl font-bold tracking-tight">
                    Le quotidien d'un établissement demande une organisation rigoureuse.
                </h2>

                <p class="text-muted-foreground text-base sm:text-lg leading-relaxed max-w-3xl mx-auto">

                    Inscriptions, dossiers des élèves, saisie des notes, calcul des moyennes, édition des bulletins et
                    suivi disciplinaire : les activités scolaires nécessitent du temps et une bonne coordination.

                    AcademiaPro rassemble ces opérations dans un même environnement de gestion.

                </p>

            </div>

        </section>


        <!-- ===================================================== -->
        <!-- FONCTIONNALITES -->
        <!-- ===================================================== -->

        <section id="fonctionnalites" class="py-24">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="max-w-3xl mb-14 space-y-4">

                    <span class="text-primary text-xs font-bold uppercase section-label">
                        Fonctionnalités
                    </span>

                    <h2 class="text-3xl sm:text-4xl font-bold tracking-tight">
                        Les outils nécessaires à la gestion de votre établissement.
                    </h2>

                    <p class="text-muted-foreground leading-relaxed">
                        Retrouvez les principales opérations administratives, pédagogiques et organisationnelles dans
                        une seule application.
                    </p>

                </div>


                <!-- Administration -->
                <div class="mb-16">

                    <div class="flex items-center gap-3 mb-7">

                        <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                            <x-lucide-school class="w-5 h-5" />
                        </div>

                        <div>
                            <h3 class="text-xl font-bold">Administration scolaire</h3>
                            <p class="text-sm text-muted-foreground">Organisation et suivi des activités
                                administratives.</p>
                        </div>

                    </div>

                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">

                        <article class="feature-card bg-card border border-border rounded-xl p-6">
                            <x-lucide-users class="w-6 h-6 text-primary mb-5" />
                            <h4 class="font-bold mb-2">Gestion des élèves</h4>
                            <p class="text-sm text-muted-foreground leading-relaxed">
                                Création et suivi des dossiers individuels, matricules, inscriptions et réinscriptions
                                des élèves.
                            </p>
                        </article>

                        <article class="feature-card bg-card border border-border rounded-xl p-6">
                            <x-lucide-calendar-days class="w-6 h-6 text-primary mb-5" />
                            <h4 class="font-bold mb-2">Années scolaires</h4>
                            <p class="text-sm text-muted-foreground leading-relaxed">
                                Organisation des années scolaires, des trimestres et des séquences d'évaluation.
                            </p>
                        </article>

                        <article class="feature-card bg-card border border-border rounded-xl p-6">
                            <x-lucide-layers class="w-6 h-6 text-primary mb-5" />
                            <h4 class="font-bold mb-2">Classes et départements</h4>
                            <p class="text-sm text-muted-foreground leading-relaxed">
                                Organisation des niveaux, classes, séries, départements et effectifs.
                            </p>
                        </article>

                        <article class="feature-card bg-card border border-border rounded-xl p-6">
                            <x-lucide-briefcase-business class="w-6 h-6 text-primary mb-5" />
                            <h4 class="font-bold mb-2">Personnel enseignant</h4>
                            <p class="text-sm text-muted-foreground leading-relaxed">
                                Gestion des enseignants, matières, affectations et responsabilités pédagogiques.
                            </p>
                        </article>

                        <article class="feature-card bg-card border border-border rounded-xl p-6">
                            <x-lucide-user-cog class="w-6 h-6 text-primary mb-5" />
                            <h4 class="font-bold mb-2">Utilisateurs et accès</h4>
                            <p class="text-sm text-muted-foreground leading-relaxed">
                                Organisation des comptes et des accès selon les responsabilités des utilisateurs.
                            </p>
                        </article>

                        <article class="feature-card bg-card border border-border rounded-xl p-6">
                            <x-lucide-file-spreadsheet class="w-6 h-6 text-primary mb-5" />
                            <h4 class="font-bold mb-2">Import et export Excel</h4>
                            <p class="text-sm text-muted-foreground leading-relaxed">
                                Importation et exportation des données scolaires pour faciliter les opérations
                                répétitives.
                            </p>
                        </article>

                    </div>

                </div>


                <!-- Pedagogie -->
                <div class="mb-16">

                    <div class="flex items-center gap-3 mb-7">

                        <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                            <x-lucide-book-open class="w-5 h-5" />
                        </div>

                        <div>
                            <h3 class="text-xl font-bold">Gestion pédagogique</h3>
                            <p class="text-sm text-muted-foreground">Suivi des enseignements et des performances
                                scolaires.</p>
                        </div>

                    </div>

                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">

                        <article class="feature-card bg-card border border-border rounded-xl p-6">
                            <x-lucide-notebook-pen class="w-6 h-6 text-primary mb-5" />
                            <h4 class="font-bold mb-2">Notes et évaluations</h4>
                            <p class="text-sm text-muted-foreground leading-relaxed">
                                Saisie et organisation des notes par matière, classe et période d'évaluation.
                            </p>
                        </article>

                        <article class="feature-card bg-card border border-border rounded-xl p-6">
                            <x-lucide-calculator class="w-6 h-6 text-primary mb-5" />
                            <h4 class="font-bold mb-2">Calcul des moyennes</h4>
                            <p class="text-sm text-muted-foreground leading-relaxed">
                                Calcul automatisé des moyennes en tenant compte des notes et des coefficients
                                configurés.
                            </p>
                        </article>

                        <article class="feature-card bg-card border border-border rounded-xl p-6">
                            <x-lucide-book-marked class="w-6 h-6 text-primary mb-5" />
                            <h4 class="font-bold mb-2">Matières et coefficients</h4>
                            <p class="text-sm text-muted-foreground leading-relaxed">
                                Organisation des matières et des coefficients selon les classes et les séries.
                            </p>
                        </article>

                        <article class="feature-card bg-card border border-border rounded-xl p-6">
                            <x-lucide-calendar-clock class="w-6 h-6 text-primary mb-5" />
                            <h4 class="font-bold mb-2">Emplois du temps</h4>
                            <p class="text-sm text-muted-foreground leading-relaxed">
                                Organisation des horaires de cours et des activités pédagogiques par classe.
                            </p>
                        </article>

                        <article class="feature-card bg-card border border-border rounded-xl p-6">
                            <x-lucide-chart-no-axes-combined class="w-6 h-6 text-primary mb-5" />
                            <h4 class="font-bold mb-2">Suivi des résultats</h4>
                            <p class="text-sm text-muted-foreground leading-relaxed">
                                Consultation des moyennes, rangs, mentions et performances par période.
                            </p>
                        </article>

                        <article class="feature-card bg-card border border-border rounded-xl p-6">
                            <x-lucide-users-round class="w-6 h-6 text-primary mb-5" />
                            <h4 class="font-bold mb-2">Suivi des classes</h4>
                            <p class="text-sm text-muted-foreground leading-relaxed">
                                Consultation et organisation des informations pédagogiques par classe et groupe.
                            </p>
                        </article>

                    </div>

                </div>


                <!-- Vie scolaire -->
                <div>

                    <div class="flex items-center gap-3 mb-7">

                        <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                            <x-lucide-clipboard-list class="w-5 h-5" />
                        </div>

                        <div>
                            <h3 class="text-xl font-bold">Organisation et vie scolaire</h3>
                            <p class="text-sm text-muted-foreground">Suivi des élèves et documents de l'établissement.
                            </p>
                        </div>

                    </div>

                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">

                        <article class="feature-card bg-card border border-border rounded-xl p-6">
                            <x-lucide-shield-alert class="w-6 h-6 text-primary mb-5" />
                            <h4 class="font-bold mb-2">Discipline et assiduité</h4>
                            <p class="text-sm text-muted-foreground leading-relaxed">
                                Suivi des absences, retards, observations, avertissements et sanctions disciplinaires.
                            </p>
                        </article>

                        <article class="feature-card bg-card border border-border rounded-xl p-6">
                            <x-lucide-id-card class="w-6 h-6 text-primary mb-5" />
                            <h4 class="font-bold mb-2">Cartes scolaires</h4>
                            <p class="text-sm text-muted-foreground leading-relaxed">
                                Préparation et impression des cartes d'identification des élèves.
                            </p>
                        </article>

                        <article class="feature-card bg-card border border-border rounded-xl p-6">
                            <x-lucide-printer class="w-6 h-6 text-primary mb-5" />
                            <h4 class="font-bold mb-2">Bulletins scolaires</h4>
                            <p class="text-sm text-muted-foreground leading-relaxed">
                                Génération et impression des bulletins individuels ou en série.
                            </p>
                        </article>

                        <article class="feature-card bg-card border border-border rounded-xl p-6">
                            <x-lucide-trophy class="w-6 h-6 text-primary mb-5" />
                            <h4 class="font-bold mb-2">Tableaux d'honneur</h4>
                            <p class="text-sm text-muted-foreground leading-relaxed">
                                Mise en valeur des résultats et des distinctions scolaires des élèves.
                            </p>
                        </article>

                        <article class="feature-card bg-card border border-border rounded-xl p-6">
                            <x-lucide-chart-bar class="w-6 h-6 text-primary mb-5" />
                            <h4 class="font-bold mb-2">Statistiques et bilans</h4>
                            <p class="text-sm text-muted-foreground leading-relaxed">
                                Production de statistiques et de bilans pour apprécier les résultats de l'établissement.
                            </p>
                        </article>

                        <article class="feature-card bg-card border border-border rounded-xl p-6">
                            <x-lucide-folder-open class="w-6 h-6 text-primary mb-5" />
                            <h4 class="font-bold mb-2">Documents administratifs</h4>
                            <p class="text-sm text-muted-foreground leading-relaxed">
                                Organisation et édition des documents nécessaires au fonctionnement scolaire.( prise de
                                service, reprise de service, demande effective, etc.)
                            </p>
                        </article>

                    </div>

                </div>

            </div>

        </section>


        <!-- ===================================================== -->
        <!-- DOCUMENTS -->
        <!-- ===================================================== -->

        <section id="documents" class="py-24 bg-secondary/40 border-y border-border">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="grid lg:grid-cols-2 gap-14 items-center">

                    <div class="space-y-6">

                        <span class="text-primary text-xs font-bold uppercase section-label">
                            Documents scolaires
                        </span>

                        <h2 class="text-3xl sm:text-4xl font-bold tracking-tight">
                            Des documents scolaires prêts à être imprimés.
                        </h2>

                        <p class="text-muted-foreground leading-relaxed">
                            La production des documents scolaires fait partie des tâches importantes de chaque
                            établissement. AcademiaPro facilite leur préparation à partir des informations enregistrées
                            dans l'application.
                        </p>

                        <div class="space-y-5 pt-3">

                            <div class="flex gap-4">
                                <div
                                    class="w-10 h-10 shrink-0 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                                    <x-lucide-file-text class="w-5 h-5" />
                                </div>
                                <div>
                                    <h3 class="font-bold">Bulletins de notes</h3>
                                    <p class="text-sm text-muted-foreground mt-1">
                                        Édition des résultats scolaires et impression des bulletins.
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <div
                                    class="w-10 h-10 shrink-0 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                                    <x-lucide-id-card class="w-5 h-5" />
                                </div>
                                <div>
                                    <h3 class="font-bold">Cartes des élèves</h3>
                                    <p class="text-sm text-muted-foreground mt-1">
                                        Préparation des cartes scolaires pour l'identification des apprenants.
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <div
                                    class="w-10 h-10 shrink-0 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                                    <x-lucide-award class="w-5 h-5" />
                                </div>
                                <div>
                                    <h3 class="font-bold">Tableaux d'honneur</h3>
                                    <p class="text-sm text-muted-foreground mt-1">
                                        Présentation des distinctions et des performances des élèves.
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <div
                                    class="w-10 h-10 shrink-0 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                                    <x-lucide-chart-column class="w-5 h-5" />
                                </div>
                                <div>
                                    <h3 class="font-bold">Bilans et statistiques</h3>
                                    <p class="text-sm text-muted-foreground mt-1">
                                        Exploitation des résultats pour produire des documents de synthèse.
                                    </p>
                                </div>
                            </div>

                        </div>

                    </div>


                    <!-- Existing product image -->
                    <div class="bg-card border border-border rounded-2xl p-3 sm:p-5 shadow-xl">

                        <img src="{{ asset('images/image.png') }}" alt="Aperçu de l'application AcademiaPro"
                            class="w-full h-auto rounded-xl object-contain" loading="lazy">

                        <div class="flex items-center justify-between gap-3 p-3 mt-2">

                            <div>
                                <p class="font-semibold text-sm">AcademiaPro</p>
                                <p class="text-xs text-muted-foreground">Gestion et documents scolaires</p>
                            </div>

                            <div
                                class="w-9 h-9 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                                <x-lucide-file-check class="w-5 h-5" />
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- ===================================================== -->
        <!-- UTILISATEURS -->
        <!-- ===================================================== -->

        <section id="utilisateurs" class="py-24">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="max-w-3xl mx-auto text-center space-y-4 mb-14">

                    <span class="text-primary text-xs font-bold uppercase section-label">
                        Pour votre établissement
                    </span>

                    <h2 class="text-3xl sm:text-4xl font-bold tracking-tight">
                        Chaque acteur retrouve les informations dont il a besoin.
                    </h2>

                    <p class="text-muted-foreground leading-relaxed">
                        AcademiaPro accompagne les différents responsables dans leurs activités quotidiennes et facilite
                        la coordination des opérations scolaires.
                    </p>

                </div>


                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">

                    <article class="bg-card border border-border rounded-xl p-6">
                        <x-lucide-building-2 class="w-7 h-7 text-primary mb-5" />
                        <h3 class="font-bold text-lg mb-2">Promoteurs et fondateurs</h3>
                        <p class="text-sm text-muted-foreground leading-relaxed">
                            Une meilleure visibilité sur les effectifs, les résultats et le fonctionnement de
                            l'établissement.
                        </p>
                    </article>

                    <article class="bg-card border border-border rounded-xl p-6">
                        <x-lucide-user-round class="w-7 h-7 text-primary mb-5" />
                        <h3 class="font-bold text-lg mb-2">Proviseurs et principaux</h3>
                        <p class="text-sm text-muted-foreground leading-relaxed">
                            Des outils pour organiser les activités administratives et assurer le suivi pédagogique.
                        </p>
                    </article>

                    <article class="bg-card border border-border rounded-xl p-6">
                        <x-lucide-presentation class="w-7 h-7 text-primary mb-5" />
                        <h3 class="font-bold text-lg mb-2">Enseignants</h3>
                        <p class="text-sm text-muted-foreground leading-relaxed">
                            Des outils pour gérer les évaluations, saisir les notes et suivre les résultats des élèves.
                        </p>
                    </article>

                    <article class="bg-card border border-border rounded-xl p-6">
                        <x-lucide-clipboard-check class="w-7 h-7 text-primary mb-5" />
                        <h3 class="font-bold text-lg mb-2">Services administratifs</h3>
                        <p class="text-sm text-muted-foreground leading-relaxed">
                            Une organisation plus simple des dossiers, des inscriptions et des documents scolaires.
                        </p>
                    </article>

                </div>

                <p class="text-center text-xs text-muted-foreground mt-7">
                    Les accès et les fonctionnalités disponibles dépendent des responsabilités attribuées à chaque
                    utilisateur.
                </p>

            </div>

        </section>


        <!-- ===================================================== -->
        <!-- GAIN DE TEMPS -->
        <!-- ===================================================== -->

        <section class="py-24 bg-secondary/40 border-y border-border">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="max-w-3xl mx-auto text-center space-y-4 mb-14">

                    <span class="text-primary text-xs font-bold uppercase section-label">
                        Au quotidien
                    </span>

                    <h2 class="text-3xl sm:text-4xl font-bold tracking-tight">
                        Moins de tâches répétitives, plus de temps pour le suivi scolaire.
                    </h2>

                    <p class="text-muted-foreground leading-relaxed">
                        Certaines opérations prennent du temps lorsqu'elles sont effectuées manuellement. AcademiaPro
                        permet de mieux organiser ces tâches et de simplifier leur réalisation.
                    </p>

                </div>


                <div class="grid md:grid-cols-2 gap-6">

                    <div class="bg-card border border-border rounded-2xl p-7">

                        <div class="flex items-center gap-3 mb-7">
                            <div
                                class="w-10 h-10 rounded-lg bg-secondary text-muted-foreground flex items-center justify-center">
                                <x-lucide-file-pen-line class="w-5 h-5" />
                            </div>
                            <h3 class="font-bold text-lg">Travail manuel</h3>
                        </div>

                        <div class="space-y-5 text-sm text-muted-foreground">

                            <div class="flex gap-3">
                                <x-lucide-circle-x class="w-5 h-5 shrink-0" />
                                Recherche des informations dans plusieurs registres.
                            </div>

                            <div class="flex gap-3">
                                <x-lucide-circle-x class="w-5 h-5 shrink-0" />
                                Calcul et vérification manuels des moyennes.
                            </div>

                            <div class="flex gap-3">
                                <x-lucide-circle-x class="w-5 h-5 shrink-0" />
                                Préparation individuelle des documents scolaires.
                            </div>

                            <div class="flex gap-3">
                                <x-lucide-circle-x class="w-5 h-5 shrink-0" />
                                Compilation répétitive des résultats.
                            </div>

                        </div>

                    </div>


                    <div class="bg-card border border-primary/30 rounded-2xl p-7 shadow-lg shadow-primary/5">

                        <div class="flex items-center gap-3 mb-7">
                            <div
                                class="w-10 h-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                                <x-lucide-monitor-check class="w-5 h-5" />
                            </div>
                            <h3 class="font-bold text-lg">Avec AcademiaPro</h3>
                        </div>

                        <div class="space-y-5 text-sm">

                            <div class="flex gap-3">
                                <x-lucide-check-circle class="w-5 h-5 text-primary shrink-0" />
                                Les informations scolaires sont centralisées.
                            </div>

                            <div class="flex gap-3">
                                <x-lucide-check-circle class="w-5 h-5 text-primary shrink-0" />
                                Les moyennes sont calculées automatiquement.
                            </div>

                            <div class="flex gap-3">
                                <x-lucide-check-circle class="w-5 h-5 text-primary shrink-0" />
                                Les bulletins peuvent être édités et imprimés en série.
                            </div>

                            <div class="flex gap-3">
                                <x-lucide-check-circle class="w-5 h-5 text-primary shrink-0" />
                                Les statistiques et bilans sont plus faciles à produire.
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- ===================================================== -->
        <!-- ACCOMPAGNEMENT -->
        <!-- ===================================================== -->

        <section class="py-24">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="grid lg:grid-cols-2 gap-14 items-center">

                    <div class="space-y-5">

                        <span class="text-primary text-xs font-bold uppercase section-label">
                            Mise en place
                        </span>

                        <h2 class="text-3xl sm:text-4xl font-bold tracking-tight">
                            Un accompagnement adapté à votre établissement.
                        </h2>

                        <p class="text-muted-foreground leading-relaxed">
                            La mise en place d'un logiciel de gestion scolaire nécessite une bonne compréhension de
                            l'organisation de l'établissement et des habitudes de travail de ses équipes.
                        </p>

                        <p class="text-muted-foreground leading-relaxed">
                            Contactez l'équipe AcademiaPro pour échanger sur vos besoins, découvrir les fonctionnalités
                            et préparer la mise en place de la solution.
                        </p>

                        <a href="#contact"
                            class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-primary-foreground rounded-lg font-semibold hover:opacity-90 transition">
                            Échanger avec notre équipe
                            <x-lucide-arrow-right class="w-4 h-4" />
                        </a>

                    </div>


                    <div class="grid sm:grid-cols-2 gap-4">

                        <div class="bg-card border border-border rounded-xl p-6">
                            <x-lucide-message-circle class="w-7 h-7 text-primary mb-4" />
                            <h3 class="font-bold mb-2">Prise de contact</h3>
                            <p class="text-sm text-muted-foreground">
                                Présentez-nous les besoins et les particularités de votre établissement.
                            </p>
                        </div>

                        <div class="bg-card border border-border rounded-xl p-6">
                            <x-lucide-monitor-play class="w-7 h-7 text-primary mb-4" />
                            <h3 class="font-bold mb-2">Démonstration</h3>
                            <p class="text-sm text-muted-foreground">
                                Découvrez les fonctionnalités et les différents espaces de gestion.
                            </p>
                        </div>

                        <div class="bg-card border border-border rounded-xl p-6">
                            <x-lucide-settings class="w-7 h-7 text-primary mb-4" />
                            <h3 class="font-bold mb-2">Configuration</h3>
                            <p class="text-sm text-muted-foreground">
                                Échangez avec l'équipe sur la configuration adaptée à votre établissement.
                            </p>
                        </div>

                        <div class="bg-card border border-border rounded-xl p-6">
                            <x-lucide-graduation-cap class="w-7 h-7 text-primary mb-4" />
                            <h3 class="font-bold mb-2">Prise en main</h3>
                            <p class="text-sm text-muted-foreground">
                                Préparez les utilisateurs à l'utilisation de la solution.
                            </p>
                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- ===================================================== -->
        <!-- FAQ -->
        <!-- ===================================================== -->

        <section id="faq" class="py-24 bg-secondary/40 border-y border-border">

            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="text-center space-y-4 mb-12">

                    <span class="text-primary text-xs font-bold uppercase section-label">
                        Questions fréquentes
                    </span>

                    <h2 class="text-3xl sm:text-4xl font-bold tracking-tight">
                        Vous souhaitez en savoir plus ?
                    </h2>

                    <p class="text-muted-foreground">
                        Quelques réponses aux questions que vous pouvez vous poser avant de découvrir AcademiaPro.
                    </p>

                </div>


                <div class="space-y-3">

                    <details class="group bg-card border border-border rounded-xl p-5">

                        <summary
                            class="flex justify-between items-center gap-4 cursor-pointer list-none font-semibold">
                            À quels établissements AcademiaPro est-il destiné ?
                            <x-lucide-chevron-down
                                class="w-5 h-5 shrink-0 text-muted-foreground transition-transform group-open:rotate-180" />
                        </summary>

                        <p class="text-sm text-muted-foreground leading-relaxed mt-4">
                            AcademiaPro est destiné aux établissements d'enseignement secondaire, publics comme privés,
                            proposant un enseignement francophone ou anglophone.
                        </p>

                    </details>


                    <details class="group bg-card border border-border rounded-xl p-5">

                        <summary
                            class="flex justify-between items-center gap-4 cursor-pointer list-none font-semibold">
                            Quelles opérations peut-on réaliser avec AcademiaPro ?
                            <x-lucide-chevron-down
                                class="w-5 h-5 shrink-0 text-muted-foreground transition-transform group-open:rotate-180" />
                        </summary>

                        <p class="text-sm text-muted-foreground leading-relaxed mt-4">
                            L'application couvre notamment la gestion des élèves, des classes, des enseignants, des
                            notes, des résultats, des emplois du temps, de la discipline et des documents scolaires.
                        </p>

                    </details>


                    <details class="group bg-card border border-border rounded-xl p-5">

                        <summary
                            class="flex justify-between items-center gap-4 cursor-pointer list-none font-semibold">
                            Peut-on imprimer plusieurs bulletins à la fois ?
                            <x-lucide-chevron-down
                                class="w-5 h-5 shrink-0 text-muted-foreground transition-transform group-open:rotate-180" />
                        </summary>

                        <p class="text-sm text-muted-foreground leading-relaxed mt-4">
                            Oui. AcademiaPro permet de préparer et d'imprimer les bulletins scolaires, y compris en
                            série.
                        </p>

                    </details>


                    <details class="group bg-card border border-border rounded-xl p-5">

                        <summary
                            class="flex justify-between items-center gap-4 cursor-pointer list-none font-semibold">
                            Peut-on suivre les absences et la discipline des élèves ?
                            <x-lucide-chevron-down
                                class="w-5 h-5 shrink-0 text-muted-foreground transition-transform group-open:rotate-180" />
                        </summary>

                        <p class="text-sm text-muted-foreground leading-relaxed mt-4">
                            Le module de discipline permet de suivre les absences, les retards, les observations et les
                            sanctions disciplinaires.
                        </p>

                    </details>


                    <details class="group bg-card border border-border rounded-xl p-5">

                        <summary
                            class="flex justify-between items-center gap-4 cursor-pointer list-none font-semibold">
                            Comment découvrir AcademiaPro ?
                            <x-lucide-chevron-down
                                class="w-5 h-5 shrink-0 text-muted-foreground transition-transform group-open:rotate-180" />
                        </summary>

                        <p class="text-sm text-muted-foreground leading-relaxed mt-4">
                            Vous pouvez contacter notre équipe afin de demander une présentation de l'application et
                            obtenir des informations adaptées à votre établissement.
                        </p>

                    </details>


                    <details class="group bg-card border border-border rounded-xl p-5">

                        <summary
                            class="flex justify-between items-center gap-4 cursor-pointer list-none font-semibold">
                            Comment obtenir de l'assistance ?
                            <x-lucide-chevron-down
                                class="w-5 h-5 shrink-0 text-muted-foreground transition-transform group-open:rotate-180" />
                        </summary>

                        <p class="text-sm text-muted-foreground leading-relaxed mt-4">
                            Vous pouvez joindre l'équipe AcademiaPro par téléphone ou WhatsApp pour obtenir des
                            renseignements.
                        </p>

                    </details>

                </div>

            </div>

        </section>


        <!-- ===================================================== -->
        <!-- CONTACT -->
        <!-- ===================================================== -->

        <section id="contact" class="py-24">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="grid lg:grid-cols-2 gap-14">

                    <div class="space-y-6">

                        <span class="text-primary text-xs font-bold uppercase section-label">
                            Contact
                        </span>

                        <h2 class="text-3xl sm:text-4xl font-bold tracking-tight">
                            Parlons de la gestion de votre établissement.
                        </h2>

                        <p class="text-muted-foreground leading-relaxed max-w-lg">
                            Vous souhaitez découvrir AcademiaPro, obtenir une démonstration ou discuter des besoins de
                            votre établissement ? Notre équipe est à votre disposition.
                        </p>

                        <div class="space-y-5 pt-4">

                            <a href="tel:+237679135177" class="flex items-center gap-4 group">

                                <div
                                    class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                                    <x-lucide-phone class="w-5 h-5" />
                                </div>

                                <div>
                                    <p class="text-xs text-muted-foreground mb-1">Téléphone</p>
                                    <p class="font-semibold group-hover:text-primary transition-colors">+237 679 13 51
                                        77</p>
                                </div>

                            </a>


                            <a href="tel:+237689587279" class="flex items-center gap-4 group">

                                <div
                                    class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                                    <x-lucide-phone class="w-5 h-5" />
                                </div>

                                <div>
                                    <p class="text-xs text-muted-foreground mb-1">Téléphone</p>
                                    <p class="font-semibold group-hover:text-primary transition-colors">+237 689 58 72
                                        79</p>
                                </div>

                            </a>


                            <a href="tel:+237694223503" class="flex items-center gap-4 group">

                                <div
                                    class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                                    <x-lucide-phone class="w-5 h-5" />
                                </div>

                                <div>
                                    <p class="text-xs text-muted-foreground mb-1">Téléphone</p>
                                    <p class="font-semibold group-hover:text-primary transition-colors">+237 694 22 35
                                        03</p>
                                </div>

                            </a>


                            <a href="tel:+237675066001" class="flex items-center gap-4 group">

                                <div
                                    class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                                    <x-lucide-phone class="w-5 h-5" />
                                </div>

                                <div>
                                    <p class="text-xs text-muted-foreground mb-1">Téléphone</p>
                                    <p class="font-semibold group-hover:text-primary transition-colors">+237 675 06 60
                                        01</p>
                                </div>

                            </a>

                        </div>

                    </div>


                    <!-- Contact CTA -->
                    <div class="bg-card border border-border rounded-2xl p-7 sm:p-9 shadow-lg">

                        <div
                            class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center mb-6">
                            <x-lucide-message-square class="w-6 h-6" />
                        </div>

                        <h3 class="text-2xl font-bold mb-3">
                            Demandez une démonstration
                        </h3>

                        <p class="text-sm text-muted-foreground leading-relaxed mb-7">
                            Échangez directement avec notre équipe pour présenter votre établissement et découvrir
                            comment AcademiaPro peut répondre à vos besoins.
                        </p>

                        <a href="https://wa.me/237679135177?text=Bonjour%20AcademiaPro%2C%20je%20souhaite%20obtenir%20des%20informations%20et%20une%20demonstration%20de%20votre%20solution."
                            target="_blank" rel="noopener noreferrer"
                            class="flex items-center justify-center gap-3 w-full px-6 py-4 bg-primary text-primary-foreground rounded-lg font-semibold hover:opacity-90 transition">

                            <x-lucide-message-circle class="w-5 h-5" />
                            Contacter AcademiaPro sur WhatsApp

                            <x-lucide-arrow-up-right class="w-4 h-4" />

                        </a>

                        <div class="flex items-center gap-3 my-7">
                            <div class="flex-1 border-t border-border"></div>
                            <span class="text-xs text-muted-foreground">OU PAR TÉLÉPHONE</span>
                            <div class="flex-1 border-t border-border"></div>
                        </div>

                        <a href="tel:+237679135177"
                            class="flex items-center justify-center gap-2 w-full px-6 py-3.5 border border-border rounded-lg font-semibold hover:bg-secondary transition">

                            <x-lucide-phone class="w-4 h-4" />
                            Appeler notre équipe

                        </a>

                        <p class="text-xs text-muted-foreground text-center mt-6">
                            Nous serons heureux d'échanger avec vous sur votre projet.
                        </p>

                    </div>

                </div>

            </div>

        </section>


        <!-- ===================================================== -->
        <!-- FINAL CTA -->
        <!-- ===================================================== -->

        <section class="pb-20">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div
                    class="relative overflow-hidden bg-primary rounded-2xl px-7 py-12 sm:px-12 sm:py-14 text-center text-primary-foreground">

                    <div class="absolute inset-0 opacity-[0.08] hero-grid pointer-events-none"></div>

                    <div class="relative max-w-3xl mx-auto space-y-5">

                        <h2 class="text-3xl sm:text-4xl font-bold tracking-tight">
                            Votre établissement mérite une gestion bien organisée.
                        </h2>

                        <p class="text-primary-foreground/80 leading-relaxed">
                            Découvrez les possibilités offertes par AcademiaPro et échangez avec notre équipe sur les
                            besoins de votre établissement.
                        </p>

                        <div class="pt-3">

                            <a href="#contact"
                                class="inline-flex items-center gap-2 px-7 py-3.5 bg-white text-primary rounded-lg font-bold hover:bg-white/90 transition">

                                Nous contacter

                                <x-lucide-arrow-right class="w-4 h-4" />

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </section>

    </main>


    <!-- ===================================================== -->
    <!-- FOOTER -->
    <!-- ===================================================== -->

    <footer class="bg-card border-t border-border">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-10">

                <!-- Brand -->
                <div class="space-y-4">

                    <a href="#accueil" class="inline-flex items-center gap-3">

                        <img src="{{ asset('images/logo.png') }}" alt="AcademiaPro"
                            class="w-10 h-10 object-contain">

                        <span class="text-xl font-bold">
                            Academia<span class="text-primary">Pro</span>
                        </span>

                    </a>

                    <p class="text-sm text-muted-foreground leading-relaxed">
                        Une solution dédiée à la gestion administrative et pédagogique des établissements d'enseignement
                        secondaire.
                    </p>

                </div>


                <!-- Navigation -->
                <div>

                    <h3 class="font-bold mb-5">Navigation</h3>

                    <ul class="space-y-3 text-sm text-muted-foreground">

                        <li><a href="#accueil" class="hover:text-primary transition">Accueil</a></li>
                        <li><a href="#fonctionnalites" class="hover:text-primary transition">Fonctionnalités</a></li>
                        <li><a href="#documents" class="hover:text-primary transition">Documents scolaires</a></li>
                        <li><a href="#utilisateurs" class="hover:text-primary transition">Utilisateurs</a></li>
                        <li><a href="#faq" class="hover:text-primary transition">Questions fréquentes</a></li>

                    </ul>

                </div>


                <!-- Modules -->
                <div>

                    <h3 class="font-bold mb-5">Nos domaines</h3>

                    <ul class="space-y-3 text-sm text-muted-foreground">

                        <li>Administration scolaire</li>
                        <li>Gestion pédagogique</li>
                        <li>Discipline et assiduité</li>
                        <li>Documents scolaires</li>
                        <li>Statistiques et résultats</li>

                    </ul>

                </div>


                <!-- Contact -->
                <div>

                    <h3 class="font-bold mb-5">Nous contacter</h3>

                    <ul class="space-y-3 text-sm text-muted-foreground">

                        <li>
                            <a href="tel:+237679135177" class="hover:text-primary transition">
                                +237 679 13 51 77
                            </a>
                        </li>

                        <li>
                            <a href="tel:+237689587279" class="hover:text-primary transition">
                                +237 689 58 72 79
                            </a>
                        </li>

                        <li>
                            <a href="tel:+237694223503" class="hover:text-primary transition">
                                +237 694 22 35 03
                            </a>
                        </li>

                        <li>
                            <a href="tel:+237675066001" class="hover:text-primary transition">
                                +237 675 06 60 01
                            </a>
                        </li>

                        <li class="pt-2">
                            <a href="https://wa.me/237679135177" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 text-primary font-semibold hover:opacity-80">
                                <x-lucide-message-circle class="w-4 h-4" />
                                WhatsApp
                            </a>
                        </li>

                    </ul>

                </div>

            </div>


            <div
                class="border-t border-border mt-12 pt-7 flex flex-col sm:flex-row justify-between items-center gap-4">

                <p class="text-xs text-muted-foreground text-center">
                    &copy; {{ date('Y') }} AcademiaPro. Tous droits réservés.
                </p>

                <div class="flex items-center gap-5 text-xs text-muted-foreground">

                    <a href="#contact" class="hover:text-primary transition">
                        Contact
                    </a>

                    @auth
                        <a href="{{ route('after.login.page') }}" class="hover:text-primary transition">
                            Espace Gestion
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-primary transition">
                            Connexion
                        </a>
                    @endauth

                </div>

            </div>

        </div>

    </footer>

</body>





</html>
