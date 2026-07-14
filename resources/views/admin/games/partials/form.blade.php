<div class="row g-4">

    {{-- Colonna sinistra --}}
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">

                {{-- Competizione --}}
                <div class="mb-3">
                    <label for="competition" class="form-label">Competizione</label>
                    <input type="text" id="competition" name="competition" value="{{ old('competition', $game->competition ?? '') }}"
                        class="form-control @error('competition') is-invalid @enderror"
                        placeholder="Es. Campionato, Coppa Italia, Amichevole..." >
                    @error('competition') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row g-3 mb-3">

                    {{-- Data --}}
                    <div class="col-md-7">
                        <label for="date" class="form-label">Data<span class="text-danger">*</span></label>
                        <input type="date" id="date" name="date"
                                value="{{ old('date', isset($game?->played_at)
                                                        ? $game->played_at->format('Y-m-d')
                                                        : '') }}"
                                class="form-control @error('date') is-invalid @enderror" required>
                        @error('played_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Ora --}}
                    <div class="col-md-5">
                        <label for="time" class="form-label"> Ora <span class="text-danger">*</span> </label>
                        <input type="time" id="time" name="time"
                                value="{{ old('time',isset($game?->played_at)
                                    ? $game->played_at->format('H:i')
                                    : '') }}"
                                class="form-control @error('time') is-invalid @enderror" required>
                        @error('time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    @error('played_at')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>


                <div class="row g-3 mb-3">

                    {{-- Casa / Trasferta --}}
                    <div class="col-md-4">
                        <span class="form-label d-block">
                            Campo <span class="text-danger">*</span>
                        </span>

                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input type="radio" name="is_home" id="is_home_true" value="1"
                                @checked( old('is_home', $game->is_home ?? true) == 1)
                                    class="form-check-input @error('is_home') is-invalid @enderror" required>
                                <label class="form-check-label" for="is_home_true"> Casa </label>
                            </div>

                            <div class="form-check">
                                <input type="radio" name="is_home" id="is_home_false" value="0"
                                @checked( old('is_home', $game->is_home ?? true) == 0)
                                    class="form-check-input @error('is_home') is-invalid @enderror">
                                <label class="form-check-label" for="is_home_false"> Trasferta </label>
                            </div>
                        </div>
                        @error('is_home') <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    {{-- Luogo --}}
                    <div class="col-md-8">
                        <label for="location" class="form-label">Luogo</label>
                        <input type="text" id="location" name="location" value="{{ old('location', $game->location ?? '') }}"
                            class="form-control @error('location') is-invalid @enderror"
                            placeholder="Es. Centro Sportivo Bologna FC">
                        @error('location') <div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row g-3 mb-3">

                    {{-- Fase --}}
                    <div class="col-md-6">
                        <label for="phase" class="form-label">Fase</label>
                        <input type="text" id="phase" name="phase" value="{{ old('phase', $game->phase ?? '') }}"
                                class="form-control @error('phase') is-invalid @enderror"
                                placeholder="Es. Andata, Ritorno, Girone A, Semifinale, Finale...">
                        @error('phase')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Stato --}}
                    <div class="col-md-6">
                        <label for="status" class="form-label">Stato <span class="text-danger">*</span></label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="scheduled" @selected(old('status', $game->status ?? 'scheduled') == 'scheduled')>
                                Programmata
                            </option>
                            <option value="played" @selected(old('status', $game->status ?? '') == 'played')>
                                Giocata
                            </option>
                            <option value="to_reschedule" @selected(old('status', $game->status ?? '') == 'to_reschedule')>
                                Da riprogrammare
                            </option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Colonna destra --}}
    <div class="col-12 col-lg-6">

        {{-- Squadre e risultato --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h2 class="h5 fw-bold mb-4">Squadre e risultato</h2>

                <div class="row g-3 align-items-end">

                    {{-- Squadra --}}
                    <div class="col-12 col-lg-4">
                        <label for="team_id" class="form-label">Squadra <span class="text-danger">*</span></label>
                        <select id="team_id" name="team_id" class="form-select @error('team_id') is-invalid @enderror" required >
                            <option value="" disabled @selected(old('team_id', $game->team_id ?? '') == '')>Seleziona una squadra</option>

                            @foreach ($teams as $team)
                                <option value="{{ $team->id }}"
                                    @selected( old('team_id', $game->team_id ?? '') == $team->id )>
                                    {{ $team->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('team_id')<div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Gol squadra --}}
                    <div class="col-6 col-lg-2">
                        <label for="team_score" class="form-label">Gol squadra</label>
                        <input type="number" id="team_score" name="team_score" min="0" max="20"
                                value="{{ old('team_score', $game->team_score ?? '') }}"
                                class="form-control text-center @error('team_score') is-invalid @enderror"
                                @disabled(old('status', $game->status ?? 'scheduled') != 'played')>
                        @error ('team_score')<div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Gol avversario --}}
                    <div class="col-6 col-lg-2">
                        <label for="opponent_score" class="form-label">Gol avversario</label>
                        <input type="number" id="opponent_score" name="opponent_score" min="0" max="20"
                                value="{{ old('opponent_score', $game->opponent_score ?? '') }}"
                                class="form-control text-center @error('opponent_score') is-invalid @enderror"
                                @disabled(old('status', $game->status ?? 'scheduled') != 'played')>
                        @error('opponent_score')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Avversario --}}
                    <div class="col-12 col-lg-4">
                        <label for="opponent_id" class="form-label">Avversario <span class="text-danger">*</span></label>
                        <select id="opponent_id" name="opponent_id" class="form-select @error('opponent_id') is-invalid @enderror" required>
                            <option value="" disabled @selected(old('opponent_id', $game->opponent_id ?? '') == '')>Seleziona un avversario</option>
                            @foreach ($opponents as $opponent)
                                <option value="{{ $opponent->id }}"@selected(old('opponent_id', $game->opponent_id ?? '') == $opponent->id)>
                                    {{ $opponent->name }} - {{ $opponent->category }}
                                </option>
                            @endforeach
                        </select>
                        @error('opponent_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <small class="text-secondary d-block mt-3">
                   Gol disabilitati se la partita non è ancora stata giocata.
                </small>
            </div>
        </div>

        <div class="card border-0 shadow-sm">

            {{-- Note --}}
            <div class="card-body p-4">
                <h2 class="h5 fw-bold mb-4">Note</h2>
                <textarea id="notes" name="notes" rows="6"
                            class="form-control @error('notes') is-invalid @enderror"
                            placeholder="Inserisci eventuali note sulla partita..." >
                            {{ old('notes', $game->notes ?? '') }}
                </textarea>
                @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
</div>

{{-- Submit / Cancel --}}
<div class="card border-0 shadow-sm mt-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-end gap-2">

            <a href="{{ route('admin.games.index') }}" class="btn btn-outline-secondary">Annulla</a>

            <button type="submit" class="btn btn-danger d-inline-flex align-items-center gap-2">
                <i class="bi bi-floppy"></i>
                {{ $buttonText ?? 'Salva partita' }}
            </button>

        </div>
    </div>
</div>


<script> /* Attivo/disattivo gli input dei gol a seconda dell'opzione della select status */
    document.addEventListener('DOMContentLoaded', function (){
        //variabili
        const statusSelect = document.getElementById('status');
        const teamScore = document.getElementById('team_score');
        const opponentScore = document.getElementById('opponent_score');

        //funzione toggle
        function toggleScores() {
            const isPlayed = statusSelect.value == 'played';    //booleano true se select = played
            teamScore.disabled = !isPlayed;     //disabilita se isPlayed è false
            opponentScore.disabled = !isPlayed;

            if (!isPlayed){                 //vuota l'input number o rimane a zero
                teamScore.value = '';
                opponentScore.value = '';
                }
            }

        //Listener on change
        statusSelect.addEventListener('change', toggleScores);
        //eseguila anche al caricamento della pagina
        toggleScores();
    });
</script>

