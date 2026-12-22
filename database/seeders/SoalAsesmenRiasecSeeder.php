<?php

namespace Database\Seeders;

use App\Models\ProgramStudi;
use App\Models\SoalAsesmen;
use Illuminate\Database\Seeder;

class SoalAsesmenRiasecSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $options = [
            ['label' => 'A', 'teks' => 'Sangat tidak setuju', 'bobot' => 1],
            ['label' => 'B', 'teks' => 'Tidak setuju', 'bobot' => 2],
            ['label' => 'C', 'teks' => 'Agak setuju', 'bobot' => 3],
            ['label' => 'D', 'teks' => 'Setuju', 'bobot' => 4],
            ['label' => 'E', 'teks' => 'Sangat setuju', 'bobot' => 5],
        ];

        // 42 Soal RIASEC
        $questions = [
            [1, 'R', 'Saya suka mengotak-atik mobil'],
            [2, 'I', 'Saya suka bermain puzzle'],
            [3, 'A', 'Saya suka bekerja sendiri'],
            [4, 'S', 'Saya suka bekerja dalam tim'],
            [5, 'E', 'Saya adalah orang yang ambisius'],
            [6, 'C', 'Saya suka menyusun dan mengatur barang-barang'],
            [7, 'R', 'Saya suka membangun sesuatu'],
            [8, 'A', 'Saya suka membaca tentang seni dan music'],
            [9, 'C', 'Saya lebih suka memiliki instruksi yang jelas untuk diikuti dalam bekerja'],
            [10, 'E', 'Saya suka memengaruhi dan mempersuasi orang'],
            [11, 'I', 'Saya suka melakukan eksperimen'],
            [12, 'S', 'Saya suka mengajar atau melatih orang lain'],
            [13, 'S', 'Saya suka membantu dan memecahkan masalah yang dialami orang lain'],
            [14, 'R', 'Saya suka merawat Binatang'],
            [15, 'C', 'Saya tidak keberatan bekerja \'9-to-5\' di kantor'],
            [16, 'E', 'Saya suka menjual sesuatu'],
            [17, 'A', 'Saya suka menulis'],
            [18, 'I', 'Saya menikmati membaca topik tentang science dan penelitian'],
            [19, 'E', 'Saya cepat dalam mengambil tanggung jawab baru'],
            [20, 'S', 'Saya tertarik untuk menyembuhkan penyakit yang dialami orang lain'],
            [21, 'I', 'Saya suka mencari tahu mengapa sebuah benda bisa bekerja'],
            [22, 'R', 'Saya suka menyusun dan merakit sesuatu'],
            [23, 'A', 'Saya adalah orang yang kreatif'],
            [24, 'C', 'Saya memberi perhatian terhadap detail'],
            [25, 'C', 'Saya suka mengetik'],
            [26, 'I', 'Saya suka menganalisis sesuatu (masalah/situasi)'],
            [27, 'A', 'Saya suka memainkan instrumen (atau bernyanyi)'],
            [28, 'S', 'Saya suka mempelajari budaya yang berbeda'],
            [29, 'E', 'Saya ingin memulai bisnis saya sendiri'],
            [30, 'R', 'Saya suka memasak'],
            [31, 'A', 'Saya suka bermain peran'],
            [32, 'R', 'Saya adalah orang yang praktikal'],
            [33, 'I', 'Saya suka bermain-main dengan angka dan diagram'],
            [34, 'S', 'Saya suka mendiskusikan berbagai isu'],
            [35, 'C', 'Saya suka mendokumentasikan pekerjaan saya dengan baik (menyimpan file, menyusun file, dsb.)'],
            [36, 'E', 'Saya suka menjadi pemimpin'],
            [37, 'R', 'Saya suka bekerja di tempat outdoor'],
            [38, 'C', 'Saya suka bekerja di kantor'],
            [39, 'I', 'Saya hebat dalam matematika'],
            [40, 'S', 'Saya suka menolong orang'],
            [41, 'A', 'Saya suka menggambar'],
            [42, 'E', 'Saya suka berpidato'],
        ];

        $kategoriMap = [
            'R' => 'R - Realistic',
            'I' => 'I - Investigative',
            'A' => 'A - Artistic',
            'S' => 'S - Social',
            'E' => 'E - Enterprising',
            'C' => 'C - Conventional',
        ];

        foreach ($questions as [$no, $type, $text]) {
            SoalAsesmen::updateOrCreate(
                ['id_asesmen' => $no],
                [
                    'id_siswa' => null, // Master bank soal asesmen
                    'tipe_riasec' => $kategoriMap[$type] ?? $type,
                    'pertanyaan' => $text,
                    'tanggal' => now(),
                ]
            );
        }

        // Program Studi Katalog Resmi PDDIKTI (36 Prodi Umum Lintas Rumpun RIASEC)
        $prodis = [
            // ── 1. Rumpun Realistic (R) ──
            [
                'kode_prodi' => 'PRODI-TM',
                'nama_prodi' => 'Teknik Mesin',
                'tipe_riasec' => 'R,I,C',
                'deskripsi_prodi' => 'Mempelajari konversi energi, termodinamika, perancangan mekanikal, proses manufaktur presisi, serta pemeliharaan sistem mesin industri.',
                'prospek_karier' => 'Mechanical Engineer, Maintenance Engineer, Quality Control Lead, Manufacturing Engineer',
            ],
            [
                'kode_prodi' => 'PRODI-TS',
                'nama_prodi' => 'Teknik Sipil',
                'tipe_riasec' => 'R,I,C',
                'deskripsi_prodi' => 'Mempelajari perancangan struktur bangunan tahan gempa, jembatan, jalan raya, geoteknik, sumber daya air, serta manajemen proyek konstruksi.',
                'prospek_karier' => 'Civil Engineer, Structural Engineer, Construction Project Manager, Surveyor Lapangan',
            ],
            [
                'kode_prodi' => 'PRODI-TE',
                'nama_prodi' => 'Teknik Elektro',
                'tipe_riasec' => 'R,I,C',
                'deskripsi_prodi' => 'Mempelajari sistem tenaga listrik, elektronika, telekomunikasi, teknik kendali, otomasi industri, dan sistem tertanam.',
                'prospek_karier' => 'Electrical Engineer, Automation & Robotics Engineer, Embedded System Developer, Control Specialist',
            ],
            [
                'kode_prodi' => 'PRODI-TL',
                'nama_prodi' => 'Teknik Lingkungan',
                'tipe_riasec' => 'R,I,S',
                'deskripsi_prodi' => 'Mempelajari pengendalian pencemaran lingkungan, pengelolaan air bersih dan limbah, analisis mengenai dampak lingkungan (AMDAL), serta keberlanjutan ekosistem.',
                'prospek_karier' => 'Environmental Engineer, HSE Officer, Water Treatment Specialist, Konsultan AMDAL',
            ],
            [
                'kode_prodi' => 'PRODI-TG',
                'nama_prodi' => 'Teknik Pertambangan',
                'tipe_riasec' => 'R,I,C',
                'deskripsi_prodi' => 'Mempelajari eksplorasi sumber daya mineral dan batubara, mekanika batuan, perencanaan tambang, pengolahan bahan galian, dan reklamasi pascatambang.',
                'prospek_karier' => 'Mining Engineer, Mine Planning Engineer, Geotechnical Engineer, Exploration Specialist',
            ],
            [
                'kode_prodi' => 'PRODI-AGRO',
                'nama_prodi' => 'Agroteknologi',
                'tipe_riasec' => 'R,I,C',
                'deskripsi_prodi' => 'Mempelajari ilmu tanah, pemuliaan dan bioteknologi tanaman, budidaya pertanian presisi, serta perlindungan tanaman berkelanjutan.',
                'prospek_karier' => 'Agronomist, Smart Farming Specialist, Pengelola Perkebunan, Peneliti Tanaman',
            ],

            // ── 2. Rumpun Investigative (I) ──
            [
                'kode_prodi' => 'PRODI-TI',
                'nama_prodi' => 'Teknik Informatika',
                'tipe_riasec' => 'I,R,C',
                'deskripsi_prodi' => 'Mempelajari rekayasa perangkat lunak, struktur data dan algoritma, kecerdasan buatan, basis data, keamanan siber, serta sistem komputasi.',
                'prospek_karier' => 'Software Engineer, Data Scientist, AI Specialist, Cloud Solutions Architect',
            ],
            [
                'kode_prodi' => 'PRODI-STAT',
                'nama_prodi' => 'Statistika',
                'tipe_riasec' => 'I,C,R',
                'deskripsi_prodi' => 'Mempelajari teori peluang, pemodelan statistik, analisis data besar, peramalan kuantitatif, dan pengambilan keputusan berbasis data.',
                'prospek_karier' => 'Data Analyst, Machine Learning Engineer, Statistician, Quantitative Researcher',
            ],
            [
                'kode_prodi' => 'PRODI-KED',
                'nama_prodi' => 'Kedokteran',
                'tipe_riasec' => 'I,S,R',
                'deskripsi_prodi' => 'Mempelajari anatomi, fisiologi, patologi, farmakologi, diagnosis klinis penyakit, serta upaya promotif, preventif, dan kuratif kesehatan manusia.',
                'prospek_karier' => 'Dokter Umum (pasca profesi), Peneliti Biomedis Klinis, Konsultan Layanan Kesehatan',
            ],
            [
                'kode_prodi' => 'PRODI-FARM',
                'nama_prodi' => 'Farmasi',
                'tipe_riasec' => 'I,S,C',
                'deskripsi_prodi' => 'Mempelajari kimia farmasi, formulasi sediaan obat, farmakologi, pengawasan mutu produk kesehatan, dan pelayanan farmasi klinis.',
                'prospek_karier' => 'Apoteker (pasca profesi), Quality Assurance Farmasi, Formulator Obat, Peneliti R&D Medis',
            ],
            [
                'kode_prodi' => 'PRODI-BIO',
                'nama_prodi' => 'Biologi',
                'tipe_riasec' => 'I,R,C',
                'deskripsi_prodi' => 'Mempelajari keanekaragaman hayati, biologi molekuler, genetika, mikrobiologi, ekologi, serta pemanfaatan sumber daya hayati terapan.',
                'prospek_karier' => 'Peneliti Hayati, Mikrobiolog Industri, Analis Laboratorium Biologi, Konservasionis',
            ],
            [
                'kode_prodi' => 'PRODI-TK',
                'nama_prodi' => 'Teknik Kimia',
                'tipe_riasec' => 'I,R,C',
                'deskripsi_prodi' => 'Mempelajari transformasi bahan baku menjadi produk bernilai guna melalui proses reaksi kimia, termodinamika teknik, dan perancangan pabrik kimia.',
                'prospek_karier' => 'Chemical Process Engineer, Plant Operations Specialist, R&D Material Engineer, Petrochemical Analyst',
            ],

            // ── 3. Rumpun Artistic (A) ──
            [
                'kode_prodi' => 'PRODI-DKV',
                'nama_prodi' => 'Desain Komunikasi Visual',
                'tipe_riasec' => 'A,E,R',
                'deskripsi_prodi' => 'Mempelajari tipografi, ilustrasi, fotografi, perancangan identitas merek (branding), desain antarmuka digital, dan komunikasi visual kreatif.',
                'prospek_karier' => 'Graphic Designer, Art Director, UI/UX Designer, Motion Graphic Artist',
            ],
            [
                'kode_prodi' => 'PRODI-ARS',
                'nama_prodi' => 'Arsitektur',
                'tipe_riasec' => 'A,R,I',
                'deskripsi_prodi' => 'Mempelajari perancangan bangunan dan tata ruang binaan yang memadukan fungsi, struktur konstruksi, estetika, serta keberlanjutan lingkungan.',
                'prospek_karier' => 'Architect, Urban Planner, Spatial Designer, 3D Architectural Visualizer',
            ],
            [
                'kode_prodi' => 'PRODI-DES',
                'nama_prodi' => 'Desain Interior',
                'tipe_riasec' => 'A,R,E',
                'deskripsi_prodi' => 'Mempelajari tata ruang dalam bangunan, ergonomi furnitur, material interior, pencahayaan, serta estetika ruang hunian maupun komersial.',
                'prospek_karier' => 'Interior Designer, Spatial Stylist, Exhibition Designer, Furniture Developer',
            ],
            [
                'kode_prodi' => 'PRODI-FILM',
                'nama_prodi' => 'Film dan Televisi',
                'tipe_riasec' => 'A,E,S',
                'deskripsi_prodi' => 'Mempelajari penulisan skenario, penyutradaraan, sinematografi, penyuntingan gambar dan suara, serta produksi program audio visual.',
                'prospek_karier' => 'Film Director, Video Editor, Cinematographer, Scriptwriter, Creative Producer',
            ],
            [
                'kode_prodi' => 'PRODI-SAST',
                'nama_prodi' => 'Sastra Inggris',
                'tipe_riasec' => 'A,S,E',
                'deskripsi_prodi' => 'Mempelajari kesusastraan berbahasa Inggris, linguistik, kajian budaya, penulisan kreatif, serta penerjemahan profesional.',
                'prospek_karier' => 'Translator & Interpreter, Content Strategist, Copywriter, Editor, Diplomatic Staff',
            ],
            [
                'kode_prodi' => 'PRODI-MUSIK',
                'nama_prodi' => 'Seni Musik',
                'tipe_riasec' => 'A,R,E',
                'deskripsi_prodi' => 'Mempelajari teori dan harmoni musik, komposisi, aransemen, pertunjukan instrumen atau vokal, serta tata produksi musik.',
                'prospek_karier' => 'Music Producer, Sound Designer, Komponis, Pengajar Musik',
            ],

            // ── 4. Rumpun Social (S) ──
            [
                'kode_prodi' => 'PRODI-PSI',
                'nama_prodi' => 'Psikologi',
                'tipe_riasec' => 'S,I,A',
                'deskripsi_prodi' => 'Mempelajari perilaku manusia, proses mental kognitif, asesmen psikologis, perkembangan individu, serta dinamika kesehatan mental dan organisasi.',
                'prospek_karier' => 'Psikolog (lanjut profesi), Konselor Pendidikan, HR Specialist, People Development, UX Researcher',
            ],
            [
                'kode_prodi' => 'PRODI-BK',
                'nama_prodi' => 'Bimbingan dan Konseling',
                'tipe_riasec' => 'S,A,E',
                'deskripsi_prodi' => 'Mempelajari teori dan praktik layanan konseling, asesmen potensi peserta didik, bimbingan karier, serta pendampingan perkembangan remaja.',
                'prospek_karier' => 'Guru Bimbingan dan Konseling (BK), Career Counselor, Fasilitator Pelatihan, Konsultan Edukasi',
            ],
            [
                'kode_prodi' => 'PRODI-KEP',
                'nama_prodi' => 'Keperawatan',
                'tipe_riasec' => 'S,I,R',
                'deskripsi_prodi' => 'Mempelajari asuhan keperawatan klinik dan komunitas, keperawatan gawat darurat, manajemen perawatan pasien, serta promosi kesehatan.',
                'prospek_karier' => 'Perawat Klinis Rumah Sakit, Emergency Care Specialist, Care Coordinator, Perawat Komunitas',
            ],
            [
                'kode_prodi' => 'PRODI-GIZI',
                'nama_prodi' => 'Ilmu Gizi',
                'tipe_riasec' => 'S,I,C',
                'deskripsi_prodi' => 'Mempelajari metabolisme zat gizi, dietetika terapi klinis, penyelenggaraan makanan institusi, serta peningkatan status gizi masyarakat.',
                'prospek_karier' => 'Ahli Gizi / Nutrisionis, Dietisien Rumah Sakit, Quality Control Pangan, Konsultan Gizi',
            ],
            [
                'kode_prodi' => 'PRODI-PGSD',
                'nama_prodi' => 'Pendidikan Guru Sekolah Dasar',
                'tipe_riasec' => 'S,A,C',
                'deskripsi_prodi' => 'Mempersiapkan calon pendidik jenjang sekolah dasar dengan penguasaan pedagogi, pembelajaran tematik terpadu, evaluasi belajar, dan manajemen kelas.',
                'prospek_karier' => 'Guru Sekolah Dasar, Pengembang Kurikulum Dasar, Penulis Modul Pembelajaran',
            ],
            [
                'kode_prodi' => 'PRODI-KESOS',
                'nama_prodi' => 'Ilmu Kesejahteraan Sosial',
                'tipe_riasec' => 'S,E,A',
                'deskripsi_prodi' => 'Mempelajari pekerjaan sosial, kebijakan sosial, pemberdayaan masyarakat, rehabilitasi sosial, dan tata kelola program tanggung jawab sosial (CSR).',
                'prospek_karier' => 'Social Worker, Program Officer LSM / NGO, CSR Specialist, Analis Kebijakan Sosial',
            ],

            // ── 5. Rumpun Enterprising (E) ──
            [
                'kode_prodi' => 'PRODI-MBD',
                'nama_prodi' => 'Manajemen',
                'tipe_riasec' => 'E,C,S',
                'deskripsi_prodi' => 'Mempelajari pengelolaan sumber daya manusia, manajemen keuangan, pemasaran, manajemen operasional, kewirausahaan, dan strategi bisnis.',
                'prospek_karier' => 'Business Development, Project Manager, HR Manager, Wirausahawan, Marketing Manager',
            ],
            [
                'kode_prodi' => 'PRODI-ILKOM',
                'nama_prodi' => 'Ilmu Komunikasi',
                'tipe_riasec' => 'E,S,A',
                'deskripsi_prodi' => 'Mempelajari komunikasi massa, hubungan masyarakat (public relations), jurnalistik, komunikasi pemasaran, serta manajemen media digital.',
                'prospek_karier' => 'Public Relations Specialist, Corporate Communications, Jurnalis, Media Planner',
            ],
            [
                'kode_prodi' => 'PRODI-HUKUM',
                'nama_prodi' => 'Ilmu Hukum',
                'tipe_riasec' => 'E,S,C',
                'deskripsi_prodi' => 'Mempelajari hukum tata negara, hukum perdata, hukum pidana, hukum bisnis, penyusunan kontrak, dan penyelesaian sengketa hukum.',
                'prospek_karier' => 'Corporate Legal Counsel, Advokat / Pengacara, Jaksa / Hakim (pasca seleksi), Compliance Officer',
            ],
            [
                'kode_prodi' => 'PRODI-PAR',
                'nama_prodi' => 'Pariwisata',
                'tipe_riasec' => 'E,S,A',
                'deskripsi_prodi' => 'Mempelajari perencanaan dan pengelolaan destinasi wisata, hospitalitas perhotelan, penyelenggaraan acara (MICE), serta ekowisata berkelanjutan.',
                'prospek_karier' => 'Tourism Planner, Hotel & Resort Manager, Event Director, Tour Operations Manager',
            ],
            [
                'kode_prodi' => 'PRODI-HI',
                'nama_prodi' => 'Hubungan Internasional',
                'tipe_riasec' => 'E,S,I',
                'deskripsi_prodi' => 'Mempelajari politik global, diplomasi, organisasi internasional, ekonomi politik internasional, hukum internasional, dan kajian kawasan.',
                'prospek_karier' => 'Diplomat, Staf Organisasi Internasional, Analis Geopolitik, Spesialis Kebijakan Luar Negeri',
            ],
            [
                'kode_prodi' => 'PRODI-MARKET',
                'nama_prodi' => 'Bisnis Digital',
                'tipe_riasec' => 'E,C,A',
                'deskripsi_prodi' => 'Mempelajari model bisnis berbasis teknologi digital, e-commerce, pemasaran digital, analitik konsumen, serta inovasi usaha rintisan.',
                'prospek_karier' => 'Digital Business Specialist, E-Commerce Manager, Digital Marketing Lead, Product Owner',
            ],

            // ── 6. Rumpun Conventional (C) ──
            [
                'kode_prodi' => 'PRODI-SI',
                'nama_prodi' => 'Sistem Informasi',
                'tipe_riasec' => 'C,I,E',
                'deskripsi_prodi' => 'Mempelajari integrasi teknologi informasi dengan proses bisnis organisasi, analisis dan perancangan sistem, basis data, serta tata kelola TI.',
                'prospek_karier' => 'Business Analyst, Systems Analyst, IT Consultant, Product Manager, IT Auditor',
            ],
            [
                'kode_prodi' => 'PRODI-AKT',
                'nama_prodi' => 'Akuntansi',
                'tipe_riasec' => 'C,E,I',
                'deskripsi_prodi' => 'Mempelajari akuntansi keuangan, akuntansi manajemen, pengauditan, perpajakan, serta sistem informasi akuntansi sesuai standar pelaporan.',
                'prospek_karier' => 'Akuntan Publik, Auditor Keuangan, Tax Consultant, Financial Controller, Financial Analyst',
            ],
            [
                'kode_prodi' => 'PRODI-ADM',
                'nama_prodi' => 'Administrasi Publik',
                'tipe_riasec' => 'C,E,S',
                'deskripsi_prodi' => 'Mempelajari manajemen sektor publik, perumusan dan evaluasi kebijakan publik, pelayanan publik, serta tata kelola pemerintahan yang efektif.',
                'prospek_karier' => 'Aparatur Sipil Negara (ASN), Analis Kebijakan Publik, Konsultan Sektor Publik, Administrator Layanan',
            ],
            [
                'kode_prodi' => 'PRODI-LOG',
                'nama_prodi' => 'Teknik Industri',
                'tipe_riasec' => 'C,R,E',
                'deskripsi_prodi' => 'Mempelajari perancangan, perbaikan, dan pengelolaan sistem terintegrasi yang melibatkan manusia, material, mesin, manajemen rantai pasok, dan efisiensi mutu.',
                'prospek_karier' => 'Industrial Engineer, Supply Chain Specialist, Operations Manager, Quality Assurance Engineer',
            ],
            [
                'kode_prodi' => 'PRODI-AKTU',
                'nama_prodi' => 'Ilmu Aktuaria',
                'tipe_riasec' => 'C,I,R',
                'deskripsi_prodi' => 'Mempelajari matematika keuangan, teori probabilitas, pemodelan risiko asuransi dan dana pensiun, serta analisis keuangan kuantitatif.',
                'prospek_karier' => 'Aktuaris, Risk Management Officer, Underwriter Asuransi, Quantitative Financial Analyst',
            ],
            [
                'kode_prodi' => 'PRODI-BANK',
                'nama_prodi' => 'Ekonomi Pembangunan',
                'tipe_riasec' => 'C,E,S',
                'deskripsi_prodi' => 'Mempelajari teori ekonomi makro dan mikro, ekonometrika, perencanaan pembangunan daerah, ekonomi moneter, serta kebijakan fiskal.',
                'prospek_karier' => 'Ekonom, Analis Kebijakan Ekonomi, Analis Perbankan & Pasar Modal, Perencana Pembangunan',
            ],
        ];

        foreach ($prodis as $item) {
            $item['deskripsi'] = $item['deskripsi_prodi'];
            ProgramStudi::updateOrCreate(
                ['kode_prodi' => $item['kode_prodi']],
                $item
            );
        }
    }
}
