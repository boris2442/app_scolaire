@extends('layouts.admin.admin-layout')

@section('content')
    @if ($errors->any())
        <div class="p-4 mb-4 bg-red-500/10 border border-red-500 rounded text-red-600 text-[10px] font-black">
            @foreach ($errors->all() as $error)
                <p><x-lucide-alert-triangle class="w-4 h-4 inline-block mr-2" /> {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-xl font-black text-foreground tracking-tight">Modifier le Dossier : {{ $student->nom }}</h1>
            <p class="text-xs text-muted-foreground font-bold tracking-tighter text-primary">
                Matricule : {{ $student->matricule }}
            </p>
        </div>
        <a href="{{ route('admin.students.show', $student->id) }}"
            class="text-[10px] font-black bg-secondary px-4 py-2 rounded-full hover:bg-border transition-all inline-flex items-center">
            <x-lucide-arrow-left class="w-4 h-4 mr-2" /> Retour
        </a>
    </div>

    <form id="student-edit-form" action="{{ route('admin.students.update', $student->id) }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-card p-8 rounded-2xl border border-border shadow-sm">
                    <h2 class="text-[10px] font-black text-primary mb-6 tracking-widest flex items-center gap-2">
                        État Civil de l'Élève
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-[10px] font-bold text-muted-foreground ml-1">Nom de famille</label>
                            <input type="text" name="nom" value="{{ old('nom', $student->nom) }}"
                                class="w-full bg-secondary border-border rounded py-3 px-4 mt-1 text-sm font-bold outline-none focus:ring-2 focus:ring-primary/20 transition-all"
                                required>
                                @error('nom')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-muted-foreground ml-1">Prénoms</label>
                            <input type="text" name="prenom" value="{{ old('prenom', $student->prenom) }}"
                                class="w-full bg-secondary border-border rounded py-3 px-4 mt-1 text-sm font-bold outline-none focus:ring-2 focus:ring-primary/20 transition-all">
                                @error('prenom')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-muted-foreground ml-1">Date de naissance</label>
                            <input type="date" name="date_naissance"
                                value="{{ old('date_naissance', $student->date_naissance) }}"
                                class="w-full bg-secondary border-border rounded py-3 px-4 mt-1 text-sm outline-none focus:ring-2 focus:ring-primary/20 transition-all"
                                required>
                                @error('date_naissance')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-muted-foreground ml-1">Genre / Sexe</label>
                            <select name="sexe"
                                class="w-full bg-secondary border-border rounded py-3 px-4 mt-1 text-sm font-bold outline-none focus:ring-2 focus:ring-primary/20 transition-all"
                                required>
                                @foreach ($sexes as $sexe)
                                    <option value="{{ $sexe }}"
                                        {{ old('sexe', $student->sexe) == $sexe ? 'selected' : '' }}>
                                        {{ $sexe == 'M' ? 'Masculin' : ($sexe == 'F' ? 'Féminin' : $sexe) }}
                                        ({{ $sexe }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mt-6">
                        <label class="text-[10px] font-bold text-muted-foreground ml-1">Lieu de naissance</label>
                        <input type="text" name="lieu_naissance"
                            value="{{ old('lieu_naissance', $student->lieu_naissance) }}"
                            class="w-full bg-secondary border-border rounded py-3 px-4 mt-1 text-sm outline-none focus:ring-2 focus:ring-primary/20 transition-all">
                            @error('lieu_naissance')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                    </div>
                </div>

                <div class="bg-card p-8 rounded-2xl border border-border shadow-sm">
                    <h2 class="text-[10px] font-black text-primary mb-6 tracking-widest flex items-center gap-2">
                        <x-lucide-phone class="w-4 h-4" /> Contact Urgence (Parents)
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-[10px] font-bold text-muted-foreground ml-1">Téléphone Parent</label>
                            <input type="tel" name="telephone_parent"
                                value="{{ old('telephone_parent', $student->telephone_parent) }}"
                                class="w-full bg-secondary border-border rounded py-3 px-4 mt-1 text-sm outline-none focus:ring-2 focus:ring-primary/20 transition-all">
                            @error('telephone_parent')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-muted-foreground ml-1">Adresse / Quartier</label>
                            <input type="text" name="adresse" value="{{ old('adresse', $student->adresse) }}"
                                class="w-full bg-secondary border-border rounded py-3 px-4 mt-1 text-sm outline-none focus:ring-2 focus:ring-primary/20 transition-all">
                            @error('adresse')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div>
                            <label class="text-[10px] font-bold text-muted-foreground ml-1">Nom du Père</label>
                            <input type="text" name="name_father"
                                value="{{ old('name_father', $student->name_father) }}"
                                class="w-full bg-secondary border-border rounded py-3 px-4 mt-1 text-sm outline-none focus:ring-2 focus:ring-primary/20 transition-all">
                            @error('name_father')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-muted-foreground ml-1">Nom de la Mère</label>
                            <input type="text" name="name_mother"
                                value="{{ old('name_mother', $student->name_mother) }}"
                                class="w-full bg-secondary border-border rounded py-3 px-4 mt-1 text-sm outline-none focus:ring-2 focus:ring-primary/20 transition-all">
                            @error('name_mother')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-card p-8 rounded-2xl border border-border shadow-sm">
                    <h2 class="text-[10px] font-black text-primary mb-6 tracking-widest flex items-center gap-2">
                        <x-lucide-school class="w-4 h-4" /> Affectation Actuelle
                    </h2>

                    @php
                        $currentClasseId = $student->inscriptions
                            ->where('annee_scolaire_id', $actifYear->id)
                            ->first()?->classe_id;
                    @endphp

                    <div>
                        <label class="text-[10px] font-bold text-muted-foreground ml-1">Changer la classe</label>
                        <select name="classe_id"
                            class="w-full bg-secondary border-border rounded py-3 px-4 mt-1 text-sm font-black outline-none focus:ring-2 focus:ring-primary/20 transition-all"
                            required>
                            <option value="">-- Choisir une classe --</option>
                            @foreach ($classes as $classe)
                                <option value="{{ $classe->id }}"
                                    {{ old('classe_id', $currentClasseId ?? '') == $classe->id ? 'selected' : '' }}>
                                    {{ $classe->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mt-8 border-t border-border pt-6">
                        <button type="submit"
                            class="w-full bg-primary text-white font-black py-4 rounded shadow-lg shadow-primary/30 hover:scale-[1.02] transition-all text-xs tracking-widest">
                            Enregistrer les Modifications
                        </button>
                    </div>
                </div>

                <div class="bg-card p-8 rounded-2xl border border-border shadow-sm text-center">
                    <h2 class="text-[10px] font-black text-muted-foreground mb-4 tracking-widest text-left">
                        Photo d'identité
                    </h2>

                    <div class="relative group w-32 h-32 mx-auto mb-4">
                        <div
                            class="w-32 h-32 bg-secondary rounded-2xl border-2 border-dashed border-border flex items-center justify-center overflow-hidden">
                            @if ($student->photo)
                                <img id="preview" src="{{ asset($student->photo) }}" class="w-full h-full object-cover">
                            @else
                                <i id="icon-cam" class="fas fa-camera text-2xl text-muted-foreground/30"></i>
                                <img id="preview" src="#" class="hidden w-full h-full object-cover">
                            @endif
                        </div>
                    </div>

                    <input type="file" name="photo" id="photo-input" accept="image/*" class="hidden">
                    <input type="file" id="camera-input" accept="image/*" capture="environment" class="hidden">
                    <input type="file" id="gallery-input" accept="image/*" class="hidden">

                    <div class="grid grid-cols-2 gap-2">
                        {{-- <button type="button" onclick="document.getElementById('camera-input').click()"
                            class="py-2.5 px-3 rounded bg-primary text-white text-[10px] font-black tracking-wider hover:opacity-95 transition">
                            Prendre photo
                        </button>

                        <button type="button" onclick="document.getElementById('gallery-input').click()"
                            class="py-2.5 px-3 rounded bg-secondary border border-border text-xs font-bold hover:bg-secondary/80 transition">
                            Galerie
                        </button> --}}


                        <button type="button" id="btn-camera"
    class="py-2.5 px-3 rounded bg-primary text-white text-[10px] font-black tracking-wider hover:opacity-95 transition">
    Prendre photo
</button>

<button type="button" id="btn-gallery"
    class="py-2.5 px-3 rounded bg-secondary border border-border text-xs font-bold hover:bg-secondary/80 transition">
    Galerie
</button>
                    </div>

                    <p id="photo-filename" class="text-[9px] text-muted-foreground mt-2 font-bold truncate">
                        Laissez vide pour conserver la photo actuelle
                    </p>
                </div>
            </div>
        </div>
    </form>

    <script>

(() => {
    const form = document.getElementById('student-edit-form');
    if (!form) return;

    const mainInput = document.getElementById('photo-input');
    const cameraInput = document.getElementById('camera-input');
    const galleryInput = document.getElementById('gallery-input');
    const btnCamera = document.getElementById('btn-camera');
    const btnGallery = document.getElementById('btn-gallery');
    const preview = document.getElementById('preview');
    const iconCam = document.getElementById('icon-cam');
    const label = document.getElementById('photo-filename');
    const submitBtn = form.querySelector('button[type="submit"]');

    const MAX_MB = 5;
    const MAX_BYTES = MAX_MB * 1024 * 1024;

    let selectedFile = null;
    let isSubmitting = false;

    function showError(message) {
        alert(message);
    }

    function updatePreview(file) {
        if (!preview) return;
        const reader = new FileReader();
        reader.onload = (e) => {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            if (iconCam) iconCam.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }

    function syncMainInput(file) {
        if (!mainInput || typeof DataTransfer === 'undefined') return;
        try {
            const dt = new DataTransfer();
            dt.items.add(file);
            mainInput.files = dt.files;
        } catch {
            // Repli FormData utilisé au submit
        }
    }

    function handleFileSelection(input, sourceLabel) {
        const file = input?.files?.[0];
        if (!file) return;

        if (!file.type.startsWith('image/')) {
            showError('Veuillez sélectionner une image valide.');
            input.value = '';
            return;
        }

        if (file.size > MAX_BYTES) {
            showError(`Image trop lourde (maximum ${MAX_MB} Mo).`);
            input.value = '';
            return;
        }

        selectedFile = file;
        syncMainInput(file);
        updatePreview(file);

        if (label) {
            const sizeKb = Math.max(1, Math.round(file.size / 1024));
            label.textContent = `${sourceLabel} : ${file.name} (${sizeKb} Ko)`;
        }
    }

    function setSubmitting(state, originalText) {
        isSubmitting = state;
        if (!submitBtn) return;
        submitBtn.disabled = state;
        submitBtn.textContent = state ? 'Enregistrement...' : originalText;
    }

    btnCamera?.addEventListener('click', () => {
        if (window.isSecureContext && cameraInput) {
            cameraInput.click();
            return;
        }
        alert("Caméra directe indisponible sans HTTPS. Ouverture de la galerie.");
        galleryInput?.click();
    });

    btnGallery?.addEventListener('click', () => {
        galleryInput?.click();
    });

    cameraInput?.addEventListener('change', () => handleFileSelection(cameraInput, 'Caméra'));
    galleryInput?.addEventListener('change', () => handleFileSelection(galleryInput, 'Galerie'));

    form.addEventListener('submit', async (event) => {
        if (!selectedFile) return;

        event.preventDefault();
        if (isSubmitting) return;

        const originalText = submitBtn ? submitBtn.textContent : '';
        setSubmitting(true, originalText);

        const formData = new FormData(form);
        formData.set('photo', selectedFile, selectedFile.name);
        const csrfToken = form.querySelector('input[name="_token"]')?.value || '';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json, text/html',
                },
            });

            if (response.redirected) {
                window.location.assign(response.url);
                return;
            }

            const contentType = response.headers.get('content-type') || '';

            if (response.status === 422 && contentType.includes('application/json')) {
                const data = await response.json();
                const msg = data.errors?.photo?.[0] ||
                    Object.values(data.errors || {})[0]?.[0] ||
                    'Données invalides.';
                showError(msg);
                return;
            }

            if (response.status === 422) {
                const html = await response.text();
                document.open();
                document.write(html);
                document.close();
                return;
            }

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            window.location.reload();
        } catch (error) {
            console.error('Erreur envoi photo élève :', error);
            showError("Impossible d'enregistrer les modifications. Vérifiez la connexion ou le fichier.");
        } finally {
            setSubmitting(false, originalText);
        }
    });
})();
</script>
    
@endsection
