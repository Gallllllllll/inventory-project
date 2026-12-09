<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="#" id="deleteForm">
                @csrf
                @method('DELETE')
                <div class="modal-body text-center p-4">
                    <div class="modal-icon-danger"><i class="bi bi-trash3"></i></div>
                    <h5 class="modal-title-center" id="deleteModalLabel">Hapus data?</h5>
                    <p class="text-muted mb-0">
                        <strong data-delete-name>data ini</strong> akan dihapus.
                        Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
                <div class="modal-footer justify-content-center border-0 pt-0 pb-4 gap-2">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash3"></i> Ya, hapus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>