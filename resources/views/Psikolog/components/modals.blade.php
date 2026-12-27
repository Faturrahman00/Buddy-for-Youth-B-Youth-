<!-- Modal 1: Catatan Lengkap Konseling -->
<div class="modal-overlay-custom" id="modalCatatanLengkap" role="dialog" aria-modal="true" aria-labelledby="modalCatatanTitle">
  <div class="modal-dialog-box" style="max-width: 680px; max-height: 90vh; display: flex; flex-direction: column;">
    <div class="modal-header-custom" style="background: linear-gradient(135deg, #172C40, #30618C); color: #fff; padding: 18px 24px;">
      <div style="display:flex; align-items:center; gap:10px;">
        <div style="width:38px; height:38px; border-radius:8px; background:rgba(255,255,255,0.15); color:#fff; display:flex; align-items:center; justify-content:center;">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            <polyline points="14 2 14 8 20 8"></polyline>
            <line x1="16" y1="13" x2="8" y2="13"></line>
            <line x1="16" y1="17" x2="8" y2="17"></line>
          </svg>
        </div>
        <div>
          <h3 id="modalCatatanTitle" style="color: #fff; margin: 0; font-size: 17px;">Catatan Lengkap Sesi Konseling</h3>
          <p style="font-size:12px; color:#B9D0E4; margin: 2px 0 0;">Dokumen Resmi Konsultasi Psikologi B-Youth</p>
        </div>
      </div>
      <button type="button" class="modal-close-btn" data-close-modal="modalCatatanLengkap" aria-label="Tutup Modal" style="color: #fff; background: rgba(255,255,255,0.15); border: none; border-radius: 6px; width: 30px; height: 30px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
      </button>
    </div>

    <div class="modal-body-custom" style="overflow-y: auto; padding: 22px 24px; display: flex; flex-direction: column; gap: 16px;">
      <!-- Info Header Box -->
      <div style="background:#F5F8FC; border:1px solid #D5E2EE; border-radius:10px; padding:16px; display:grid; grid-template-columns:1fr 1fr; gap:14px; font-size:13px;">
        <div>
          <span style="font-size:11px; font-weight:800; color:#6B8299; text-transform:uppercase;">Identitas Siswa</span>
          <div style="font-weight:800; color:#172C40; font-size:15px; margin-top: 2px;" id="modalSiswaNama">-</div>
          <div style="font-size:12px; color:#3E5469;" id="modalSiswaSekolah">-</div>
          <div style="font-size:12px; color:var(--c-primary); font-weight: 600; margin-top: 2px;" id="modalSiswaKontak">WA: -</div>
        </div>
        <div style="text-align: right;">
          <div id="modalCatatanStatusBadge" style="margin-bottom: 6px;">
            <span class="status-tag" style="background:#EBFDF2; color:#027A48;">Selesai</span>
          </div>
          <div style="font-weight:700; color:#172C40; font-size: 13.5px;" id="modalSesiTanggal">-</div>
          <div style="font-size:12px; color:var(--c-primary); font-weight:700;" id="modalSesiDurasi">-</div>
        </div>
      </div>

      <!-- Topik Konsultasi / Pengajuan Siswa -->
      <div>
        <label style="font-size:11.5px; font-weight:800; color:#172C40; text-transform:uppercase; letter-spacing:0.04em; display:block; margin-bottom:5px;">Topik Bimbingan / Pengajuan Siswa</label>
        <div style="background:#FFF; border:1.5px solid #E2E8F0; border-radius:8px; padding:12px 14px; font-weight:600; color:#172C40; font-size:13.5px; line-height: 1.5;" id="modalTopikKonseling">-</div>
      </div>

      <!-- Tautan Zoom (Jika Terjadwal) -->
      <div id="modalCatatanZoomWrap" style="display:none; background:#EFF8FF; border:1px solid #B2DDFF; border-radius:8px; padding:12px 14px;">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:10px;">
          <div style="font-size:12.5px; color:#175CD3; font-weight:700;">
            Link Zoom: <a href="#" id="modalCatatanZoomLink" target="_blank" style="color:#175CD3; text-decoration:underline;">Buka Sesi Zoom</a>
          </div>
          <button type="button" class="btn-secondary-link" id="modalBtnCopyZoomPsikolog" style="padding:4px 10px; font-size:11.5px;">Salin Link</button>
        </div>
      </div>

      <!-- Catatan Klinis / Evaluasi Psikolog -->
      <div>
        <label style="font-size:11.5px; font-weight:800; color:#172C40; text-transform:uppercase; letter-spacing:0.04em; display:block; margin-bottom:5px;">Catatan Observasi, Evaluasi Klinis &amp; Rekomendasi</label>
        <div style="background:#F6FEF9; border:1.5px solid #A6F4C5; border-radius:8px; padding:16px; color:#172C40; font-size:14px; line-height:1.65; white-space: pre-line;" id="modalCatatanPsikolog">-</div>
      </div>

      <!-- Alasan Tolak (jika ditolak) -->
      <div id="modalAlasanTolakWrap" style="display:none;">
        <label style="font-size:11.5px; font-weight:800; color:#B42318; text-transform:uppercase; letter-spacing:0.04em; display:block; margin-bottom:5px;">Alasan Penolakan</label>
        <div style="background:#FEF3F2; border:1.5px solid #FECDCA; border-radius:8px; padding:14px; color:#B42318; font-size:13px; line-height:1.5;" id="modalAlasanTolak">-</div>
      </div>
    </div>

    <div class="modal-footer-custom" style="padding: 14px 24px; border-top: 1.5px solid var(--c-border-light); display: flex; justify-content: flex-end; align-items: center;">
      <button type="button" class="btn-primary-action" data-close-modal="modalCatatanLengkap">
        Tutup
      </button>
    </div>
  </div>
</div>

<!-- Modal 1B: Form Selesaikan Konsultasi & Tulis Catatan -->
<div class="modal-overlay-custom" id="modalSelesaiKonsultasi" role="dialog" aria-modal="true" aria-labelledby="modalSelesaiTitle">
  <div class="modal-dialog-box" style="max-width: 600px;">
    <div class="modal-header-custom" style="background: linear-gradient(135deg, #172C40, #027A48); color: #fff; padding: 18px 24px;">
      <div style="display:flex; align-items:center; gap:10px;">
        <div style="width:36px; height:36px; border-radius:8px; background:rgba(255,255,255,0.2); color:#fff; display:flex; align-items:center; justify-content:center;">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
        </div>
        <div>
          <h3 id="modalSelesaiTitle" style="color:#fff; margin:0; font-size:17px;">Selesaikan Sesi Konsultasi</h3>
          <p style="font-size:12px; color:#A6F4C5; margin:2px 0 0;">Simpan catatan observasi bimbingan dan rekomendasi prodi</p>
        </div>
      </div>
      <button type="button" class="modal-close-btn" data-close-modal="modalSelesaiKonsultasi" aria-label="Tutup Modal" style="color: #fff; background: rgba(255,255,255,0.15); border: none; border-radius: 6px; width: 30px; height: 30px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
      </button>
    </div>

    <form id="formSelesaiKonsultasi" method="POST">
      @csrf
      @method('PUT')
      <div class="modal-body-custom" style="padding: 20px 24px; display: flex; flex-direction: column; gap: 14px;">
        <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 12px 14px;">
          <div style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase;">Informasi Sesi Siswa</div>
          <div style="font-weight: 800; color: var(--c-text-heading); font-size: 14.5px;" id="modalSelesaiSiswaNama">-</div>
          <div style="font-size: 12px; color: var(--c-text-muted);" id="modalSelesaiMeta">-</div>
        </div>

        <!-- Topik Pembahasan Siswa -->
        <div style="background: #FFF; border: 1.5px solid #E2E8F0; border-radius: 8px; padding: 12px 14px;">
          <div style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; margin-bottom: 3px;">Topik Pembahasan yang Diajukan Siswa:</div>
          <div style="font-weight: 600; color: #172C40; font-size: 13.5px; line-height: 1.4;" id="modalSelesaiTopikSiswa">-</div>
        </div>

        <div>
          <label style="font-size: 12.5px; font-weight: 800; color: var(--c-text-heading); display: block; margin-bottom: 6px;">
            Catatan Observasi, Evaluasi Klinis, &amp; Rekomendasi Program Studi
          </label>
          <textarea name="catatan_evaluasi" id="modalSelesaiInputCatatan" rows="5" required
            placeholder="Tuliskan hasil evaluasi bimbingan, rekomendasi program studi tervalidasi, serta arahan tindak lanjut akademik untuk siswa..."
            style="width: 100%; padding: 12px 14px; border: 1.5px solid var(--c-border); border-radius: 8px; font-size: 13.5px; line-height: 1.5; font-family: inherit; resize: vertical; box-sizing: border-box;"></textarea>
          <div style="font-size: 11.5px; color: var(--c-text-muted); margin-top: 4px;">
            Catatan evaluasi ini akan tersimpan permanen di arsip riwayat dan dapat ditinjau oleh siswa di portal mereka.
          </div>
        </div>
      </div>

      <div class="modal-footer-custom" style="padding: 14px 24px; border-top: 1.5px solid var(--c-border-light); display: flex; justify-content: flex-end; gap: 10px;">
        <button type="button" class="btn-secondary-link" data-close-modal="modalSelesaiKonsultasi">Batal</button>
        <button type="submit" class="btn-primary-action" style="background: #027A48; border-color: #027A48; padding: 9px 18px; font-weight: 700;">
          Simpan &amp; Tandai Selesai
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Modal 2: Konfirmasi Logout -->
@include('components.modal-logout', ['guard' => 'psikolog', 'userFallback' => 'Psikolog'])

<!-- Modal 3: Edit Jadwal Konsultasi & Tautan Zoom -->
<div class="modal-overlay-custom" id="modalEditJadwal" role="dialog" aria-modal="true" aria-labelledby="modalEditJadwalTitle">
  <div class="modal-dialog-box" style="max-width: 580px;">
    <div class="modal-header-custom" style="background: linear-gradient(135deg, #172C40, #30618C); color: #fff; padding: 18px 24px;">
      <div style="display:flex; align-items:center; gap:10px;">
        <div style="width:36px; height:36px; border-radius:8px; background:rgba(255,255,255,0.2); color:#fff; display:flex; align-items:center; justify-content:center;">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
          </svg>
        </div>
        <div>
          <h3 id="modalEditJadwalTitle" style="color:#fff; margin:0; font-size:17px;">Edit Jadwal Konsultasi</h3>
          <p style="font-size:12px; color:#B9D0E4; margin:2px 0 0;">Ubah waktu sesi atau cantumkan tautan Zoom</p>
        </div>
      </div>
      <button type="button" class="modal-close-btn" data-close-modal="modalEditJadwal" aria-label="Tutup Modal" style="color: #fff; background: rgba(255,255,255,0.15); border: none; border-radius: 6px; width: 30px; height: 30px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
      </button>
    </div>

    <form id="formEditJadwal" method="POST">
      @csrf
      @method('PUT')
      <div class="modal-body-custom" style="padding: 20px 24px; display: flex; flex-direction: column; gap: 14px;">
        <!-- Status Banner (Jika ada siswa) -->
        <div id="modalEditJadwalStatusBox" style="display:none; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 12px 14px;">
          <div style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase;">Status Sesi</div>
          <div style="font-weight: 800; color: var(--c-text-heading); font-size: 14px;" id="modalEditJadwalStatusText">-</div>
          <div style="font-size: 12px; color: var(--c-text-muted); margin-top: 2px;" id="modalEditJadwalStatusDesc">-</div>
        </div>

        <div>
          <label class="form-label" style="font-weight:700; font-size:12.5px; display:block; margin-bottom:5px;">Tanggal Konsultasi</label>
          <input type="date" id="modalEditTanggalKonsultasi" name="tanggal_konsultasi" class="form-input" min="{{ date('Y-m-d') }}" required style="width:100%; padding:9px 12px; border:1.5px solid var(--c-border); border-radius:8px;">
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
          <div>
            <label class="form-label" style="font-weight:700; font-size:12.5px; display:block; margin-bottom:5px;">Waktu Mulai</label>
            <input type="time" id="modalEditWaktuMulai" name="waktu_mulai" class="form-input" required style="width:100%; padding:9px 12px; border:1.5px solid var(--c-border); border-radius:8px;">
          </div>
          <div>
            <label class="form-label" style="font-weight:700; font-size:12.5px; display:block; margin-bottom:5px;">Waktu Selesai</label>
            <input type="time" id="modalEditWaktuSelesai" name="waktu_selesai" class="form-input" required style="width:100%; padding:9px 12px; border:1.5px solid var(--c-border); border-radius:8px;">
          </div>
        </div>

        <div>
          <label class="form-label" style="font-weight:700; font-size:12.5px; display:block; margin-bottom:5px;">
            Tautan Pertemuan Zoom <span style="font-weight:normal; color:var(--c-text-muted); font-size:11.5px;">(Opsional)</span>
          </label>
          <input type="url" id="modalEditLinkZoom" name="link_zoom" class="form-input" placeholder="https://zoom.us/j/..." style="width:100%; padding:9px 12px; border:1.5px solid var(--c-border); border-radius:8px;">
          <div style="font-size:11.5px; color:var(--c-text-muted); margin-top:4px;">
            Masukkan atau perbarui tautan Zoom untuk sesi ini. Jika sebelumnya belum diisi, Anda dapat mencantumkannya di sini atau saat memverifikasi pengajuan siswa.
          </div>
        </div>
      </div>

      <div class="modal-footer-custom" style="padding: 14px 24px; border-top: 1.5px solid var(--c-border-light); display: flex; justify-content: flex-end; gap: 10px;">
        <button type="button" class="btn-secondary-link" data-close-modal="modalEditJadwal">Batal</button>
        <button type="submit" class="btn-primary-action" style="padding: 9px 18px; font-weight: 700;">
          Simpan Perubahan
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Modal 4: Verifikasi & Setujui Booking Siswa -->
<div class="modal-overlay-custom" id="modalSetujuiBooking" role="dialog" aria-modal="true" aria-labelledby="modalSetujuiTitle">
  <div class="modal-dialog-box" style="max-width: 580px;">
    <div class="modal-header-custom" style="background: linear-gradient(135deg, #172C40, #027A48); color: #fff; padding: 18px 24px;">
      <div style="display:flex; align-items:center; gap:10px;">
        <div style="width:36px; height:36px; border-radius:8px; background:rgba(255,255,255,0.2); color:#fff; display:flex; align-items:center; justify-content:center;">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
        </div>
        <div>
          <h3 id="modalSetujuiTitle" style="color:#fff; margin:0; font-size:17px;">Verifikasi &amp; Setujui Booking</h3>
          <p style="font-size:12px; color:#A6F4C5; margin:2px 0 0;">Konfirmasi sesi bimbingan bersama siswa</p>
        </div>
      </div>
      <button type="button" class="modal-close-btn" data-close-modal="modalSetujuiBooking" aria-label="Tutup Modal" style="color: #fff; background: rgba(255,255,255,0.15); border: none; border-radius: 6px; width: 30px; height: 30px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
      </button>
    </div>

    <form id="formSetujuiBooking" method="POST">
      @csrf
      @method('PUT')
      <div class="modal-body-custom" style="padding: 20px 24px; display: flex; flex-direction: column; gap: 14px;">
        <!-- Info Siswa & Waktu -->
        <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 12px 14px;">
          <div style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase;">Informasi Pengajuan Siswa</div>
          <div style="font-weight: 800; color: var(--c-text-heading); font-size: 14.5px; margin-top:2px;" id="modalSetujuiSiswaNama">-</div>
          <div style="font-size: 12px; color: var(--c-text-muted);" id="modalSetujuiSiswaMeta">-</div>
          <div style="font-size: 12.5px; color: var(--c-primary); font-weight:700; margin-top:4px;" id="modalSetujuiJadwalMeta">-</div>
        </div>

        <!-- Catatan Siswa -->
        <div>
          <label style="font-size: 11.5px; font-weight: 800; color: #64748B; text-transform: uppercase; display: block; margin-bottom: 4px;">Topik Bimbingan Siswa</label>
          <div style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 6px; padding: 10px 12px; font-size: 13px; color: var(--c-text-body);" id="modalSetujuiCatatanSiswa">-</div>
        </div>

        <!-- Banner Kondisi Link Zoom (Kosong vs Sudah Ada) -->
        <div id="modalSetujuiAlertEmpty" style="display:none; background:#FFF9E6; border:1.5px solid #FCE49E; border-radius:8px; padding:12px 14px;">
          <div style="display:flex; align-items:flex-start; gap:8px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#B48200" stroke-width="2" style="flex-shrink:0; margin-top:2px;"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
            <div>
              <strong style="color:#7A5400; font-size:13px; display:block; margin-bottom:2px;">Tautan Zoom Belum Dicantumkan</strong>
              <span style="color:#7A5400; font-size:12px; line-height:1.4;">Jadwal ini belum memiliki tautan Zoom pertemuan. Anda <strong>wajib mencantumkan link Zoom</strong> terlebih dahulu agar dapat memverifikasi dan menyetujui sesi ini. Siswa akan menerima tautan ini untuk mengikuti sesi konsultasi.</span>
            </div>
          </div>
        </div>

        <div id="modalSetujuiAlertFilled" style="display:none; background:#EFF8FF; border:1.5px solid #B2DDFF; border-radius:8px; padding:12px 14px;">
          <div style="display:flex; align-items:flex-start; gap:8px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#175CD3" stroke-width="2" style="flex-shrink:0; margin-top:2px;"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            <div>
              <strong style="color:#175CD3; font-size:13px; display:block; margin-bottom:2px;">Tautan Zoom Sudah Tersedia</strong>
              <span style="color:#175CD3; font-size:12px; line-height:1.4;">Tautan Zoom telah dicantumkan sebelumnya. Anda dapat langsung menyetujui jadwal atau mengubah tautan di bawah ini jika diperlukan.</span>
            </div>
          </div>
        </div>

        <!-- Input Zoom -->
        <div>
          <label style="font-size: 12.5px; font-weight: 800; color: var(--c-text-heading); display: block; margin-bottom: 6px;">
            Tautan Rapat Zoom <span id="modalSetujuiZoomBadgeWajib" style="color:#B42318; font-weight:800;">*</span>
          </label>
          <input type="url" name="link_zoom" id="modalSetujuiInputZoom" class="form-input"
            placeholder="https://zoom.us/j/..."
            style="width: 100%; padding: 10px 12px; border: 1.5px solid var(--c-border); border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
          <div id="modalSetujuiZoomHelp" style="font-size: 11.5px; color: var(--c-text-muted); margin-top: 4px;">
            Format URL lengkap, contoh: https://zoom.us/j/1234567890 atau https://us04web.zoom.us/j/...
          </div>
        </div>
      </div>

      <div class="modal-footer-custom" style="padding: 14px 24px; border-top: 1.5px solid var(--c-border-light); display: flex; justify-content: flex-end; gap: 10px;">
        <button type="button" class="btn-secondary-link" data-close-modal="modalSetujuiBooking">Batal</button>
        <button type="submit" class="btn-primary-action" style="background: #027A48; border-color: #027A48; padding: 9px 18px; font-weight: 700;">
          Setujui &amp; Konfirmasi Sesi
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Modal 5: Tolak Pengajuan Booking Siswa -->
@once
<style>
  .tolak-preset-list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }
  .tolak-preset-btn {
    border: 1.5px solid var(--c-border, #D5E2EE);
    background: #FFFFFF;
    color: var(--c-text-body, #3E5469);
    border-radius: 8px;
    padding: 7px 12px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    text-align: left;
    line-height: 1.35;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
  }
  .tolak-preset-btn:hover {
    border-color: #FDA29B;
    background: #FFFBFB;
    color: #B42318;
  }
  .tolak-preset-btn.active {
    border-color: #F04438;
    background: #FEF3F2;
    color: #B42318;
    font-weight: 700;
  }
</style>
@endonce
<div class="modal-overlay-custom" id="modalTolakBooking" role="dialog" aria-modal="true" aria-labelledby="modalTolakTitle">
  <div class="modal-dialog-box" style="max-width: 580px;">
    <div class="modal-header-custom" style="background: linear-gradient(135deg, #7F1D1D, #B42318); color: #fff; padding: 18px 24px;">
      <div style="display:flex; align-items:center; gap:10px;">
        <div style="width:36px; height:36px; border-radius:8px; background:rgba(255,255,255,0.2); color:#fff; display:flex; align-items:center; justify-content:center;">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
        </div>
        <div>
          <h3 id="modalTolakTitle" style="color:#fff; margin:0; font-size:17px;">Tolak Pengajuan Booking</h3>
          <p style="font-size:12px; color:#FECDCA; margin:2px 0 0;">Pilih atau tuliskan alasan penolakan yang jelas untuk siswa</p>
        </div>
      </div>
      <button type="button" class="modal-close-btn" data-close-modal="modalTolakBooking" aria-label="Tutup Modal" style="color: #fff; background: rgba(255,255,255,0.15); border: none; border-radius: 6px; width: 30px; height: 30px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
      </button>
    </div>

    <form id="formTolakBooking" method="POST" data-loading-text="Menyimpan penolakan...">
      @csrf
      @method('PUT')
      <div class="modal-body-custom" style="padding: 20px 24px; display: flex; flex-direction: column; gap: 14px;">
        <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 12px 14px;">
          <div style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase;">Informasi Pengajuan Siswa</div>
          <div style="font-weight: 800; color: var(--c-text-heading); font-size: 14.5px; margin-top:2px;" id="modalTolakSiswaNama">-</div>
          <div style="font-size: 12px; color: var(--c-text-muted);" id="modalTolakSiswaMeta">-</div>
          <div style="font-size: 12.5px; color: var(--c-primary); font-weight:700; margin-top:4px;" id="modalTolakJadwalMeta">-</div>
        </div>

        <div>
          <label style="font-size: 11.5px; font-weight: 800; color: #64748B; text-transform: uppercase; display: block; margin-bottom: 4px;">Topik Bimbingan Siswa</label>
          <div style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 6px; padding: 10px 12px; font-size: 13px; color: var(--c-text-body);" id="modalTolakCatatanSiswa">-</div>
        </div>

        <div>
          <label style="font-size: 12.5px; font-weight: 800; color: var(--c-text-heading); display: block; margin-bottom: 6px;">
            Pilihan Alasan Penolakan
          </label>
          <div class="tolak-preset-list" id="tolakPresetList">
            <button type="button" class="tolak-preset-btn" data-reason="Jadwal bertabrakan dengan agenda atau sesi konseling lain.">Jadwal bertabrakan dengan agenda lain</button>
            <button type="button" class="tolak-preset-btn" data-reason="Psikolog berhalangan hadir pada tanggal dan jam yang dipilih.">Psikolog berhalangan hadir</button>
            <button type="button" class="tolak-preset-btn" data-reason="Kuota bimbingan pada waktu tersebut sudah penuh.">Kuota bimbingan sudah penuh</button>
            <button type="button" class="tolak-preset-btn" data-reason="Silakan ajukan ulang pada slot jadwal lain yang tersedia.">Ajukan ulang pada slot lain</button>
            <button type="button" class="tolak-preset-btn" data-custom="1">Tulis Alasan Lainnya...</button>
          </div>
        </div>

        <div>
          <label for="modalTolakInputAlasan" style="font-size: 12.5px; font-weight: 800; color: var(--c-text-heading); display: block; margin-bottom: 6px;">
            Alasan Penolakan untuk Siswa <span style="color:#B42318; font-weight:800;">*</span>
          </label>
          <textarea name="alasan_tolak" id="modalTolakInputAlasan" rows="4" required minlength="5" maxlength="1000"
            placeholder="Pilih salah satu alasan di atas atau tuliskan alasan penolakan secara spesifik (minimal 5 karakter)..."
            style="width: 100%; padding: 12px 14px; border: 1.5px solid var(--c-border); border-radius: 8px; font-size: 13.5px; line-height: 1.5; font-family: inherit; resize: vertical; box-sizing: border-box;"></textarea>
          <div style="font-size: 11.5px; color: var(--c-text-muted); margin-top: 4px;">
            Alasan ini akan tersimpan di database dan ditampilkan kepada siswa pada halaman Riwayat Konsultasi.
          </div>
        </div>
      </div>

      <div class="modal-footer-custom" style="padding: 14px 24px; border-top: 1.5px solid var(--c-border-light); display: flex; justify-content: flex-end; gap: 10px;">
        <button type="button" class="btn-secondary-link" data-close-modal="modalTolakBooking">Batal</button>
        <button type="submit" class="btn-primary-action" style="background: #B42318; border-color: #B42318; padding: 9px 18px; font-weight: 700;">
          Tolak Pengajuan
        </button>
      </div>
    </form>
  </div>
</div>
