<div class="row g-4 align-items-stretch">

    {{-- Colonna informazioni --}}
    <div class="col-12 {{ !isset($player) ? 'col-lg-7' : '' }} h-100">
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

                <div class="row" >
                    <div class="col-12 col-sm-6">
                        {{-- Data di nascita --}}
                        <div class="mb-3">
                            <label for="birth_date" class="form-label">Data di nascita <span class="text-danger">*</span></label>
                            <input type="date" id="birth_date" name="birth_date"
                            value="{{ old('birth_date', isset($player)
                                                        ? $player->birth_date->format('Y-m-d')
                                                        : '') }}"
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
                                class="form-control @error('phone') is-invalid @enderror">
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

                        {{-- Career --}}
                <div class="mb-0">
                    <label for="career" class="form-label">Informazioni</label>
                    <textarea id="career" name="career" rows="7" class="form-control @error('career') is-invalid @enderror"
                            placeholder="Inserisci informazioni calcistiche, carriera della calciatrice...">{{ old('career', $player->career ?? '')}}</textarea>
                    @error('career')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

            </div>
        </div>
    </div>

    {{-- Colonna squadre associate --}}
    <div id="teams" class="col-12 {{ !isset($player) ? 'col-lg-5' : '' }}  h-100">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
        @if ($player ?? false)

                 <h3 class="h5 mb-4">
                    Associazioni squadre
                </h3>


        {{-- CREO UNA TABELLA DOVE OGNI COLONNA CORRISPONDE A UNA CATEGORIA E OGNI RIGA A UNA STAGIONE --}}

        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center">
                <thead>
                    <tr>
                        <th class="text-start">Stagione</th>

                        @foreach ($teams->pluck('category')->unique()->sort() as $category)      {{-- Estraggo tutte le categorie da teams, elimino i duplicati e le ordino --}}
                            <th>{{ $category }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                @foreach ($teams->pluck('season')->unique()->sort() as $season)                 {{-- Estraggo tutte le stagioni, elimino i duplicati e le ordino --}}
                    <tr>
                        <th scope="row" class="text-start">
                            {{ $season }}
                        </th>
                        @foreach ($teams->pluck('category')->unique()->sort() as $category)       {{-- Nella riga della stagione corrente, estraggo la categoria per ogni colonna --}}

                               @php
                                     $team = $teams                        //popolo la cella con la squadre che ha:
                                        ->where('season', $season)              //season della riga
                                        ->where('category', $category)          //categoria della colonna
                                        ->first();                              //
                                @endphp

                                <td>
                                    @if ($team)
                                        <div class="form-check d-flex justify-content-center">

                                            <input class="form-check-input" type="checkbox" id="check-{{ $team->id }}" name="teams[]" value="{{ $team->id }}"
                                                @checked($player->teams->contains($team->id))>
                                            {{-- <label class="form-check-label" for="check-{{ $team->id }}">{{ $team->name }}</label> --}}
                                        </div>
                                    @else
                                        <span class="text-secondary">-</span>
                                    @endif
                                </td>
                            @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @else
        <h2 class="fs-3 mt-3">Informazioni per stagione {{ $currentSeason }}</h2>

        {{-- Immagine squadra --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h3 class="h5 mb-4">
                    Immagine calciatrice
                </h3>

                <div class="border border-1 rounded-3 p-4 text-center bg-light">
                    <label for="photo" class="form-label w-100">
                        @if ($player->photo ?? false)
                                <img src="{{ asset('storage/' . $player->photo) }}" alt="{{ $player->alt }}"
                                    class="img-fluid rounded-3 w-100 object-fit-cover" style="max-height: 260px;">
                        @else
                        <div class="d-flex flex-column justify-content-center" style="min-height:350px;">
                            <div><i class="bi bi-image fs-1 text-secondary"></i></div>
                            <p class="mb-2 mt-3 text-secondary">Seleziona la foto della calciatrice</p>
                        </div>
                        @endif
                    </label>
                    <input type="file" id="photo" name="photo" class="form-control @error('photo') is-invalid @enderror">

                    @error('photo')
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
                    <input class="form-control @error('alt') is-invalid @enderror" id="alt" name="alt" type="text" value="{{ old('alt', $player->alt ?? '' ) }}">
                    @error('alt')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Squadra --}}
                <div class="my-4">
                    <label for="team_id" class="form-label">Squadra</label>
                    <select id="team_id" name="team_id" class="form-select @error('team_id') is-invalid @enderror">
                        <option value="" disabled @selected(old('team_id') == '')>Seleziona una squadra</option>
                        @foreach ($teams as $team)
                        <option value="{{ $team->id }}" @selected(old('team_id') == $team->id )>{{ $team->name }}</option>
                        @endforeach
                    </select>@error('team_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row mt-4">
                    <div class="col-12 col-sm-6">

                        {{-- Ruolo --}}
                        @php
                            $roles = config('roles');
                        @endphp

                        <div class="mb-4">
                            <label for="role" class="form-label">Ruolo</label>
                            <select id="role" name="role" class="form-select @error('role') is-invalid @enderror">
                                <option value="" disabled @selected(old('role', '') == '')>Seleziona un ruolo</option>
                                @foreach ($roles as $role)
                                <option value="{{ $role }}" @selected(old('role', $player?->role ?? '') == $role)>{{ $role }}</option>
                                @endforeach
                            </select>@error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                    </div>
                    <div class="col-12 col-sm-6">

                        {{-- Numero --}}
                        <div class="mb-3">
                            <label for="shirt_number" class="form-label">Numero</label>
                            <input type="number" id="shirt_number" name="shirt_number" value="{{ old('shirt_number', $player->shirt_number ?? '') }}"
                                min="1" max="30" class="form-control @error('shirt_number') is-invalid @enderror" >
                            @error('shirt_number')<div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

             </div>
        </div>
        @endif
            </div>
        </div>
    </div>
</div>


{{-- Submit/Cancel --}}
<div class="card border-0 shadow-sm mt-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-end gap-2">

            <a href="{{ route('admin.players.index') }}" class="btn btn-outline-secondary">Annulla</a>

            <button type="submit" class="btn btn-danger d-inline-flex align-items-center gap-2">
                <i class="bi bi-floppy"></i>
                {{ $buttonText ?? 'Salva calciatrice' }}
            </button>

        </div>
    </div>
</div>
