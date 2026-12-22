{{-- 
  B-YOUTH: UPCOMING SCHEDULE COMPONENT (Flowbite Compatible)
  File: resources/views/Siswa/components/upcoming-schedule.blade.php
--}}
<div class="upcoming-container">
  <h2 class="upcoming-title">Jadwal Mendatang</h2>

  @if(!empty($upcomingKonsultasi))
    @php
      $tgl = \Carbon\Carbon::parse($upcomingKonsultasi->tanggal_konsultasi);
      $diffDays = now()->startOfDay()->diffInDays($tgl->startOfDay(), false);
      if ($diffDays === 0) {
          $ribbonText = 'Hari Ini';
      } elseif ($diffDays === 1) {
          $ribbonText = 'Besok';
      } elseif ($diffDays > 1) {
          $ribbonText = $diffDays . ' Hari Lagi';
      } else {
          $ribbonText = 'Jadwal Hari Ini';
      }
      $psikologNama = $upcomingKonsultasi->psikolog->nama ?? 'Psikolog B-Youth';
      $initialsPsikolog = strtoupper(substr($psikologNama, 0, 2));
    @endphp

    <div class="upcoming-card-box" style="justify-content: flex-start;">
      <span class="upcoming-tag-ribbon">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"></circle>
          <polyline points="12 6 12 12 16 14"></polyline>
        </svg>
        {{ $ribbonText }}
      </span>

      <div class="counselor-profile">
        <div class="counselor-avatar">
          {{ $initialsPsikolog }}
        </div>
        <div class="counselor-info">
          <span class="counselor-name">{{ $psikologNama }}</span>
          <span class="counselor-role">{{ $upcomingKonsultasi->psikolog->spesialisasi ?? 'Psikolog Pendidikan' }}</span>
        </div>
      </div>

      <div class="upcoming-meta-list">
        <div class="meta-row">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
            <line x1="16" y1="2" x2="16" y2="6"></line>
            <line x1="8" y1="2" x2="8" y2="6"></line>
            <line x1="3" y1="10" x2="21" y2="10"></line>
          </svg>
          <span><strong>{{ $tgl->translatedFormat('l, d F Y') }}</strong></span>
        </div>
        <div class="meta-row">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <polyline points="12 6 12 12 16 14"></polyline>
          </svg>
          <span>{{ substr($upcomingKonsultasi->waktu_mulai, 0, 5) }} - {{ substr($upcomingKonsultasi->waktu_selesai, 0, 5) }} WIB</span>
        </div>
        <div class="meta-row">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M15 10l5-5-5-5v3H9a6 6 0 0 0-6 6v3h3v-3a3 3 0 0 1 3-3h6v3z"/>
          </svg>
          <span>Status: <strong>{{ ucfirst($upcomingKonsultasi->status_booking) }}</strong> {{ ($upcomingKonsultasi->topik_pembahasan ?? $upcomingKonsultasi->catatan) ? '• ' . Str::limit($upcomingKonsultasi->topik_pembahasan ?? $upcomingKonsultasi->catatan, 45) : '' }}</span>
        </div>
      </div>

      <div style="margin-top: 14px; padding-top: 12px; border-top: 1px dashed var(--c-border-light); display: flex; justify-content: space-between; align-items: center;">
        <a href="{{ route('siswa.riwayat_konsultasi') }}" style="font-size: 12.5px; font-weight: 700; color: var(--c-primary); text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
          <span>Lihat Detail &amp; Catatan Lengkap</span>
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </a>
        @if(!empty($upcomingKonsultasi->link_zoom) && $upcomingKonsultasi->status_booking === 'disetujui')
          <a href="{{ $upcomingKonsultasi->link_zoom }}" target="_blank" style="font-size: 12px; font-weight: 700; color: #175CD3; background: #EFF8FF; border: 1px solid #B2DDFF; padding: 4px 10px; border-radius: 6px; text-decoration: none;">
            Buka Zoom
          </a>
        @endif
      </div>
    </div>
  @elseif(($availableSlotsCount ?? 0) > 0)
    <div class="upcoming-card-box" style="padding: 18px 18px 16px; justify-content: flex-start;">
      <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:12px;">
        @if(($readySlotsCount ?? 0) > 0)
          <span style="display:inline-flex; align-items:center; gap:6px; font-size:12px; font-weight:700; color:#027A48; background:#ECFDF3; border:1px solid #A6F4C5; padding:4px 10px; border-radius:999px;">
            <span style="width:7px; height:7px; border-radius:50%; background:#10B981;"></span>
            {{ $readySlotsCount }} Slot Psikolog Tersedia
          </span>
          <span style="font-size:11.5px; color:var(--c-text-muted); font-weight:600;">Siap Dibooking</span>
        @else
          <span style="display:inline-flex; align-items:center; gap:6px; font-size:12px; font-weight:700; color:#B45309; background:#FEF3C7; border:1px solid #FDE68A; padding:4px 10px; border-radius:999px;">
            <span style="width:7px; height:7px; border-radius:50%; background:#F59E0B;"></span>
            {{ $availableSlotsCount }} Slot Menunggu Link Zoom
          </span>
        @endif
      </div>

      <p style="margin:0 0 12px; font-size:12.5px; color:var(--c-text-body); line-height:1.45;">
        @if(($readySlotsCount ?? 0) > 0)
          Kamu belum memiliki booking aktif. Pilih salah satu slot yang dibuka psikolog:
        @else
          Psikolog telah membuka slot, namun link Zoom belum ditambahkan sehingga slot belum dapat dibooking.
        @endif
      </p>

      <div style="display:flex; flex-direction:column; gap:8px;">
        @foreach($availableSlots->take(3) as $slot)
          @php
            $slotTgl = \Carbon\Carbon::parse($slot->tanggal_konsultasi)->locale('id');
            $hasZoom = !empty(trim((string) $slot->link_zoom));
          @endphp
          @if($hasZoom)
            <a href="{{ route('siswa.konsultasi') }}" style="display:flex; align-items:center; justify-content:space-between; gap:10px; padding:10px 12px; background:#FFFFFF; border:1px solid var(--c-border-light); border-radius:10px; text-decoration:none; transition:border-color 0.2s;">
              <div style="min-width:0;">
                <div style="font-size:13px; font-weight:700; color:var(--c-text-heading); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                  {{ $slot->psikolog->nama ?? 'Psikolog B-Youth' }}
                </div>
                <div style="font-size:12px; color:var(--c-text-muted); margin-top:2px;">
                  {{ $slotTgl->translatedFormat('D, d M Y') }} &bull; {{ substr($slot->waktu_mulai, 0, 5) }} - {{ substr($slot->waktu_selesai, 0, 5) }} WIB
                </div>
              </div>
              <span style="font-size:11px; font-weight:700; color:#027A48; background:#ECFDF3; border:1px solid #A6F4C5; padding:3px 8px; border-radius:999px; flex-shrink:0;">
                Tersedia
              </span>
            </a>
          @else
            <button type="button" onclick="window.byouthAlert({ title: 'Slot Belum Dapat Dibooking', text: 'Psikolog belum menambahkan link Zoom untuk slot {{ $slotTgl->translatedFormat('d M Y') }} pukul {{ substr($slot->waktu_mulai, 0, 5) }} WIB. Silakan tunggu hingga link Zoom dilengkapi.', icon: 'warning', confirmText: 'Mengerti' })" style="width:100%; text-align:left; display:flex; align-items:center; justify-content:space-between; gap:10px; padding:10px 12px; background:#FFFBEB; border:1px dashed #FCD34D; border-radius:10px; cursor:pointer;">
              <div style="min-width:0;">
                <div style="font-size:13px; font-weight:700; color:var(--c-text-heading); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                  {{ $slot->psikolog->nama ?? 'Psikolog B-Youth' }}
                </div>
                <div style="font-size:12px; color:#92400E; margin-top:2px;">
                  {{ $slotTgl->translatedFormat('D, d M Y') }} &bull; {{ substr($slot->waktu_mulai, 0, 5) }} - {{ substr($slot->waktu_selesai, 0, 5) }} WIB
                </div>
              </div>
              <span style="font-size:11px; font-weight:700; color:#B45309; background:#FEF3C7; border:1px solid #FDE68A; padding:3px 8px; border-radius:999px; flex-shrink:0;">
                Belum Ada Zoom
              </span>
            </button>
          @endif
        @endforeach
      </div>
    </div>
  @else
    <div class="upcoming-card-box" style="text-align: center; padding: 28px 20px;">
      <div style="width: 48px; height: 48px; background: rgba(48,97,140,0.08); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; color: var(--c-primary);">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
          <line x1="16" y1="2" x2="16" y2="6"></line>
          <line x1="8" y1="2" x2="8" y2="6"></line>
          <line x1="3" y1="10" x2="21" y2="10"></line>
        </svg>
      </div>
      <h4 style="margin: 0 0 6px; font-size: 15px; font-weight: 700; color: var(--c-text-heading);">Belum Ada Jadwal Aktif</h4>
      <p style="margin: 0 0 18px; font-size: 13px; color: var(--c-text-muted);">Jadwalkan sesi bimbingan 1-on-1 dengan psikolog pendidikan pilihanmu sekarang.</p>
    </div>
  @endif

  <!-- Primary Action: Langsung ke Halaman Konsultasi -->
  <a href="{{ route('siswa.konsultasi') }}" class="btn-booking-new">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
      <line x1="12" y1="5" x2="12" y2="19"></line>
      <line x1="5" y1="12" x2="19" y2="12"></line>
    </svg>
    <span>Jadwalkan Konsultasi Baru</span>
  </a>
</div>
