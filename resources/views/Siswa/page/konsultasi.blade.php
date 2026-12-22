{{-- konsultasi.blade.php --}}

@extends('Siswa.layouts.app', [
    'title' => 'Konsultasi — Buddy For Youth (B-Youth)',
    'pageTitle' => 'Konsultasi',
    'active' => 'konsultasi'
])

@push('styles')
<style>
  .cal-day-cell.has-pending-zoom-slot::after {
    content: "";
    position: absolute;
    bottom: 5px;
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #F59E0B;
  }

  .cal-day-cell.active.has-pending-zoom-slot::after {
    background: #FFFFFF;
  }

  .slot-item-btn.slot-no-zoom {
    background: #FFFBEB;
    border-color: #FCD34D;
    border-style: dashed;
    cursor: not-allowed;
  }

  .slot-item-btn.slot-no-zoom:hover {
    background: #FEF3C7;
    border-color: #F59E0B;
    transform: none;
  }

  .slot-status-badge.no-zoom {
    background: #FEF3C7;
    color: #B45309;
    border: 1px solid #FDE68A;
  }

  .psikolog-pagination-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px 12px;
    margin-top: 10px;
    padding: 9px 12px;
    background: #F8FAFC;
    border: 1px solid var(--c-border-light, #E2E8F0);
    border-radius: 10px;
  }

  .psikolog-pagination-info {
    font-size: 12px;
    font-weight: 600;
    color: var(--c-text-muted);
  }

  .psikolog-pagination-nav {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 5px;
    margin-left: auto;
  }

  .psikolog-page-btn {
    min-width: 30px;
    height: 30px;
    padding: 0 9px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
    font-size: 12px;
    font-weight: 600;
    font-family: inherit;
    color: var(--c-text-body);
    background: #FFFFFF;
    border: 1px solid var(--c-border);
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.18s ease;
    line-height: 1;
  }

  .psikolog-page-btn:hover:not(:disabled) {
    border-color: var(--c-primary);
    color: var(--c-primary);
    background: #EFF6FF;
  }

  .psikolog-page-btn.active {
    background: var(--c-primary);
    color: #FFFFFF;
    border-color: var(--c-primary);
  }

  .psikolog-page-btn:disabled {
    opacity: 0.48;
    cursor: not-allowed;
    background: #F1F5F9;
  }

  .psikolog-page-btn.is-nav {
    padding: 0 10px;
    font-weight: 700;
  }

  .psikolog-pagination-dots {
    font-size: 12px;
    color: var(--c-text-muted);
    padding: 0 3px;
    user-select: none;
  }
</style>
@endpush

@section('content')
  <!-- =========================================================================
       1. TOP BANNER "DISETUJUI" WITH "MASUK ZOOM" (Jika Ada Sesi Terkonfirmasi)
       ========================================================================= -->
  @if(!empty($activeSession))
    @php
      $counselorNama = $activeSession->psikolog->nama ?? 'Psikolog B-Youth';
      $initialsCounselor = strtoupper(substr($counselorNama, 0, 2));
    @endphp
    <div class="confirmed-zoom-banner" style="margin-bottom: 24px;">
      <div class="banner-left-info">
        <div class="banner-avatar">{{ $initialsCounselor }}</div>
        <div class="banner-details">
          <span class="banner-status-badge">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
            Sesi Disetujui
          </span>
          <h3>Konseling Bersama: {{ $counselorNama }}</h3>
          <p>
            <span><strong>Hari:</strong> {{ \Carbon\Carbon::parse($activeSession->tanggal_konsultasi)->translatedFormat('l, d F Y') }}</span>
            <span><strong>Waktu:</strong> {{ substr($activeSession->waktu_mulai, 0, 5) }} - {{ substr($activeSession->waktu_selesai, 0, 5) }} WIB</span>
            <span><strong>Topik:</strong> {{ $activeSession->topik_pembahasan ?? $activeSession->catatan ?? 'Validasi Pilihan Program Studi & Kesiapan Akademik' }}</span>
          </p>
        </div>
      </div>

      <div class="banner-actions-wrap">
        <a href="{{ route('siswa.riwayat_konsultasi') }}" class="btn-step-action btn-outline-action banner-detail-btn" title="Lihat Detail & Catatan Lengkap Sesi Konsultasi">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
          <span>Detail &amp; Catatan</span>
        </a>
        @if(!empty($activeSession->link_zoom))
          <a href="{{ $activeSession->link_zoom }}" target="_blank" class="btn-zoom-action" style="text-decoration:none;">
            <span class="zoom-pulse-dot"></span>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M23 7l-7 5 7 5V7z"></path>
              <rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect>
            </svg>
            <span>Masuk Zoom</span>
          </a>
        @endif
      </div>
    </div>
  @endif

  <!-- =========================================================================
       2. GRID BOOKING: KALENDER (LEFT) & JAM/PENGAJUAN (RIGHT)
       ========================================================================= -->
  <div class="consultation-booking-grid">
    
    <!-- LEFT COLUMN: KALENDER INTERAKTIF -->
    <div class="booking-card booking-calendar-card">
      <div class="booking-card-header">
        <div class="booking-card-title">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--c-primary)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
            <line x1="16" y1="2" x2="16" y2="6"></line>
            <line x1="8" y1="2" x2="8" y2="6"></line>
            <line x1="3" y1="10" x2="21" y2="10"></line>
          </svg>
          <span>Pilih Tanggal Konsultasi</span>
        </div>
      </div>

      <!-- Calendar Interactive Shell -->
      <div class="calendar-shell">
        <!-- Month Navigation Bar -->
        <div class="calendar-month-bar">
          <button type="button" class="cal-nav-btn" id="btnCalPrev" title="Bulan Sebelumnya">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
          </button>
          <span class="cal-month-name" id="calMonthLabel">-</span>
          <button type="button" class="cal-nav-btn" id="btnCalNext" title="Bulan Berikutnya">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
          </button>
        </div>

        <!-- Calendar Weekday Headers -->
        <div class="calendar-weekdays-row">
          <span>Sen</span>
          <span>Sel</span>
          <span>Rab</span>
          <span>Kam</span>
          <span>Jum</span>
          <span>Sab</span>
          <span>Min</span>
        </div>

        <!-- Calendar Days Grid (Populated dynamically) -->
        <div class="calendar-days-grid" id="calendarDaysGrid"></div>
      </div>

      <!-- Calendar Legend & Dynamic Notice Anchored Cleanly -->
      <div class="booking-calendar-bottom">
        <div class="calendar-legend-row">
          <div class="calendar-legend-items">
            <span class="calendar-legend-item">
              <span style="width:8px; height:8px; background:#10B981; border-radius:50%; flex-shrink:0;"></span>
              Siap Dibooking (Ada Zoom)
            </span>
            <span class="calendar-legend-item">
              <span style="width:8px; height:8px; background:#F59E0B; border-radius:50%; flex-shrink:0;"></span>
              Menunggu Link Zoom
            </span>
            <span class="calendar-legend-item">
              <span style="width:8px; height:8px; background:var(--c-primary); border-radius:50%; flex-shrink:0;"></span>
              Tanggal Terpilih
            </span>
          </div>
          <button type="button" class="btn-step-action btn-outline-action cal-today-btn" id="btnCalToday">
            Hari Ini
          </button>
        </div>

        <!-- Dynamic Section: Slot Terbuka pada Tanggal Terpilih -->
        <div id="dateSpecificSlotsSection"></div>
      </div>
    </div>

    <!-- RIGHT COLUMN: PILIHAN JAM, PSIKOLOG & FORM PENGAJUAN -->
    <div class="booking-card booking-form-card">
      <div class="booking-card-header">
        <div class="booking-card-title">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--c-primary)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <polyline points="12 6 12 12 16 14"></polyline>
          </svg>
          <span>Pilihan Jam &amp; Psikolog</span>
        </div>
        <span class="booking-card-sub">Sesi 1-on-1</span>
      </div>

      <form id="formBookingKonsultasi" class="booking-form-layout" action="{{ route('siswa.konsultasi.booking') }}" method="POST">
        @csrf
        <!-- Hidden Inputs for dynamic booking -->
        <input type="hidden" name="tanggal_konsultasi" id="bookingTanggalKonsultasi" value="{{ date('Y-m-d') }}" required>
        <input type="hidden" name="waktu_mulai" id="bookingWaktuMulai" value="" required>
        <input type="hidden" name="id_konsultasi" id="bookingIdKonsultasi" value="">
        <input type="hidden" name="id_psikolog" id="bookingIdPsikolog" value="{{ $psikologs->first()->id_psikolog ?? '' }}" required>

        <!-- 1. PILIH PSIKOLOG -->
        <div>
          <label class="form-label booking-section-label">
            <span style="color:var(--c-text-heading);">Pilih Psikolog Pembimbing:</span>
            <span style="font-size:11.5px; color:#10B981; font-weight:700; display:inline-flex; align-items:center; gap:4px; white-space:nowrap;">
              <span style="width:6px; height:6px; border-radius:50%; background:#10B981;"></span>
              Tersertifikasi HIMPSI
            </span>
          </label>
          
          <div class="psikolog-selector-list" id="psikologSelectorList" style="display:flex; flex-direction:column; gap:8px;">
            @forelse($psikologs as $psk)
              @php
                $ini = strtoupper(substr($psk->nama, 0, 2));
                $isFirst = $loop->first;
                $isHiddenInit = $loop->index >= 2;
              @endphp
              <div class="psikolog-choice-card {{ $isFirst ? 'selected' : '' }}" 
                   id="pskChoice_{{ $psk->id_psikolog }}"
                   data-id="{{ $psk->id_psikolog }}" 
                   data-nama="{{ $psk->nama }}"
                   data-psk-index="{{ $loop->index }}"
                   onclick="choosePsikologById('{{ $psk->id_psikolog }}')"
                   style="border:1.5px solid {{ $isFirst ? 'var(--c-primary)' : 'var(--c-border)' }}; border-radius:12px; padding:10px 14px; background:{{ $isFirst ? '#F0F7FD' : '#FFFFFF' }}; display:{{ $isHiddenInit ? 'none' : 'flex' }}; align-items:center; justify-content:space-between; gap:12px; cursor:pointer; transition:all 0.2s ease;">
                <div style="display:flex; align-items:center; gap:12px; min-width:0; flex:1;">
                  <div style="width:38px; height:38px; border-radius:10px; background:linear-gradient(135deg, #30618C 0%, #1D4363 100%); color:#fff; font-weight:800; font-size:13.5px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    {{ $ini }}
                  </div>
                  <div style="min-width:0; flex:1;">
                    <div style="font-size:13.5px; font-weight:700; color:var(--c-text-heading); word-break:break-word;">{{ $psk->nama }}</div>
                    <div style="font-size:12px; color:var(--c-text-muted); word-break:break-word;">{{ $psk->spesialisasi ?? 'Psikolog Pendidikan' }}</div>
                  </div>
                </div>
                <div class="radio-indicator" style="width:18px; height:18px; border-radius:50%; border:2px solid {{ $isFirst ? 'var(--c-primary)' : '#CBD5E1' }}; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                  <div class="radio-dot" style="width:8px; height:8px; border-radius:50%; background:var(--c-primary); display:{{ $isFirst ? 'block' : 'none' }};"></div>
                </div>
              </div>
            @empty
              <div style="font-size:13px; color:var(--c-text-muted); padding:10px; text-align:center;">
                Belum ada psikolog aktif di sistem.
              </div>
            @endforelse
          </div>

          @if($psikologs->count() > 0)
            <div class="psikolog-pagination-bar" id="psikologPaginationWrap" aria-label="Navigasi halaman psikolog">
              <span class="psikolog-pagination-info" id="psikologPaginationInfo"></span>
              <div class="psikolog-pagination-nav" id="psikologPaginationNav"></div>
            </div>
          @endif
        </div>

        <!-- 2. PILIHAN JAM SESI -->
        <div class="booking-slots-section">
          <label class="form-label booking-section-label">
            <span>Pilihan Jam Konseling:</span>
            <span id="slotCountBadge" style="font-size:11.5px; color:var(--c-text-muted); font-weight:600;">Memuat slot...</span>
          </label>

          <div class="time-slots-list" id="timeSlotsContainer">
            <!-- Populated dynamically via JS from openSlotsData -->
          </div>
        </div>

        <!-- 3. TOPIK / CATATAN -->
        <div>
          <label class="form-label" style="font-weight:700; font-size:13px; color:var(--c-text-heading); display:block; margin-bottom:6px;">
            Topik Bimbingan / Catatan Pertanyaan:
          </label>
          <textarea name="topik_pembahasan" rows="3" class="form-input" placeholder="Contoh: Ingin memvalidasi pilihan jurusan SNBP/SNBT berdasarkan nilai rapor semester 1-5 dan minat bakat..." style="width:100%; padding:10px 14px; border:1.5px solid var(--c-border); border-radius:10px; font-family:inherit; font-size:13px; resize:vertical;"></textarea>
        </div>

        <!-- 4 & 5. RINGKASAN PENGAJUAN + TOMBOL SUBMIT (Anchored at bottom) -->
        <div class="booking-form-bottom">
          <div class="booking-confirm-box" style="margin-bottom:0;">
            <div class="booking-summary-row">
              <span><strong>Tanggal:</strong></span>
              <span id="selectedDateSummary" style="font-weight:700; color:var(--c-primary); text-align:right;">-</span>
            </div>
            <div class="booking-summary-row">
              <span><strong>Sesi Waktu:</strong></span>
              <span id="selectedSlotSummary" style="font-weight:700; color:var(--c-text-heading); text-align:right;"><span style="color:var(--c-text-muted); font-weight:500;">Belum Dipilih</span></span>
            </div>
            <div class="booking-summary-row" style="margin-bottom:0;">
              <span><strong>Psikolog:</strong></span>
              <span id="selectedPsikologSummary" style="font-weight:700; color:var(--c-text-heading); text-align:right;">{{ $psikologs->first()->nama ?? 'Psikolog Pembimbing' }}</span>
            </div>
          </div>

          <button type="submit" class="btn-primary-action booking-submit-btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
            <span>Konfirmasi &amp; Ajukan Konsultasi</span>
          </button>
        </div>
      </form>
    </div>

  </div>
@endsection

@push('scripts')
<script>
  // --------------------------------------------------------------------------
  // INTERACTIVE CALENDAR & REAL DYNAMIC BOOKING LOGIC
  // --------------------------------------------------------------------------
  const openSlotsData = @json($availableSlots);
  const indonesianMonths = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
  ];
  const indonesianDays = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

  // Parse today and initial selected date (sinkron dengan zona waktu server)
  const serverTodayStr = @json(now()->toDateString());
  const serverTodayParts = serverTodayStr.split('-').map(n => parseInt(n, 10));
  let currentYear = serverTodayParts[0];
  let currentMonth = serverTodayParts[1] - 1; // 0 - 11
  
  // Format helpers
  function padZero(num) {
    return String(num).padStart(2, '0');
  }

  function toISODate(y, m, d) {
    return `${y}-${padZero(m + 1)}-${padZero(d)}`;
  }

  function getSlotIsoDate(slot) {
    return slot && slot.tanggal_konsultasi ? String(slot.tanggal_konsultasi).substring(0, 10) : '';
  }

  function hasZoomLink(slot) {
    return Boolean(slot && slot.link_zoom && String(slot.link_zoom).trim().length > 0);
  }

  function notifyMissingZoomSlot(timeLabel) {
    selectedSlotId = null;
    selectedSlotTime = null;
    const idInput = document.getElementById('bookingIdKonsultasi');
    const timeInput = document.getElementById('bookingWaktuMulai');
    const summarySlot = document.getElementById('selectedSlotSummary');
    if (idInput) idInput.value = '';
    if (timeInput) timeInput.value = '';
    if (summarySlot) summarySlot.innerHTML = '<span style="color:#B45309; font-weight:600;">Menunggu Link Zoom</span>';

    document.querySelectorAll('#timeSlotsContainer .slot-item-btn').forEach(b => b.classList.remove('selected'));

    const msg = `Psikolog belum menambahkan link Zoom untuk slot ${timeLabel || 'ini'}. Anda belum dapat melakukan booking sebelum link Zoom dilengkapi.`;
    if (window.byouthAlert) {
      window.byouthAlert({
        title: 'Slot Belum Dapat Dibooking',
        text: msg,
        icon: 'warning',
        confirmText: 'Mengerti'
      });
    } else {
      alert(msg);
    }
  }

  function formatDisplayDate(isoStr) {
    const parts = isoStr.split('-');
    if (parts.length !== 3) return isoStr;
    const dObj = new Date(parseInt(parts[0]), parseInt(parts[1]) - 1, parseInt(parts[2]));
    const dayName = indonesianDays[dObj.getDay()];
    const dayNum = dObj.getDate();
    const monthName = indonesianMonths[dObj.getMonth()];
    const yr = dObj.getFullYear();
    return `${dayName}, ${dayNum} ${monthName} ${yr}`;
  }

  let selectedDateStr = serverTodayStr;
  let selectedPsikologId = @json((string) ($psikologs->first()->id_psikolog ?? ''));
  let selectedPsikologNama = @json($psikologs->first()->nama ?? 'Psikolog Pembimbing');
  let selectedSlotId = null;
  let selectedSlotTime = null;

  // Render the calendar grid
  function renderCalendar(year, month) {
    const grid = document.getElementById('calendarDaysGrid');
    const label = document.getElementById('calMonthLabel');
    if (!grid || !label) return;

    label.textContent = `${indonesianMonths[month]} ${year}`;
    grid.innerHTML = '';

    // First day of month (0 = Sun, 1 = Mon ... 6 = Sat)
    const firstDayIndex = new Date(year, month, 1).getDay();
    // Monday is index 0, Sunday is index 6
    const startOffset = (firstDayIndex === 0) ? 6 : firstDayIndex - 1;

    // Total days in current month
    const totalDays = new Date(year, month + 1, 0).getDate();
    const prevMonthDays = new Date(year, month, 0).getDate();

    const todayDate = new Date(serverTodayParts[0], serverTodayParts[1] - 1, serverTodayParts[2]);
    todayDate.setHours(0, 0, 0, 0);

    // 1. Previous month padding cells
    for (let i = startOffset - 1; i >= 0; i--) {
      const dayNum = prevMonthDays - i;
      const cell = document.createElement('div');
      cell.className = 'cal-day-cell disabled other-month';
      cell.textContent = dayNum;
      grid.appendChild(cell);
    }

    // 2. Current month days
    for (let d = 1; d <= totalDays; d++) {
      const cell = document.createElement('div');
      const isoStr = toISODate(year, month, d);
      const cellDate = new Date(year, month, d);
      cellDate.setHours(0, 0, 0, 0);

      const isPast = cellDate < todayDate;
      const isToday = cellDate.getTime() === todayDate.getTime();
      const isSelected = (isoStr === selectedDateStr);

      // Check if this date has ready slots (with Zoom) or pending-zoom slots
      const hasReadySlot = openSlotsData.some(slot => getSlotIsoDate(slot) === isoStr && hasZoomLink(slot));
      const hasPendingZoomSlot = !hasReadySlot && openSlotsData.some(slot => getSlotIsoDate(slot) === isoStr && !hasZoomLink(slot));

      let classes = ['cal-day-cell'];
      if (isPast) {
        classes.push('disabled');
      } else {
        if (isSelected) classes.push('active');
        if (isToday) classes.push('is-today');
        if (hasReadySlot) classes.push('has-available-slot');
        if (hasPendingZoomSlot) classes.push('has-pending-zoom-slot');
      }

      cell.className = classes.join(' ');
      cell.textContent = d;
      cell.setAttribute('data-date', isoStr);

      if (!isPast) {
        cell.addEventListener('click', () => {
          handleDateClick(isoStr, cell);
        });
      }

      grid.appendChild(cell);
    }

    // 3. Next month padding cells
    const currentTotalCells = startOffset + totalDays;
    const remaining = (7 - (currentTotalCells % 7)) % 7;
    for (let n = 1; n <= remaining; n++) {
      const cell = document.createElement('div');
      cell.className = 'cal-day-cell disabled other-month';
      cell.textContent = n;
      grid.appendChild(cell);
    }

    // Update dynamic open slots panel & time slots selector
    updateSelectedDateSlots(selectedDateStr);
    renderDynamicTimeSlots();
  }

  // Handle click on a date cell
  function handleDateClick(isoStr, cellElement) {
    selectedDateStr = isoStr;

    // Update active cell
    document.querySelectorAll('#calendarDaysGrid .cal-day-cell').forEach(c => c.classList.remove('active'));
    if (cellElement) cellElement.classList.add('active');

    // Update form hidden input & summary
    const hiddenDate = document.getElementById('bookingTanggalKonsultasi');
    if (hiddenDate) hiddenDate.value = isoStr;

    const summaryDate = document.getElementById('selectedDateSummary');
    if (summaryDate) summaryDate.textContent = formatDisplayDate(isoStr);

    // Update dynamic open slots panel on the left
    updateSelectedDateSlots(isoStr);

    // Update dynamic time slots on the right
    renderDynamicTimeSlots();
  }

  // Update info section under calendar
  function updateSelectedDateSlots(isoStr) {
    const container = document.getElementById('dateSpecificSlotsSection');
    if (!container) return;

    const matchedSlots = openSlotsData.filter(slot => getSlotIsoDate(slot) === isoStr);
    const readySlots = matchedSlots.filter(hasZoomLink);
    const pendingZoomSlots = matchedSlots.filter(slot => !hasZoomLink(slot));

    if (readySlots.length > 0) {
      container.innerHTML = `
        <div style="background:#F0FDF4; border:1.5px solid #86EFAC; border-radius:12px; padding:12px 14px; box-shadow:0 2px 8px rgba(16,185,129,0.08);">
          <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:4px;">
            <div style="display:flex; align-items:center; gap:8px; font-weight:700; font-size:13px; color:#166534;">
              <span style="display:inline-block; width:8px; height:8px; border-radius:50%; background:#10B981; box-shadow:0 0 0 3px rgba(16,185,129,0.2);"></span>
              <span>Slot Terbuka: <strong>${readySlots.length} Sesi Siap Dipilih</strong></span>
            </div>
            <span style="font-size:11.5px; font-weight:700; color:#15803D; background:#DCFCE7; padding:2px 8px; border-radius:99px;">
              Tersedia
            </span>
          </div>
          <p style="margin:0; font-size:12px; color:#15803D; line-height:1.4;">
            Silakan pilih psikolog dan slot jam yang Anda inginkan pada formulir di sebelah kanan.${pendingZoomSlots.length > 0 ? ` (${pendingZoomSlots.length} slot lainnya masih menunggu link Zoom psikolog.)` : ''}
          </p>
        </div>
      `;
    } else if (pendingZoomSlots.length > 0) {
      container.innerHTML = `
        <div style="background:#FFFBEB; border:1.5px solid #FCD34D; border-radius:12px; padding:12px 14px; box-shadow:0 2px 8px rgba(245,158,11,0.08);">
          <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:4px; gap:8px; flex-wrap:wrap;">
            <div style="display:flex; align-items:center; gap:8px; font-weight:700; font-size:13px; color:#92400E;">
              <span style="display:inline-block; width:8px; height:8px; border-radius:50%; background:#F59E0B;"></span>
              <span>${pendingZoomSlots.length} Slot Belum Dapat Dibooking</span>
            </div>
            <span style="font-size:11.5px; font-weight:700; color:#B45309; background:#FEF3C7; padding:2px 8px; border-radius:99px;">
              Menunggu Zoom
            </span>
          </div>
          <p style="margin:0; font-size:12px; color:#92400E; line-height:1.45;">
            Psikolog belum menambahkan link Zoom untuk slot pada tanggal ini. Silakan pilih slot lain atau tunggu link Zoom ditambahkan.
          </p>
        </div>
      `;
    } else if (openSlotsData.length > 0) {
      container.innerHTML = `
        <div style="background:#F8FAFC; border:1px dashed #CBD5E1; border-radius:12px; padding:12px 14px; display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap; font-size:12.5px; color:var(--c-text-muted);">
          <div style="display:flex; align-items:center; gap:10px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
            <span>Tanggal <strong style="color:var(--c-text-heading);">${formatDisplayDate(isoStr)}</strong> belum ada slot. Tersedia <strong>${openSlotsData.length} slot</strong> pada tanggal bertanda titik pada kalender.</span>
          </div>
          <button type="button" onclick="jumpToNearestSlot()" class="btn-step-action btn-outline-action" style="padding:5px 10px; font-size:11.5px; border-radius:8px; background:#FFFFFF;">
            Lihat Slot Terdekat
          </button>
        </div>
      `;
    } else {
      container.innerHTML = `
        <div style="background:#F8FAFC; border:1px dashed #CBD5E1; border-radius:12px; padding:12px 14px; display:flex; align-items:center; gap:10px; font-size:12.5px; color:var(--c-text-muted);">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
          <span>Tanggal terpilih: <strong style="color:var(--c-text-heading);">${formatDisplayDate(isoStr)}</strong>. Belum ada slot jadwal pada tanggal ini.</span>
        </div>
      `;
    }
  }

  // Render real dynamic time slots for selectedDateStr and selectedPsikologId
  function renderDynamicTimeSlots() {
    const container = document.getElementById('timeSlotsContainer');
    const badgeCount = document.getElementById('slotCountBadge');
    if (!container) return;

    // Filter matching slots for this psychologist & date
    const matchingSlots = openSlotsData.filter(slot => {
      return getSlotIsoDate(slot) === selectedDateStr && String(slot.id_psikolog) === String(selectedPsikologId);
    });

    // Check if slots exist for other psychologists on this date
    const otherSlots = openSlotsData.filter(slot => {
      return getSlotIsoDate(slot) === selectedDateStr && String(slot.id_psikolog) !== String(selectedPsikologId);
    });

    // Reset selected slot if not valid anymore (or missing Zoom link)
    const isValidSelection = matchingSlots.some(s => String(s.id_konsultasi) === String(selectedSlotId) && hasZoomLink(s));
    if (!isValidSelection) {
      selectedSlotId = null;
      selectedSlotTime = null;
      const idInput = document.getElementById('bookingIdKonsultasi');
      const timeInput = document.getElementById('bookingWaktuMulai');
      const summarySlot = document.getElementById('selectedSlotSummary');
      if (idInput) idInput.value = '';
      if (timeInput) timeInput.value = '';
      if (summarySlot) summarySlot.innerHTML = '<span style="color:var(--c-text-muted); font-weight:500;">Belum Dipilih</span>';
    }

    if (matchingSlots.length > 0) {
      const readyCount = matchingSlots.filter(hasZoomLink).length;
      if (badgeCount) {
        if (readyCount > 0) {
          badgeCount.innerHTML = `<span style="color:#10B981; font-weight:700;">${readyCount} slot siap booking</span>`;
        } else {
          badgeCount.innerHTML = `<span style="color:#B45309; font-weight:700;">Menunggu link Zoom</span>`;
        }
      }

      let html = '';
      matchingSlots.forEach(slot => {
        const start = slot.waktu_mulai ? slot.waktu_mulai.substring(0, 5) : '09:00';
        const end = slot.waktu_selesai ? slot.waktu_selesai.substring(0, 5) : '10:00';
        const timeLabel = `${start} - ${end} WIB`;
        const slotHasZoom = hasZoomLink(slot);
        const isSelected = slotHasZoom && (String(slot.id_konsultasi) === String(selectedSlotId));

        if (slotHasZoom) {
          html += `
            <button type="button" class="slot-item-btn ${isSelected ? 'selected' : ''}" 
                    data-id="${slot.id_konsultasi}"
                    data-time="${slot.waktu_mulai}"
                    data-label="${timeLabel}"
                    onclick="selectSlotBtn(this, '${slot.id_konsultasi}', '${slot.waktu_mulai}', '${timeLabel}')">
              <div style="display:flex; align-items:center; gap:10px;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="12" cy="12" r="10"></circle>
                  <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
                <span class="slot-time">${timeLabel}</span>
              </div>
              <span class="slot-status-badge available">${isSelected ? 'Tersedia (Dipilih)' : 'Tersedia'}</span>
            </button>
          `;
        } else {
          html += `
            <button type="button" class="slot-item-btn slot-no-zoom"
                    data-id="${slot.id_konsultasi}"
                    data-label="${timeLabel}"
                    onclick="notifyMissingZoomSlot('${timeLabel}')">
              <div style="display:flex; align-items:center; gap:10px;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#B45309" stroke-width="2">
                  <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                  <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
                <span class="slot-time" style="color:#92400E;">${timeLabel}</span>
              </div>
              <span class="slot-status-badge no-zoom">Belum Ada Link Zoom</span>
            </button>
          `;
        }
      });
      container.innerHTML = html;
    } else if (otherSlots.length > 0) {
      if (badgeCount) {
        badgeCount.innerHTML = `<span style="color:#F59E0B; font-weight:600;">0 slot terbuka</span>`;
      }
      const otherPskName = (otherSlots[0].psikolog && otherSlots[0].psikolog.nama) ? otherSlots[0].psikolog.nama : 'Psikolog Lain';
      const otherPskId = otherSlots[0].id_psikolog;
      container.innerHTML = `
        <div class="slots-empty-state">
          <div style="width:42px; height:42px; border-radius:50%; background:#EFF6FF; color:var(--c-primary); display:inline-flex; align-items:center; justify-content:center; margin-bottom:10px;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
          </div>
          <div style="font-size:13.5px; font-weight:700; color:var(--c-text-heading); margin-bottom:4px;">
            Tidak Ada Slot untuk ${selectedPsikologNama}
          </div>
          <div style="font-size:12.5px; color:var(--c-text-muted); line-height:1.45; margin-bottom:14px;">
            Psikolog ini belum membuka jadwal pada tanggal ini.
          </div>
          <button type="button" onclick="choosePsikologById('${otherPskId}')" 
                  class="btn-step-action btn-outline-action" 
                  style="padding:7px 16px; font-size:12.5px; border-radius:8px; display:inline-flex; align-items:center; gap:6px; margin:0 auto; background:#FFFFFF;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            <span>Alihkan ke ${otherPskName} (${otherSlots.length} slot)</span>
          </button>
        </div>
      `;
    } else {
      if (badgeCount) {
        badgeCount.innerHTML = `<span style="color:var(--c-text-muted); font-weight:600;">0 slot terbuka</span>`;
      }
      container.innerHTML = `
        <div class="slots-empty-state">
          <div style="width:44px; height:44px; border-radius:50%; background:#F1F5F9; color:#94A3B8; display:inline-flex; align-items:center; justify-content:center; margin-bottom:10px;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
          </div>
          <div style="font-size:14px; font-weight:700; color:var(--c-text-heading); margin-bottom:5px;">
            Tidak Ada Slot Konsultasi Tersedia
          </div>
          <div style="font-size:12.5px; color:var(--c-text-muted); line-height:1.55;">
            Psikolog belum membuka slot sesi pada tanggal ini.<br>
            Silakan pilih tanggal yang bertanda titik hijau (<span style="color:#10B981; font-weight:800;">●</span>) pada kalender.
          </div>
        </div>
      `;
    }
  }

  // Handle clicking a slot button
  function selectSlotBtn(btn, idKonsultasi, waktuMulai, timeLabel) {
    selectedSlotId = idKonsultasi;
    selectedSlotTime = waktuMulai;
    document.getElementById('bookingIdKonsultasi').value = idKonsultasi;
    document.getElementById('bookingWaktuMulai').value = waktuMulai;

    const summarySlot = document.getElementById('selectedSlotSummary');
    if (summarySlot) {
      summarySlot.textContent = timeLabel;
    }

    document.querySelectorAll('#timeSlotsContainer .slot-item-btn').forEach(b => {
      b.classList.remove('selected');
      const badge = b.querySelector('.slot-status-badge');
      if (badge) badge.textContent = 'Tersedia';
    });

    btn.classList.add('selected');
    const badge = btn.querySelector('.slot-status-badge');
    if (badge) badge.textContent = 'Tersedia (Dipilih)';
  }

  // Pagination for Psychologist List (2 per page when > 2)
  const PSIKOLOG_PER_PAGE = 2;
  let psikologCurrentPage = 1;

  function renderPsikologPage(page) {
    const cards = Array.from(document.querySelectorAll('#psikologSelectorList .psikolog-choice-card'));
    const total = cards.length;
    const totalPages = Math.max(1, Math.ceil(total / PSIKOLOG_PER_PAGE));
    psikologCurrentPage = Math.min(Math.max(1, parseInt(page, 10) || 1), totalPages);

    const startIdx = (psikologCurrentPage - 1) * PSIKOLOG_PER_PAGE;
    const endIdx = startIdx + PSIKOLOG_PER_PAGE;

    cards.forEach((card, idx) => {
      card.style.display = (idx >= startIdx && idx < endIdx) ? 'flex' : 'none';
    });

    const wrap = document.getElementById('psikologPaginationWrap');
    const info = document.getElementById('psikologPaginationInfo');
    const nav = document.getElementById('psikologPaginationNav');
    if (!wrap || !nav || total === 0) return;

    const showingStart = startIdx + 1;
    const showingEnd = Math.min(endIdx, total);
    if (info) {
      info.innerHTML = `Menampilkan <strong>${showingStart}–${showingEnd}</strong> dari <strong>${total}</strong> psikolog`;
    }

    nav.innerHTML = '';

    // Previous button with explicit label
    const prevBtn = document.createElement('button');
    prevBtn.type = 'button';
    prevBtn.className = 'psikolog-page-btn is-nav';
    prevBtn.disabled = psikologCurrentPage === 1;
    prevBtn.title = 'Halaman Sebelumnya';
    prevBtn.innerHTML = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="15 18 9 12 15 6"></polyline></svg><span>Previous</span>';
    prevBtn.addEventListener('click', () => renderPsikologPage(psikologCurrentPage - 1));
    nav.appendChild(prevBtn);

    // Compact numbered pages (1, 2, 3, ...)
    const pagesToShow = [];
    if (totalPages <= 5) {
      for (let p = 1; p <= totalPages; p++) pagesToShow.push(p);
    } else {
      pagesToShow.push(1);
      if (psikologCurrentPage > 3) pagesToShow.push('...');
      for (let p = Math.max(2, psikologCurrentPage - 1); p <= Math.min(totalPages - 1, psikologCurrentPage + 1); p++) {
        pagesToShow.push(p);
      }
      if (psikologCurrentPage < totalPages - 2) pagesToShow.push('...');
      pagesToShow.push(totalPages);
    }

    pagesToShow.forEach(item => {
      if (item === '...') {
        const dots = document.createElement('span');
        dots.className = 'psikolog-pagination-dots';
        dots.textContent = '...';
        nav.appendChild(dots);
        return;
      }
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'psikolog-page-btn' + (item === psikologCurrentPage ? ' active' : '');
      btn.textContent = String(item);
      btn.setAttribute('aria-label', `Halaman ${item}`);
      btn.addEventListener('click', () => renderPsikologPage(item));
      nav.appendChild(btn);
    });

    // Next button with explicit label
    const nextBtn = document.createElement('button');
    nextBtn.type = 'button';
    nextBtn.className = 'psikolog-page-btn is-nav';
    nextBtn.disabled = psikologCurrentPage === totalPages;
    nextBtn.title = 'Halaman Berikutnya';
    nextBtn.innerHTML = '<span>Next</span><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="9 18 15 12 9 6"></polyline></svg>';
    nextBtn.addEventListener('click', () => renderPsikologPage(psikologCurrentPage + 1));
    nav.appendChild(nextBtn);
  }

  function ensurePsikologVisible(id) {
    const cards = Array.from(document.querySelectorAll('#psikologSelectorList .psikolog-choice-card'));
    const idx = cards.findIndex(c => String(c.getAttribute('data-id')) === String(id));
    if (idx !== -1) {
      const targetPage = Math.floor(idx / PSIKOLOG_PER_PAGE) + 1;
      if (targetPage !== psikologCurrentPage) {
        renderPsikologPage(targetPage);
      }
    }
  }

  // Switch psychologist
  function choosePsikolog(id, nama) {
    selectedPsikologId = id;
    selectedPsikologNama = nama;
    document.getElementById('bookingIdPsikolog').value = id;
    
    const summaryPsk = document.getElementById('selectedPsikologSummary');
    if (summaryPsk) summaryPsk.textContent = nama;

    document.querySelectorAll('.psikolog-choice-card').forEach(card => {
      card.classList.remove('selected');
      card.style.borderColor = 'var(--c-border)';
      card.style.background = '#FFFFFF';
      const dot = card.querySelector('.radio-dot');
      if (dot) dot.style.display = 'none';
      const ind = card.querySelector('.radio-indicator');
      if (ind) ind.style.borderColor = '#CBD5E1';
    });

    const activeCard = document.getElementById('pskChoice_' + id);
    if (activeCard) {
      activeCard.classList.add('selected');
      activeCard.style.borderColor = 'var(--c-primary)';
      activeCard.style.background = '#F0F7FD';
      const dot = activeCard.querySelector('.radio-dot');
      if (dot) dot.style.display = 'block';
      const ind = activeCard.querySelector('.radio-indicator');
      if (ind) ind.style.borderColor = 'var(--c-primary)';
    }

    ensurePsikologVisible(id);

    // Re-render time slots for newly selected psychologist
    renderDynamicTimeSlots();
  }

  // Switch psychologist by ID (reads name from DOM card safely)
  function choosePsikologById(id) {
    const activeCard = document.getElementById('pskChoice_' + id);
    const nama = activeCard ? (activeCard.getAttribute('data-nama') || 'Psikolog Pembimbing') : 'Psikolog Pembimbing';
    choosePsikolog(id, nama);
  }

  // Jump calendar and psychologist selector to nearest available slot
  function jumpToNearestSlot() {
    if (!openSlotsData || openSlotsData.length === 0) return;
    const firstSlot = openSlotsData.find(hasZoomLink) || openSlotsData[0];
    const targetIso = getSlotIsoDate(firstSlot);
    if (!targetIso) return;

    const parts = targetIso.split('-').map(n => parseInt(n, 10));
    if (parts.length === 3) {
      currentYear = parts[0];
      currentMonth = parts[1] - 1;
      selectedDateStr = targetIso;

      const hiddenDate = document.getElementById('bookingTanggalKonsultasi');
      if (hiddenDate) hiddenDate.value = targetIso;
      const summaryDate = document.getElementById('selectedDateSummary');
      if (summaryDate) summaryDate.textContent = formatDisplayDate(targetIso);
    }

    if (firstSlot.id_psikolog) {
      choosePsikologById(firstSlot.id_psikolog);
    }
    renderCalendar(currentYear, currentMonth);
  }

  // Initialize events
  document.addEventListener('DOMContentLoaded', () => {
    // Navigation listeners
    document.getElementById('btnCalPrev').addEventListener('click', () => {
      currentMonth--;
      if (currentMonth < 0) {
        currentMonth = 11;
        currentYear--;
      }
      renderCalendar(currentYear, currentMonth);
    });

    document.getElementById('btnCalNext').addEventListener('click', () => {
      currentMonth++;
      if (currentMonth > 11) {
        currentMonth = 0;
        currentYear++;
      }
      renderCalendar(currentYear, currentMonth);
    });

    document.getElementById('btnCalToday').addEventListener('click', () => {
      currentYear = serverTodayParts[0];
      currentMonth = serverTodayParts[1] - 1;
      selectedDateStr = serverTodayStr;
      renderCalendar(currentYear, currentMonth);
      const summaryDate = document.getElementById('selectedDateSummary');
      if (summaryDate) summaryDate.textContent = formatDisplayDate(selectedDateStr);
      const hiddenDate = document.getElementById('bookingTanggalKonsultasi');
      if (hiddenDate) hiddenDate.value = selectedDateStr;
    });

    // Set initial display date
    const summaryDate = document.getElementById('selectedDateSummary');
    if (summaryDate) summaryDate.textContent = formatDisplayDate(selectedDateStr);

    // If today + default psychologist has no ready slot, automatically focus nearest available slot
    if (openSlotsData.length > 0) {
      const hasDefaultSlot = openSlotsData.some(
        slot => getSlotIsoDate(slot) === selectedDateStr && String(slot.id_psikolog) === String(selectedPsikologId) && hasZoomLink(slot)
      );
      if (!hasDefaultSlot) {
        const sameDayReady = openSlotsData.find(slot => getSlotIsoDate(slot) === selectedDateStr && hasZoomLink(slot));
        if (sameDayReady && sameDayReady.id_psikolog) {
          choosePsikologById(sameDayReady.id_psikolog);
        } else if (openSlotsData.some(hasZoomLink)) {
          jumpToNearestSlot();
        } else {
          const sameDayAny = openSlotsData.find(slot => getSlotIsoDate(slot) === selectedDateStr);
          if (sameDayAny && sameDayAny.id_psikolog) {
            choosePsikologById(sameDayAny.id_psikolog);
          } else {
            jumpToNearestSlot();
          }
        }
      }

      // Notifikasi langsung saat slot terbuka ada tetapi belum ada link Zoom sama sekali
      if (!openSlotsData.some(hasZoomLink) && window.byouthToast) {
        window.byouthToast({
          type: 'warning',
          message: 'Slot tersedia belum dapat dibooking karena psikolog belum menambahkan link Zoom.',
          duration: 5000
        });
      }
    }

    // Initial render
    renderPsikologPage(1);
    if (selectedPsikologId) {
      ensurePsikologVisible(selectedPsikologId);
    }
    renderCalendar(currentYear, currentMonth);

    // Form submission validation
    const bookingForm = document.getElementById('formBookingKonsultasi');
    if (bookingForm) {
      bookingForm.addEventListener('submit', function(e) {
        const idKons = document.getElementById('bookingIdKonsultasi').value;
        if (!idKons) {
          e.preventDefault();
          if (window.hideGlassLoading) window.hideGlassLoading();

          const currentSlots = openSlotsData.filter(
            slot => getSlotIsoDate(slot) === selectedDateStr && String(slot.id_psikolog) === String(selectedPsikologId)
          );
          const onlyZoomless = currentSlots.length > 0 && !currentSlots.some(hasZoomLink);

          if (onlyZoomless && window.byouthAlert) {
            window.byouthAlert({
              title: 'Slot Belum Dapat Dibooking',
              text: 'Psikolog belum menambahkan link Zoom pada jadwal yang tersedia di tanggal ini. Silakan tunggu hingga link Zoom dilengkapi atau pilih jadwal lain.',
              icon: 'warning',
              confirmText: 'Mengerti'
            });
          } else if (window.showToastError) {
            window.showToastError('Pilih Jam Konsultasi', 'Silakan pilih slot jam konsultasi yang sudah memiliki link Zoom terlebih dahulu.');
          } else {
            alert('Silakan pilih slot jam konsultasi yang tersedia terlebih dahulu.');
          }
          return false;
        }
      });
    }
  });
</script>
@endpush
