{{-- Modern Announcement Create/Edit Modal --}}
<div class="modal fade" id="modal-form" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <form action="" method="post" class="w-100">
            @csrf
            @method('post')
            <input type="hidden" name="id" id="id">

            <div class="modal-content border-0" style="border-radius: 20px; overflow: hidden; box-shadow: 0 24px 60px rgba(15, 23, 42, 0.22);">
                <div class="modal-header text-white border-0 py-3 px-4" style="background: linear-gradient(135deg, var(--adm-darker), var(--adm-primary));">
                    <h5 class="modal-title font-weight-bold text-white mb-0">
                        <i class="fas fa-bullhorn mr-2 text-warning"></i>
                        <span class="modal-title-text">Buat Pengumuman Baru</span>
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body p-4" style="background: #f8fafc;">
                    <div class="form-group mb-3">
                        <label for="title" class="small font-weight-bold text-dark">
                            Judul Pengumuman <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="title"
                               id="title"
                               class="form-control"
                               style="border-radius: 11px; height: 46px; font-weight: 600; border: 1.5px solid #e2e8f0;"
                               placeholder="Contoh: Jadwal Penilaian Akhir Semester Genap"
                               required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="type" class="small font-weight-bold text-dark">
                                Target Audiens <span class="text-danger">*</span>
                            </label>
                            <select name="type" id="type" class="form-control" style="border-radius: 11px; height: 46px; font-weight: 600; border: 1.5px solid #e2e8f0;" required>
                                <option value="Umum">Umum (Semua Pengguna)</option>
                                <option value="Guru">Khusus Guru &amp; Staf</option>
                                <option value="Siswa">Khusus Siswa &amp; Wali</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="is_active" class="small font-weight-bold text-dark">
                                Status Publikasi <span class="text-danger">*</span>
                            </label>
                            <select name="is_active" id="is_active" class="form-control" style="border-radius: 11px; height: 46px; font-weight: 600; border: 1.5px solid #e2e8f0;">
                                <option value="1">Aktif (Terbitkan Segera)</option>
                                <option value="0">Draf (Simpan Tanpa Tayang)</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label for="content" class="small font-weight-bold text-dark">
                            Isi Pengumuman <span class="text-danger">*</span>
                        </label>
                        <textarea name="content"
                                  id="content"
                                  rows="7"
                                  class="form-control"
                                  style="border-radius: 12px; padding: 14px 16px; border: 1.5px solid #e2e8f0; line-height: 1.65;"
                                  placeholder="Tuliskan isi pengumuman secara lengkap dan jelas..."
                                  required></textarea>
                        <div class="mt-2 p-2 px-3 rounded-lg small d-flex align-items-center" style="background: var(--adm-soft); color: var(--adm-deep); gap: 8px;">
                            <i class="fas fa-info-circle"></i>
                            <span>Mendukung tag HTML dasar seperti <code>&lt;b&gt;tebal&lt;/b&gt;</code>, <code>&lt;i&gt;miring&lt;/i&gt;</code>, dan <code>&lt;br&gt;</code> untuk baris baru.</span>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-white border-top py-3 px-4">
                    <button type="button" class="btn btn-light border rounded-pill px-4 font-weight-bold" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn text-white rounded-pill px-4 font-weight-bold" style="background: var(--adm-primary); box-shadow: 0 6px 16px rgba(11,110,94,0.24);">
                        <i class="fas fa-paper-plane mr-2"></i> Simpan &amp; Siarkan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
