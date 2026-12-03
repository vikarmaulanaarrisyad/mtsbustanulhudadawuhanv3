<x-modal data-backdrop="static" data-keyboard="false" size="modal-md" id="modal-form">
    <div class="modal-header border-0 py-3 px-4 text-white" style="background: linear-gradient(135deg, #0b6e5e 0%, #05352d 100%);">
        <h5 class="modal-title font-weight-bold">
            <i class="fas fa-user-tag mr-2"></i> Konfigurasi Status Siswa
        </h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>

    @method('POST')

    <div class="modal-body p-4" style="background: #f8fafc;">
        <div class="bg-white p-4" style="border-radius: 14px; border: 1px solid #e2e8f0;">
            <div class="form-group mb-0">
                <label class="text-xs font-weight-bold text-muted text-uppercase mb-2 d-block">
                    Nama Status Peserta Didik <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light border-right-0" style="border-radius: 10px 0 0 10px;">
                            <i class="fas fa-tag" style="color: var(--adm-primary);"></i>
                        </span>
                    </div>
                    <input name="student_status_name" type="text" class="form-control border-left-0 font-weight-semibold" style="border-radius: 0 10px 10px 0;" placeholder="Contoh: Aktif / Lulus / Mutasi" autocomplete="off" required>
                </div>
                <small class="text-muted mt-2 d-block">
                    <i class="fas fa-info-circle mr-1"></i> Label status ini akan digunakan secara global pada profil peserta didik.
                </small>
            </div>
        </div>
    </div>

    <x-slot name="footer">
        <button type="button" class="btn btn-adm-outline btn-sm px-4" data-dismiss="modal">Batal</button>
        <button type="button" onclick="submitForm(this.form)" class="btn btn-adm-primary btn-sm px-4" id="submitBtn">
            <i class="fas fa-save mr-1"></i> Simpan Status
        </button>
    </x-slot>
</x-modal>
