<!-- Halaman Kelola Asesmen -->

@extends('Admin.layout.app')

@section('content')
@php
    $pageTitle = 'Kelola Bank Soal Asesmen';
    $active = 'kelola-asesmen';
@endphp

<div class="steps-card-container asesmen-admin-container">
    <!-- Section Header -->
    <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1.5px solid var(--c-border); padding-bottom: 12px; margin-bottom: 24px;">
        <h2 style="font-weight: 800; color: var(--c-text-heading); font-size: 16px; margin: 0;">
            Kelola Bank Soal Asesmen ({{ $soals->count() }})
        </h2>
    </div>

    <!-- BANK SOAL ASESMEN -->
    <div>
        <!-- Filters & Actions -->
        <div class="asesmen-toolbar">
            <div class="asesmen-filter-wrap">
                <span style="font-weight: 700; font-size: 13px; color: var(--c-text-muted); text-transform: uppercase;">Dimensi RIASEC:</span>
                <div class="asesmen-filter-pills">
                    @php
                        $dimensiList = [
                            'SEMUA' => 'Semua (' . ($totalBankSoal ?? $soals->count()) . ')',
                            'R' => 'R — Realistic',
                            'I' => 'I — Investigative',
                            'A' => 'A — Artistic',
                            'S' => 'S — Social',
                            'E' => 'E — Enterprising',
                            'C' => 'C — Conventional',
                        ];
                    @endphp
                    @foreach($dimensiList as $key => $lbl)
                        <a href="{{ route('admin.asesmen', ['dimensi' => $key]) }}" 
                           class="asesmen-filter-pill {{ ($dimensiAktif ?? 'SEMUA') === $key ? 'active' : '' }}">
                           {{ $lbl }}
                        </a>
                    @endforeach
                </div>
            </div>
            
            <button type="button" onclick="openModalTambahSoal()" class="asesmen-btn-tambah">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                TAMBAH SOAL ASESMEN
            </button>
        </div>

        <!-- Instruction info -->
        <div class="asesmen-info-bar">
            <span>Bank soal asesmen terpadu berbasis model <strong>Holland RIASEC</strong> (skala Likert 5 poin A–E).</span>
            <span class="asesmen-total-pill">Total Soal Aktif: {{ $soals->count() }}</span>
        </div>

        <!-- Questions List -->
        <div style="display: flex; flex-direction: column; gap: 16px;">
            @forelse($soals as $soal)
                <div class="asesmen-soal-card">
                    <div class="asesmen-soal-header">
                        <div class="asesmen-soal-main">
                            <div class="asesmen-soal-num">
                                #{{ $soal->id_asesmen }}
                            </div>
                            <div class="asesmen-soal-content">
                                <div class="asesmen-soal-meta">
                                    @php
                                        $typeChar = strtoupper(substr(trim((string) ($soal->tipe_riasec ?? $soal->kategori)), 0, 1));
                                        $badgeMap = [
                                            'R' => ['label' => 'R — REALISTIC', 'bg' => '#EAF2F8', 'color' => '#30618C', 'border' => '#30618C'],
                                            'I' => ['label' => 'I — INVESTIGATIVE', 'bg' => '#E0F2FE', 'color' => '#026AA2', 'border' => '#0BA5EC'],
                                            'A' => ['label' => 'A — ARTISTIC', 'bg' => '#FDF2FA', 'color' => '#C11574', 'border' => '#EE46BC'],
                                            'S' => ['label' => 'S — SOCIAL', 'bg' => '#ECFDF3', 'color' => '#027A48', 'border' => '#12B76A'],
                                            'E' => ['label' => 'E — ENTERPRISING', 'bg' => '#FFF9E6', 'color' => '#7A5400', 'border' => '#F2B705'],
                                            'C' => ['label' => 'C — CONVENTIONAL', 'bg' => '#F4EBFF', 'color' => '#6941C6', 'border' => '#9E77ED'],
                                        ];
                                        $badge = $badgeMap[$typeChar] ?? ['label' => 'RIASEC', 'bg' => '#EAF2F8', 'color' => '#30618C', 'border' => '#30618C'];
                                    @endphp
                                    <span style="font-weight: 700; font-size: 11px; padding: 2px 8px; border: 1px solid {{ $badge['border'] }}; border-radius: 4px; text-transform: uppercase; background: {{ $badge['bg'] }}; color: {{ $badge['color'] }}; white-space: nowrap;">
                                        {{ $badge['label'] }}
                                    </span>
                                    <span style="font-size: 13px; color: var(--c-text-muted); white-space: nowrap;">{{ count($soal->pilihan_jawaban ?? []) }} Pilihan Jawaban</span>
                                </div>
                                <div class="asesmen-soal-text">{{ $soal->pertanyaan }}</div>
                            </div>
                        </div>
                        <div class="asesmen-soal-actions">
                            <button type="button" 
                                onclick='openModalEditSoal(@json($soal))'
                                class="asesmen-btn-edit">
                                EDIT SOAL
                            </button>
                            <form action="{{ route('admin.asesmen.destroy', $soal->id_asesmen) }}" method="POST" class="asesmen-delete-form" onsubmit="return confirm('Apakah Anda yakin ingin menghapus soal asesmen #{{ $soal->id_asesmen }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="asesmen-btn-delete">
                                    HAPUS
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Choices Preview -->
                    @if(!empty($soal->pilihan_jawaban))
                        <div class="asesmen-choices-grid">
                            @foreach($soal->pilihan_jawaban as $opt)
                                <div class="asesmen-choice-item">
                                    <span style="min-width: 0;"><strong>{{ $opt['label'] ?? '-' }}.</strong> {{ Str::limit($opt['teks'] ?? '', 40) }}</span>
                                    <span class="asesmen-choice-weight">Bobot {{ $opt['bobot'] ?? 0 }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                <div style="padding: 40px; text-align: center; border: 1.5px dashed var(--c-border); border-radius: var(--radius-md); color: var(--c-text-muted);">
                    Belum ada soal pada filter dimensi <strong>{{ $dimensiAktif ?? 'SEMUA' }}</strong>. Klik tombol <strong>+ TAMBAH SOAL ASESMEN</strong> di atas untuk menambahkan.
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- ================= MODAL TAMBAH SOAL ================= -->
<div id="modalTambahSoal" class="asesmen-modal-backdrop" style="display: none;">
    <div class="asesmen-modal-box">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="font-size: 18px; font-weight: 800; color: var(--c-text-heading);">Tambah Soal Asesmen Baru</h3>
            <button type="button" onclick="closeModalTambahSoal()" style="font-size: 20px; font-weight: 700; color: var(--c-text-muted); cursor: pointer;">&times;</button>
        </div>

        <form action="{{ route('admin.asesmen.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 13px; font-weight: 700; color: var(--c-text-heading); margin-bottom: 6px;">Dimensi Holland RIASEC</label>
                <select name="tipe_riasec" required style="width: 100%; padding: 10px 14px; border: 1.5px solid var(--c-border); border-radius: var(--radius-sm); font-size: 14px; outline: none; background: #fff;">
                    <option value="R - Realistic">R — Realistic (Praktikal & Keteknikan)</option>
                    <option value="I - Investigative">I — Investigative (Analitis & Riset Ilmiah)</option>
                    <option value="A - Artistic">A — Artistic (Kreatif, Desain & Ekspresi Seni)</option>
                    <option value="S - Social">S — Social (Sosial, Pelayanan & Kolaborasi)</option>
                    <option value="E - Enterprising">E — Enterprising (Kepemimpinan, Negosiasi & Bisnis)</option>
                    <option value="C - Conventional">C — Conventional (Organisasi, Data & Keteraturan)</option>
                </select>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 13px; font-weight: 700; color: var(--c-text-heading); margin-bottom: 6px;">Teks Pertanyaan</label>
                <textarea name="pertanyaan" required rows="3" placeholder="Tuliskan pertanyaan asesmen secara lugas dan mudah dipahami siswa..." style="width: 100%; padding: 10px 14px; border: 1.5px solid var(--c-border); border-radius: var(--radius-sm); font-size: 14px; outline: none; resize: vertical;"></textarea>
            </div>

            <div style="padding: 12px 14px; background: #F8FAFC; border: 1.5px solid var(--c-border); border-radius: var(--radius-sm); margin-bottom: 20px; font-size: 13px; color: var(--c-text-body); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                <span style="display: flex; align-items: center; gap: 8px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--c-primary); flex-shrink: 0;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                    Pilihan jawaban otomatis terkunci pada <strong>Skala Likert Baku (A–E)</strong>
                </span>
                <span style="font-size: 11px; font-weight: 700; color: var(--c-primary); background: #EAF2F8; padding: 2px 8px; border-radius: 4px; white-space: nowrap;">Bobot 1–5 Baku</span>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 24px;">
                <button type="button" onclick="closeModalTambahSoal()" style="padding: 10px 18px; border: 1px solid var(--c-border); background: var(--c-white); border-radius: var(--radius-sm); font-weight: 600; cursor: pointer;">Batal</button>
                <button type="submit" style="padding: 10px 22px; background: var(--c-primary); color: #fff; border: none; border-radius: var(--radius-sm); font-weight: 700; cursor: pointer;">Simpan Soal</button>
            </div>
        </form>
    </div>
</div>

<!-- ================= MODAL EDIT SOAL ================= -->
<div id="modalEditSoal" class="asesmen-modal-backdrop" style="display: none;">
    <div class="asesmen-modal-box">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="font-size: 18px; font-weight: 800; color: var(--c-text-heading);">Edit Soal Asesmen</h3>
            <button type="button" onclick="closeModalEditSoal()" style="font-size: 20px; font-weight: 700; color: var(--c-text-muted); cursor: pointer;">&times;</button>
        </div>

        <form id="formEditSoal" method="POST">
            @csrf
            @method('PUT')
            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 13px; font-weight: 700; color: var(--c-text-heading); margin-bottom: 6px;">Dimensi Holland RIASEC</label>
                <select name="tipe_riasec" id="editSoalTipeRiasec" required style="width: 100%; padding: 10px 14px; border: 1.5px solid var(--c-border); border-radius: var(--radius-sm); font-size: 14px; outline: none; background: #fff;">
                    <option value="R - Realistic">R — Realistic (Praktikal & Keteknikan)</option>
                    <option value="I - Investigative">I — Investigative (Analitis & Riset Ilmiah)</option>
                    <option value="A - Artistic">A — Artistic (Kreatif, Desain & Ekspresi Seni)</option>
                    <option value="S - Social">S — Social (Sosial, Pelayanan & Kolaborasi)</option>
                    <option value="E - Enterprising">E — Enterprising (Kepemimpinan, Negosiasi & Bisnis)</option>
                    <option value="C - Conventional">C — Conventional (Organisasi, Data & Keteraturan)</option>
                </select>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 13px; font-weight: 700; color: var(--c-text-heading); margin-bottom: 6px;">Teks Pertanyaan</label>
                <textarea name="pertanyaan" id="editSoalPertanyaan" required rows="4" style="width: 100%; padding: 10px 14px; border: 1.5px solid var(--c-border); border-radius: var(--radius-sm); font-size: 14px; outline: none; resize: vertical;"></textarea>
            </div>

            <div style="padding: 12px 14px; background: #F8FAFC; border: 1.5px solid var(--c-border); border-radius: var(--radius-sm); margin-bottom: 20px; font-size: 13px; color: var(--c-text-body); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                <span style="display: flex; align-items: center; gap: 8px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--c-primary); flex-shrink: 0;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                    Pilihan jawaban otomatis terkunci pada <strong>Skala Likert Baku (A–E)</strong>
                </span>
                <span style="font-size: 11px; font-weight: 700; color: var(--c-primary); background: #EAF2F8; padding: 2px 8px; border-radius: 4px; white-space: nowrap;">Bobot 1–5 Baku</span>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 24px;">
                <button type="button" onclick="closeModalEditSoal()" style="padding: 10px 18px; border: 1px solid var(--c-border); background: var(--c-white); border-radius: var(--radius-sm); font-weight: 600; cursor: pointer;">Batal</button>
                <button type="submit" style="padding: 10px 22px; background: var(--c-primary); color: #fff; border: none; border-radius: var(--radius-sm); font-weight: 700; cursor: pointer;">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@push('styles')
<style>
    .asesmen-admin-container {
        padding: 24px;
    }
    .asesmen-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 16px;
    }
    .asesmen-filter-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .asesmen-filter-pills {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }
    .asesmen-filter-pill {
        padding: 6px 14px;
        border-radius: var(--radius-sm);
        font-size: 13px;
        text-decoration: none;
        background: var(--c-white);
        color: var(--c-text-body);
        border: 1px solid var(--c-border);
        font-weight: 600;
        transition: all 0.15s ease;
    }
    .asesmen-filter-pill.active {
        background: var(--c-primary);
        color: var(--c-white);
        border-color: var(--c-primary);
        font-weight: 700;
    }
    .asesmen-btn-tambah {
        padding: 10px 20px;
        background-color: var(--c-primary);
        border: 2px solid var(--c-primary);
        border-radius: var(--radius-sm);
        font-weight: 700;
        font-size: 14px;
        color: var(--c-white);
        cursor: pointer;
        transition: background-color 0.2s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .asesmen-info-bar {
        padding: 12px 16px;
        background: var(--c-bg);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-sm);
        margin-bottom: 20px;
        font-size: 13px;
        color: var(--c-text-body);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .asesmen-total-pill {
        font-weight: 700;
        color: var(--c-primary);
        white-space: nowrap;
        background: #EAF2F8;
        border: 1px solid #B9D0E4;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 12.5px;
    }
    .asesmen-soal-card {
        border: 1.5px solid var(--c-border);
        border-radius: var(--radius-md);
        padding: 20px;
        background: var(--c-white);
        box-sizing: border-box;
        width: 100%;
    }
    .asesmen-soal-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 14px;
        gap: 16px;
    }
    .asesmen-soal-main {
        display: flex;
        gap: 14px;
        align-items: flex-start;
        flex: 1;
        min-width: 0;
    }
    .asesmen-soal-num {
        font-weight: 800;
        font-size: 15px;
        color: var(--c-text-heading);
        padding: 4px 10px;
        background: var(--c-bg);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-sm);
        flex-shrink: 0;
    }
    .asesmen-soal-content {
        flex: 1;
        min-width: 0;
    }
    .asesmen-soal-meta {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        flex-wrap: wrap;
    }
    .asesmen-soal-text {
        font-weight: 700;
        font-size: 15px;
        color: var(--c-text-heading);
        line-height: 1.45;
        word-break: break-word;
    }
    .asesmen-soal-actions {
        display: flex;
        gap: 8px;
        flex-shrink: 0;
    }
    .asesmen-delete-form {
        display: inline-block;
        margin: 0;
    }
    .asesmen-btn-edit {
        padding: 7px 14px;
        border: 1px solid var(--c-border);
        background: var(--c-white);
        border-radius: var(--radius-sm);
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        color: var(--c-primary);
        white-space: nowrap;
    }
    .asesmen-btn-delete {
        padding: 7px 14px;
        border: 1px solid #FECDCA;
        background: #FFF4F2;
        color: #B42318;
        border-radius: var(--radius-sm);
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
    }
    .asesmen-choices-grid {
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px dashed var(--c-border);
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(min(100%, 240px), 1fr));
        gap: 8px;
    }
    .asesmen-choice-item {
        font-size: 12px;
        color: var(--c-text-body);
        background: var(--c-bg);
        padding: 6px 10px;
        border-radius: 6px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        min-width: 0;
    }
    .asesmen-choice-weight {
        font-weight: 700;
        font-size: 11px;
        color: var(--c-text-muted);
        background: var(--c-white);
        padding: 1px 6px;
        border-radius: 4px;
        border: 1px solid var(--c-border);
        white-space: nowrap;
        flex-shrink: 0;
    }
    .asesmen-modal-backdrop {
        position: fixed;
        inset: 0;
        padding: 16px;
        background: rgba(15, 23, 42, 0.55);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(4px);
    }
    .asesmen-modal-box {
        background: var(--c-white);
        border-radius: var(--radius-md);
        width: 100%;
        max-width: 620px;
        padding: 28px;
        box-shadow: var(--shadow-lg);
        max-height: 90vh;
        overflow-y: auto;
        box-sizing: border-box;
    }

    @media (max-width: 640px) {
        .asesmen-admin-container {
            padding: 16px;
        }
        .asesmen-toolbar {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }
        .asesmen-filter-pills {
            gap: 6px;
        }
        .asesmen-filter-pill {
            font-size: 12px;
            padding: 6px 10px;
        }
        .asesmen-btn-tambah {
            width: 100%;
        }
        .asesmen-info-bar {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }
        .asesmen-soal-card {
            padding: 14px;
        }
        .asesmen-soal-header {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
            margin-bottom: 12px;
        }
        .asesmen-soal-main {
            gap: 10px;
        }
        .asesmen-soal-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            gap: 8px;
        }
        .asesmen-delete-form,
        .asesmen-btn-edit,
        .asesmen-btn-delete {
            width: 100%;
            text-align: center;
            display: block;
            box-sizing: border-box;
        }
        .asesmen-modal-box {
            padding: 20px;
        }
    }
</style>
@endpush

<script>
function openModalTambahSoal() {
    document.getElementById('modalTambahSoal').style.display = 'flex';
}
function closeModalTambahSoal() {
    document.getElementById('modalTambahSoal').style.display = 'none';
}

function openModalEditSoal(soal) {
    const modal = document.getElementById('modalEditSoal');
    const form = document.getElementById('formEditSoal');
    form.action = `/admin/asesmen/${soal.id_asesmen || soal.id}`;

    const typeChar = (soal.tipe_riasec ? soal.tipe_riasec.charAt(0) : 'R').toUpperCase();
    const mapVal = {
        'R': 'R - Realistic',
        'I': 'I - Investigative',
        'A': 'A - Artistic',
        'S': 'S - Social',
        'E': 'E - Enterprising',
        'C': 'C - Conventional'
    };
    document.getElementById('editSoalTipeRiasec').value = mapVal[typeChar] || 'R - Realistic';
    document.getElementById('editSoalPertanyaan').value = soal.pertanyaan || '';

    modal.style.display = 'flex';
}
function closeModalEditSoal() {
    document.getElementById('modalEditSoal').style.display = 'none';
}
</script>
@endsection
