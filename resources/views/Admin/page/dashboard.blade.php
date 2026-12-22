<!-- Halaman Dashboard Admin -->
@extends('Admin.layout.app')

@section('content')
@php
    $pageTitle = 'Beranda';
    $active = 'beranda';
@endphp

<!-- Spesifikasi: 4 Card Metrics (Siswa, Psikolog, Prodi, Soal) -->
<div class="summary-grid" style="margin-bottom: 24px;">
    <!-- Card Total Siswa -->
    <div class="card-summary">
        <div class="summary-header">
            <h3 class="summary-title" style="text-transform: uppercase;">Total Siswa</h3>
            <div class="summary-icon-mini">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </div>
        </div>
        <div>
            <div class="dash-value" style="font-size: 32px; color: var(--c-text-heading);">{{ $totalSiswa ?? 0 }}</div>
            <p class="dash-hint">Siswa SMA/SMK terdaftar</p>
        </div>
    </div>

    <!-- Card Total Psikolog -->
    <div class="card-summary">
        <div class="summary-header">
            <h3 class="summary-title" style="text-transform: uppercase;">Total Psikolog</h3>
            <div class="summary-icon-mini">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </div>
        </div>
        <div>
            <div class="dash-value" style="font-size: 32px; color: var(--c-text-heading);">{{ $totalPsikolog ?? 0 }}</div>
            <p class="dash-hint">Psikolog konselor aktif</p>
        </div>
    </div>

    <!-- Card Total Prodi -->
    <div class="card-summary">
        <div class="summary-header">
            <h3 class="summary-title" style="text-transform: uppercase;">Total Prodi</h3>
            <div class="summary-icon-mini">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    <line x1="8" y1="6" x2="16" y2="6"></line>
                    <line x1="8" y1="10" x2="16" y2="10"></line>
                </svg>
            </div>
        </div>
        <div>
            <div class="dash-value" style="font-size: 32px; color: var(--c-text-heading);">{{ $totalProdi ?? 0 }}</div>
            <p class="dash-hint">Program studi rekomendasi</p>
        </div>
    </div>

    <!-- Card Total Soal Asesmen -->
    <div class="card-summary">
        <div class="summary-header">
            <h3 class="summary-title" style="text-transform: uppercase;">Total Soal Asesmen</h3>
            <div class="summary-icon-mini">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                    <polyline points="10 9 9 9 8 9"></polyline>
                </svg>
            </div>
        </div>
        <div>
            <div class="dash-value" style="font-size: 32px; color: var(--c-text-heading);">{{ $totalSoal ?? 0 }}</div>
            <p class="dash-hint">Bank instrumen soal aktif</p>
        </div>
    </div>
</div>

<div class="dashboard-lower-grid admin-beranda-lower">
    <!-- Jumlah Akun Ditambahkan (Data Real Database) -->
    <div class="steps-card-container admin-chart-card">
        <div class="section-title-wrap" style="margin-bottom: 12px; border-bottom: 1px solid var(--c-border); padding-bottom: 12px; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
            <div>
                <h2 class="section-title" style="font-size: 16px; text-transform: uppercase; margin: 0;">Jumlah Akun Ditambahkan</h2>
                <span style="font-size: 12.5px; color: var(--c-text-muted);">Penambahan akun Siswa &amp; Psikolog dalam 6 bulan terakhir</span>
            </div>
            <span style="font-size: 12.5px; font-weight: 700; color: var(--c-primary); background: #EAF2F8; border: 1px solid #B9D0E4; padding: 4px 10px; border-radius: 999px;">
                {{ $totalAkunDitambahkanPeriode ?? 0 }} Akun Ditambahkan
            </span>
        </div>
        <div id="chartWrapperAkun" style="flex: 1; width: 100%; min-height: 300px; position: relative; overflow: hidden;">
            <div id="chart-akun-ditambahkan" style="position: absolute; inset: 0; width: 100%; height: 100%;"></div>
        </div>
    </div>

    <!-- Right Column: Pintasan Navigasi -->
    <div class="steps-card-container admin-shortcut-card">
        <div class="section-title-wrap" style="margin-bottom: 16px; border-bottom: 1px solid var(--c-border); padding-bottom: 12px;">
            <div>
                <h2 class="section-title" style="font-size: 16px; text-transform: uppercase; margin: 0;">Pintasan Navigasi</h2>
                <span style="font-size: 12.5px; color: var(--c-text-muted);">Akses cepat manajemen data utama</span>
            </div>
        </div>
        <div class="admin-shortcut-list">
            <a href="{{ route('admin.pengguna') }}" class="admin-shortcut-link">
                <div>
                    <div class="admin-shortcut-title">— KELOLA AKUN PENGGUNA</div>
                    <div class="admin-shortcut-sub">Tambah, edit, atau nonaktifkan akun siswa &amp; psikolog</div>
                </div>
                <span class="admin-shortcut-badge">{{ $totalPengguna ?? 0 }} AKUN</span>
            </a>
            <a href="{{ route('admin.prodi') }}" class="admin-shortcut-link">
                <div>
                    <div class="admin-shortcut-title">— KELOLA PROGRAM STUDI</div>
                    <div class="admin-shortcut-sub">Kelola daftar prodi dan prospek karier</div>
                </div>
                <span class="admin-shortcut-badge">{{ $totalProdi ?? 0 }} PRODI</span>
            </a>
            <a href="{{ route('admin.asesmen') }}" class="admin-shortcut-link">
                <div>
                    <div class="admin-shortcut-title">— KELOLA SOAL ASESMEN</div>
                    <div class="admin-shortcut-sub">Kelola instrumen soal minat bakat RIASEC</div>
                </div>
                <span class="admin-shortcut-badge">{{ $totalSoal ?? 0 }} SOAL</span>
            </a>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .summary-grid[style*="margin-bottom: 24px"] {
        margin-bottom: 0 !important;
    }
    .admin-beranda-lower {
        grid-template-columns: 2fr 1fr;
        grid-template-rows: minmax(380px, 1fr);
        align-items: stretch;
        flex: 1;
        min-height: 0;
    }
    .admin-chart-card,
    .admin-shortcut-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        min-height: 0;
    }
    .admin-shortcut-list {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .admin-shortcut-link {
        flex: 1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 16px 18px;
        border: 1.5px solid var(--c-border);
        border-radius: var(--radius-sm);
        background: #FAFCFE;
        color: var(--c-text-heading);
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .admin-shortcut-link:hover {
        border-color: var(--c-primary);
        background: #F1F6FA;
    }
    .admin-shortcut-title {
        font-size: 13.5px;
        font-weight: 800;
        color: var(--c-text-heading);
        margin-bottom: 4px;
    }
    .admin-shortcut-sub {
        font-size: 12px;
        color: var(--c-text-muted);
        font-weight: 500;
        line-height: 1.4;
    }
    .admin-shortcut-badge {
        font-size: 12.5px;
        font-weight: 700;
        color: var(--c-primary);
        background: #EAF2F8;
        border: 1px solid #B9D0E4;
        padding: 4px 10px;
        border-radius: 999px;
        white-space: nowrap;
        flex-shrink: 0;
    }
    @media (max-width: 1200px) {
        .admin-beranda-lower {
            grid-template-columns: 1fr;
            grid-template-rows: auto;
            flex: none;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const labels = @json($chartLabels ?? []);
        const siswaData = @json($chartSiswaSeries ?? []);
        const psikologData = @json($chartPsikologSeries ?? []);
        const monthlyTotals = labels.map((_, idx) => (siswaData[idx] || 0) + (psikologData[idx] || 0));
        const maxTotal = Math.max(0, ...monthlyTotals);
        const yAxisMax = Math.max(5, Math.ceil(maxTotal * 1.2));
        const chartWrapper = document.getElementById('chartWrapperAkun');
        const getChartHeight = () => chartWrapper ? Math.max(300, chartWrapper.clientHeight - 4) : 320;
        let currentChartHeight = getChartHeight();

        var options = {
            series: [{
                name: 'Akun Siswa',
                data: siswaData
            }, {
                name: 'Akun Psikolog',
                data: psikologData
            }],
            chart: {
                height: currentChartHeight,
                type: 'bar',
                stacked: true,
                fontFamily: 'Plus Jakarta Sans, sans-serif',
                toolbar: { show: false }
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '46%',
                    borderRadius: 6,
                    borderRadiusApplication: 'end',
                    dataLabels: {
                        total: {
                            enabled: true,
                            formatter: function(val) {
                                return Number(val) > 0 ? val : '';
                            },
                            style: {
                                fontSize: '12px',
                                fontWeight: 700,
                                color: '#1E293B'
                            }
                        }
                    }
                }
            },
            colors: ['#30618C', '#F2B705'],
            dataLabels: {
                enabled: true,
                formatter: function(val) {
                    return val > 0 ? val : '';
                },
                style: {
                    fontSize: '11px',
                    fontWeight: 700
                }
            },
            stroke: {
                show: true,
                width: 1,
                colors: ['#FFFFFF']
            },
            xaxis: {
                categories: labels
            },
            yaxis: {
                min: 0,
                max: yAxisMax,
                tickAmount: yAxisMax <= 8 ? yAxisMax : 5,
                labels: {
                    formatter: function(val) {
                        return Math.round(val);
                    }
                }
            },
            legend: {
                position: 'top',
                horizontalAlign: 'left'
            },
            tooltip: {
                theme: 'light',
                shared: true,
                intersect: false,
                y: {
                    formatter: function(val) {
                        return val + ' akun';
                    }
                }
            }
        };

        var chart = new ApexCharts(document.querySelector("#chart-akun-ditambahkan"), options);
        chart.render();

        let resizeTimer = null;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
                const nextHeight = getChartHeight();
                if (Math.abs(nextHeight - currentChartHeight) > 4) {
                    currentChartHeight = nextHeight;
                    chart.updateOptions({ chart: { height: nextHeight } }, false, false);
                }
            }, 120);
        });
    });
</script>
@endpush
