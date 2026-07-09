<div class="row g-4">

    {{-- Colonna sinistra --}}
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">

                {{-- Nome --}}
                <div class="mb-3">
                    <label for="name" class="form-label">Nome squadra <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $team->name ?? '') }}"
                        class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Categoria --}}
                <div class="mb-4">
                    <label for="category" class="form-label">Categoria <span class="text-danger">*</span></label>
                    <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
                        <option value="" disabled @selected(old('category', $team->category ?? '') == '')>Seleziona una categoria</option>
                        @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(old('category', $team->category ?? '') == $category)>{{ $category }}</option>
                        @endforeach
                    </select>@error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Stagione --}}
                @php
                    $seasonValue = old('season', $team->season ?? now()->year);
                    $seasonValue = (int) substr($seasonValue, 0, 4);
                @endphp

                <div class="mb-4">
                    <label for="season" class="form-label">Stagione <span class="text-danger">*</span></label>
                    <div class="d-flex align-items-center gap-3 ">
                        <input type="number" min="2020" max="2050" id="season" name="season" value="{{ $seasonValue }}"
                                class="form-control w-25 @error('season') is-invalid @enderror" required
                                oninput="document.getElementById('year').value = Number(this.value) + 1">
                        <span class="fs-4">/</span><input type=number id="year" name=year disabled value="{{ old('year', $seasonValue + 1) }}"
                                class="form-control w-25">
                    </div>
                    @error('season')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Descrizione --}}
                <div class="mb-0">
                    <label for="description" class="form-label">Descrizione</label>
                    <textarea id="description" name="description" rows="7" class="form-control @error('description') is-invalid @enderror"
                            placeholder="Inserisci una descrizione della squadra...">{{ old('description', $team->description ?? '')}}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

            </div>
        </div>
    </div>

    {{-- Colonna destra --}}
    <div class="col-12 col-lg-6">

        {{-- Immagine squadra --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h2 class="h5 fw-bold mb-4">
                    Immagine squadra
                </h2>

                <div class="border border-1 rounded-3 p-4 text-center bg-light">
                    <label for="image" class="form-label w-100">
                        @if ($team->image ?? false)
                                <img src="{{ asset('storage/' . $team->image) }}" alt="{{ $team->name }}"
                                    class="img-fluid rounded-3 w-100 object-fit-cover" style="max-height: 260px;">
                        @else
                            <div><i class="bi bi-image fs-1 text-secondary"></i></div>
                            <p class="mb-2 mt-3 text-secondary">Seleziona l'immagine della squadra</p>
                        @endif
                    </label>
                    <input type="file" id="image" name="image" class="form-control @error('image') is-invalid @enderror">

                    @error('image')
                        <div class="invalid-feedback d-block">
                            {{ $message }}
                        </div>
                    @enderror
                    <small class="text-secondary d-block mt-2">
                        Formato consigliato: JPG, PNG o WEBP. Dimensione massima: 2MB.
                    </small>
                </div>




                <div class="input-group align-items-center mt-2">
                    <label class="input-group-text" for="alt">Descrizione img</label>
                    <input class="form-control @error('alt') is-invalid @enderror" id="alt" name="alt" type="text" value="{{ old('alt', $team->alt ?? '' ) }}">
                    @error('alt')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>



            </div>
        </div>

        {{-- Logo squadra --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <h2 class="h5 fw-bold mb-4">
                    Logo squadra
                </h2>

                @if (!empty($team?->logo))
                    <div class="mb-3">
                        <img
                            src="{{ asset('storage/' . $team->logo) }}"
                            alt="Logo {{ $team->name }}"
                            class="img-fluid object-fit-contain border rounded-3 p-2 bg-white"
                            style="width: 110px; height: 130px;"
                        >
                    </div>
                @endif

                <input type="file" id="logo" name="logo" class="form-control @error('logo') is-invalid @enderror" accept="image/jpeg,image/png,image/webp">

                @error('logo')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

                <small class="text-secondary d-block mt-3">
                    Carica il logo o stemma della squadra.
                </small>

            </div>
        </div>

    </div>

</div>

{{-- Submit/Cancel --}}
<div class="card border-0 shadow-sm mt-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-end gap-2">

            <a href="{{ route('admin.teams.index') }}" class="btn btn-outline-secondary">Annulla</a>

            <button type="submit" class="btn btn-danger d-inline-flex align-items-center gap-2">
                <i class="bi bi-floppy"></i>
                {{ $buttonText ?? 'Salva squadra' }}
            </button>

        </div>
    </div>
</div>
