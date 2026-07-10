<div class="row g-4">

    {{-- Colonna sinistra --}}
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">

                <div class="row">
                    <div class="col-12 col-sm-6">
                        {{-- Nome --}}
                        <div class="mb-3">
                            <label for="first_name" class="form-label">Nome <span class="text-danger">*</span></label>
                            <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $player->first_name ?? '') }}"
                                class="form-control @error('first_name') is-invalid @enderror" required>
                            @error('first_name')<div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        {{-- Cognome --}}
                        <div class="mb-3">
                            <label for="last_name" class="form-label">Cognome <span class="text-danger">*</span></label>
                            <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $player->last_name ?? '') }}"
                                class="form-control @error('last_name') is-invalid @enderror" required>
                            @error('last_name')<div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-6">
                        {{-- Data di nascita --}}
                        <div class="mb-3">
                            <label for="birth_date" class="form-label">Data di nascita <span class="text-danger">*</span></label>
                            <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date', $player->birth_date ?? '') }}"
                                min="1970-01-01"  max="{{ now()->format('Y-m-d') }}"
                                class="form-control @error('birth_date') is-invalid @enderror" required>
                            @error('birth_date')<div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        {{-- Nazionalità --}}
                        <div class="mb-3">
                            <label for="nationality" class="form-label">Nazionalità <span class="text-danger">*</span></label>
                            <input type="text" id="nationality" name="nationality" value="{{ old('nationality', $player->nationality ?? '') }}"
                                class="form-control @error('nationality') is-invalid @enderror" required>
                            @error('nationality')<div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                        {{-- Indirizzo --}}
                        <div class="mb-3">
                            <label for="address" class="form-label">Indirizzo </label>
                            <input type="text" id="address" name="address" value="{{ old('address', $player->address ?? '') }}"
                                class="form-control @error('address') is-invalid @enderror" >
                            @error('address')<div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                <div class="row">
                    <div class="col-12 col-sm-8">
                        {{-- Città --}}
                        <div class="mb-3">
                            <label for="city" class="form-label">Città </label>
                            <input type="text" id="city" name="city" value="{{ old('city', $player->city ?? '') }}"
                                class="form-control @error('city') is-invalid @enderror" >
                            @error('city')<div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="col-12 col-sm-4">
                        <div class="mb-3">
                        {{-- Cap --}}
                            <label for="post_code" class="form-label">Cap </label>
                            <input type="text" id="post_code" name="post_code" value="{{ old('post_code', $player->post_code ?? '') }}"
                                class="form-control @error('post_code') is-invalid @enderror" >
                            @error('post_code')<div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-6">
                        {{-- Codice Fiscale --}}
                        <div class="mb-3">
                            <label for="fiscal_code" class="form-label">Codice Fiscale <span class="text-danger">*</span></label>
                            <input type="text" id="fiscal_code" name="fiscal_code" value="{{ old('fiscal_code', $player->fiscal_code ?? '') }}"
                                class="form-control @error('fiscal_code') is-invalid @enderror" required>
                            @error('fiscal_code')<div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <div class="mb-3">
                        {{-- Telefono --}}
                            <label for="phone" class="form-label">Telefono </label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone', $player->phone ?? '') }}"
                                class="form-control @error('phone') is-invalid @enderror" required>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
                        @if ($player ?? true)
                        {{-- Indirizzo E-Mail --}}
                            <div class="mb-3">
                                <label for="mail" class="form-label">E-mail </label>
                                <input type="text" id="mail" name="mail" value="{{ old('mail', $player->mail ?? '') }}"
                                    class="form-control @error('mail') is-invalid @enderror" disabled>
                                @error('mail')<div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        @endif



                {{-- Ruolo --}}
                {{-- @php
                    $roles = config('roles');
                @endphp

                <div class="mb-4">
                    <label for="role" class="form-label">Ruolo <span class="text-danger">*</span></label>
                    <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                        <option value="" disabled @selected(old('role', $team->role ?? '') == '')>Seleziona un ruolo</option>
                        @foreach ($roles as $role)
                        <option value="{{ $role }}" @selected(old('role', $team->role ?? '') == $role)>{{ $role }}</option>
                        @endforeach
                    </select>@error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div> --}}

                {{-- Stagione --}}
                {{-- @php
                    $seasonValue = old('season', $team->season ?? now()->year);
                    $seasonValue = (int) substr($seasonValue, 0, 4);
                @endphp --}}

                {{-- <div class="mb-4">
                    <label for="season" class="form-label">Stagione <span class="text-danger">*</span></label>
                    <div class="d-flex align-items-center gap-3 ">
                        <input type="number" min="2020" max="2050" id="season" name="season" value="{{ $seasonValue }}"
                                class="form-control w-25 @error('season') is-invalid @enderror" required
                                oninput="document.getElementById('year').value = Number(this.value) + 1">
                        <span class="fs-4">/</span><input type=number id="year" name=year disabled value="{{ old('year', $seasonValue + 1) }}"
                                class="form-control w-25">
                    </div>
                    @error('season')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div> --}}



            </div>
        </div>
    </div>

    {{-- Colonna destra --}}
    <div class="col-12 col-lg-6">

        {{-- Immagine squadra --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h2 class="h5 fw-bold mb-4">
                    Immagine calciatrice
                </h2>

                <div class="border border-1 rounded-3 p-4 text-center bg-light">
                    <label for="image" class="form-label w-100">
                        @if ($player->image ?? false)
                                <img src="{{ asset('storage/' . $player->image) }}" alt="{{ $team->name }}"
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
                    {{-- <label class="input-group-text" for="alt">Descrizione img</label>
                    <input class="form-control @error('alt') is-invalid @enderror" id="alt" name="alt" type="text" value="{{ old('alt', $team->alt ?? '' ) }}">
                    @error('alt')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror --}}
                </div>



            </div>
        </div>

         {{-- Career --}}
                <div class="mb-0">
                    <label for="career" class="form-label">Informazioni</label>
                    <textarea id="career" name="career" rows="7" class="form-control @error('career') is-invalid @enderror"
                            placeholder="Inserisci informazioni calcistiche, carriera della calciatrice...">{{ old('career', $team->career ?? '')}}</textarea>
                    @error('career')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
