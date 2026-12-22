#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
=============================================================================
B-YOUTH: KATALOG DATA PROGRAM STUDI SIMULASI (data_catalog.py)
=============================================================================
Dataset program studi untuk pengujian dan demonstrasi sistem rekomendasi.

PERINGATAN RESMI:
Dataset ini merupakan data simulasi edukatif untuk keperluan pemodelan
dan demonstrasi prototipe B-Youth (Buddy For Youth), bukan data resmi,
bukan peringkat resmi perguruan tinggi, dan bukan akreditasi institusi tertentu.
=============================================================================
"""

from typing import List, Dict, Any

SIMULATION_DISCLAIMER: str = (
    "Data simulasi edukatif internal prototipe B-Youth. "
    "Mencakup 36 pilihan program studi komprehensif dari rumpun Saintek, Soshum, Medis, Teknik, dan Seni."
)

SAMPLE_PROGRAM_STUDI: List[Dict[str, Any]] = [
    # ── 1. RUMPUN REKOMENDASI DIMENSI REALISTIC (R) ──
    {
        'id_prodi': 1,
        'kode_prodi': 'PRODI-TM',
        'nama_prodi': 'Teknik Mesin',
        'tipe_riasec': 'R, I, C',
        'riasec_vector': [95.0, 75.0, 20.0, 20.0, 30.0, 60.0],
        'relevant_subjects': {'Matematika': 0.45, 'IPAS': 0.40, 'Bahasa Inggris': 0.15},
        'cluster': 'teknologi_rekayasa',
        'deskripsi_prodi': 'Mempelajari konversi energi, termodinamika, perancangan mekanikal, proses manufaktur presisi, serta pemeliharaan sistem mesin industri.',
        'prospek_karier': 'Mechanical Engineer, Maintenance Engineer, Quality Control Lead, Manufacturing Engineer'
    },
    {
        'id_prodi': 2,
        'kode_prodi': 'PRODI-TS',
        'nama_prodi': 'Teknik Sipil',
        'tipe_riasec': 'R, I, C',
        'riasec_vector': [90.0, 70.0, 30.0, 20.0, 35.0, 65.0],
        'relevant_subjects': {'Matematika': 0.45, 'IPAS': 0.40, 'Bahasa Inggris': 0.15},
        'cluster': 'teknologi_rekayasa',
        'deskripsi_prodi': 'Mempelajari perancangan struktur bangunan tahan gempa, jembatan, jalan raya, geoteknik, sumber daya air, serta manajemen proyek konstruksi.',
        'prospek_karier': 'Civil Engineer, Structural Engineer, Construction Project Manager, Surveyor Lapangan'
    },
    {
        'id_prodi': 3,
        'kode_prodi': 'PRODI-TE',
        'nama_prodi': 'Teknik Elektro',
        'tipe_riasec': 'R, I, C',
        'riasec_vector': [90.0, 85.0, 20.0, 20.0, 30.0, 65.0],
        'relevant_subjects': {'Matematika': 0.50, 'IPAS': 0.35, 'Bahasa Inggris': 0.15},
        'cluster': 'teknologi_rekayasa',
        'deskripsi_prodi': 'Mempelajari sistem tenaga listrik, elektronika, telekomunikasi, teknik kendali, otomasi industri, dan sistem tertanam.',
        'prospek_karier': 'Electrical Engineer, Automation & Robotics Engineer, Embedded System Developer, Control Specialist'
    },
    {
        'id_prodi': 4,
        'kode_prodi': 'PRODI-TL',
        'nama_prodi': 'Teknik Lingkungan',
        'tipe_riasec': 'R, I, S',
        'riasec_vector': [85.0, 80.0, 20.0, 60.0, 25.0, 45.0],
        'relevant_subjects': {'IPAS': 0.45, 'Matematika': 0.35, 'Bahasa Inggris': 0.20},
        'cluster': 'teknologi_rekayasa',
        'deskripsi_prodi': 'Mempelajari pengendalian pencemaran lingkungan, pengelolaan air bersih dan limbah, analisis mengenai dampak lingkungan (AMDAL), serta keberlanjutan ekosistem.',
        'prospek_karier': 'Environmental Engineer, HSE Officer, Water Treatment Specialist, Konsultan AMDAL'
    },
    {
        'id_prodi': 5,
        'kode_prodi': 'PRODI-TG',
        'nama_prodi': 'Teknik Pertambangan',
        'tipe_riasec': 'R, I, C',
        'riasec_vector': [95.0, 75.0, 15.0, 20.0, 30.0, 60.0],
        'relevant_subjects': {'IPAS': 0.45, 'Matematika': 0.40, 'Bahasa Inggris': 0.15},
        'cluster': 'teknologi_rekayasa',
        'deskripsi_prodi': 'Mempelajari eksplorasi sumber daya mineral dan batubara, mekanika batuan, perencanaan tambang, pengolahan bahan galian, dan reklamasi pascatambang.',
        'prospek_karier': 'Mining Engineer, Mine Planning Engineer, Geotechnical Engineer, Exploration Specialist'
    },
    {
        'id_prodi': 6,
        'kode_prodi': 'PRODI-AGRO',
        'nama_prodi': 'Agroteknologi',
        'tipe_riasec': 'R, I, C',
        'riasec_vector': [85.0, 80.0, 20.0, 35.0, 30.0, 60.0],
        'relevant_subjects': {'IPAS': 0.50, 'Matematika': 0.30, 'Bahasa Inggris': 0.20},
        'cluster': 'teknologi_rekayasa',
        'deskripsi_prodi': 'Mempelajari ilmu tanah, pemuliaan dan bioteknologi tanaman, budidaya pertanian presisi, serta perlindungan tanaman berkelanjutan.',
        'prospek_karier': 'Agronomist, Smart Farming Specialist, Pengelola Perkebunan, Peneliti Tanaman'
    },

    # ── 2. RUMPUN REKOMENDASI DIMENSI INVESTIGATIVE (I) ──
    {
        'id_prodi': 7,
        'kode_prodi': 'PRODI-TI',
        'nama_prodi': 'Teknik Informatika',
        'tipe_riasec': 'I, R, C',
        'riasec_vector': [40.0, 95.0, 25.0, 20.0, 30.0, 75.0],
        'relevant_subjects': {'Matematika': 0.50, 'IPAS': 0.30, 'Bahasa Inggris': 0.20},
        'cluster': 'teknologi_rekayasa',
        'deskripsi_prodi': 'Mempelajari rekayasa perangkat lunak, struktur data dan algoritma, kecerdasan buatan, basis data, keamanan siber, serta sistem komputasi.',
        'prospek_karier': 'Software Engineer, Data Scientist, AI Specialist, Cloud Solutions Architect'
    },
    {
        'id_prodi': 8,
        'kode_prodi': 'PRODI-STAT',
        'nama_prodi': 'Statistika',
        'tipe_riasec': 'I, C, R',
        'riasec_vector': [30.0, 95.0, 20.0, 20.0, 40.0, 90.0],
        'relevant_subjects': {'Matematika': 0.55, 'IPAS': 0.25, 'Bahasa Inggris': 0.20},
        'cluster': 'teknologi_rekayasa',
        'deskripsi_prodi': 'Mempelajari teori peluang, pemodelan statistik, analisis data besar, peramalan kuantitatif, dan pengambilan keputusan berbasis data.',
        'prospek_karier': 'Data Analyst, Machine Learning Engineer, Statistician, Quantitative Researcher'
    },
    {
        'id_prodi': 9,
        'kode_prodi': 'PRODI-KED',
        'nama_prodi': 'Kedokteran',
        'tipe_riasec': 'I, S, R',
        'riasec_vector': [35.0, 95.0, 20.0, 85.0, 30.0, 50.0],
        'relevant_subjects': {'IPAS': 0.50, 'Matematika': 0.25, 'Bahasa Inggris': 0.25},
        'cluster': 'medis_hayati',
        'deskripsi_prodi': 'Mempelajari anatomi, fisiologi, patologi, farmakologi, diagnosis klinis penyakit, serta upaya promotif, preventif, dan kuratif kesehatan manusia.',
        'prospek_karier': 'Dokter Umum (pasca profesi), Peneliti Biomedis Klinis, Konsultan Layanan Kesehatan'
    },
    {
        'id_prodi': 10,
        'kode_prodi': 'PRODI-FARM',
        'nama_prodi': 'Farmasi',
        'tipe_riasec': 'I, S, C',
        'riasec_vector': [25.0, 95.0, 20.0, 70.0, 30.0, 65.0],
        'relevant_subjects': {'IPAS': 0.50, 'Matematika': 0.30, 'Bahasa Inggris': 0.20},
        'cluster': 'medis_hayati',
        'deskripsi_prodi': 'Mempelajari kimia farmasi, formulasi sediaan obat, farmakologi, pengawasan mutu produk kesehatan, dan pelayanan farmasi klinis.',
        'prospek_karier': 'Apoteker (pasca profesi), Quality Assurance Farmasi, Formulator Obat, Peneliti R&D Medis'
    },
    {
        'id_prodi': 11,
        'kode_prodi': 'PRODI-BIO',
        'nama_prodi': 'Biologi',
        'tipe_riasec': 'I, R, C',
        'riasec_vector': [35.0, 95.0, 25.0, 30.0, 30.0, 65.0],
        'relevant_subjects': {'IPAS': 0.50, 'Matematika': 0.30, 'Bahasa Inggris': 0.20},
        'cluster': 'medis_hayati',
        'deskripsi_prodi': 'Mempelajari keanekaragaman hayati, biologi molekuler, genetika, mikrobiologi, ekologi, serta pemanfaatan sumber daya hayati terapan.',
        'prospek_karier': 'Peneliti Hayati, Mikrobiolog Industri, Analis Laboratorium Biologi, Konservasionis'
    },
    {
        'id_prodi': 12,
        'kode_prodi': 'PRODI-TK',
        'nama_prodi': 'Teknik Kimia',
        'tipe_riasec': 'I, R, C',
        'riasec_vector': [65.0, 90.0, 20.0, 20.0, 30.0, 65.0],
        'relevant_subjects': {'Matematika': 0.45, 'IPAS': 0.40, 'Bahasa Inggris': 0.15},
        'cluster': 'teknologi_rekayasa',
        'deskripsi_prodi': 'Mempelajari transformasi bahan baku menjadi produk bernilai guna melalui proses reaksi kimia, termodinamika teknik, dan perancangan pabrik kimia.',
        'prospek_karier': 'Chemical Process Engineer, Plant Operations Specialist, R&D Material Engineer, Petrochemical Analyst'
    },

    # ── 3. RUMPUN REKOMENDASI DIMENSI ARTISTIC (A) ──
    {
        'id_prodi': 13,
        'kode_prodi': 'PRODI-DKV',
        'nama_prodi': 'Desain Komunikasi Visual',
        'tipe_riasec': 'A, E, R',
        'riasec_vector': [45.0, 25.0, 95.0, 30.0, 70.0, 25.0],
        'relevant_subjects': {'Bahasa Indonesia': 0.35, 'Bahasa Inggris': 0.35, 'IPAS': 0.15, 'Matematika': 0.15},
        'cluster': 'desain_kreatif',
        'deskripsi_prodi': 'Mempelajari tipografi, ilustrasi, fotografi, perancangan identitas merek (branding), desain antarmuka digital, dan komunikasi visual kreatif.',
        'prospek_karier': 'Graphic Designer, Art Director, UI/UX Designer, Motion Graphic Artist'
    },
    {
        'id_prodi': 14,
        'kode_prodi': 'PRODI-ARS',
        'nama_prodi': 'Arsitektur',
        'tipe_riasec': 'A, R, I',
        'riasec_vector': [65.0, 60.0, 95.0, 25.0, 35.0, 40.0],
        'relevant_subjects': {'Matematika': 0.30, 'IPAS': 0.30, 'Bahasa Indonesia': 0.20, 'Bahasa Inggris': 0.20},
        'cluster': 'desain_kreatif',
        'deskripsi_prodi': 'Mempelajari perancangan bangunan dan tata ruang binaan yang memadukan fungsi, struktur konstruksi, estetika, serta keberlanjutan lingkungan.',
        'prospek_karier': 'Architect, Urban Planner, Spatial Designer, 3D Architectural Visualizer'
    },
    {
        'id_prodi': 15,
        'kode_prodi': 'PRODI-DES',
        'nama_prodi': 'Desain Interior',
        'tipe_riasec': 'A, R, E',
        'riasec_vector': [60.0, 30.0, 95.0, 30.0, 65.0, 35.0],
        'relevant_subjects': {'Bahasa Indonesia': 0.35, 'Bahasa Inggris': 0.35, 'Matematika': 0.15, 'IPAS': 0.15},
        'cluster': 'desain_kreatif',
        'deskripsi_prodi': 'Mempelajari tata ruang dalam bangunan, ergonomi furnitur, material interior, pencahayaan, serta estetika ruang hunian maupun komersial.',
        'prospek_karier': 'Interior Designer, Spatial Stylist, Exhibition Designer, Furniture Developer'
    },
    {
        'id_prodi': 16,
        'kode_prodi': 'PRODI-FILM',
        'nama_prodi': 'Film dan Televisi',
        'tipe_riasec': 'A, E, S',
        'riasec_vector': [35.0, 25.0, 95.0, 55.0, 75.0, 25.0],
        'relevant_subjects': {'Bahasa Indonesia': 0.40, 'Bahasa Inggris': 0.35, 'IPAS': 0.15, 'Matematika': 0.10},
        'cluster': 'desain_kreatif',
        'deskripsi_prodi': 'Mempelajari penulisan skenario, penyutradaraan, sinematografi, penyuntingan gambar dan suara, serta produksi program audio visual.',
        'prospek_karier': 'Film Director, Video Editor, Cinematographer, Scriptwriter, Creative Producer'
    },
    {
        'id_prodi': 17,
        'kode_prodi': 'PRODI-SAST',
        'nama_prodi': 'Sastra Inggris',
        'tipe_riasec': 'A, S, E',
        'riasec_vector': [15.0, 35.0, 90.0, 75.0, 65.0, 35.0],
        'relevant_subjects': {'Bahasa Inggris': 0.50, 'Bahasa Indonesia': 0.35, 'IPAS': 0.15},
        'cluster': 'sosial_humaniora',
        'deskripsi_prodi': 'Mempelajari kesusastraan berbahasa Inggris, linguistik, kajian budaya, penulisan kreatif, serta penerjemahan profesional.',
        'prospek_karier': 'Translator & Interpreter, Content Strategist, Copywriter, Editor, Diplomatic Staff'
    },
    {
        'id_prodi': 18,
        'kode_prodi': 'PRODI-MUSIK',
        'nama_prodi': 'Seni Musik',
        'tipe_riasec': 'A, R, E',
        'riasec_vector': [60.0, 25.0, 95.0, 40.0, 65.0, 30.0],
        'relevant_subjects': {'Bahasa Indonesia': 0.35, 'Bahasa Inggris': 0.35, 'IPAS': 0.15, 'Matematika': 0.15},
        'cluster': 'desain_kreatif',
        'deskripsi_prodi': 'Mempelajari teori dan harmoni musik, komposisi, aransemen, pertunjukan instrumen atau vokal, serta tata produksi musik.',
        'prospek_karier': 'Music Producer, Sound Designer, Komponis, Pengajar Musik'
    },

    # ── 4. RUMPUN REKOMENDASI DIMENSI SOCIAL (S) ──
    {
        'id_prodi': 19,
        'kode_prodi': 'PRODI-PSI',
        'nama_prodi': 'Psikologi',
        'tipe_riasec': 'S, I, A',
        'riasec_vector': [20.0, 85.0, 50.0, 95.0, 40.0, 35.0],
        'relevant_subjects': {'Bahasa Indonesia': 0.40, 'Bahasa Inggris': 0.30, 'IPAS': 0.30},
        'cluster': 'sosial_humaniora',
        'deskripsi_prodi': 'Mempelajari perilaku manusia, proses mental kognitif, asesmen psikologis, perkembangan individu, serta dinamika kesehatan mental dan organisasi.',
        'prospek_karier': 'Psikolog (lanjut profesi), Konselor Pendidikan, HR Specialist, People Development, UX Researcher'
    },
    {
        'id_prodi': 20,
        'kode_prodi': 'PRODI-BK',
        'nama_prodi': 'Bimbingan dan Konseling',
        'tipe_riasec': 'S, A, E',
        'riasec_vector': [15.0, 35.0, 65.0, 95.0, 65.0, 35.0],
        'relevant_subjects': {'Bahasa Indonesia': 0.40, 'Bahasa Inggris': 0.30, 'IPAS': 0.30},
        'cluster': 'sosial_humaniora',
        'deskripsi_prodi': 'Mempelajari teori dan praktik layanan konseling, asesmen potensi peserta didik, bimbingan karier, serta pendampingan perkembangan remaja.',
        'prospek_karier': 'Guru Bimbingan dan Konseling (BK), Career Counselor, Fasilitator Pelatihan, Konsultan Edukasi'
    },
    {
        'id_prodi': 21,
        'kode_prodi': 'PRODI-KEP',
        'nama_prodi': 'Keperawatan',
        'tipe_riasec': 'S, I, R',
        'riasec_vector': [45.0, 75.0, 20.0, 95.0, 30.0, 45.0],
        'relevant_subjects': {'IPAS': 0.45, 'Bahasa Indonesia': 0.30, 'Bahasa Inggris': 0.15, 'Matematika': 0.10},
        'cluster': 'medis_hayati',
        'deskripsi_prodi': 'Mempelajari asuhan keperawatan klinik dan komunitas, keperawatan gawat darurat, manajemen perawatan pasien, serta promosi kesehatan.',
        'prospek_karier': 'Perawat Klinis Rumah Sakit, Emergency Care Specialist, Care Coordinator, Perawat Komunitas'
    },
    {
        'id_prodi': 22,
        'kode_prodi': 'PRODI-GIZI',
        'nama_prodi': 'Ilmu Gizi',
        'tipe_riasec': 'S, I, C',
        'riasec_vector': [25.0, 80.0, 20.0, 95.0, 35.0, 65.0],
        'relevant_subjects': {'IPAS': 0.45, 'Bahasa Indonesia': 0.30, 'Matematika': 0.15, 'Bahasa Inggris': 0.10},
        'cluster': 'medis_hayati',
        'deskripsi_prodi': 'Mempelajari metabolisme zat gizi, dietetika terapi klinis, penyelenggaraan makanan institusi, serta peningkatan status gizi masyarakat.',
        'prospek_karier': 'Ahli Gizi / Nutrisionis, Dietisien Rumah Sakit, Quality Control Pangan, Konsultan Gizi'
    },
    {
        'id_prodi': 23,
        'kode_prodi': 'PRODI-PGSD',
        'nama_prodi': 'Pendidikan Guru Sekolah Dasar',
        'tipe_riasec': 'S, A, C',
        'riasec_vector': [25.0, 40.0, 60.0, 95.0, 45.0, 60.0],
        'relevant_subjects': {'Bahasa Indonesia': 0.35, 'Matematika': 0.25, 'IPAS': 0.25, 'Bahasa Inggris': 0.15},
        'cluster': 'sosial_humaniora',
        'deskripsi_prodi': 'Mempersiapkan calon pendidik jenjang sekolah dasar dengan penguasaan pedagogi, pembelajaran tematik terpadu, evaluasi belajar, dan manajemen kelas.',
        'prospek_karier': 'Guru Sekolah Dasar, Pengembang Kurikulum Dasar, Penulis Modul Pembelajaran'
    },
    {
        'id_prodi': 24,
        'kode_prodi': 'PRODI-KESOS',
        'nama_prodi': 'Ilmu Kesejahteraan Sosial',
        'tipe_riasec': 'S, E, A',
        'riasec_vector': [15.0, 35.0, 60.0, 95.0, 70.0, 35.0],
        'relevant_subjects': {'Bahasa Indonesia': 0.40, 'Bahasa Inggris': 0.30, 'IPAS': 0.30},
        'cluster': 'sosial_humaniora',
        'deskripsi_prodi': 'Mempelajari pekerjaan sosial, kebijakan sosial, pemberdayaan masyarakat, rehabilitasi sosial, dan tata kelola program tanggung jawab sosial (CSR).',
        'prospek_karier': 'Social Worker, Program Officer LSM / NGO, CSR Specialist, Analis Kebijakan Sosial'
    },

    # ── 5. RUMPUN REKOMENDASI DIMENSI ENTERPRISING (E) ──
    {
        'id_prodi': 25,
        'kode_prodi': 'PRODI-MBD',
        'nama_prodi': 'Manajemen',
        'tipe_riasec': 'E, C, S',
        'riasec_vector': [20.0, 40.0, 30.0, 60.0, 95.0, 75.0],
        'relevant_subjects': {'Matematika': 0.35, 'Bahasa Inggris': 0.35, 'Bahasa Indonesia': 0.30},
        'cluster': 'ekonomi_bisnis',
        'deskripsi_prodi': 'Mempelajari pengelolaan sumber daya manusia, manajemen keuangan, pemasaran, manajemen operasional, kewirausahaan, dan strategi bisnis.',
        'prospek_karier': 'Business Development, Project Manager, HR Manager, Wirausahawan, Marketing Manager'
    },
    {
        'id_prodi': 26,
        'kode_prodi': 'PRODI-ILKOM',
        'nama_prodi': 'Ilmu Komunikasi',
        'tipe_riasec': 'E, S, A',
        'riasec_vector': [20.0, 30.0, 75.0, 85.0, 90.0, 30.0],
        'relevant_subjects': {'Bahasa Indonesia': 0.40, 'Bahasa Inggris': 0.35, 'IPAS': 0.25},
        'cluster': 'sosial_humaniora',
        'deskripsi_prodi': 'Mempelajari komunikasi massa, hubungan masyarakat (public relations), jurnalistik, komunikasi pemasaran, serta manajemen media digital.',
        'prospek_karier': 'Public Relations Specialist, Corporate Communications, Jurnalis, Media Planner'
    },
    {
        'id_prodi': 27,
        'kode_prodi': 'PRODI-HUKUM',
        'nama_prodi': 'Ilmu Hukum',
        'tipe_riasec': 'E, S, C',
        'riasec_vector': [15.0, 55.0, 30.0, 75.0, 95.0, 65.0],
        'relevant_subjects': {'Bahasa Indonesia': 0.45, 'Bahasa Inggris': 0.35, 'Matematika': 0.20},
        'cluster': 'sosial_humaniora',
        'deskripsi_prodi': 'Mempelajari hukum tata negara, hukum perdata, hukum pidana, hukum bisnis, penyusunan kontrak, dan penyelesaian sengketa hukum.',
        'prospek_karier': 'Corporate Legal Counsel, Advokat / Pengacara, Jaksa / Hakim (pasca seleksi), Compliance Officer'
    },
    {
        'id_prodi': 28,
        'kode_prodi': 'PRODI-PAR',
        'nama_prodi': 'Pariwisata',
        'tipe_riasec': 'E, S, A',
        'riasec_vector': [25.0, 25.0, 65.0, 80.0, 95.0, 40.0],
        'relevant_subjects': {'Bahasa Inggris': 0.45, 'Bahasa Indonesia': 0.35, 'Matematika': 0.20},
        'cluster': 'ekonomi_bisnis',
        'deskripsi_prodi': 'Mempelajari perencanaan dan pengelolaan destinasi wisata, hospitalitas perhotelan, penyelenggaraan acara (MICE), serta ekowisata berkelanjutan.',
        'prospek_karier': 'Tourism Planner, Hotel & Resort Manager, Event Director, Tour Operations Manager'
    },
    {
        'id_prodi': 29,
        'kode_prodi': 'PRODI-HI',
        'nama_prodi': 'Hubungan Internasional',
        'tipe_riasec': 'E, S, I',
        'riasec_vector': [15.0, 65.0, 40.0, 80.0, 95.0, 35.0],
        'relevant_subjects': {'Bahasa Inggris': 0.50, 'Bahasa Indonesia': 0.30, 'IPAS': 0.20},
        'cluster': 'sosial_humaniora',
        'deskripsi_prodi': 'Mempelajari politik global, diplomasi, organisasi internasional, ekonomi politik internasional, hukum internasional, dan kajian kawasan.',
        'prospek_karier': 'Diplomat, Staf Organisasi Internasional, Analis Geopolitik, Spesialis Kebijakan Luar Negeri'
    },
    {
        'id_prodi': 30,
        'kode_prodi': 'PRODI-MARKET',
        'nama_prodi': 'Bisnis Digital',
        'tipe_riasec': 'E, C, A',
        'riasec_vector': [20.0, 35.0, 60.0, 50.0, 95.0, 75.0],
        'relevant_subjects': {'Matematika': 0.35, 'Bahasa Inggris': 0.35, 'Bahasa Indonesia': 0.30},
        'cluster': 'ekonomi_bisnis',
        'deskripsi_prodi': 'Mempelajari model bisnis berbasis teknologi digital, e-commerce, pemasaran digital, analitik konsumen, serta inovasi usaha rintisan.',
        'prospek_karier': 'Digital Business Specialist, E-Commerce Manager, Digital Marketing Lead, Product Owner'
    },

    # ── 6. RUMPUN REKOMENDASI DIMENSI CONVENTIONAL (C) ──
    {
        'id_prodi': 31,
        'kode_prodi': 'PRODI-SI',
        'nama_prodi': 'Sistem Informasi',
        'tipe_riasec': 'C, I, E',
        'riasec_vector': [25.0, 70.0, 20.0, 35.0, 80.0, 90.0],
        'relevant_subjects': {'Matematika': 0.40, 'Bahasa Inggris': 0.35, 'Bahasa Indonesia': 0.25},
        'cluster': 'teknologi_rekayasa',
        'deskripsi_prodi': 'Mempelajari integrasi teknologi informasi dengan proses bisnis organisasi, analisis dan perancangan sistem, basis data, serta tata kelola TI.',
        'prospek_karier': 'Business Analyst, Systems Analyst, IT Consultant, Product Manager, IT Auditor'
    },
    {
        'id_prodi': 32,
        'kode_prodi': 'PRODI-AKT',
        'nama_prodi': 'Akuntansi',
        'tipe_riasec': 'C, E, I',
        'riasec_vector': [20.0, 60.0, 20.0, 30.0, 70.0, 95.0],
        'relevant_subjects': {'Matematika': 0.45, 'Bahasa Inggris': 0.30, 'Bahasa Indonesia': 0.25},
        'cluster': 'ekonomi_bisnis',
        'deskripsi_prodi': 'Mempelajari akuntansi keuangan, akuntansi manajemen, pengauditan, perpajakan, serta sistem informasi akuntansi sesuai standar pelaporan.',
        'prospek_karier': 'Akuntan Publik, Auditor Keuangan, Tax Consultant, Financial Controller, Financial Analyst'
    },
    {
        'id_prodi': 33,
        'kode_prodi': 'PRODI-ADM',
        'nama_prodi': 'Administrasi Publik',
        'tipe_riasec': 'C, E, S',
        'riasec_vector': [15.0, 35.0, 20.0, 65.0, 80.0, 95.0],
        'relevant_subjects': {'Bahasa Indonesia': 0.40, 'Bahasa Inggris': 0.30, 'Matematika': 0.30},
        'cluster': 'ekonomi_bisnis',
        'deskripsi_prodi': 'Mempelajari manajemen sektor publik, perumusan dan evaluasi kebijakan publik, pelayanan publik, serta tata kelola pemerintahan yang efektif.',
        'prospek_karier': 'Aparatur Sipil Negara (ASN), Analis Kebijakan Publik, Konsultan Sektor Publik, Administrator Layanan'
    },
    {
        'id_prodi': 34,
        'kode_prodi': 'PRODI-LOG',
        'nama_prodi': 'Teknik Industri',
        'tipe_riasec': 'C, R, E',
        'riasec_vector': [65.0, 55.0, 15.0, 25.0, 75.0, 90.0],
        'relevant_subjects': {'Matematika': 0.45, 'IPAS': 0.30, 'Bahasa Inggris': 0.25},
        'cluster': 'teknologi_rekayasa',
        'deskripsi_prodi': 'Mempelajari perancangan, perbaikan, dan pengelolaan sistem terintegrasi yang melibatkan manusia, material, mesin, manajemen rantai pasok, dan efisiensi mutu.',
        'prospek_karier': 'Industrial Engineer, Supply Chain Specialist, Operations Manager, Quality Assurance Engineer'
    },
    {
        'id_prodi': 35,
        'kode_prodi': 'PRODI-AKTU',
        'nama_prodi': 'Ilmu Aktuaria',
        'tipe_riasec': 'C, I, R',
        'riasec_vector': [30.0, 90.0, 15.0, 20.0, 45.0, 95.0],
        'relevant_subjects': {'Matematika': 0.60, 'Bahasa Inggris': 0.25, 'IPAS': 0.15},
        'cluster': 'ekonomi_bisnis',
        'deskripsi_prodi': 'Mempelajari matematika keuangan, teori probabilitas, pemodelan risiko asuransi dan dana pensiun, serta analisis keuangan kuantitatif.',
        'prospek_karier': 'Aktuaris, Risk Management Officer, Underwriter Asuransi, Quantitative Financial Analyst'
    },
    {
        'id_prodi': 36,
        'kode_prodi': 'PRODI-BANK',
        'nama_prodi': 'Ekonomi Pembangunan',
        'tipe_riasec': 'C, E, S',
        'riasec_vector': [15.0, 50.0, 20.0, 60.0, 75.0, 95.0],
        'relevant_subjects': {'Matematika': 0.45, 'Bahasa Inggris': 0.30, 'Bahasa Indonesia': 0.25},
        'cluster': 'ekonomi_bisnis',
        'deskripsi_prodi': 'Mempelajari teori ekonomi makro dan mikro, ekonometrika, perencanaan pembangunan daerah, ekonomi moneter, serta kebijakan fiskal.',
        'prospek_karier': 'Ekonom, Analis Kebijakan Ekonomi, Analis Perbankan & Pasar Modal, Perencana Pembangunan'
    }
]


def get_default_catalog() -> List[Dict[str, Any]]:
    """Mengembalikan salinan dataset katalog program studi simulasi."""
    return [dict(p) for p in SAMPLE_PROGRAM_STUDI]
