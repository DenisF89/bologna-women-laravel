<!-- Modal -->

@props(['data','prefix'])

    <div class="modal fade" id="staticBackdrop-{{ $data->id }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel-{{ $data->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel-{{ $data->id }}">Conferma Eliminazione</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Stai per eliminare definitivamente <br>
                    @if($prefix == 'teams')la squadra <b>{{ $data->name }}</b>
                    @elseif($prefix == 'players')la calciatrice <b>{{ $data->first_name }} {{ $data->last_name }}</b>
                    @elseif($prefix == 'games')la partita <b>{{ $data->competition }}: {{ $data->team->name }} VS {{ $data->opponent->name }} </b>
                    @endif
                </b>. Tutti i dati relativi saranno cancellati</p>
                <p>Sei sicuro di voler procedere? </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                <form action="{{ route("admin.".$prefix.".destroy", $data) }}" method="POST" >
                    @csrf
                    @method("DELETE")
                    <button type="submit" class="btn btn-danger d-inline-flex align-items-center gap-2">
                        <i class="bi bi-trash"></i>Elimina definitivamente
                    </button>
                </form>
            </div>
            </div>
        </div>
    </div>

