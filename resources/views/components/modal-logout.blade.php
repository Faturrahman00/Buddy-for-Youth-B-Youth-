@php
    $authUser = isset($guard) && $guard
        ? (Auth::guard($guard)->user() ?? Auth::user())
        : (Auth::user() ?? Auth::guard('admin')->user() ?? Auth::guard('psikolog')->user() ?? Auth::guard('siswa')->user());
    $displayName = $authUser
        ? (filled($authUser->nama ?? null) ? $authUser->nama : (filled($authUser->name ?? null) ? $authUser->name : ($userFallback ?? 'Pengguna')))
        : ($userFallback ?? 'Pengguna');
@endphp

@once
<style>
  #modalLogout,
  #modalLogout * {
    box-sizing: border-box;
  }

  #modalLogout.byouth-logout-overlay {
    position: fixed;
    inset: 0;
    background: rgba(23, 44, 64, 0.6);
    backdrop-filter: blur(5px);
    z-index: 1050;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
  }

  #modalLogout.byouth-logout-overlay.active {
    display: flex !important;
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
  }

  #modalLogout .byouth-logout-dialog {
    background: #FFFFFF;
    border: 1.5px solid #D5E2EE;
    border-radius: 16px;
    max-width: 440px;
    width: 100%;
    box-shadow: 0 12px 30px rgba(48, 97, 140, 0.12);
    overflow: hidden;
    transform: none;
    animation: byouthLogoutPop 0.25s cubic-bezier(0.4, 0, 0.2, 1);
  }

  @keyframes byouthLogoutPop {
    0% { transform: scale(0.95); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
  }

  #modalLogout .byouth-logout-header {
    padding: 18px 24px;
    border-bottom: 1.5px solid #E7EEF5;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #FCFDFE;
  }

  #modalLogout .byouth-logout-header h3 {
    margin: 0;
    font-size: 17px;
    font-weight: 800;
    color: #172C40;
    line-height: 1.3;
  }

  #modalLogout .byouth-logout-close {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    border: none;
    background: transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6B8299;
    cursor: pointer;
    padding: 0;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
  }

  #modalLogout .byouth-logout-close:hover {
    background: #EDF2F7;
    color: #172C40;
  }

  #modalLogout .byouth-logout-body {
    padding: 28px 24px;
    max-height: 75vh;
    overflow-y: auto;
    text-align: center;
    background: #FFFFFF;
  }

  #modalLogout .byouth-logout-icon-wrap {
    width: 54px;
    height: 54px;
    border-radius: 50%;
    background: #FFF5F5;
    color: #E53E3E;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 14px;
    border: 2px solid #FED7D7;
  }

  #modalLogout .byouth-logout-title {
    font-size: 17px;
    font-weight: 800;
    color: #172C40;
    margin: 0 0 6px;
    line-height: 1.35;
  }

  #modalLogout .byouth-logout-subtitle {
    font-size: 13px;
    color: #6B8299;
    margin: 0;
    line-height: 1.5;
  }

  #modalLogout .byouth-logout-footer {
    padding: 16px 24px;
    border-top: 1.5px solid #E7EEF5;
    display: flex;
    flex-direction: row;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 12px;
    background: #FAFCFE;
  }

  #modalLogout .byouth-logout-cancel {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    background: #FFFFFF;
    color: #3E5469;
    border: 1.5px solid #D5E2EE;
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 12.5px;
    font-weight: 700;
    line-height: 1.4;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
  }

  #modalLogout .byouth-logout-cancel:hover {
    background: #EEF5FB;
    border-color: #4278A8;
    color: #30618C;
  }

  #modalLogout .byouth-logout-submit {
    width: auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 0;
    padding: 10px 22px;
    background: #E53E3E;
    color: #FFFFFF;
    border: none;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    line-height: 1.4;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(23, 44, 64, 0.25);
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
  }

  #modalLogout .byouth-logout-submit:hover {
    background: #C53030;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(229, 62, 62, 0.35);
    color: #FFFFFF;
  }
</style>
@endonce

<!-- Modal Konfirmasi Keluar -->
<div class="modal-overlay modal-overlay-custom byouth-logout-overlay" id="modalLogout" role="dialog" aria-modal="true" aria-labelledby="modalLogoutTitle">
  <div class="modal-dialog-box byouth-logout-dialog">
    <div class="modal-header-custom byouth-logout-header">
      <h3 id="modalLogoutTitle">Konfirmasi Keluar</h3>
      <button type="button" class="modal-close-btn modal-close-trigger byouth-logout-close" data-close-modal="modalLogout" aria-label="Tutup">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
      </button>
    </div>
    <div class="modal-body-custom byouth-logout-body">
      <div class="byouth-logout-icon-wrap" aria-hidden="true">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
          <polyline points="16 17 21 12 16 7"></polyline>
          <line x1="21" y1="12" x2="9" y2="12"></line>
        </svg>
      </div>
      <h4 class="byouth-logout-title">Apakah Anda yakin ingin keluar?</h4>
      <p class="byouth-logout-subtitle">Sesi login Anda sebagai {{ $displayName }} akan diakhiri.</p>
    </div>
    <div class="modal-footer-custom byouth-logout-footer">
      <button type="button" class="btn-secondary-link modal-close-trigger byouth-logout-cancel" data-close-modal="modalLogout">Batal</button>
      <form action="{{ route('logout') }}" method="POST" style="display:inline; margin:0;" data-loading-text="Mengakhiri sesi...">
        @csrf
        <button type="submit" class="btn-publish-slot byouth-logout-submit">Ya, Keluar</button>
      </form>
    </div>
  </div>
</div>
