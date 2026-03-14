@props(['id', 'url', 'message' => 'Êtes-vous sûr de vouloir supprimer cet élément ?'])

<div class="modal fade" id="confirmDelete{{ $id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 15px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Confirmation de suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4">
                <div class="text-center mb-3">
                    <i class="bi bi-exclamation-octagon text-danger display-4"></i>
                </div>
                <p class="text-center mb-0 px-3 text-muted">
                    {{ $message }}
                </p>
            </div>
            <div class="modal-footer border-0 pt-0 justify-content-center pb-4">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                <form action="{{ $url }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger rounded-pill px-4 shadow-sm">Supprimer définitivement</button>
                </form>
            </div>
        </div>
    </div>
</div>
