<div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="cancelForm" method="POST">
            @csrf
            @method('PUT')

            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="cancelModalLabel">Batalkan Appointment</h5>
                </div>

                <div class="modal-body">
                    <p>Yakin ingin membatalkan appointment ini?</p>

                    <ul class="list-group">
                        <li class="list-group-item">
                            <strong>Pasien:</strong> <span id="cancelPatient"></span>
                        </li>
                        <li class="list-group-item">
                            <strong>Dokter:</strong> <span id="cancelDoctor"></span>
                        </li>
                        <li class="list-group-item">
                            <strong>Tanggal:</strong> <span id="cancelDate"></span>
                        </li>
                    </ul>

                    <div class="mt-3">
                        <label class="form-label">Alasan Pembatalan</label>
                        <textarea name="cancel_reason" class="form-control" rows="3" required></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-danger">Batalkan</button>
                </div>
            </div>
        </form>
    </div>
</div>
