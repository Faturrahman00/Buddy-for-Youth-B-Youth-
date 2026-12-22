/**
 * asesmen.js — Holland RIASEC Assessment & AI Synergy Recommendation Engine
 * Buddy For Youth (B-Youth)
 */

(function () {
  'use strict';

  // ── Fallback 42 Questions in case server array is empty ─────────────────
  const fallbackQuestions = [
    { id: 1, nomor_urut: 1, tipe_riasec: 'R - Realistic', pertanyaan: 'Saya suka mengotak-atik mobil' },
    { id: 2, nomor_urut: 2, tipe_riasec: 'I - Investigative', pertanyaan: 'Saya suka bermain puzzle' },
    { id: 3, nomor_urut: 3, tipe_riasec: 'A - Artistic', pertanyaan: 'Saya suka bekerja sendiri' },
    { id: 4, nomor_urut: 4, tipe_riasec: 'S - Social', pertanyaan: 'Saya suka bekerja dalam tim' },
    { id: 5, nomor_urut: 5, tipe_riasec: 'E - Enterprising', pertanyaan: 'Saya adalah orang yang ambisius' },
    { id: 6, nomor_urut: 6, tipe_riasec: 'C - Conventional', pertanyaan: 'Saya suka menyusun dan mengatur barang-barang' },
    { id: 7, nomor_urut: 7, tipe_riasec: 'R - Realistic', pertanyaan: 'Saya suka membangun sesuatu' },
    { id: 8, nomor_urut: 8, tipe_riasec: 'A - Artistic', pertanyaan: 'Saya suka membaca tentang seni dan music' },
    { id: 9, nomor_urut: 9, tipe_riasec: 'C - Conventional', pertanyaan: 'Saya lebih suka memiliki instruksi yang jelas untuk diikuti dalam bekerja' },
    { id: 10, nomor_urut: 10, tipe_riasec: 'E - Enterprising', pertanyaan: 'Saya suka memengaruhi dan mempersuasi orang' },
    { id: 11, nomor_urut: 11, tipe_riasec: 'I - Investigative', pertanyaan: 'Saya suka melakukan eksperimen' },
    { id: 12, nomor_urut: 12, tipe_riasec: 'S - Social', pertanyaan: 'Saya suka mengajar atau melatih orang lain' },
    { id: 13, nomor_urut: 13, tipe_riasec: 'S - Social', pertanyaan: 'Saya suka membantu dan memecahkan masalah yang dialami orang lain' },
    { id: 14, nomor_urut: 14, tipe_riasec: 'R - Realistic', pertanyaan: 'Saya suka merawat Binatang' },
    { id: 15, nomor_urut: 15, tipe_riasec: 'C - Conventional', pertanyaan: 'Saya tidak keberatan bekerja \'9-to-5\' di kantor' },
    { id: 16, nomor_urut: 16, tipe_riasec: 'E - Enterprising', pertanyaan: 'Saya suka menjual sesuatu' },
    { id: 17, nomor_urut: 17, tipe_riasec: 'A - Artistic', pertanyaan: 'Saya suka menulis' },
    { id: 18, nomor_urut: 18, tipe_riasec: 'I - Investigative', pertanyaan: 'Saya menikmati membaca topik tentang science dan penelitian' },
    { id: 19, nomor_urut: 19, tipe_riasec: 'E - Enterprising', pertanyaan: 'Saya cepat dalam mengambil tanggung jawab baru' },
    { id: 20, nomor_urut: 20, tipe_riasec: 'S - Social', pertanyaan: 'Saya tertarik untuk menyembuhkan penyakit yang dialami orang lain' },
    { id: 21, nomor_urut: 21, tipe_riasec: 'I - Investigative', pertanyaan: 'Saya suka mencari tahu mengapa sebuah benda bisa bekerja' },
    { id: 22, nomor_urut: 22, tipe_riasec: 'R - Realistic', pertanyaan: 'Saya suka menyusun dan merakit sesuatu' },
    { id: 23, nomor_urut: 23, tipe_riasec: 'A - Artistic', pertanyaan: 'Saya adalah orang yang kreatif' },
    { id: 24, nomor_urut: 24, tipe_riasec: 'C - Conventional', pertanyaan: 'Saya memberi perhatian terhadap detail' },
    { id: 25, nomor_urut: 25, tipe_riasec: 'C - Conventional', pertanyaan: 'Saya suka mengetik' },
    { id: 26, nomor_urut: 26, tipe_riasec: 'I - Investigative', pertanyaan: 'Saya suka menganalisis sesuatu (masalah/situasi)' },
    { id: 27, nomor_urut: 27, tipe_riasec: 'A - Artistic', pertanyaan: 'Saya suka memainkan instrumen (atau bernyanyi)' },
    { id: 28, nomor_urut: 28, tipe_riasec: 'S - Social', pertanyaan: 'Saya suka mempelajari budaya yang berbeda' },
    { id: 29, nomor_urut: 29, tipe_riasec: 'E - Enterprising', pertanyaan: 'Saya ingin memulai bisnis saya sendiri' },
    { id: 30, nomor_urut: 30, tipe_riasec: 'R - Realistic', pertanyaan: 'Saya suka memasak' },
    { id: 31, nomor_urut: 31, tipe_riasec: 'A - Artistic', pertanyaan: 'Saya suka bermain peran' },
    { id: 32, nomor_urut: 32, tipe_riasec: 'R - Realistic', pertanyaan: 'Saya adalah orang yang praktikal' },
    { id: 33, nomor_urut: 33, tipe_riasec: 'I - Investigative', pertanyaan: 'Saya suka bermain-main dengan angka dan diagram' },
    { id: 34, nomor_urut: 34, tipe_riasec: 'S - Social', pertanyaan: 'Saya suka mendiskusikan berbagai isu' },
    { id: 35, nomor_urut: 35, tipe_riasec: 'C - Conventional', pertanyaan: 'Saya suka mendokumentasikan pekerjaan saya dengan baik (menyimpan file, menyusun file, dsb.)' },
    { id: 36, nomor_urut: 36, tipe_riasec: 'E - Enterprising', pertanyaan: 'Saya suka menjadi pemimpin' },
    { id: 37, nomor_urut: 37, tipe_riasec: 'R - Realistic', pertanyaan: 'Saya suka bekerja di tempat outdoor' },
    { id: 38, nomor_urut: 38, tipe_riasec: 'C - Conventional', pertanyaan: 'Saya suka bekerja di kantor' },
    { id: 39, nomor_urut: 39, tipe_riasec: 'I - Investigative', pertanyaan: 'Saya hebat dalam matematika' },
    { id: 40, nomor_urut: 40, tipe_riasec: 'S - Social', pertanyaan: 'Saya suka menolong orang' },
    { id: 41, nomor_urut: 41, tipe_riasec: 'A - Artistic', pertanyaan: 'Saya suka menggambar' },
    { id: 42, nomor_urut: 42, tipe_riasec: 'E - Enterprising', pertanyaan: 'Saya suka berpidato' },
  ];

  const questions = (window.BYOUTH_SOALS && window.BYOUTH_SOALS.length > 0)
    ? window.BYOUTH_SOALS
    : fallbackQuestions;

  // 5 Skala Likert (ukuran bulatan seragam di setiap pertanyaan)
  const likertOptions = [
    { label: 'A', text: 'Sangat tidak setuju', value: 1, class: 'opt-sts', size: 'sz-eq' },
    { label: 'B', text: 'Tidak setuju', value: 2, class: 'opt-ts', size: 'sz-eq' },
    { label: 'C', text: 'Agak setuju', value: 3, class: 'opt-ag', size: 'sz-eq' },
    { label: 'D', text: 'Setuju', value: 4, class: 'opt-s', size: 'sz-eq' },
    { label: 'E', text: 'Sangat setuju', value: 5, class: 'opt-ss', size: 'sz-eq' },
  ];

  const typeColorMap = {
    'R': { name: 'Realistic', color: '#2E7D32', bg: '#E8F5E9' },
    'I': { name: 'Investigative', color: '#1565C0', bg: '#E3F2FD' },
    'A': { name: 'Artistic', color: '#7B1FA2', bg: '#F3E5F5' },
    'S': { name: 'Social', color: '#00897B', bg: '#E0F2F1' },
    'E': { name: 'Enterprising', color: '#E65100', bg: '#FFF3E0' },
    'C': { name: 'Conventional', color: '#455A64', bg: '#ECEFF1' },
  };

  const DEFAULT_RIASEC_INFO = {
    R: {
      code: 'R',
      name: 'Realistic',
      headline: 'Praktis, teknis, dan suka bekerja langsung',
      description: 'Anda cenderung tertarik pada aktivitas yang melibatkan praktik, penggunaan alat, pengoperasian mesin, atau penyelesaian masalah secara langsung.',
      jurusan: ['Teknik Mesin', 'Teknik Elektro', 'Teknik Sipil', 'Teknik Otomotif', 'Teknologi Pertanian', 'Teknik Informatika'],
      karier: ['Insinyur Sistem', 'Teknisi Mekatronika', 'Spesialis Jaringan IT', 'Ahli Konstruksi', 'Praktisi Lapangan'],
      lingkungan: 'Kegiatan praktik, kerja lapangan, laboratorium teknik, serta lingkungan tugas dengan hasil konkret.',
      badge_color: '#2E7D32',
      badge_bg: '#E8F5E9',
      color: '#2E7D32',
      bg: '#E8F5E9',
    },
    I: {
      code: 'I',
      name: 'Investigative',
      headline: 'Analitis, ingin tahu, dan suka mencari jawaban',
      description: 'Anda cenderung tertarik memahami bagaimana sesuatu bekerja, mencari penyebab suatu masalah, menganalisis data, dan menemukan solusi berbasis bukti.',
      jurusan: ['Teknik Informatika', 'Sains Data / AI', 'Sistem Informasi', 'Matematika & Statistika', 'Kedokteran & Biomedis', 'Farmasi'],
      karier: ['Data Scientist / AI Engineer', 'Software Engineer', 'Peneliti Akademik', 'Dokter Spesialis', 'Analis Sistem'],
      lingkungan: 'Laboratorium riset, pusat analisis data, pusat teknologi informasi, dan ruang akademik inovatif.',
      badge_color: '#1565C0',
      badge_bg: '#E3F2FD',
      color: '#1565C0',
      bg: '#E3F2FD',
    },
    A: {
      code: 'A',
      name: 'Artistic',
      headline: 'Kreatif, imajinatif, dan ekspresif',
      description: 'Anda cenderung tertarik mengekspresikan ide, perasaan, dan gagasan melalui media visual, bahasa, desain, audio, atau konsep tanpa batas yang terikat aturan kaku.',
      jurusan: ['Desain Komunikasi Visual (DKV)', 'Arsitektur', 'Desain Produk', 'Seni Media Rekam & Animasi', 'Sastra & Komunikasi Kreatif'],
      karier: ['Product / UI-UX Designer', 'Creative Director', 'Arsitek Konseptual', 'Animator 3D / Ilustrator', 'Content Producer'],
      lingkungan: 'Studio kreatif, industri desain dan multimedia, biro arsitektur, agensi periklanan, dan panggung karya.',
      badge_color: '#7B1FA2',
      badge_bg: '#F3E5F5',
      color: '#7B1FA2',
      bg: '#F3E5F5',
    },
    S: {
      code: 'S',
      name: 'Social',
      headline: 'Peduli, suportif, dan suka membantu orang lain',
      description: 'Anda cenderung tertarik berinteraksi dengan orang lain, membantu memecahkan masalah pribadi/sosial, mengajar, serta membimbing pertumbuhan sesama.',
      jurusan: ['Psikologi', 'Bimbingan Konseling / Pendidikan', 'Ilmu Keperawatan & Kesehatan Masyarakat', 'Ilmu Komunikasi', 'Hubungan Internasional'],
      karier: ['Psikolog Konselor', 'Pengajar / Dosen', 'Spesialis Human Capital / HR', 'Konsultan Hubungan Masyarakat', 'Pekerja Sosial Medis'],
      lingkungan: 'Klinik konsultasi psikologis, sekolah dan kampus, lembaga kesehatan sosial, serta organisasi pemberdayaan manusia.',
      badge_color: '#00897B',
      badge_bg: '#E0F2F1',
      color: '#00897B',
      bg: '#E0F2F1',
    },
    E: {
      code: 'E',
      name: 'Enterprising',
      headline: 'Percaya diri, persuasif, dan berjiwa pemimpin',
      description: 'Anda cenderung tertarik memimpin kelompok, mengarahkan proyek, memengaruhi orang lain, inisiasi bisnis, dan mengambil keputusan strategis bernilai tinggi.',
      jurusan: ['Manajemen Bisnis & Kewirausahaan', 'Ekonomi Pembangunan', 'Ilmu Komunikasi Korporat', 'Ilmu Hukum Bisnis', 'Pemasaran Digital'],
      karier: ['Founder / Startup CEO', 'Business Development Manager', 'Konsultan Strategi Bisnis', 'Legal Specialist', 'Project Manager'],
      lingkungan: 'Ruang direksi perusahaan modern, pusat negosiasi bisnis, inkubator wirausaha, serta lembaga keuangan dinamis.',
      badge_color: '#E65100',
      badge_bg: '#FFF3E0',
      color: '#E65100',
      bg: '#FFF3E0',
    },
    C: {
      code: 'C',
      name: 'Conventional',
      headline: 'Teratur, teliti, dan menyukai kejelasan prosedur',
      description: 'Anda cenderung tertarik pada pekerjaan yang membutuhkan ketepatan, struktur yang rapi, kepatuhan prosedur, ketelitian data, dan manajemen arsip teratur.',
      jurusan: ['Akuntansi Keuangan', 'Teknologi Informasi & Tata Kelola Data', 'Manajemen Rekayasa Sistem', 'Ilmu Aktuaria', 'Administrasi Publik'],
      karier: ['Auditor Finansial / Akuntan Publik', 'Database Administrator', 'Analis Risiko Aktuaria', 'Compliance Specialist', 'Data Governance Officer'],
      lingkungan: 'Lembaga perbankan, kantor akuntan publik (KAP), departemen kepatuhan korporasi, serta pusat manajemen data terstruktur.',
      badge_color: '#455A64',
      badge_bg: '#ECEFF1',
      color: '#455A64',
      bg: '#ECEFF1',
    },
  };

  // ── State ───────────────────────────────────────────────────────────────
  let currentIndex = 0;
  let answers = {};
  let autoAdvanceTimer = null;
  let draftSaveTimer = null;
  let isInProgress = false;
  let hasUnsyncedChanges = false;
  let lastSavedIso = null;

  const SISWA_ID = window.BYOUTH_SISWA_ID || 'guest';
  const DRAFT_STORAGE_KEY = `byouth_asesmen_draft_siswa_${SISWA_ID}`;

  // ── DOM Elements ────────────────────────────────────────────────────────
  const slideIntro = document.getElementById('slideIntro');
  const slideQuestions = document.getElementById('slideQuestionsContainer');
  const slideDisclaimer = document.getElementById('slideDisclaimer');
  const slideResults = document.getElementById('slideResults');

  const btnStartAsesmen = document.getElementById('btnStartAsesmen');
  const btnPrev = document.getElementById('btnAsesmenPrev');
  const btnNext = document.getElementById('btnAsesmenNext');
  const btnFinish = document.getElementById('btnAsesmenFinish');
  const btnProceedToResults = document.getElementById('btnProceedToResults');
  const btnRetakeAsesmen = document.getElementById('btnRetakeAsesmen');
  const btnViewLatestHistory = document.getElementById('btnViewLatestHistory');

  // Draft & Offline DOM Elements
  const draftResumeBanner = document.getElementById('draftResumeBanner');
  const draftResumeSummary = document.getElementById('draftResumeSummary');
  const draftResumeBarFill = document.getElementById('draftResumeBarFill');
  const btnResumeDraft = document.getElementById('btnResumeDraft');
  const btnResumeDraftText = document.getElementById('btnResumeDraftText');
  const btnDiscardDraft = document.getElementById('btnDiscardDraft');
  const asesmenOfflineBanner = document.getElementById('asesmenOfflineBanner');

  const progressFill = document.getElementById('asesmenProgressFill');
  const progressText = document.getElementById('asesmenProgressText');
  const progressBadge = document.getElementById('asesmenProgressBadge');
  const navCountBadge = document.getElementById('asesmenNavCountBadge');
  const stepDotsContainer = document.getElementById('asesmenStepDots');
  const targetContent = document.getElementById('asesmenCardContent');
  const hintText = document.getElementById('asesmenHint');

  // Raport Elements
  const chkUseRaport = document.getElementById('chkUseRaport');
  const raportInputsGrid = document.getElementById('raportInputsGrid');
  const raportOptionBox = document.getElementById('raportOptionBox');

  // ── Draft Helpers (LocalStorage + Server Sync) ──────────────────────────
  function getValidQuestionKeySet() {
    return new Set(questions.map(q => String(q.nomor_urut || q.id)));
  }

  function sanitizeDraftAnswers(rawAnswers) {
    const validKeys = getValidQuestionKeySet();
    const cleaned = {};
    if (!rawAnswers || typeof rawAnswers !== 'object' || Array.isArray(rawAnswers)) {
      return cleaned;
    }
    Object.keys(rawAnswers).forEach(key => {
      const strKey = String(key);
      const val = parseInt(rawAnswers[key], 10);
      if (validKeys.has(strKey) && val >= 1 && val <= 5) {
        cleaned[strKey] = val;
      }
    });
    return cleaned;
  }

  function readLocalDraft() {
    try {
      const raw = window.localStorage.getItem(DRAFT_STORAGE_KEY);
      if (!raw) return null;
      const parsed = JSON.parse(raw);
      if (!parsed || typeof parsed !== 'object') return null;
      return {
        answers: sanitizeDraftAnswers(parsed.answers),
        currentIndex: Math.min(Math.max(0, parseInt(parsed.currentIndex, 10) || 0), Math.max(0, questions.length - 1)),
        useRaport: Boolean(parsed.useRaport),
        inProgress: Boolean(parsed.inProgress),
        updatedAt: parsed.updatedAt || null,
        syncedToServer: Boolean(parsed.syncedToServer),
      };
    } catch (err) {
      console.warn('Gagal membaca draft lokal:', err);
      return null;
    }
  }

  function writeLocalDraft(synced = false) {
    const nowIso = new Date().toISOString();
    lastSavedIso = nowIso;
    hasUnsyncedChanges = !synced;
    const payload = {
      answers: { ...answers },
      currentIndex: currentIndex,
      useRaport: Boolean(chkUseRaport && chkUseRaport.checked),
      inProgress: isInProgress,
      updatedAt: nowIso,
      syncedToServer: synced,
    };
    try {
      window.localStorage.setItem(DRAFT_STORAGE_KEY, JSON.stringify(payload));
    } catch (err) {
      console.warn('Gagal menyimpan draft ke localStorage:', err);
    }
    return payload;
  }

  function clearLocalDraft() {
    hasUnsyncedChanges = false;
    lastSavedIso = null;
    try {
      window.localStorage.removeItem(DRAFT_STORAGE_KEY);
    } catch (err) {
      console.warn('Gagal menghapus draft lokal:', err);
    }
  }

  function formatDraftTime(isoString) {
    if (!isoString) return '';
    const d = new Date(isoString);
    if (isNaN(d.getTime())) return '';
    const dateStr = d.toLocaleDateString('id-ID', {
      weekday: 'long',
      day: 'numeric',
      month: 'long',
      year: 'numeric',
    });
    const timeStr = d.toLocaleTimeString('id-ID', {
      hour: '2-digit',
      minute: '2-digit',
    });
    return `${dateStr}, pukul ${timeStr} WIB`;
  }

  function setOfflineBannerVisible(visible) {
    if (!asesmenOfflineBanner) return;
    asesmenOfflineBanner.style.display = visible ? 'flex' : 'none';
  }

  function applyRaportToggleUI(useRaport) {
    if (!chkUseRaport) return;
    chkUseRaport.checked = Boolean(useRaport);
    if (raportInputsGrid && raportOptionBox) {
      if (chkUseRaport.checked) {
        raportInputsGrid.style.display = 'grid';
        raportOptionBox.classList.add('active');
      } else {
        raportInputsGrid.style.display = 'none';
        raportOptionBox.classList.remove('active');
      }
    }
  }

  function refreshDraftResumeBanner() {
    const answeredCount = Object.keys(answers).length;
    const total = questions.length || 42;
    const hasDraft = answeredCount > 0 || isInProgress;

    if (btnStartAsesmen) {
      const span = btnStartAsesmen.querySelector('span');
      if (span) {
        span.textContent = hasDraft
          ? `Lanjutkan Pengerjaan Asesmen (${answeredCount}/${total})`
          : 'Mulai Pengerjaan Asesmen';
      }
    }

    if (!draftResumeBanner) return;
    if (!hasDraft) {
      draftResumeBanner.style.display = 'none';
      return;
    }

    const pct = Math.round((answeredCount / total) * 100);
    const savedAtText = formatDraftTime(lastSavedIso);
    if (draftResumeSummary) {
      draftResumeSummary.textContent = `Anda telah menjawab ${answeredCount} dari ${total} soal (${pct}%).${savedAtText ? ' Terakhir disimpan ' + savedAtText + '.' : ''}`;
    }
    if (draftResumeBarFill) {
      draftResumeBarFill.style.width = `${pct}%`;
    }
    if (btnResumeDraftText) {
      btnResumeDraftText.textContent = answeredCount > 0
        ? `Lanjutkan Pengisian Soal (${answeredCount}/${total})`
        : 'Lanjutkan Pengisian Soal';
    }
    draftResumeBanner.style.display = 'block';
  }

  async function syncDraftToServer({ keepalive = false } = {}) {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const saveUrl = window.BYOUTH_DRAFT_SAVE_URL || '/siswa/asesmen/draft';
    const useRaport = chkUseRaport ? Boolean(chkUseRaport.checked) : false;

    if (!navigator.onLine) {
      writeLocalDraft(false);
      setOfflineBannerVisible(true);
      refreshDraftResumeBanner();
      return { ok: false, offline: true };
    }

    try {
      const response = await fetch(saveUrl, {
        method: 'POST',
        keepalive: Boolean(keepalive),
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': token,
        },
        body: JSON.stringify({
          jawaban: answers,
          current_index: currentIndex,
          use_raport: useRaport,
        }),
      });

      if (!response.ok) {
        throw new Error(`HTTP ${response.status}`);
      }

      const data = await response.json();
      if (data && data.success) {
        writeLocalDraft(true);
        setOfflineBannerVisible(false);
        refreshDraftResumeBanner();
        return { ok: true, data };
      }

      throw new Error((data && data.message) || 'Gagal menyimpan draft');
    } catch (err) {
      console.warn('Sinkronisasi draft ke server gagal, tersimpan di perangkat:', err);
      writeLocalDraft(false);
      setOfflineBannerVisible(true);
      refreshDraftResumeBanner();
      return { ok: false, error: err };
    }
  }

  async function deleteServerDraft() {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const deleteUrl = window.BYOUTH_DRAFT_DELETE_URL || '/siswa/asesmen/draft';
    if (!navigator.onLine) return;
    try {
      await fetch(deleteUrl, {
        method: 'DELETE',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': token,
        },
      });
    } catch (err) {
      console.warn('Gagal menghapus draft di server:', err);
    }
  }

  function scheduleDraftSave(immediate = false) {
    writeLocalDraft(false);
    if (draftSaveTimer) {
      clearTimeout(draftSaveTimer);
      draftSaveTimer = null;
    }

    if (!navigator.onLine) {
      setOfflineBannerVisible(true);
      refreshDraftResumeBanner();
      return;
    }

    if (immediate) {
      syncDraftToServer();
      return;
    }

    draftSaveTimer = setTimeout(() => {
      syncDraftToServer();
    }, 650);
  }

  function hydrateInitialDraft() {
    const localDraft = readLocalDraft();
    const rawServer = window.BYOUTH_DRAFT_ASESMEN;
    const serverDraft = rawServer && typeof rawServer === 'object' ? {
      answers: sanitizeDraftAnswers(rawServer.jawaban),
      currentIndex: Math.min(Math.max(0, parseInt(rawServer.current_index, 10) || 0), Math.max(0, questions.length - 1)),
      useRaport: Boolean(rawServer.use_raport),
      inProgress: true,
      updatedAt: rawServer.last_saved_at || null,
      syncedToServer: true,
    } : null;

    const localCount = localDraft ? Object.keys(localDraft.answers).length : 0;
    const serverCount = serverDraft ? Object.keys(serverDraft.answers).length : 0;
    const localHasData = Boolean(localDraft && (localCount > 0 || localDraft.inProgress));
    const serverHasData = Boolean(serverDraft && serverCount > 0);

    let chosen = null;
    let needsServerSync = false;

    if (localHasData && serverHasData) {
      const localTime = localDraft.updatedAt ? new Date(localDraft.updatedAt).getTime() : 0;
      const serverTime = serverDraft.updatedAt ? new Date(serverDraft.updatedAt).getTime() : 0;
      if (!localDraft.syncedToServer && (localTime >= serverTime || localCount >= serverCount)) {
        chosen = localDraft;
        needsServerSync = true;
      } else {
        chosen = serverDraft;
      }
    } else if (localHasData) {
      chosen = localDraft;
      needsServerSync = !localDraft.syncedToServer && localCount > 0;
    } else if (serverHasData) {
      chosen = serverDraft;
    }

    if (chosen) {
      answers = chosen.answers || {};
      currentIndex = chosen.currentIndex || 0;
      isInProgress = Boolean(chosen.inProgress || Object.keys(answers).length > 0);
      lastSavedIso = chosen.updatedAt || null;
      hasUnsyncedChanges = needsServerSync;
      applyRaportToggleUI(chosen.useRaport);

      if (!needsServerSync && serverHasData) {
        writeLocalDraft(true);
        lastSavedIso = chosen.updatedAt || lastSavedIso;
        hasUnsyncedChanges = false;
      }

      if (needsServerSync && navigator.onLine) {
        syncDraftToServer();
      }
    }

    if (!navigator.onLine) {
      setOfflineBannerVisible(true);
    }

    refreshDraftResumeBanner();
  }

  // ── Build 42 Number Boxes (Right Navigation Grid) ────────────────────────
  function buildStepDots() {
    if (!stepDotsContainer) return;
    stepDotsContainer.innerHTML = '';
    questions.forEach((q, i) => {
      const box = document.createElement('button');
      box.type = 'button';
      box.className = 'asesmen-number-box';
      box.id = `dot-${i}`;
      box.textContent = String(i + 1);
      box.title = `Buka Soal ${i + 1}`;
      box.setAttribute('aria-label', `Soal ${i + 1}`);
      box.addEventListener('click', () => {
        goToQuestion(i);
      });
      stepDotsContainer.appendChild(box);
    });
  }

  // ── Render 1 Question Card ──────────────────────────────────────────────
  function renderQuestionCard(q, qIdx) {
    const card = document.createElement('div');
    card.className = 'asesmen-card-body';

    card.innerHTML = `
      <div class="asesmen-q-header" style="display:flex; justify-content:flex-end; align-items:center; margin-bottom:12px;">
        <span class="q-number-pill" style="font-size:13px; font-weight:700; color:#64748B;">
          Pertanyaan <strong>${qIdx + 1}</strong> dari <strong>${questions.length}</strong>
        </span>
      </div>

      <div class="asesmen-q-center" style="flex:1; display:flex; flex-direction:column; justify-content:center; padding:8px 0;">
        <div class="asesmen-q-text">
          ${q.pertanyaan}
        </div>

        <div class="likert-circles-row" id="likertRow-${q.id}">
          ${likertOptions.map(opt => `
            <label class="likert-option ${opt.class} ${answers[q.nomor_urut || q.id] === opt.value ? 'selected' : ''}" data-value="${opt.value}">
              <input type="radio" name="jawaban_${q.id}" value="${opt.value}" ${answers[q.nomor_urut || q.id] === opt.value ? 'checked' : ''}>
              <div class="likert-circle-btn ${opt.class} ${opt.size}"></div>
              <span class="likert-caption">${opt.text}</span>
            </label>
          `).join('')}
        </div>
      </div>
    `;

    // Pasang listener pada pilihan Likert
    card.querySelectorAll('.likert-option').forEach(optEl => {
      optEl.addEventListener('click', (e) => {
        const val = parseInt(optEl.getAttribute('data-value'), 10);
        selectAnswer(q, val);
      });
    });

    return card;
  }

  // ── Select Answer ───────────────────────────────────────────────────────
  function selectAnswer(q, val) {
    const qKey = String(q.nomor_urut || q.id);
    answers[qKey] = val;
    isInProgress = true;

    // Update styling opsi terpilih
    const row = document.getElementById(`likertRow-${q.id}`);
    if (row) {
      row.querySelectorAll('.likert-option').forEach(el => {
        const itemVal = parseInt(el.getAttribute('data-value'), 10);
        if (itemVal === val) {
          el.classList.add('selected');
        } else {
          el.classList.remove('selected');
        }
      });
    }

    updateStepDots();
    updateProgress();
    updateNavButtons();
    scheduleDraftSave(false);

    // Auto-advance ke nomor berikutnya dengan delay mulus jika bukan nomor terakhir
    if (autoAdvanceTimer) clearTimeout(autoAdvanceTimer);
    if (currentIndex < questions.length - 1) {
      autoAdvanceTimer = setTimeout(() => {
        goToQuestion(currentIndex + 1);
      }, 320);
    }
  }

  // ── Go to Question ──────────────────────────────────────────────────────
  function goToQuestion(index) {
    if (index < 0 || index >= questions.length) return;
    currentIndex = index;

    const q = questions[currentIndex];
    if (targetContent) {
      targetContent.innerHTML = '';
      targetContent.appendChild(renderQuestionCard(q, currentIndex));
    }

    updateStepDots();
    updateProgress();
    updateNavButtons();

    if (isInProgress && Object.keys(answers).length > 0) {
      scheduleDraftSave(false);
    }
  }

  // ── Update number boxes ─────────────────────────────────────────────────
  function updateStepDots() {
    questions.forEach((q, i) => {
      const box = document.getElementById(`dot-${i}`);
      if (!box) return;
      box.className = 'asesmen-number-box';
      const qKey = q.nomor_urut || q.id;
      if (answers[qKey] !== undefined) box.classList.add('done');
      if (i === currentIndex) box.classList.add('current');
    });
  }

  // ── Update progress bar ─────────────────────────────────────────────────
  function updateProgress() {
    const answered = Object.keys(answers).length;
    const total = questions.length;
    const pct = Math.round((answered / total) * 100);

    if (progressFill) progressFill.style.width = `${pct}%`;
    if (progressText) progressText.textContent = `${answered} / ${total} Pertanyaan`;
    if (progressBadge) progressBadge.textContent = `${pct}% Selesai`;
    if (navCountBadge) navCountBadge.textContent = `${answered}/${total}`;
  }

  // ── Update Nav Buttons ──────────────────────────────────────────────────
  function updateNavButtons() {
    if (!btnPrev || !btnNext || !btnFinish) return;

    btnPrev.style.display = currentIndex === 0 ? 'none' : 'inline-flex';

    const currentKey = questions[currentIndex].nomor_urut || questions[currentIndex].id;
    const isAnswered = answers[currentKey] !== undefined;
    const allAnswered = Object.keys(answers).length === questions.length;
    const isLast = currentIndex === questions.length - 1;

    if (isLast) {
      btnNext.style.display = 'none';
      btnFinish.style.display = 'inline-flex';
      btnFinish.disabled = !allAnswered;
      if (!allAnswered) {
        btnFinish.title = 'Selesaikan semua 42 pertanyaan untuk melanjutkan.';
      } else {
        btnFinish.removeAttribute('title');
      }
    } else {
      btnNext.style.display = 'inline-flex';
      btnNext.disabled = !isAnswered;
      btnFinish.style.display = 'none';
    }

    if (hintText) {
      hintText.textContent = isAnswered
        ? 'Jawaban tersimpan. Klik Selanjutnya atau klik nomor pada daftar soal.'
        : 'Pilih salah satu skala jawaban untuk melanjutkan.';
    }
  }

  // ── Ambil Nilai Rapor dari Input Form ────────────────────────────────────
  function getRaportPayload() {
    const useRaport = chkUseRaport ? chkUseRaport.checked : false;
    let grades = {};

    if (useRaport) {
      const mtk = document.getElementById('inputMtk')?.value?.trim();
      const ipas = document.getElementById('inputIpas')?.value?.trim();
      const indo = document.getElementById('inputIndo')?.value?.trim();
      const ing = document.getElementById('inputIng')?.value?.trim();

      if (mtk !== undefined && mtk !== '' && !isNaN(mtk)) grades['Matematika'] = parseFloat(mtk);
      if (ipas !== undefined && ipas !== '' && !isNaN(ipas)) grades['IPAS'] = parseFloat(ipas);
      if (indo !== undefined && indo !== '' && !isNaN(indo)) grades['Bahasa Indonesia'] = parseFloat(indo);
      if (ing !== undefined && ing !== '' && !isNaN(ing)) grades['Bahasa Inggris'] = parseFloat(ing);
    }

    return { useRaport, grades };
  }

  // ── Render Tampilan Hasil (Slide 44) ─────────────────────────────────────
  function renderResultsData(data) {
    const riasecRes = data.riasec_result;
    const topInfo = data.top_types_info || [];
    const recs = data.recommendations || [];
    const useRaport = data.use_raport;

    // 1. Holland Hero
    const codeEl = document.getElementById('resHollandCodeText');
    if (codeEl) codeEl.textContent = riasecRes.holland_code;

    const raportBadge = document.getElementById('resRaportBadge');
    if (raportBadge) {
      if (useRaport) {
        raportBadge.textContent = 'Analisis Sinergi: Minat RIASEC + Nilai Rapor';
        raportBadge.style.background = '#10B981';
      } else {
        raportBadge.textContent = 'Analisis Murni: Minat RIASEC (Tanpa Rapor)';
        raportBadge.style.background = 'rgba(255,255,255,0.25)';
      }
    }

    const recSubNote = document.getElementById('recSubRaportNote');
    if (recSubNote) {
      recSubNote.textContent = useRaport ? 'dan pencapaian rapor akademik Anda' : 'secara objektif';
    }

    // 2. Bar Distribusi 6 Tipe RIASEC
    const barsGrid = document.getElementById('riasecBarsGrid');
    if (barsGrid) {
      barsGrid.innerHTML = '';
      const order = ['R', 'I', 'A', 'S', 'E', 'C'];
      order.forEach(code => {
        const info = (window.BYOUTH_RIASEC_INFO && window.BYOUTH_RIASEC_INFO[code]) || typeColorMap[code];
        const raw = riasecRes.raw_scores[code] || 0;
        const pct = riasecRes.percent_scores[code] || 0;
        const isTop = (riasecRes.top_types || []).includes(code);

        const barCard = document.createElement('div');
        barCard.className = 'riasec-bar-item';
        barCard.style.borderColor = isTop ? (info.badge_color || info.color) : '#E2E8F0';
        if (isTop) {
          barCard.style.background = '#FFFFFF';
          barCard.style.boxShadow = '0 4px 14px rgba(48,97,140,0.08)';
        }

        barCard.innerHTML = `
          <div class="riasec-bar-header">
            <div class="riasec-bar-name">
              <span style="display:inline-block; width:10px; height:10px; border-radius:50%; background:${info.badge_color || info.color};"></span>
              <strong>${code} — ${info.name}</strong>
              ${isTop ? `<span style="font-size:10.5px; font-weight:800; background:#EBF3FA; color:var(--c-primary); padding:2px 8px; border-radius:100px;">Top Rank</span>` : ''}
            </div>
            <div class="riasec-bar-score" style="color:${info.badge_color || info.color}">
              ${raw} Poin <span style="font-size:11.5px; font-weight:600; color:#64748B;">(${pct}%)</span>
            </div>
          </div>
          <div class="riasec-bar-track">
            <div class="riasec-bar-fill" style="width:${pct}%; background:${info.badge_color || info.color};"></div>
          </div>
        `;
        barsGrid.appendChild(barCard);
      });
    }

    // 3. Penjelasan Detail 3 Tipe Tertinggi (atau seri)
    const topListContainer = document.getElementById('topTypesCardsList');
    if (topListContainer) {
      topListContainer.innerHTML = '';
      (topInfo || []).forEach((rawType, idx) => {
        const codeChar = (rawType.code || '').toUpperCase().trim();
        const fallback = DEFAULT_RIASEC_INFO[codeChar] || {};
        const winFallback = (window.BYOUTH_RIASEC_INFO && window.BYOUTH_RIASEC_INFO[codeChar]) || {};

        let jur = rawType.jurusan || rawType.typical_fields || winFallback.jurusan || winFallback.typical_fields || fallback.jurusan || [];
        if (!Array.isArray(jur)) jur = [jur];
        jur = jur.map(j => String(j || '').trim()).filter(j => j && j !== 'undefined' && j !== 'null');
        if (jur.length === 0) {
          jur = fallback.jurusan || ['Program Studi Relevan'];
        }

        let kar = rawType.karier || winFallback.karier || fallback.karier || [];
        if (!Array.isArray(kar)) kar = [kar];
        kar = kar.map(k => String(k || '').trim()).filter(k => k && k !== 'undefined' && k !== 'null');
        if (kar.length === 0) {
          kar = fallback.karier || ['Praktisi Bidang Terkait'];
        }

        let ling = rawType.lingkungan || winFallback.lingkungan || fallback.lingkungan;
        if (!ling || ling === 'undefined' || ling === 'null') {
          ling = fallback.lingkungan || 'Lingkungan akademik dan profesional yang kolaboratif.';
        }

        const type = {
          code: codeChar || rawType.code || 'RIASEC',
          name: rawType.name || winFallback.name || fallback.name || codeChar,
          headline: rawType.headline || winFallback.headline || fallback.headline || `Karakteristik Tipe ${codeChar}`,
          description: rawType.description || winFallback.description || fallback.description || '',
          badge_color: rawType.badge_color || winFallback.badge_color || fallback.badge_color || '#30618C',
          jurusan: jur,
          karier: kar,
          lingkungan: ling,
        };

        const card = document.createElement('div');
        card.className = `type-detail-card ${idx === 0 ? 'primary-rank' : ''}`;
        card.style.setProperty('--type-accent', type.badge_color || '#30618C');

        const jurusanHtml = type.jurusan.map(j => `<li>${j}</li>`).join('');
        const karierHtml = type.karier.map(k => `<li>${k}</li>`).join('');

        card.innerHTML = `
          <div class="type-detail-header">
            <div class="type-title-group">
              <h4>${idx + 1}. ${type.code} — ${type.name}</h4>
              <div class="type-headline-badge" style="color:${type.badge_color || '#30618C'};">
                ${type.headline}
              </div>
            </div>
            <span class="type-rank-tag">
              Peringkat ${idx + 1} Dimensi Dominan
            </span>
          </div>

          <p class="type-description-text">
            ${type.description}
          </p>

          <div class="type-columns-grid">
            <div>
              <div class="type-col-title">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                Contoh Jurusan yang Relevan:
              </div>
              <ul class="type-bullet-list">
                ${jurusanHtml}
              </ul>
            </div>

            <div>
              <div class="type-col-title">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                Contoh Karier yang Relevan:
              </div>
              <ul class="type-bullet-list">
                ${karierHtml}
              </ul>
            </div>
          </div>

          <div class="type-environment-box">
            <strong>Lingkungan yang mungkin Anda sukai:</strong> ${type.lingkungan}
          </div>
        `;

        topListContainer.appendChild(card);
      });
    }

    // 4. Kartu Rekomendasi Program Studi AI
    const recGrid = document.getElementById('recCardsGrid');
    if (recGrid) {
      recGrid.innerHTML = '';
      recs.forEach((rec, idx) => {
        const isPrimary = idx === 0;
        const card = document.createElement('div');
        card.className = `rec-card ${isPrimary ? 'primary-rec' : ''}`;

        const namaProdi = rec.nama_prodi || rec.nama || rec.prodi || rec.program_studi?.nama_prodi || rec.programStudi?.nama_prodi || 'Program Studi Pilihan';
        const alasanProdi = rec.alasan || rec.deskripsi || (rec.program_studi && (rec.program_studi.deskripsi || rec.program_studi.deskripsi_prodi)) || 'Program studi yang sesuai dengan profil minat Holland RIASEC Anda.';
        const skorProdi = parseFloat(rec.skor) || 85;

        let karierList = rec.prospek_karier || (rec.program_studi && rec.program_studi.prospek_karier);
        if (typeof karierList === 'string') {
          karierList = karierList.split(',').map(s => s.trim()).filter(s => s && s !== 'undefined');
        } else if (Array.isArray(karierList)) {
          karierList = karierList.map(s => String(s || '').trim()).filter(s => s && s !== 'undefined');
        } else {
          karierList = [];
        }
        if (!karierList.length) karierList = ['Profesional Bidang Terkait', 'Praktisi Industri'];

        card.innerHTML = `
          ${isPrimary ? `<span class="rec-top-badge">Rekomendasi Utama AI</span>` : ''}
          <div class="rec-cluster">Program Studi Pilihan</div>

          <div style="display:flex; justify-content:space-between; align-items:center; margin-top:2px;">
            <span class="rec-match ${skorProdi >= 90 ? 'high' : ''}">
              ${skorProdi}% Kecocokan
            </span>
            ${useRaport && rec.skor_akademik ? `<span style="font-size:11px; font-weight:700; color:#059669; background:#D1FAE5; padding:2px 8px; border-radius:100px;">Rapor: ${rec.skor_akademik}</span>` : ''}
          </div>

          <h4 class="rec-title">${namaProdi}</h4>
          
          <div class="rec-ai-badge">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            Rekomendasi Pilihan
          </div>

          <p class="rec-desc">${alasanProdi}</p>

          <div class="rec-karier-label">Prospek Karier Terkait:</div>
          <div class="rec-tags">
            ${karierList.slice(0, 4).map(k => `<span class="rec-tag">${k}</span>`).join('')}
          </div>

          <div class="rec-action-row" style="margin-top:auto; padding-top:8px;">
            <a href="/siswa/konsultasi" class="btn-rec-cta ${isPrimary ? 'btn-rec-primary' : 'btn-rec-secondary'}" style="width:100%;">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
              Konsultasikan Program Studi Ini
            </a>
          </div>
        `;

        recGrid.appendChild(card);
      });
    }
  }

  // ── Submit Asesmen ke Backend AJAX ───────────────────────────────────────
  async function submitAssessmentToBackend() {
    const { useRaport, grades } = getRaportPayload();
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    // Simpan draft terlebih dahulu sebelum mengirim agar jawaban selalu aman jika koneksi terputus
    writeLocalDraft(false);

    if (!navigator.onLine) {
      setOfflineBannerVisible(true);
      refreshDraftResumeBanner();
      window.byouthAlert({
        title: 'Koneksi Internet Terputus',
        text: 'Seluruh jawaban Anda tetap tersimpan aman sebagai draft di perangkat ini. Silakan klik kembali tombol kirim setelah koneksi internet terhubung.',
        icon: 'warning'
      });
      return;
    }

    const showSpinner = (msg) => {
      if (window.showGlassLoading) {
        window.showGlassLoading(msg, 0);
      }
    };

    const hideSpinner = () => {
      if (window.hideGlassLoading) {
        window.hideGlassLoading();
      }
    };

    showSpinner('Sedang memproses hasil asesmen dan menyusun rekomendasi program studi terbaik...');

    try {
      const response = await fetch(window.BYOUTH_SUBMIT_URL || '/siswa/asesmen', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': token || '',
        },
        body: JSON.stringify({
          jawaban: answers,
          use_raport: useRaport,
          raport_grades: grades,
        }),
      });

      const data = await response.json();
      hideSpinner();

      if (data.success) {
        // Bersihkan draft setelah asesmen berhasil dikirim & disimpan
        if (draftSaveTimer) {
          clearTimeout(draftSaveTimer);
          draftSaveTimer = null;
        }
        clearLocalDraft();
        isInProgress = false;
        refreshDraftResumeBanner();

        // Pindah ke slide hasil
        if (slideDisclaimer) slideDisclaimer.style.display = 'none';
        if (slideQuestions) slideQuestions.style.display = 'none';
        if (slideIntro) slideIntro.style.display = 'none';
        if (slideResults) {
          slideResults.style.display = 'flex';
          renderResultsData(data);
          slideResults.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      } else {
        window.byouthAlert({
          title: 'Gagal Memproses Asesmen',
          text: data.message || 'Gagal memproses asesmen. Jawaban Anda tetap tersimpan aman sebagai draft.',
          icon: 'error'
        });
      }
    } catch (err) {
      hideSpinner();
      console.error(err);
      writeLocalDraft(false);
      setOfflineBannerVisible(true);
      refreshDraftResumeBanner();
      window.byouthAlert({
        title: 'Kendala Koneksi',
        text: 'Koneksi terputus saat mengirim jawaban asesmen. Jangan khawatir, seluruh jawaban Anda tetap tersimpan aman sebagai draft dan dapat dikirim ulang setelah koneksi stabil.',
        icon: 'warning'
      });
    }
  }

  // ── Init Event Listeners ────────────────────────────────────────────────
  function init() {
    buildStepDots();
    hydrateInitialDraft();

    function openQuestionSlideAt(indexToOpen) {
      isInProgress = true;
      if (slideIntro) slideIntro.style.display = 'none';
      if (slideQuestions) {
        slideQuestions.style.display = 'block';
        const safeIdx = Math.min(Math.max(0, indexToOpen || 0), Math.max(0, questions.length - 1));
        goToQuestion(safeIdx);
        slideQuestions.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    }

    // Toggle Rapor Box
    if (chkUseRaport && raportInputsGrid && raportOptionBox) {
      chkUseRaport.addEventListener('change', () => {
        applyRaportToggleUI(chkUseRaport.checked);
        if (isInProgress || Object.keys(answers).length > 0) {
          scheduleDraftSave(false);
        }
      });
    }

    // Mulai / Lanjutkan Asesmen dari Slide 0
    if (btnStartAsesmen) {
      btnStartAsesmen.addEventListener('click', () => {
        const resumeIdx = Object.keys(answers).length > 0 ? currentIndex : 0;
        openQuestionSlideAt(resumeIdx);
        if (Object.keys(answers).length > 0) {
          scheduleDraftSave(false);
        }
      });
    }

    // Tombol Lanjutkan Pengisian Soal pada Banner Draft
    if (btnResumeDraft) {
      btnResumeDraft.addEventListener('click', () => {
        openQuestionSlideAt(currentIndex);
      });
    }

    // Tombol Hapus Draft & Mulai Baru
    if (btnDiscardDraft) {
      btnDiscardDraft.addEventListener('click', async () => {
        const confirmed = await window.byouthConfirm({
          title: 'Hapus Draft Asesmen?',
          text: 'Seluruh jawaban yang tersimpan di draft akan dihapus dan pengisian soal dimulai dari awal.',
          confirmText: 'Ya, Hapus Draft',
          cancelText: 'Batal',
          isDanger: true
        });
        if (!confirmed) return;

        if (draftSaveTimer) {
          clearTimeout(draftSaveTimer);
          draftSaveTimer = null;
        }
        answers = {};
        currentIndex = 0;
        isInProgress = false;
        clearLocalDraft();
        await deleteServerDraft();
        updateStepDots();
        updateProgress();
        refreshDraftResumeBanner();
        if (window.byouthToast) {
          window.byouthToast({ type: 'info', message: 'Draft berhasil dihapus. Anda dapat memulai asesmen baru.' });
        }
      });
    }

    // Navigasi Soal
    if (btnPrev) {
      btnPrev.addEventListener('click', () => {
        if (currentIndex > 0) goToQuestion(currentIndex - 1);
      });
    }

    if (btnNext) {
      btnNext.addEventListener('click', () => {
        if (currentIndex < questions.length - 1) goToQuestion(currentIndex + 1);
      });
    }

    // Tombol Selesai Menjawab -> Ke Slide 43 (Disclaimer)
    if (btnFinish) {
      btnFinish.addEventListener('click', () => {
        const totalAnswered = Object.keys(answers).length;
        if (totalAnswered < questions.length) {
          window.byouthAlert({
            title: 'Pertanyaan Belum Lengkap',
            text: `Anda baru menjawab ${totalAnswered} dari ${questions.length} butir soal. Silakan lengkapi seluruh pertanyaan terlebih dahulu sebelum menyelesaikan asesmen.`,
            icon: 'warning'
          });
          return;
        }

        scheduleDraftSave(true);
        if (slideQuestions) slideQuestions.style.display = 'none';
        if (slideDisclaimer) {
          slideDisclaimer.style.display = 'block';
          slideDisclaimer.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    }

    // Tombol Slide 43 (Disclaimer) -> Submit & Tampilkan Hasil
    if (btnProceedToResults) {
      btnProceedToResults.addEventListener('click', () => {
        submitAssessmentToBackend();
      });
    }

    // Tombol Ulangi Asesmen
    if (btnRetakeAsesmen) {
      btnRetakeAsesmen.addEventListener('click', async () => {
        const confirmed = await window.byouthConfirm({
          title: 'Ulangi Asesmen?',
          text: 'Apakah Anda yakin ingin mengulang asesmen dari awal? Seluruh jawaban yang telah dipilih akan direset.',
          confirmText: 'Ya, Reset Jawaban',
          cancelText: 'Lanjutkan',
          isDanger: true
        });
        if (!confirmed) {
          return;
        }
        answers = {};
        currentIndex = 0;
        isInProgress = false;
        clearLocalDraft();
        await deleteServerDraft();
        updateStepDots();
        updateProgress();
        refreshDraftResumeBanner();
        if (slideResults) slideResults.style.display = 'none';
        if (slideDisclaimer) slideDisclaimer.style.display = 'none';
        if (slideIntro) {
          slideIntro.style.display = 'block';
          slideIntro.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    }

    // Deteksi Koneksi Terputus / Kembali Terhubung
    window.addEventListener('offline', () => {
      if (isInProgress || Object.keys(answers).length > 0) {
        writeLocalDraft(false);
      }
      setOfflineBannerVisible(true);
      refreshDraftResumeBanner();
    });

    window.addEventListener('online', async () => {
      setOfflineBannerVisible(false);
      if (hasUnsyncedChanges && (isInProgress || Object.keys(answers).length > 0)) {
        const res = await syncDraftToServer();
        if (res && res.ok && window.byouthToast) {
          window.byouthToast({
            type: 'success',
            message: 'Koneksi kembali terhubung. Draft soal berhasil disinkronkan.'
          });
        }
      }
    });

    // Simpan otomatis saat tab ditutup atau berpindah halaman
    function handlePageLeaveSave() {
      if (isInProgress && Object.keys(answers).length > 0) {
        writeLocalDraft(false);
        if (hasUnsyncedChanges && navigator.onLine) {
          syncDraftToServer({ keepalive: true });
        }
      }
    }

    window.addEventListener('pagehide', handlePageLeaveSave);
    document.addEventListener('visibilitychange', () => {
      if (document.visibilityState === 'hidden') {
        handlePageLeaveSave();
      }
    });

    // ── Fungsi Buka Tampilan Hasil Asesmen Tersimpan (Riwayat Terakhir / Sesi) ──
    function showLatestResults(customAsesmen = null) {
      const latest = customAsesmen || window.BYOUTH_LATEST_ASESMEN;
      if (!latest) {
        if (window.byouthAlert) {
          window.byouthAlert({
            title: 'Belum Ada Hasil Tersimpan',
            text: 'Anda belum memiliki riwayat asesmen yang telah selesai.',
            icon: 'info'
          });
        }
        return;
      }

      const rawHolland = latest.tipe_riasec || latest.holland_code || 'I–S–R';
      let topCodes = latest.tipe_tertinggi;
      if (!topCodes || !Array.isArray(topCodes) || topCodes.length === 0) {
        topCodes = rawHolland.replace(/[^A-Za-z]/g, '').split('').slice(0, 3);
      }
      if (!topCodes.length) topCodes = ['I', 'S', 'R'];

      const topInfo = topCodes.map(c => {
        const char = c.toUpperCase().trim();
        const info = (window.BYOUTH_RIASEC_INFO && window.BYOUTH_RIASEC_INFO[char]) || DEFAULT_RIASEC_INFO[char] || typeColorMap[char] || {};
        const fallback = DEFAULT_RIASEC_INFO[char] || {};

        let jur = info.jurusan || info.typical_fields || fallback.jurusan || ['Program Studi Relevan'];
        if (!Array.isArray(jur)) jur = [jur];
        jur = jur.map(j => String(j || '').trim()).filter(j => j && j !== 'undefined' && j !== 'null');
        if (jur.length === 0) jur = fallback.jurusan || ['Program Studi Relevan'];

        let kar = info.karier || fallback.karier || ['Praktisi Bidang Terkait'];
        if (!Array.isArray(kar)) kar = [kar];
        kar = kar.map(k => String(k || '').trim()).filter(k => k && k !== 'undefined' && k !== 'null');
        if (kar.length === 0) kar = fallback.karier || ['Praktisi Bidang Terkait'];

        let ling = info.lingkungan || fallback.lingkungan;
        if (!ling || ling === 'undefined' || ling === 'null') {
          ling = fallback.lingkungan || 'Lingkungan akademik dan profesional yang kolaboratif.';
        }

        return {
          code: char,
          name: info.name || fallback.name || char,
          headline: info.headline || fallback.headline || `Karakteristik Tipe ${char}`,
          description: info.description || fallback.description || `Profil minat Holland dimensi ${char}.`,
          jurusan: jur,
          karier: kar,
          lingkungan: ling,
          badge_color: info.badge_color || fallback.badge_color || info.color || '#30618C',
          badge_bg: info.badge_bg || fallback.badge_bg || info.bg || '#EBF3FA',
        };
      });

      const recList = latest.rekomendasi || [];
      const formattedRecs = recList.map(r => ({
        prodi_id: r.id_prodi || r.prodi_id,
        nama_prodi: r.program_studi?.nama_prodi || r.programStudi?.nama_prodi || r.nama_prodi || r.nama || r.prodi || 'Program Studi Pilihan',
        kode_prodi: r.program_studi?.kode_prodi || r.programStudi?.kode_prodi || r.kode_prodi || '',
        deskripsi: r.alasan || r.program_studi?.deskripsi || r.program_studi?.deskripsi_prodi || '',
        prospek_karier: r.prospek_karier || r.program_studi?.prospek_karier || '',
        skor: parseFloat(r.skor) || 90,
        alasan: r.alasan || '',
      }));

      // Kalkulasi skor distribusi visual 6 tipe RIASEC
      const order = ['R', 'I', 'A', 'S', 'E', 'C'];
      const rawScores = {};
      const percentScores = {};
      order.forEach((c) => {
        const rank = topCodes.indexOf(c);
        if (rank === 0) {
          percentScores[c] = 94;
          rawScores[c] = 33;
        } else if (rank === 1) {
          percentScores[c] = 86;
          rawScores[c] = 30;
        } else if (rank === 2) {
          percentScores[c] = 78;
          rawScores[c] = 27;
        } else {
          const idxOther = order.indexOf(c);
          percentScores[c] = Math.max(25, 55 - (idxOther * 6));
          rawScores[c] = Math.round((percentScores[c] / 100) * 35);
        }
      });

      const mockData = {
        riasec_result: {
          holland_code: topCodes.join('–'),
          top_types: topCodes,
          raw_scores: rawScores,
          percent_scores: percentScores,
        },
        top_types_info: topInfo,
        recommendations: formattedRecs,
        use_raport: Boolean(latest.nilai_raport_digunakan),
      };

      if (slideIntro) slideIntro.style.display = 'none';
      if (slideQuestions) slideQuestions.style.display = 'none';
      if (slideDisclaimer) slideDisclaimer.style.display = 'none';
      if (slideResults) {
        slideResults.style.display = 'flex';
        renderResultsData(mockData);

        if (latest.tanggal) {
          const dateEl = document.getElementById('resCompletedAtText');
          if (dateEl) {
            const d = new Date(latest.tanggal);
            dateEl.textContent = `Tersimpan pada ${d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' })}`;
          }
        }

        slideResults.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    }

    // Tombol Lihat Hasil Terakhir pada Header Asesmen
    if (btnViewLatestHistory) {
      btnViewLatestHistory.addEventListener('click', () => {
        showLatestResults();
      });
    }

    // Auto-buka hasil jika URL memiliki parameter ?view=hasil atau ?id=... atau hash #slideResults
    const urlParams = new URLSearchParams(window.location.search);
    if ((urlParams.get('view') === 'hasil' || urlParams.has('id') || window.location.hash === '#slideResults') && window.BYOUTH_LATEST_ASESMEN) {
      showLatestResults();
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

})();
