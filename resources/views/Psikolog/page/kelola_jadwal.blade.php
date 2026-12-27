<!-- Halaman Kelola Jadwal Konsultasi -->
@extends('Psikolog.layout.app', [
    'title' => 'Kelola Jadwal Konsultasi — Buddy For Youth (B-Youth)',
    'pageTitle' => 'Kelola Jadwal Konsultasi',
    'active' => 'jadwal'
])

@section('content')

<!-- =========================================================================
     SUMMARY STATS GRID (MATCHING SISWA PORTAL)
     ========================================================================= -->
<div class="stats-summary-grid">
  <!-- 1. Slot Tersedia -->
  <div class="stat-summary-card">
    <div class="stat-icon-wrapper green">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
        <line x1="16" y1="2" x2="16" y2="6"></line>
        <line x1="8" y1="2" x2="8" y2="6"></line>
        <line x1="3" y1="10" x2="21" y2="10"></line>
      </svg>
    </div>
    <div class="stat-summary-info">
      <div class="stat-val">{{ $totalTersedia ?? 0 }} Slot</div>
      <div class="stat-label">Slot Tersedia</div>
    </div>
  </div>

  <!-- 2. Sesi Disetujui -->
  <div class="stat-summary-card">
    <div class="stat-icon-wrapper blue">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
        <polyline points="22 4 12 14.01 9 11.01"></polyline>
      </svg>
    </div>
    <div class="stat-summary-info">
      <div class="stat-val">{{ $totalDisetujui ?? 0 }} Sesi</div>
      <div class="stat-label">Sesi Terkonfirmasi</div>
    </div>
  </div>

  <!-- 3. Pengajuan Menunggu -->
  <div class="stat-summary-card">
    <div class="stat-icon-wrapper amber">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"></circle>
        <polyline points="12 6 12 12 16 14"></polyline>
      </svg>
    </div>
    <div class="stat-summary-info">
      <div class="stat-val">{{ $totalMenunggu ?? 0 }} Pengajuan</div>
      <div class="stat-label">Menunggu Verifikasi</div>
    </div>
  </div>

  <!-- 4. Total Slot Terpublikasi -->
  <div class="stat-summary-card">
    <div class="stat-icon-wrapper purple">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
        <path d="M2 17l10 5 10-5"></path>
        <path d="M2 12l10 5 10-5"></path>
      </svg>
    </div>
    <div class="stat-summary-info">
      <div class="stat-val">{{ $totalSlot ?? 0 }} Slot</div>
      <div class="stat-label">Total Slot Jadwal</div>
    </div>
  </div>
</div>

<!-- =========================================================================
     SUBTABS NAVIGATION
     ========================================================================= -->
<div class="subtabs-bar">
  <button type="button" class="tab-btn active" data-tab-target="tabPanelKelolaJadwal">
    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
      <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
      <line x1="16" y1="2" x2="16" y2="6"></line>
      <line x1="8" y1="2" x2="8" y2="6"></line>
      <line x1="3" y1="10" x2="21" y2="10"></line>
    </svg>
    <span>Daftar Slot Jadwal ({{ $totalSlot ?? 0 }})</span>
  </button>

  <button type="button" class="tab-btn" data-tab-target="tabPanelPengajuan">
    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
      <polyline points="14 2 14 8 20 8"></polyline>
      <line x1="12" y1="18" x2="12" y2="12"></line>
      <line x1="9" y1="15" x2="15" y2="15"></line>
    </svg>
    <span>Pengajuan Booking Siswa</span>
    @if(($totalMenunggu ?? 0) > 0)
      <span class="tab-badge" style="background:#F04438; color:#fff;" title="{{ $totalMenunggu }} Permintaan Menunggu">{{ $totalMenunggu }}</span>
    @endif
  </button>
</div>

<!-- =========================================================================
     TAB PANEL 1: KELOLA JADWAL
     ========================================================================= -->
<div class="tab-content-panel" id="tabPanelKelolaJadwal">
  <div class="jadwal-two-columns">

    <!-- LEFT COLUMN: KALENDER INTERAKTIF & FORM BUKA SLOT -->
    <div class="jadwal-left-col">

      <!-- KALENDER INTERAKTIF JADWAL (UKURAN LEBIH BESAR, KONSISTEN) -->
      <div class="psikolog-card">
        <div class="card-header-wrap" style="display:flex; justify-content:space-between; align-items:center;">
          <div class="card-title-group">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--c-primary)" stroke-width="2.2">
              <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
              <line x1="16" y1="2" x2="16" y2="6"></line>
              <line x1="8" y1="2" x2="8" y2="6"></line>
              <line x1="3" y1="10" x2="21" y2="10"></line>
            </svg>
            <span class="card-title-text" id="calMonthTitle" style="font-size:16px; font-weight:800; color:var(--c-text-heading); text-transform:none; letter-spacing:normal;">-</span>
          </div>
          <div class="calendar-nav-arrows" style="display:flex; gap:6px; align-items:center;">
            <button type="button" class="btn-arrow-calendar" id="btnCalPrev" title="Bulan Sebelumnya" aria-label="Bulan Sebelumnya">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
            </button>
            <button type="button" class="btn-arrow-calendar" id="btnCalToday" title="Lompat ke Hari Ini" style="width:auto; height:34px; padding:0 12px; font-size:12px; font-weight:700;">
              Hari Ini
            </button>
            <button type="button" class="btn-arrow-calendar" id="btnCalNext" title="Bulan Berikutnya" aria-label="Bulan Berikutnya">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </button>
          </div>
        </div>

        <div class="card-body-content">
          <!-- Weekdays Header Row -->
          <div class="calendar-grid-table" style="margin-bottom:6px;">
            <div class="cal-day-header">Sen</div>
            <div class="cal-day-header">Sel</div>
            <div class="cal-day-header">Rab</div>
            <div class="cal-day-header">Kam</div>
            <div class="cal-day-header">Jum</div>
            <div class="cal-day-header">Sab</div>
            <div class="cal-day-header">Min</div>
          </div>

          <!-- Dynamic Days Grid -->
          <div class="calendar-grid-table" id="calendarDaysGrid">
            <!-- Dinamis di-render via JavaScript -->
          </div>

          <!-- Legend Bar (Tanpa "Lihat Semua Jadwal" link) -->
          <div class="calendar-legend-bar" style="margin-top:16px; padding-top:14px; border-top:1px solid var(--c-border-light); display:flex; align-items:center; justify-content:center; gap:20px; font-size:12px; color:var(--c-text-muted);">
            <span class="legend-item" style="display:inline-flex; align-items:center; gap:6px;">
              <span class="cal-dot available"></span> Tersedia
            </span>
            <span class="legend-item" style="display:inline-flex; align-items:center; gap:6px;">
              <span class="cal-dot approved"></span> Disetujui
            </span>
            <span class="legend-item" style="display:inline-flex; align-items:center; gap:6px;">
              <span class="cal-dot pending"></span> Menunggu
            </span>
          </div>
        </div>
      </div>

      <!-- FORM BUAT SLOT BARU -->
      <div class="psikolog-card psikolog-card-grow">
        <div class="card-header-wrap">
          <div class="card-title-group">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--c-primary)" stroke-width="2.2">
              <line x1="12" y1="5" x2="12" y2="19"></line>
              <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            <span class="card-title-text">Buka Slot Konsultasi Baru</span>
          </div>
        </div>

        <div class="card-body-content">
          <form action="{{ route('psikolog.jadwal.store') }}" method="POST" id="formBukaSlot" style="display:flex; flex-direction:column; gap:14px;">
            @csrf
            <div>
              <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:5px;">
                <label class="form-label" style="font-weight:700; font-size:12.5px; margin:0;">Tanggal Konsultasi</label>
                <span id="labelSinkronKalender" style="font-size:11px; color:var(--c-primary); font-weight:600;">(Sinkron kalender)</span>
              </div>
              <input type="date" id="inputTanggalKonsultasi" name="tanggal_konsultasi" class="form-input" min="{{ date('Y-m-d') }}" value="{{ old('tanggal_konsultasi', date('Y-m-d')) }}" required style="width:100%; padding:9px 12px; border:1.5px solid var(--c-border); border-radius:8px;">
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
              <div>
                <label class="form-label" style="font-weight:700; font-size:12.5px; display:block; margin-bottom:5px;">Waktu Mulai</label>
                <input type="time" id="inputWaktuMulai" name="waktu_mulai" class="form-input" value="{{ old('waktu_mulai', '09:00') }}" required style="width:100%; padding:9px 12px; border:1.5px solid var(--c-border); border-radius:8px;">
              </div>
              <div>
                <label class="form-label" style="font-weight:700; font-size:12.5px; display:block; margin-bottom:5px;">Waktu Selesai</label>
                <input type="time" id="inputWaktuSelesai" name="waktu_selesai" class="form-input" value="{{ old('waktu_selesai', '10:00') }}" required style="width:100%; padding:9px 12px; border:1.5px solid var(--c-border); border-radius:8px;">
              </div>
            </div>

            <div>
              <label class="form-label" style="font-weight:700; font-size:12.5px; display:block; margin-bottom:5px;">Tautan Zoom Sesi (Opsional)</label>
              <input type="url" name="link_zoom" class="form-input" maxlength="255" value="{{ old('link_zoom') }}" placeholder="https://zoom.us/j/..." style="width:100%; padding:9px 12px; border:1.5px solid var(--c-border); border-radius:8px;">
              <div style="font-size:11px; color:var(--c-text-muted); margin-top:3px;">Opsional. Dapat diisi sekarang, nanti melalui edit jadwal, atau saat memverifikasi pengajuan siswa.</div>
            </div>

            <button type="submit" class="btn-primary-action" style="width:100%; justify-content:center; padding:11px; font-weight:700; margin-top:6px;">
              + Publikasikan Slot
            </button>
          </form>
        </div>
      </div>

    </div>

    <!-- RIGHT COLUMN: LIST SLOT AKTIF -->
    <div class="psikolog-card jadwal-slots-card" id="slotListCard">
      <div class="card-header-wrap">
        <div class="card-title-group">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--c-primary)" stroke-width="2.2">
            <polyline points="9 11 12 14 22 4"></polyline>
            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
          </svg>
          <span class="card-title-text">Slot Jadwal Terpublikasi</span>
          <span class="tab-badge" id="totalSlotCountBadge">{{ $totalSlot ?? 0 }} Slot</span>
          
          <!-- Indikator Filter Tanggal Kalender (Klik untuk batalkan filter tanggal) -->
          <span id="activeFilterBadge" class="filter-chip-date" style="display:none;" title="Klik untuk menghapus filter tanggal kalender">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            <span id="filterDateLabel">Semua</span>
            <span class="chip-close-icon">&times;</span>
          </span>
        </div>

        <!-- Search & Filter Controls (Unified Design System) -->
        <div class="slot-toolbar-controls">
          <div class="table-search-box slot-search-box">
            <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
              <circle cx="11" cy="11" r="8"></circle>
              <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <input type="text" id="inputSearchSlot" class="table-search-input" placeholder="Cari jam / siswa...">
          </div>

          <div class="table-filter-group slot-filter-group">
            <select class="table-filter-select" id="selectFilterStatusSlot">
              <option value="all">Semua Status</option>
              <option value="tersedia">Tersedia</option>
              <option value="disetujui">Disetujui</option>
              <option value="menunggu">Menunggu</option>
              <option value="ditolak">Ditolak</option>
              <option value="selesai">Selesai</option>
            </select>
          </div>
        </div>
      </div>

      <div class="card-body-content">
        <!-- Empty state when calendar date has no slots -->
        <div id="noSlotsForDate" style="display:none; text-align:center; padding:36px 16px; background:#F8FAFC; border:1.5px dashed #CBD5E1; border-radius:12px; margin-bottom:12px;">
          <div style="width:44px; height:44px; border-radius:50%; background:#E0F2FE; color:#0284C7; display:flex; align-items:center; justify-content:center; margin:0 auto 12px;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
          </div>
          <div style="font-size:14.5px; font-weight:700; color:var(--c-text-heading); margin-bottom:4px;">Tidak Ada Jadwal pada Tanggal Ini</div>
          <p style="font-size:13px; color:var(--c-text-muted); margin:0 0 14px;">Belum ada slot konsultasi pada <span id="emptyDateLabel" style="font-weight:700; color:var(--c-primary);">-</span>.</p>
          <button type="button" class="btn-primary-action" id="btnQuickAddSlot" style="padding:8px 16px; font-size:12.5px; margin:0 auto;">
            + Buka Slot pada Tanggal Ini
          </button>
          <div id="emptyDatePastNotice" style="display:none; font-size:13px; color:#DC2626; font-weight:600; padding:10px 14px; background:#FEF2F2; border:1px solid #FEE2E2; border-radius:8px; max-width:420px; margin:0 auto;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="display:inline-block; vertical-align:text-bottom; margin-right:4px;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            Tanggal ini sudah lewat. Slot jadwal hanya dapat dibuat untuk hari ini atau hari mendatang.
          </div>
        </div>

        <!-- Empty state when search or status filter has no match -->
        <div id="noSlotsFiltered" style="display:none; text-align:center; padding:36px 16px; background:#F8FAFC; border:1.5px dashed #CBD5E1; border-radius:12px; margin-bottom:12px;">
          <div style="font-size:14.5px; font-weight:700; color:var(--c-text-heading); margin-bottom:4px;">Tidak Ada Slot yang Cocok</div>
          <p style="font-size:13px; color:var(--c-text-muted); margin:0;">Tidak ditemukan slot jadwal konsultasi yang sesuai dengan pencarian atau filter status terpilih.</p>
        </div>

        <div class="slot-items-list" id="slotItemsContainer">
          @forelse($allSlots as $slot)
            @php
              $tgl = \Carbon\Carbon::parse($slot->tanggal_konsultasi);
              $status = $slot->status_booking;
            @endphp
            <div class="slot-card-item" data-tanggal="{{ $tgl->format('Y-m-d') }}" data-slot-status="{{ $status }}" data-searchable="{{ $tgl->format('Y-m-d') }} {{ substr($slot->waktu_mulai, 0, 5) }} {{ substr($slot->waktu_selesai, 0, 5) }} {{ $slot->siswa->nama ?? '' }} {{ $slot->siswa->sekolah ?? '' }} {{ $slot->link_zoom ?? '' }} {{ $status }}">
              <div class="slot-card-top">
                <div class="slot-date-badge">
                  <span class="day-txt">{{ $tgl->translatedFormat('D') }}</span>
                  <span class="date-txt">{{ $tgl->format('d M') }}</span>
                </div>
                <div class="slot-detail-meta">
                  <div class="slot-meta-header">
                    <span class="slot-time-text">{{ substr($slot->waktu_mulai, 0, 5) }} - {{ substr($slot->waktu_selesai, 0, 5) }} WIB</span>
                    @if($status === 'tersedia')
                      <span class="status-tag tersedia">Tersedia</span>
                    @elseif($status === 'disetujui')
                      <span class="status-tag disetujui">Disetujui</span>
                    @elseif($status === 'menunggu')
                      <span class="status-tag pending">Menunggu Siswa</span>
                    @elseif($status === 'selesai')
                      <span class="status-tag selesai">Selesai</span>
                    @elseif($status === 'ditolak')
                      <span class="status-tag ditolak">Ditolak</span>
                    @else
                      <span class="status-tag">{{ ucfirst($status) }}</span>
                    @endif
                  </div>
                  @if($slot->siswa)
                    <div class="slot-student-info" style="margin-bottom: 3px;">
                      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                      <span><strong>{{ $slot->siswa->nama }}</strong> ({{ $slot->siswa->sekolah ?? 'Sekolah' }})</span>
                    </div>
                    @if($slot->link_zoom)
                      <div class="slot-zoom-info">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
                        <span class="zoom-link-text">{{ $slot->link_zoom }}</span>
                      </div>
                    @else
                      <div class="slot-empty-info" style="color:#D97706; font-size:12px;">⚠️ Link Zoom belum dicantumkan</div>
                    @endif
                  @elseif($slot->link_zoom)
                    <div class="slot-zoom-info">
                      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
                      <span class="zoom-link-text">{{ $slot->link_zoom }}</span>
                    </div>
                  @else
                    <div class="slot-empty-info">Slot terbuka untuk bimbingan siswa &bull; <span style="color:#D97706; font-size:11.5px; font-weight:600;">(Belum ada link Zoom — lengkapi agar siswa bisa booking)</span></div>
                  @endif
                </div>
              </div>

              <div class="slot-actions-group">
                @if($slot->siswa)
                  @php
                    $slotPayload = [
                        'id' => '#KNS-' . str_pad($slot->id_konsultasi, 2, '0', STR_PAD_LEFT),
                        'tanggal' => $tgl->translatedFormat('l, d F Y'),
                        'waktu' => substr($slot->waktu_mulai, 0, 5) . ' - ' . substr($slot->waktu_selesai, 0, 5) . ' WIB',
                        'durasi' => '60 Menit',
                        'siswa_nama' => $slot->siswa->nama ?? 'Siswa',
                        'siswa_sekolah' => $slot->siswa->sekolah ?? 'Sekolah Tidak Terdata',
                        'siswa_kelas' => $slot->siswa->kelas ?? 'Kelas Siswa',
                        'siswa_telepon' => $slot->siswa->no_telepon ?? 'Belum ada kontak WA',
                        'status' => $status,
                        'link_zoom' => $slot->link_zoom ?? '',
                        'topik_pembahasan' => $slot->topik_pembahasan ?? $slot->catatan ?? '',
                        'catatan_evaluasi' => $slot->catatan_evaluasi ?? '',
                        'alasan_tolak' => $slot->alasan_tolak ?? '',
                    ];
                  @endphp
                  <button type="button" class="btn-slot-action outline btn-open-detail-psikolog"
                    data-detail="{{ json_encode($slotPayload) }}"
                    title="Lihat Detail & Catatan Sesi">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                    <span>Detail</span>
                  </button>
                @endif

                @if($slot->link_zoom)
                  <button type="button" class="btn-slot-action outline" onclick="navigator.clipboard.writeText('{{ $slot->link_zoom }}'); alert('Tautan Zoom berhasil disalin!');" title="Salin Tautan Zoom">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                    <span>Salin Zoom</span>
                  </button>
                @endif

                @if(!in_array($status, ['disetujui', 'ditolak', 'selesai']))
                  <button type="button" class="btn-slot-action outline btn-trigger-edit-jadwal"
                    data-id="{{ $slot->id_konsultasi }}"
                    data-tanggal="{{ $tgl->format('Y-m-d') }}"
                    data-waktu-mulai="{{ substr($slot->waktu_mulai, 0, 5) }}"
                    data-waktu-selesai="{{ substr($slot->waktu_selesai, 0, 5) }}"
                    data-link-zoom="{{ $slot->link_zoom ?? '' }}"
                    data-status="{{ $status }}"
                    data-siswa="{{ $slot->siswa->nama ?? '' }}"
                    title="Edit Jadwal & Link Zoom">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                    <span>Edit</span>
                  </button>
                @endif

                @if($status === 'disetujui')
                  @php
                    $tglStr = $tgl->format('Y-m-d');
                    $mulaiStr = substr($slot->waktu_mulai, 0, 8);
                    $jadwalMulaiCarbon = \Carbon\Carbon::parse("{$tglStr} {$mulaiStr}");
                    $sudahMulai = now()->gte($jadwalMulaiCarbon);
                  @endphp

                  @if($sudahMulai)
                    <button type="button" class="btn-slot-action success btn-trigger-selesai"
                      data-id="{{ $slot->id_konsultasi }}"
                      data-siswa="{{ $slot->siswa->nama ?? 'Siswa' }}"
                      data-meta="{{ $tgl->translatedFormat('l, d F Y') }} • {{ substr($slot->waktu_mulai, 0, 5) }} - {{ substr($slot->waktu_selesai, 0, 5) }} WIB"
                      data-topik="{{ $slot->topik_pembahasan ?? $slot->catatan ?? '' }}"
                      data-evaluasi="{{ $slot->catatan_evaluasi ?? '' }}">
                      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                      <span>Tandai Selesai</span>
                    </button>
                  @else
                    <button type="button" class="btn-slot-action outline btn-jadwal-belum-mulai"
                      style="color:#64748B; border-color:#CBD5E1; background:#F8FAFC; cursor:not-allowed;"
                      data-jadwal="{{ $jadwalMulaiCarbon->locale('id')->translatedFormat('l, d F Y') }} pukul {{ substr($slot->waktu_mulai, 0, 5) }} WIB"
                      title="Sesi bimbingan belum dapat diselesaikan sebelum jadwal dimulai">
                      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                      <span>Belum Mulai</span>
                    </button>
                  @endif
                @endif

                @if($status === 'tersedia')
                  <form action="{{ route('psikolog.jadwal.destroy', $slot->id_konsultasi) }}" method="POST" style="display:inline; margin:0;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus slot ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-slot-action danger">
                      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                      <span>Hapus</span>
                    </button>
                  </form>
                @endif
              </div>
            </div>
          @empty
            <div style="text-align:center; padding:36px 16px; color:var(--c-text-muted);">
              <div style="font-size:14px; font-weight:700; color:var(--c-text-heading); margin-bottom:4px;">Belum Ada Slot Terbuka</div>
              <p style="font-size:13px; margin:0;">Gunakan formulir di sebelah kiri untuk mempublikasikan slot konsultasi pertama Anda.</p>
            </div>
          @endforelse
        </div>
      </div>

      <div class="slot-pagination-footer" id="slotPaginationFooter" style="display:none;">
        <div class="pagination-info" id="slotPaginationInfo"></div>
        <div class="pagination-nav" id="slotPaginationNav"></div>
      </div>
    </div>

  </div>
</div>

<!-- =========================================================================
     TAB PANEL 2: PENGAJUAN BOOKING SISWA
     ========================================================================= -->
<div class="tab-content-panel" id="tabPanelPengajuan" style="display:none;">
  <div class="psikolog-card">
    <div class="card-header-wrap">
      <div class="card-title-group">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--c-primary)" stroke-width="2.2">
          <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
          <polyline points="14 2 14 8 20 8"></polyline>
        </svg>
        <span class="card-title-text">Daftar Pengajuan Bimbingan Siswa (Menunggu Verifikasi)</span>
      </div>
    </div>

    <div class="card-body-content">
      @forelse($pengajuanList as $pengajuan)
        @php
          $siswaNama = $pengajuan->siswa->nama ?? 'Siswa';
          $ini = strtoupper(substr($siswaNama, 0, 2));
        @endphp
        <div style="border:1.5px solid #FCE49E; background:#FFFDF5; border-radius:12px; padding:18px; margin-bottom:16px;">
          <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap;">
            <div style="display:flex; align-items:center; gap:12px;">
              <div style="width:44px; height:44px; border-radius:50%; background:#30618C; color:#fff; font-weight:800; font-size:15px; display:flex; align-items:center; justify-content:center;">
                {{ $ini }}
              </div>
              <div>
                <h4 style="margin:0 0 3px; font-size:15px; font-weight:800; color:var(--c-text-heading);">{{ $siswaNama }}</h4>
                <div style="font-size:12.5px; color:var(--c-text-muted);">
                  {{ $pengajuan->siswa->sekolah ?? 'Sekolah' }} • {{ $pengajuan->siswa->kelas ?? 'Kelas' }} • WA: {{ $pengajuan->siswa->no_telepon ?? 'Belum ada' }}
                </div>
              </div>
            </div>

            <div style="text-align:right;">
              <div style="font-weight:700; font-size:13.5px; color:var(--c-primary);">
                {{ \Carbon\Carbon::parse($pengajuan->tanggal_konsultasi)->translatedFormat('l, d F Y') }}
              </div>
              <div style="font-size:12px; color:var(--c-text-muted);">
                {{ substr($pengajuan->waktu_mulai, 0, 5) }} - {{ substr($pengajuan->waktu_selesai, 0, 5) }} WIB
              </div>
            </div>
          </div>

          <div style="background:#fff; border:1px solid #E2E8F0; border-radius:8px; padding:12px 14px; margin:14px 0 10px;">
            <div style="font-size:11px; font-weight:700; text-transform:uppercase; color:var(--c-text-muted); margin-bottom:3px;">Topik Pembahasan Siswa:</div>
            <div style="font-size:13px; color:var(--c-text-body); line-height:1.4;">{{ $pengajuan->topik_pembahasan ?? $pengajuan->catatan ?? 'Siswa ingin berkonsultasi mengenai pertimbangan pemilihan program studi.' }}</div>
          </div>

          <!-- Indikator Ketersediaan Link Zoom pada Pengajuan -->
          @if(!empty($pengajuan->link_zoom))
            <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:14px; background:#EFF8FF; border:1px solid #B2DDFF; border-radius:8px; padding:9px 12px; flex-wrap:wrap;">
              <div style="display:flex; align-items:center; gap:8px; font-size:12.5px; color:#175CD3;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
                <span><strong>Tautan Zoom:</strong> <a href="{{ $pengajuan->link_zoom }}" target="_blank" style="color:#175CD3; text-decoration:underline;">{{ $pengajuan->link_zoom }}</a></span>
              </div>
              <span style="font-size:11.5px; color:#175CD3; font-weight:700; background:#D1E9FF; padding:2px 8px; border-radius:4px;">Tautan Siap</span>
            </div>
          @else
            <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:14px; background:#FFF9E6; border:1px solid #FCE49E; border-radius:8px; padding:9px 12px; flex-wrap:wrap;">
              <div style="display:flex; align-items:center; gap:8px; font-size:12.5px; color:#7A5400;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#B48200" stroke-width="2.2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                <span><strong>Tautan Zoom Belum Dicantumkan:</strong> Anda wajib memasukkan tautan Zoom saat verifikasi booking ini.</span>
              </div>
              <span style="font-size:11.5px; color:#7A5400; font-weight:700; background:#FEF08A; padding:2px 8px; border-radius:4px;">Wajib Input Zoom</span>
            </div>
          @endif

          <div style="display:flex; justify-content:flex-end; gap:10px;">
            <!-- Button Tolak Booking -->
            <button type="button" class="btn-secondary-link btn-trigger-tolak-booking"
              data-id="{{ $pengajuan->id_konsultasi }}"
              data-siswa="{{ $siswaNama }}"
              data-sekolah="{{ $pengajuan->siswa->sekolah ?? 'Sekolah Siswa' }} • {{ $pengajuan->siswa->kelas ?? 'Kelas' }}"
              data-tanggal="{{ \Carbon\Carbon::parse($pengajuan->tanggal_konsultasi)->translatedFormat('l, d F Y') }}"
              data-waktu="{{ substr($pengajuan->waktu_mulai, 0, 5) }} - {{ substr($pengajuan->waktu_selesai, 0, 5) }} WIB"
              data-catatan="{{ $pengajuan->topik_pembahasan ?? $pengajuan->catatan ?? 'Pengajuan konsultasi minat bakat dan rekomendasi program studi.' }}"
              style="color:#B42318; border-color:#FECDCA; padding:8px 16px;">
              Tolak
            </button>

            <!-- Button Verifikasi & Setujui -->
            <button type="button" class="btn-primary-action btn-trigger-setujui-booking"
              data-id="{{ $pengajuan->id_konsultasi }}"
              data-siswa="{{ $siswaNama }}"
              data-sekolah="{{ $pengajuan->siswa->sekolah ?? 'Sekolah Siswa' }} • {{ $pengajuan->siswa->kelas ?? 'Kelas' }}"
              data-telepon="{{ $pengajuan->siswa->no_telepon ?? '-' }}"
              data-tanggal="{{ \Carbon\Carbon::parse($pengajuan->tanggal_konsultasi)->translatedFormat('l, d F Y') }}"
              data-waktu="{{ substr($pengajuan->waktu_mulai, 0, 5) }} - {{ substr($pengajuan->waktu_selesai, 0, 5) }} WIB"
              data-catatan="{{ $pengajuan->topik_pembahasan ?? $pengajuan->catatan ?? 'Pengajuan konsultasi minat bakat dan rekomendasi program studi.' }}"
              data-link-zoom="{{ $pengajuan->link_zoom ?? '' }}"
              style="padding:8px 18px; font-weight:700;">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
              <span>Verifikasi &amp; Setujui</span>
            </button>
          </div>
        </div>
      @empty
        <div style="text-align:center; padding:36px; color:var(--c-text-muted);">
          <div style="font-size:14.5px; font-weight:700; color:var(--c-text-heading); margin-bottom:4px;">Tidak Ada Pengajuan Menunggu</div>
          <p style="font-size:13px; margin:0;">Semua pengajuan booking dari siswa telah diverifikasi.</p>
        </div>
      @endforelse
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
  // Tab Switcher
  document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
      document.querySelectorAll('.tab-content-panel').forEach(p => p.style.display = 'none');

      btn.classList.add('active');
      const target = document.getElementById(btn.getAttribute('data-tab-target'));
      if (target) target.style.display = 'block';
    });
  });

  // =========================================================================
  // INTERACTIVE CALENDAR & SCHEDULE FILTER SYSTEM
  // =========================================================================
  const allSlotsData = @json($allSlots);

  const monthNamesIndo = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
  ];
  const dayNamesIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

  // Map slots by date YYYY-MM-DD
  const slotsMap = {};
  allSlotsData.forEach(slot => {
    if (!slot.tanggal_konsultasi) return;
    const dateStr = slot.tanggal_konsultasi.substring(0, 10);
    if (!slotsMap[dateStr]) {
      slotsMap[dateStr] = [];
    }
    slotsMap[dateStr].push(slot);
  });

  // Calendar State (sinkron dengan zona waktu server)
  const todayIsoStr = @json(now()->toDateString());
  const todayParts = todayIsoStr.split('-').map(n => parseInt(n, 10));
  const todayYear = todayParts[0];
  const todayMonth = todayParts[1] - 1; // 0-indexed
  const todayDate = todayParts[2];

  let viewYear = todayYear;
  let viewMonth = todayMonth;
  let selectedDate = null; // null = show all slots
  const SLOTS_PER_PAGE = 4;
  let currentSlotPage = 1;

  function formatIsoDate(d) {
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${y}-${m}-${day}`;
  }

  function formatIndoDate(isoStr) {
    if (!isoStr) return '';
    const parts = isoStr.split('-');
    const y = parseInt(parts[0], 10);
    const m = parseInt(parts[1], 10) - 1;
    const d = parseInt(parts[2], 10);
    const dateObj = new Date(y, m, d);
    const dayName = dayNamesIndo[dateObj.getDay()];
    const monthName = monthNamesIndo[m];
    return `${dayName}, ${d} ${monthName} ${y}`;
  }

  function renderCalendar(year, month) {
    const monthTitle = document.getElementById('calMonthTitle');
    const daysGrid = document.getElementById('calendarDaysGrid');
    if (!daysGrid) return;

    if (monthTitle) {
      monthTitle.textContent = `${monthNamesIndo[month]} ${year}`;
    }

    daysGrid.innerHTML = '';

    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const prevMonthDays = new Date(year, month, 0).getDate();
    const firstDayIndex = new Date(year, month, 1).getDay(); // 0 = Sunday
    // Monday-first offset
    const startOffset = (firstDayIndex + 6) % 7;

    // 1. Previous month padding cells
    for (let p = startOffset - 1; p >= 0; p--) {
      const pDay = prevMonthDays - p;
      const pDate = new Date(year, month - 1, pDay);
      const iso = formatIsoDate(pDate);
      const cell = createDayCell(pDay, iso, true);
      daysGrid.appendChild(cell);
    }

    // 2. Current month days
    for (let d = 1; d <= daysInMonth; d++) {
      const cDate = new Date(year, month, d);
      const iso = formatIsoDate(cDate);
      const cell = createDayCell(d, iso, false);
      daysGrid.appendChild(cell);
    }

    // 3. Next month padding cells
    const totalRendered = startOffset + daysInMonth;
    const remaining = (7 - (totalRendered % 7)) % 7;
    for (let n = 1; n <= remaining; n++) {
      const nDate = new Date(year, month + 1, n);
      const iso = formatIsoDate(nDate);
      const cell = createDayCell(n, iso, true);
      daysGrid.appendChild(cell);
    }
  }

  function createDayCell(dayNum, isoStr, isOtherMonth) {
    const cell = document.createElement('div');
    cell.className = 'cal-day-cell';
    cell.setAttribute('data-date', isoStr);

    if (isOtherMonth) {
      cell.classList.add('other-month');
    }
    if (isoStr === todayIsoStr) {
      cell.classList.add('today');
    }
    if (isoStr < todayIsoStr) {
      cell.classList.add('past-date');
    }
    if (selectedDate && isoStr === selectedDate) {
      cell.classList.add('selected');
    }

    const numSpan = document.createElement('span');
    numSpan.textContent = dayNum;
    cell.appendChild(numSpan);

    const dateSlots = slotsMap[isoStr] || [];
    if (dateSlots.length > 0) {
      cell.classList.add('has-slots');
      const dotsRow = document.createElement('div');
      dotsRow.className = 'cal-dots-row';

      const hasAvailable = dateSlots.some(s => s.status_booking === 'tersedia');
      const hasApproved  = dateSlots.some(s => s.status_booking === 'disetujui');
      const hasPending   = dateSlots.some(s => s.status_booking === 'menunggu');
      const hasCompleted = dateSlots.some(s => s.status_booking === 'selesai');

      if (hasAvailable) {
        const dot = document.createElement('span');
        dot.className = 'cal-dot available';
        dot.title = 'Ada slot tersedia';
        dotsRow.appendChild(dot);
      }
      if (hasApproved) {
        const dot = document.createElement('span');
        dot.className = 'cal-dot approved';
        dot.title = 'Ada sesi disetujui';
        dotsRow.appendChild(dot);
      }
      if (hasPending) {
        const dot = document.createElement('span');
        dot.className = 'cal-dot pending';
        dot.title = 'Ada pengajuan menunggu';
        dotsRow.appendChild(dot);
      }
      if (hasCompleted && !hasAvailable && !hasApproved && !hasPending) {
        const dot = document.createElement('span');
        dot.className = 'cal-dot completed';
        dot.title = 'Sesi telah selesai';
        dotsRow.appendChild(dot);
      }

      cell.appendChild(dotsRow);

      const desc = [];
      if (hasAvailable) desc.push('Tersedia');
      if (hasApproved) desc.push('Disetujui');
      if (hasPending) desc.push('Menunggu');
      if (hasCompleted) desc.push('Selesai');
      cell.title = `${formatIndoDate(isoStr)}: ${dateSlots.length} jadwal (${desc.join(', ')})`;
    } else {
      cell.title = formatIndoDate(isoStr);
    }

    cell.addEventListener('click', () => {
      const parts = isoStr.split('-');
      const targetYear = parseInt(parts[0], 10);
      const targetMonth = parseInt(parts[1], 10) - 1;

      if (targetYear !== viewYear || targetMonth !== viewMonth) {
        viewYear = targetYear;
        viewMonth = targetMonth;
        renderCalendar(viewYear, viewMonth);
      }

      // Jika tanggal yang sama diklik lagi, toggle/batalkan seleksi tanggal
      if (selectedDate === isoStr) {
        resetDateFilter();
        return;
      }

      handleDateSelect(isoStr);
    });

    return cell;
  }

  function handleDateSelect(isoStr) {
    selectedDate = isoStr;

    // Highlight active cell
    document.querySelectorAll('#calendarDaysGrid .cal-day-cell').forEach(c => {
      if (c.getAttribute('data-date') === isoStr) {
        c.classList.add('selected');
      } else {
        c.classList.remove('selected');
      }
    });

    // Sync "Buka Slot Baru" date input if >= today
    const inputDate = document.getElementById('inputTanggalKonsultasi');
    if (inputDate && isoStr >= todayIsoStr) {
      inputDate.value = isoStr;
    }

    // Filter slots on the right column
    filterSlotsUnified(true);
  }

  function renderSlotPagination(totalMatched, totalPages, startIdx, endIdx) {
    const footer = document.getElementById('slotPaginationFooter');
    const infoEl = document.getElementById('slotPaginationInfo');
    const navEl = document.getElementById('slotPaginationNav');
    if (!footer || !infoEl || !navEl) return;

    if (totalMatched === 0) {
      footer.style.display = 'none';
      return;
    }

    footer.style.display = 'flex';
    const firstItem = startIdx + 1;
    const lastItem = Math.min(endIdx, totalMatched);
    infoEl.innerHTML = `Menampilkan <strong>${firstItem} - ${lastItem}</strong> dari <strong>${totalMatched}</strong> slot`;

    navEl.innerHTML = '';
    if (totalPages <= 1) {
      return;
    }

    const createBtn = (html, page, disabled = false, isActive = false, ariaLabel = '') => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'pagination-btn' + (isActive ? ' active' : '');
      btn.innerHTML = html;
      btn.disabled = disabled;
      if (ariaLabel) btn.setAttribute('aria-label', ariaLabel);
      if (!disabled && page !== null) {
        btn.addEventListener('click', () => {
          currentSlotPage = page;
          filterSlotsUnified(false);
        });
      }
      return btn;
    };

    // Prev button
    navEl.appendChild(
      createBtn(
        '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="15 18 9 12 15 6"></polyline></svg>',
        currentSlotPage - 1,
        currentSlotPage === 1,
        false,
        'Halaman Sebelumnya'
      )
    );

    // Page numbers with ellipsis when totalPages > 5
    const pagesToShow = [];
    for (let p = 1; p <= totalPages; p++) {
      if (p === 1 || p === totalPages || (p >= currentSlotPage - 1 && p <= currentSlotPage + 1)) {
        pagesToShow.push(p);
      } else if (pagesToShow[pagesToShow.length - 1] !== '...') {
        pagesToShow.push('...');
      }
    }

    pagesToShow.forEach(p => {
      if (p === '...') {
        const dots = document.createElement('span');
        dots.className = 'pagination-btn dots';
        dots.textContent = '...';
        navEl.appendChild(dots);
      } else {
        navEl.appendChild(createBtn(String(p), p, false, p === currentSlotPage, `Halaman ${p}`));
      }
    });

    // Next button
    navEl.appendChild(
      createBtn(
        '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="9 18 15 12 9 6"></polyline></svg>',
        currentSlotPage + 1,
        currentSlotPage === totalPages,
        false,
        'Halaman Selanjutnya'
      )
    );
  }

  function filterSlotsUnified(resetPage = true) {
    if (resetPage) {
      currentSlotPage = 1;
    }

    const slotCards = document.querySelectorAll('.slot-card-item');
    const noSlotsBox = document.getElementById('noSlotsForDate');
    const noSlotsFiltered = document.getElementById('noSlotsFiltered');
    const filterBadge = document.getElementById('activeFilterBadge');
    const filterDateLabel = document.getElementById('filterDateLabel');
    const emptyDateLabel = document.getElementById('emptyDateLabel');
    const totalSlotCountBadge = document.getElementById('totalSlotCountBadge');

    const searchVal = (document.getElementById('inputSearchSlot')?.value || '').toLowerCase().trim();
    const statusVal = document.getElementById('selectFilterStatusSlot')?.value || 'all';

    const matchedCards = [];
    let dateTotalCount = 0;

    slotCards.forEach(card => {
      const cardDate = card.getAttribute('data-tanggal');
      const cardStatus = card.getAttribute('data-slot-status');
      const cardSearchable = (card.getAttribute('data-searchable') || '').toLowerCase();

      const matchDate = !selectedDate || (cardDate === selectedDate);
      if (selectedDate && cardDate === selectedDate) {
        dateTotalCount++;
      }

      const matchStatus = (statusVal === 'all') || (cardStatus === statusVal);
      const matchSearch = !searchVal || cardSearchable.includes(searchVal);

      if (matchDate && matchStatus && matchSearch) {
        matchedCards.push(card);
      }

      card.classList.add('filter-hidden');
      card.style.setProperty('display', 'none', 'important');
    });

    const matchCount = matchedCards.length;
    const totalPages = Math.max(1, Math.ceil(matchCount / SLOTS_PER_PAGE));
    currentSlotPage = Math.min(Math.max(1, currentSlotPage), totalPages);
    const startIdx = (currentSlotPage - 1) * SLOTS_PER_PAGE;
    const endIdx = startIdx + SLOTS_PER_PAGE;

    matchedCards.slice(startIdx, endIdx).forEach(card => {
      card.classList.remove('filter-hidden');
      card.style.removeProperty('display');
      card.style.setProperty('display', 'flex', 'important');
    });

    if (totalSlotCountBadge) {
      totalSlotCountBadge.textContent = `${matchCount} Slot`;
    }

    renderSlotPagination(matchCount, totalPages, startIdx, endIdx);

    if (selectedDate) {
      const formattedDate = formatIndoDate(selectedDate);
      if (filterBadge && filterDateLabel) {
        filterDateLabel.textContent = `${formattedDate} (${dateTotalCount} Slot)`;
        filterBadge.style.display = 'inline-flex';
      }
      if (emptyDateLabel) emptyDateLabel.textContent = formattedDate;

      if (dateTotalCount === 0) {
        if (noSlotsBox) noSlotsBox.style.display = 'block';
        if (noSlotsFiltered) noSlotsFiltered.style.display = 'none';

        const quickAddBtn = document.getElementById('btnQuickAddSlot');
        const emptyPastNotice = document.getElementById('emptyDatePastNotice');
        if (selectedDate < todayIsoStr) {
          if (quickAddBtn) quickAddBtn.style.display = 'none';
          if (emptyPastNotice) emptyPastNotice.style.display = 'block';
        } else {
          if (quickAddBtn) quickAddBtn.style.display = 'inline-flex';
          if (emptyPastNotice) emptyPastNotice.style.display = 'none';
        }
      } else if (matchCount === 0) {
        if (noSlotsBox) noSlotsBox.style.display = 'none';
        if (noSlotsFiltered) noSlotsFiltered.style.display = 'block';
      } else {
        if (noSlotsBox) noSlotsBox.style.display = 'none';
        if (noSlotsFiltered) noSlotsFiltered.style.display = 'none';
      }
    } else {
      if (filterBadge) filterBadge.style.display = 'none';
      if (noSlotsBox) noSlotsBox.style.display = 'none';

      if (matchCount === 0 && slotCards.length > 0) {
        if (noSlotsFiltered) noSlotsFiltered.style.display = 'block';
      } else {
        if (noSlotsFiltered) noSlotsFiltered.style.display = 'none';
      }
    }
  }

  function resetDateFilter() {
    selectedDate = null;
    document.querySelectorAll('#calendarDaysGrid .cal-day-cell').forEach(c => c.classList.remove('selected'));
    filterSlotsUnified(true);
  }

  // Search & Status Filter Listeners (Real-time JS)
  document.getElementById('inputSearchSlot')?.addEventListener('input', () => filterSlotsUnified(true));
  document.getElementById('selectFilterStatusSlot')?.addEventListener('change', () => filterSlotsUnified(true));
  document.getElementById('activeFilterBadge')?.addEventListener('click', resetDateFilter);

  // Calendar Navigation Listeners
  document.getElementById('btnCalPrev')?.addEventListener('click', () => {
    viewMonth--;
    if (viewMonth < 0) {
      viewMonth = 11;
      viewYear--;
    }
    renderCalendar(viewYear, viewMonth);
  });

  document.getElementById('btnCalNext')?.addEventListener('click', () => {
    viewMonth++;
    if (viewMonth > 11) {
      viewMonth = 0;
      viewYear++;
    }
    renderCalendar(viewYear, viewMonth);
  });

  document.getElementById('btnCalToday')?.addEventListener('click', () => {
    viewYear = todayYear;
    viewMonth = todayMonth;
    renderCalendar(viewYear, viewMonth);
    handleDateSelect(todayIsoStr);
  });

  document.getElementById('btnQuickAddSlot')?.addEventListener('click', () => {
    const inputDate = document.getElementById('inputTanggalKonsultasi');
    const inputStart = document.getElementById('inputWaktuMulai');
    if (selectedDate && inputDate && selectedDate >= todayIsoStr) {
      inputDate.value = selectedDate;
    }
    if (inputStart) {
      inputStart.focus();
      inputStart.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
  });

  function notifySlotValidation(title, text, focusEl) {
    if (typeof window.hideGlassLoading === 'function') {
      window.hideGlassLoading();
    }
    if (typeof window.byouthAlert === 'function') {
      window.byouthAlert({ title, text, icon: 'warning' }).then(() => {
        if (focusEl && typeof focusEl.focus === 'function') {
          focusEl.focus();
        }
      });
    } else {
      alert(text);
      if (focusEl && typeof focusEl.focus === 'function') {
        focusEl.focus();
      }
    }
  }

  function validateSlotDateTime(dateInput, startInput, endInput, pastDateMessage) {
    if (!dateInput || !dateInput.value) return true;

    if (dateInput.value < todayIsoStr) {
      dateInput.value = todayIsoStr;
      notifySlotValidation('Tanggal Tidak Valid', pastDateMessage, dateInput);
      return false;
    }

    if (dateInput.value === todayIsoStr && startInput && startInput.value) {
      const now = new Date();
      const currentHours = String(now.getHours()).padStart(2, '0');
      const currentMins = String(now.getMinutes()).padStart(2, '0');
      const currentTime = `${currentHours}:${currentMins}`;
      if (startInput.value < currentTime) {
        notifySlotValidation(
          'Jam Jadwal Sudah Terlewat',
          `Waktu mulai (${startInput.value}) tidak boleh menggunakan jam yang sudah lewat hari ini (jam sekarang: ${currentTime} WIB).`,
          startInput
        );
        return false;
      }
    }

    if (startInput && endInput && startInput.value && endInput.value && endInput.value <= startInput.value) {
      notifySlotValidation('Waktu Tidak Valid', 'Waktu selesai harus lebih akhir dari waktu mulai.', endInput);
      return false;
    }

    return true;
  }

  // Sync date input change back to calendar & validate against past dates
  document.getElementById('inputTanggalKonsultasi')?.addEventListener('change', (e) => {
    const val = e.target.value;
    if (val && val < todayIsoStr) {
      e.target.value = todayIsoStr;
      notifySlotValidation('Tanggal Tidak Valid', 'Tidak dapat memilih tanggal konsultasi di hari yang sudah lewat.', e.target);
      return;
    }
    if (val) {
      const parts = val.split('-');
      viewYear = parseInt(parts[0], 10);
      viewMonth = parseInt(parts[1], 10) - 1;
      renderCalendar(viewYear, viewMonth);
      handleDateSelect(val);
    }
  });

  // Client-side validation on formBukaSlot submit (mencegah jadwal di hari/jam yang sudah lewat)
  const formBukaSlot = document.getElementById('formBukaSlot');
  if (formBukaSlot) {
    formBukaSlot.addEventListener('submit', function(e) {
      const ok = validateSlotDateTime(
        document.getElementById('inputTanggalKonsultasi'),
        document.getElementById('inputWaktuMulai'),
        document.getElementById('inputWaktuSelesai'),
        'Tidak dapat menambahkan jadwal pada hari yang sudah lewat.'
      );
      if (!ok) {
        e.preventDefault();
        return false;
      }
    });
  }

  // Client-side validation on formEditJadwal submit
  const formEditJadwal = document.getElementById('formEditJadwal');
  if (formEditJadwal) {
    formEditJadwal.addEventListener('submit', function(e) {
      const ok = validateSlotDateTime(
        document.getElementById('modalEditTanggalKonsultasi'),
        document.getElementById('modalEditWaktuMulai'),
        document.getElementById('modalEditWaktuSelesai'),
        'Tanggal konsultasi tidak boleh di hari yang sudah lewat.'
      );
      if (!ok) {
        e.preventDefault();
        return false;
      }
    });
  }

  // Initial render
  renderCalendar(viewYear, viewMonth);
  filterSlotsUnified(true);

  // Modal Selesai Konsultasi Trigger
  const modalSelesai = document.getElementById('modalSelesaiKonsultasi');
  const formSelesai = document.getElementById('formSelesaiKonsultasi');
  const elSelesaiNama = document.getElementById('modalSelesaiSiswaNama');
  const elSelesaiMeta = document.getElementById('modalSelesaiMeta');
  const elSelesaiTopik = document.getElementById('modalSelesaiTopikSiswa');
  const elSelesaiCatatan = document.getElementById('modalSelesaiInputCatatan');

  document.querySelectorAll('.btn-trigger-selesai').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const id = btn.getAttribute('data-id');
      const siswa = btn.getAttribute('data-siswa') || 'Siswa';
      const meta = btn.getAttribute('data-meta') || '-';
      const topik = btn.getAttribute('data-topik') || '-';
      const evaluasi = btn.getAttribute('data-evaluasi') || '';

      if (formSelesai) {
        formSelesai.action = `{{ url('/psikolog/jadwal') }}/${id}/selesai`;
      }
      if (elSelesaiNama) elSelesaiNama.textContent = siswa;
      if (elSelesaiMeta) elSelesaiMeta.textContent = meta;
      if (elSelesaiTopik) elSelesaiTopik.textContent = topik;
      if (elSelesaiCatatan) elSelesaiCatatan.value = evaluasi;

      if (modalSelesai) {
        modalSelesai.classList.add('active');
        document.body.style.overflow = 'hidden';
      }
    });
  });

  // Handler Klik Tombol Belum Mulai (Pemberitahuan Waktu Jadwal Belum Tiba)
  document.querySelectorAll('.btn-jadwal-belum-mulai').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const jadwal = btn.getAttribute('data-jadwal') || 'jadwal yang ditentukan';
      alert(`Sesi konsultasi belum dapat diselesaikan karena jadwal bimbingan belum dimulai (${jadwal}). Anda baru dapat menandai selesai dan menulis catatan evaluasi setelah sesi berlangsung.`);
    });
  });

  // Modal Detail & Catatan Lengkap Handler
  const modalDetail = document.getElementById('modalCatatanLengkap');
  const elSiswaNama = document.getElementById('modalSiswaNama');
  const elSiswaSekolah = document.getElementById('modalSiswaSekolah');
  const elSiswaKontak = document.getElementById('modalSiswaKontak');
  const elStatusBadge = document.getElementById('modalCatatanStatusBadge');
  const elSesiTanggal = document.getElementById('modalSesiTanggal');
  const elSesiDurasi = document.getElementById('modalSesiDurasi');
  const elTopik = document.getElementById('modalTopikKonseling');
  const elCatatan = document.getElementById('modalCatatanPsikolog');
  const elZoomWrap = document.getElementById('modalCatatanZoomWrap');
  const elZoomLink = document.getElementById('modalCatatanZoomLink');
  const elBtnCopyZoom = document.getElementById('modalBtnCopyZoomPsikolog');
  const elTolakWrap = document.getElementById('modalAlasanTolakWrap');
  const elTolak = document.getElementById('modalAlasanTolak');

  let currentZoom = '';

  document.querySelectorAll('.btn-open-detail-psikolog').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      let data = {};
      try {
        const raw = btn.getAttribute('data-detail');
        if (raw) data = JSON.parse(raw);
      } catch (err) {
        console.warn('Gagal membaca detail:', err);
      }

      const nama = data.siswa_nama || 'Siswa';
      const sekolah = `${data.siswa_sekolah || '-'} • ${data.siswa_kelas || '-'}`;
      const kontak = `WA: ${data.siswa_telepon || '-'}`;
      const tgl = data.tanggal || '-';
      const durasi = `${data.waktu || '-'} (${data.durasi || '60 Menit'})`;
      const status = data.status || 'selesai';
      const topik = data.topik_pembahasan || data.catatan || '';
      const evaluasi = data.catatan_evaluasi || '';
      const tolak = data.alasan_tolak || '';
      currentZoom = data.link_zoom || '';

      if (elSiswaNama) elSiswaNama.textContent = nama;
      if (elSiswaSekolah) elSiswaSekolah.textContent = sekolah;
      if (elSiswaKontak) elSiswaKontak.textContent = kontak;
      if (elSesiTanggal) elSesiTanggal.textContent = tgl;
      if (elSesiDurasi) elSesiDurasi.textContent = durasi;

      if (elStatusBadge) {
        if (status === 'selesai') {
          elStatusBadge.innerHTML = '<span class="status-tag" style="background:#EBFDF2; color:#027A48; border:1px solid #A6F4C5; padding:3px 8px; border-radius:4px; font-size:12px; font-weight:700;">Selesai Terlaksana</span>';
        } else if (status === 'disetujui') {
          elStatusBadge.innerHTML = '<span class="status-tag" style="background:#EFF8FF; color:#175CD3; border:1px solid #B2DDFF; padding:3px 8px; border-radius:4px; font-size:12px; font-weight:700;">Disetujui</span>';
        } else if (status === 'menunggu') {
          elStatusBadge.innerHTML = '<span class="status-tag" style="background:#FFF9E6; color:#7A5400; border:1px solid #FCE49E; padding:3px 8px; border-radius:4px; font-size:12px; font-weight:700;">Menunggu Verifikasi</span>';
        } else if (status === 'ditolak') {
          elStatusBadge.innerHTML = '<span class="status-tag" style="background:#FEF3F2; color:#B42318; border:1px solid #FECDCA; padding:3px 8px; border-radius:4px; font-size:12px; font-weight:700;">Ditolak</span>';
        } else {
          elStatusBadge.innerHTML = `<span class="status-tag" style="padding:3px 8px; border-radius:4px; font-size:12px; font-weight:700;">${status}</span>`;
        }
      }

      if (elTopik) {
        elTopik.textContent = topik ? topik : 'Bimbingan minat bakat dan rekomendasi program studi akademik.';
      }

      if (elCatatan) {
        if (status === 'selesai' && evaluasi) {
          elCatatan.textContent = evaluasi;
          elCatatan.style.fontStyle = 'normal';
          elCatatan.style.color = '#172C40';
        } else if (status === 'selesai') {
          elCatatan.textContent = 'Sesi telah diselesaikan. Psikolog belum mencatat narasi evaluasi rinci.';
          elCatatan.style.fontStyle = 'italic';
          elCatatan.style.color = '#6B8299';
        } else {
          elCatatan.textContent = 'Sesi bimbingan belum tuntas. Catatan evaluasi dan rekomendasi akan disimpan saat menandai selesai.';
          elCatatan.style.fontStyle = 'italic';
          elCatatan.style.color = '#6B8299';
        }
      }

      if (elZoomWrap) {
        if (currentZoom) {
          elZoomWrap.style.display = 'block';
          if (elZoomLink) {
            elZoomLink.href = currentZoom;
            elZoomLink.textContent = currentZoom;
          }
        } else {
          elZoomWrap.style.display = 'none';
        }
      }

      if (elTolakWrap) {
        if (status === 'ditolak' && tolak) {
          elTolakWrap.style.display = 'block';
          if (elTolak) elTolak.textContent = tolak;
        } else {
          elTolakWrap.style.display = 'none';
        }
      }

      if (modalDetail) {
        modalDetail.classList.add('active');
        document.body.style.overflow = 'hidden';
      }
    });
  });

  if (elBtnCopyZoom) {
    elBtnCopyZoom.addEventListener('click', () => {
      if (currentZoom) {
        navigator.clipboard.writeText(currentZoom);
        alert('Tautan Zoom berhasil disalin!');
      }
    });
  }

  // =========================================================================
  // MODAL EDIT JADWAL & TAUTAN ZOOM HANDLER
  // =========================================================================
  const modalEdit = document.getElementById('modalEditJadwal');
  const formEdit = document.getElementById('formEditJadwal');
  const elEditTgl = document.getElementById('modalEditTanggalKonsultasi');
  const elEditStart = document.getElementById('modalEditWaktuMulai');
  const elEditEnd = document.getElementById('modalEditWaktuSelesai');
  const elEditZoom = document.getElementById('modalEditLinkZoom');
  const elEditStatusBox = document.getElementById('modalEditJadwalStatusBox');
  const elEditStatusText = document.getElementById('modalEditJadwalStatusText');
  const elEditStatusDesc = document.getElementById('modalEditJadwalStatusDesc');

  document.querySelectorAll('.btn-trigger-edit-jadwal').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const id = btn.getAttribute('data-id');
      const tanggal = btn.getAttribute('data-tanggal') || '';
      const waktuMulai = btn.getAttribute('data-waktu-mulai') || '';
      const waktuSelesai = btn.getAttribute('data-waktu-selesai') || '';
      const linkZoom = btn.getAttribute('data-link-zoom') || '';
      const status = btn.getAttribute('data-status') || 'tersedia';
      const siswa = btn.getAttribute('data-siswa') || '';

      if (['disetujui', 'ditolak', 'selesai'].includes(status)) {
        notifySlotValidation(
          'Jadwal Terkunci',
          `Slot jadwal yang sudah ${status} tidak dapat diedit lagi.`,
          null
        );
        return;
      }

      if (formEdit) {
        formEdit.action = `{{ url('/psikolog/jadwal') }}/${id}`;
      }
      if (elEditTgl) elEditTgl.value = tanggal;
      if (elEditStart) elEditStart.value = waktuMulai;
      if (elEditEnd) elEditEnd.value = waktuSelesai;
      if (elEditZoom) elEditZoom.value = linkZoom;

      if (status !== 'tersedia') {
        if (elEditStatusBox) elEditStatusBox.style.display = 'block';
        if (elEditStatusText) elEditStatusText.textContent = siswa ? `Terikat dengan Siswa: ${siswa}` : `Status Sesi: ${status}`;
        if (elEditStatusDesc) elEditStatusDesc.textContent = 'Jadwal sedang diajukan oleh siswa. Tanggal dan waktu dikunci, namun Anda masih dapat memperbarui tautan Zoom sebelum verifikasi.';
        if (elEditTgl) elEditTgl.readOnly = true;
        if (elEditStart) elEditStart.readOnly = true;
        if (elEditEnd) elEditEnd.readOnly = true;
      } else {
        if (elEditStatusBox) elEditStatusBox.style.display = 'none';
        if (elEditTgl) elEditTgl.readOnly = false;
        if (elEditStart) elEditStart.readOnly = false;
        if (elEditEnd) elEditEnd.readOnly = false;
      }

      if (modalEdit) {
        modalEdit.classList.add('active');
        document.body.style.overflow = 'hidden';
      }
    });
  });

  // =========================================================================
  // MODAL VERIFIKASI & SETUJUI BOOKING SISWA HANDLER
  // =========================================================================
  const modalSetujui = document.getElementById('modalSetujuiBooking');
  const formSetujui = document.getElementById('formSetujuiBooking');
  const elSetujuiNama = document.getElementById('modalSetujuiSiswaNama');
  const elSetujuiMeta = document.getElementById('modalSetujuiSiswaMeta');
  const elSetujuiJadwal = document.getElementById('modalSetujuiJadwalMeta');
  const elSetujuiCatatan = document.getElementById('modalSetujuiCatatanSiswa');
  const elSetujuiAlertEmpty = document.getElementById('modalSetujuiAlertEmpty');
  const elSetujuiAlertFilled = document.getElementById('modalSetujuiAlertFilled');
  const elSetujuiZoom = document.getElementById('modalSetujuiInputZoom');
  const elSetujuiZoomBadge = document.getElementById('modalSetujuiZoomBadgeWajib');

  document.querySelectorAll('.btn-trigger-setujui-booking').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const id = btn.getAttribute('data-id');
      const siswa = btn.getAttribute('data-siswa') || 'Siswa';
      const sekolah = btn.getAttribute('data-sekolah') || '-';
      const tgl = btn.getAttribute('data-tanggal') || '-';
      const waktu = btn.getAttribute('data-waktu') || '-';
      const catatan = btn.getAttribute('data-catatan') || 'Tidak ada catatan khusus.';
      const linkZoom = btn.getAttribute('data-link-zoom') || '';

      if (formSetujui) {
        formSetujui.action = `{{ url('/psikolog/jadwal') }}/${id}/setujui`;
      }
      if (elSetujuiNama) elSetujuiNama.textContent = siswa;
      if (elSetujuiMeta) elSetujuiMeta.textContent = sekolah;
      if (elSetujuiJadwal) elSetujuiJadwal.textContent = `${tgl} • ${waktu}`;
      if (elSetujuiCatatan) elSetujuiCatatan.textContent = catatan;

      if (!linkZoom) {
        // Link Zoom belum ada: WAJIB dimasukkan dlu oleh psikolog
        if (elSetujuiAlertEmpty) elSetujuiAlertEmpty.style.display = 'block';
        if (elSetujuiAlertFilled) elSetujuiAlertFilled.style.display = 'none';
        if (elSetujuiZoom) {
          elSetujuiZoom.value = '';
          elSetujuiZoom.required = true;
          elSetujuiZoom.placeholder = 'https://zoom.us/j/... (Wajib diisi)';
        }
        if (elSetujuiZoomBadge) elSetujuiZoomBadge.style.display = 'inline';
      } else {
        // Link Zoom sudah ada
        if (elSetujuiAlertEmpty) elSetujuiAlertEmpty.style.display = 'none';
        if (elSetujuiAlertFilled) elSetujuiAlertFilled.style.display = 'block';
        if (elSetujuiZoom) {
          elSetujuiZoom.value = linkZoom;
          elSetujuiZoom.required = false;
          elSetujuiZoom.placeholder = 'https://zoom.us/j/...';
        }
        if (elSetujuiZoomBadge) elSetujuiZoomBadge.style.display = 'none';
      }

      if (modalSetujui) {
        modalSetujui.classList.add('active');
        document.body.style.overflow = 'hidden';
        if (!linkZoom && elSetujuiZoom) {
          setTimeout(() => elSetujuiZoom.focus(), 150);
        }
      }
    });
  });

  // =========================================================================
  // MODAL TOLAK BOOKING SISWA HANDLER
  // =========================================================================
  const modalTolak = document.getElementById('modalTolakBooking');
  const formTolak = document.getElementById('formTolakBooking');
  const elTolakNama = document.getElementById('modalTolakSiswaNama');
  const elTolakMeta = document.getElementById('modalTolakSiswaMeta');
  const elTolakJadwal = document.getElementById('modalTolakJadwalMeta');
  const elTolakCatatan = document.getElementById('modalTolakCatatanSiswa');
  const elTolakAlasanInput = document.getElementById('modalTolakInputAlasan');
  const tolakPresetBtns = document.querySelectorAll('#tolakPresetList .tolak-preset-btn');

  tolakPresetBtns.forEach(presetBtn => {
    presetBtn.addEventListener('click', () => {
      tolakPresetBtns.forEach(b => b.classList.remove('active'));
      presetBtn.classList.add('active');

      if (!elTolakAlasanInput) return;
      if (presetBtn.getAttribute('data-custom') === '1') {
        elTolakAlasanInput.value = '';
        elTolakAlasanInput.focus();
      } else {
        elTolakAlasanInput.value = presetBtn.getAttribute('data-reason') || '';
        elTolakAlasanInput.focus();
      }
    });
  });

  if (formTolak) {
    formTolak.addEventListener('submit', (e) => {
      const val = elTolakAlasanInput ? elTolakAlasanInput.value.trim() : '';
      if (val.length < 5) {
        e.preventDefault();
        notifySlotValidation(
          'Alasan Penolakan Belum Lengkap',
          'Silakan pilih atau tuliskan alasan penolakan minimal 5 karakter agar jelas bagi siswa.',
          elTolakAlasanInput
        );
        return false;
      }
    });
  }

  document.querySelectorAll('.btn-trigger-tolak-booking').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const id = btn.getAttribute('data-id');
      const siswa = btn.getAttribute('data-siswa') || 'Siswa';
      const sekolah = btn.getAttribute('data-sekolah') || '-';
      const tgl = btn.getAttribute('data-tanggal') || '-';
      const waktu = btn.getAttribute('data-waktu') || '-';
      const catatan = btn.getAttribute('data-catatan') || 'Tidak ada catatan khusus.';

      if (formTolak) {
        formTolak.action = `{{ url('/psikolog/jadwal') }}/${id}/tolak`;
      }
      if (elTolakNama) elTolakNama.textContent = siswa;
      if (elTolakMeta) elTolakMeta.textContent = sekolah;
      if (elTolakJadwal) elTolakJadwal.textContent = `${tgl} • ${waktu}`;
      if (elTolakCatatan) elTolakCatatan.textContent = catatan;
      if (elTolakAlasanInput) elTolakAlasanInput.value = '';
      tolakPresetBtns.forEach(b => b.classList.remove('active'));

      if (modalTolak) {
        modalTolak.classList.add('active');
        document.body.style.overflow = 'hidden';
      }
    });
  });

  // URL Query Param auto tab switcher (misal: ?tab=pengajuan)
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.get('tab') === 'pengajuan') {
    const pengajuanTabBtn = document.querySelector('[data-tab-target="tabPanelPengajuan"]');
    if (pengajuanTabBtn) pengajuanTabBtn.click();
  }
</script>
@endpush
