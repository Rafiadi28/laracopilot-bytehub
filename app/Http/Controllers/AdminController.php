<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_siswa' => 847,
            'total_guru' => 42,
            'total_kelas' => 24,
            'total_mapel' => 38,
            'siswa_lulus' => 234,
            'tingkat_kelulusan' => 98.5,
            'nilai_rata_rata' => 85.7,
            'siswa_pkl' => 156
        ];

        $recentActivities = [
            [
                'type' => 'nilai',
                'description' => 'Guru Matematika menginput nilai PTS Kelas XI RPL 1',
                'time' => '2 menit yang lalu',
                'user' => 'Dra. Sri Mulyani'
            ],
            [
                'type' => 'rapor',
                'description' => 'Cetak rapor semester ganjil Kelas XII AKL 2 selesai',
                'time' => '15 menit yang lalu',
                'user' => 'Ahmad Fauzi, S.Kom'
            ],
            [
                'type' => 'backup',
                'description' => 'Backup database harian berhasil dilakukan',
                'time' => '1 jam yang lalu',
                'user' => 'System'
            ],
            [
                'type' => 'user',
                'description' => 'Guru baru ditambahkan: Rina Sari, S.Pd (Bahasa Inggris)',
                'time' => '3 jam yang lalu',
                'user' => 'Super Admin'
            ]
        ];

        $chartData = [
            'nilai_per_jurusan' => [
                'labels' => ['RPL', 'MP', 'TSM', 'AKL'],
                'data' => [87.5, 84.2, 82.8, 86.1]
            ],
            'kehadiran_bulanan' => [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                'data' => [94.5, 96.2, 93.8, 95.1, 97.3, 95.8]
            ],
            'distribusi_nilai' => [
                'labels' => ['A (90-100)', 'B (80-89)', 'C (70-79)', 'D (60-69)', 'E (<60)'],
                'data' => [25, 45, 20, 8, 2]
            ]
        ];

        return view('admin.dashboard', compact('stats', 'recentActivities', 'chartData'));
    }

    public function siswa()
    {
        $siswaData = [
            [
                'id' => 1,
                'nis' => '2024001',
                'nisn' => '1234567890',
                'nama' => 'Ahmad Rizki Pratama',
                'kelas' => 'XI RPL 1',
                'jurusan' => 'RPL',
                'jenis_kelamin' => 'Laki-laki',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '2007-05-15',
                'alamat' => 'Jl. Merdeka No. 123, Jakarta Selatan',
                'no_hp' => '081234567890',
                'email' => 'ahmad.rizki@student.smk.id',
                'nama_ortu' => 'Budi Pratama',
                'pekerjaan_ortu' => 'Wiraswasta',
                'status' => 'Aktif'
            ],
            [
                'id' => 2,
                'nis' => '2024002',
                'nisn' => '1234567891',
                'nama' => 'Siti Nurhaliza',
                'kelas' => 'XI MP 1',
                'jurusan' => 'MP',
                'jenis_kelamin' => 'Perempuan',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2007-08-22',
                'alamat' => 'Jl. Sudirman No. 456, Jakarta Pusat',
                'no_hp' => '081234567891',
                'email' => 'siti.nurhaliza@student.smk.id',
                'nama_ortu' => 'Hasan Abdullah',
                'pekerjaan_ortu' => 'PNS',
                'status' => 'Aktif'
            ],
            [
                'id' => 3,
                'nis' => '2024003',
                'nisn' => '1234567892',
                'nama' => 'Dedi Kurniawan',
                'kelas' => 'XI TSM 1',
                'jurusan' => 'TSM',
                'jenis_kelamin' => 'Laki-laki',
                'tempat_lahir' => 'Bekasi',
                'tanggal_lahir' => '2007-03-10',
                'alamat' => 'Jl. Raya Bekasi No. 789, Bekasi',
                'no_hp' => '081234567892',
                'email' => 'dedi.kurniawan@student.smk.id',
                'nama_ortu' => 'Kurnia Sari',
                'pekerjaan_ortu' => 'Buruh',
                'status' => 'Aktif'
            ],
            [
                'id' => 4,
                'nis' => '2024004',
                'nisn' => '1234567893',
                'nama' => 'Maya Sari Dewi',
                'kelas' => 'XI AKL 1',
                'jurusan' => 'AKL',
                'jenis_kelamin' => 'Perempuan',
                'tempat_lahir' => 'Tangerang',
                'tanggal_lahir' => '2007-11-05',
                'alamat' => 'Jl. Pahlawan No. 321, Tangerang',
                'no_hp' => '081234567893',
                'email' => 'maya.sari@student.smk.id',
                'nama_ortu' => 'Dewi Sartika',
                'pekerjaan_ortu' => 'Guru',
                'status' => 'Aktif'
            ]
        ];

        return view('admin.siswa', compact('siswaData'));
    }

    public function guru()
    {
        $guruData = [
            [
                'id' => 1,
                'nip' => '196505151990031001',
                'nama' => 'Dr. Budi Santoso, M.Pd',
                'jabatan' => 'Kepala Sekolah',
                'mata_pelajaran' => 'Manajemen',
                'pendidikan' => 'S3 Manajemen Pendidikan',
                'jenis_kelamin' => 'Laki-laki',
                'tempat_lahir' => 'Yogyakarta',
                'tanggal_lahir' => '1965-05-15',
                'alamat' => 'Jl. Veteran No. 45, Jakarta Selatan',
                'no_hp' => '081298765432',
                'email' => 'kepsek@smk-erapot.sch.id',
                'status' => 'PNS',
                'golongan' => 'IV/c'
            ],
            [
                'id' => 2,
                'nip' => '197203101998022001',
                'nama' => 'Dra. Sri Mulyani',
                'jabatan' => 'Guru',
                'mata_pelajaran' => 'Matematika',
                'pendidikan' => 'S1 Pendidikan Matematika',
                'jenis_kelamin' => 'Perempuan',
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '1972-03-10',
                'alamat' => 'Jl. Kemang No. 67, Jakarta Selatan',
                'no_hp' => '081298765433',
                'email' => 'sri.mulyani@smk-erapot.sch.id',
                'status' => 'PNS',
                'golongan' => 'IV/a'
            ],
            [
                'id' => 3,
                'nip' => '198506152010012002',
                'nama' => 'Rina Sari, S.Pd',
                'jabatan' => 'Guru/Wali Kelas',
                'mata_pelajaran' => 'Bahasa Inggris',
                'pendidikan' => 'S1 Pendidikan Bahasa Inggris',
                'jenis_kelamin' => 'Perempuan',
                'tempat_lahir' => 'Medan',
                'tanggal_lahir' => '1985-06-15',
                'alamat' => 'Jl. Fatmawati No. 89, Jakarta Selatan',
                'no_hp' => '081298765434',
                'email' => 'rina.sari@smk-erapot.sch.id',
                'status' => 'PNS',
                'golongan' => 'III/c'
            ],
            [
                'id' => 4,
                'nip' => '199012202015031003',
                'nama' => 'Ahmad Fauzi, S.Kom',
                'jabatan' => 'Guru Produktif',
                'mata_pelajaran' => 'Pemrograman Web',
                'pendidikan' => 'S1 Teknik Informatika',
                'jenis_kelamin' => 'Laki-laki',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '1990-12-20',
                'alamat' => 'Jl. Pancoran No. 12, Jakarta Selatan',
                'no_hp' => '081298765435',
                'email' => 'ahmad.fauzi@smk-erapot.sch.id',
                'status' => 'PNS',
                'golongan' => 'III/a'
            ]
        ];

        return view('admin.guru', compact('guruData'));
    }

    public function kelas()
    {
        $kelasData = [
            [
                'id' => 1,
                'nama_kelas' => 'X RPL 1',
                'tingkat' => 'X',
                'jurusan' => 'RPL',
                'wali_kelas' => 'Ahmad Fauzi, S.Kom',
                'jumlah_siswa' => 36,
                'kapasitas' => 40,
                'ruang' => 'Lab Komputer 1',
                'tahun_ajaran' => '2024/2025',
                'semester' => 'Ganjil'
            ],
            [
                'id' => 2,
                'nama_kelas' => 'X RPL 2',
                'tingkat' => 'X',
                'jurusan' => 'RPL',
                'wali_kelas' => 'Rina Sari, S.Pd',
                'jumlah_siswa' => 35,
                'kapasitas' => 40,
                'ruang' => 'Lab Komputer 2',
                'tahun_ajaran' => '2024/2025',
                'semester' => 'Ganjil'
            ],
            [
                'id' => 3,
                'nama_kelas' => 'XI MP 1',
                'tingkat' => 'XI',
                'jurusan' => 'MP',
                'wali_kelas' => 'Siti Nurhaliza, S.Pd',
                'jumlah_siswa' => 32,
                'kapasitas' => 36,
                'ruang' => 'Ruang Praktik Perkantoran',
                'tahun_ajaran' => '2024/2025',
                'semester' => 'Ganjil'
            ],
            [
                'id' => 4,
                'nama_kelas' => 'XII TSM 1',
                'tingkat' => 'XII',
                'jurusan' => 'TSM',
                'wali_kelas' => 'Budi Hartono, S.T',
                'jumlah_siswa' => 28,
                'kapasitas' => 32,
                'ruang' => 'Workshop TSM',
                'tahun_ajaran' => '2024/2025',
                'semester' => 'Ganjil'
            ],
            [
                'id' => 5,
                'nama_kelas' => 'XII AKL 1',
                'tingkat' => 'XII',
                'jurusan' => 'AKL',
                'wali_kelas' => 'Dra. Sri Mulyani',
                'jumlah_siswa' => 34,
                'kapasitas' => 36,
                'ruang' => 'Lab Akuntansi',
                'tahun_ajaran' => '2024/2025',
                'semester' => 'Ganjil'
            ]
        ];

        return view('admin.kelas', compact('kelasData'));
    }

    public function mataPelajaran()
    {
        $mapelData = [
            // Mata Pelajaran Umum
            [
                'id' => 1,
                'kode' => 'PAI',
                'nama' => 'Pendidikan Agama Islam',
                'kategori' => 'Umum',
                'kelas' => 'X, XI, XII',
                'jam_pelajaran' => 3,
                'kkm' => 75,
                'guru_pengampu' => 'H. Abdullah, S.Ag'
            ],
            [
                'id' => 2,
                'kode' => 'PKN',
                'nama' => 'Pendidikan Pancasila dan Kewarganegaraan',
                'kategori' => 'Umum',
                'kelas' => 'X, XI, XII',
                'jam_pelajaran' => 2,
                'kkm' => 75,
                'guru_pengampu' => 'Drs. Sukarno'
            ],
            [
                'id' => 3,
                'kode' => 'BIN',
                'nama' => 'Bahasa Indonesia',
                'kategori' => 'Umum',
                'kelas' => 'X, XI, XII',
                'jam_pelajaran' => 4,
                'kkm' => 75,
                'guru_pengampu' => 'Sari Dewi, S.Pd'
            ],
            [
                'id' => 4,
                'kode' => 'MTK',
                'nama' => 'Matematika',
                'kategori' => 'Umum',
                'kelas' => 'X, XI, XII',
                'jam_pelajaran' => 4,
                'kkm' => 70,
                'guru_pengampu' => 'Dra. Sri Mulyani'
            ],
            [
                'id' => 5,
                'kode' => 'BIG',
                'nama' => 'Bahasa Inggris',
                'kategori' => 'Umum',
                'kelas' => 'X, XI, XII',
                'jam_pelajaran' => 3,
                'kkm' => 75,
                'guru_pengampu' => 'Rina Sari, S.Pd'
            ],

            // Mata Pelajaran Produktif RPL
            [
                'id' => 6,
                'kode' => 'PWEB',
                'nama' => 'Pemrograman Web',
                'kategori' => 'Produktif',
                'kelas' => 'XI RPL, XII RPL',
                'jam_pelajaran' => 8,
                'kkm' => 78,
                'guru_pengampu' => 'Ahmad Fauzi, S.Kom'
            ],
            [
                'id' => 7,
                'kode' => 'PMOB',
                'nama' => 'Pemrograman Mobile',
                'kategori' => 'Produktif',
                'kelas' => 'XII RPL',
                'jam_pelajaran' => 6,
                'kkm' => 78,
                'guru_pengampu' => 'Rizki Pratama, S.T'
            ],
            [
                'id' => 8,
                'kode' => 'BASIS',
                'nama' => 'Basis Data',
                'kategori' => 'Produktif',
                'kelas' => 'XI RPL, XII RPL',
                'jam_pelajaran' => 6,
                'kkm' => 78,
                'guru_pengampu' => 'Dedi Kurniawan, S.Kom'
            ],

            // Mata Pelajaran Produktif MP
            [
                'id' => 9,
                'kode' => 'ADMPER',
                'nama' => 'Administrasi Perkantoran',
                'kategori' => 'Produktif',
                'kelas' => 'XI MP, XII MP',
                'jam_pelajaran' => 6,
                'kkm' => 78,
                'guru_pengampu' => 'Siti Nurhaliza, S.Pd'
            ],
            [
                'id' => 10,
                'kode' => 'KOREK',
                'nama' => 'Korespondensi',
                'kategori' => 'Produktif',
                'kelas' => 'XI MP, XII MP',
                'jam_pelajaran' => 4,
                'kkm' => 78,
                'guru_pengampu' => 'Maya Sari, S.Pd'
            ],

            // Mata Pelajaran Produktif TSM
            [
                'id' => 11,
                'kode' => 'PTSM',
                'nama' => 'Perawatan dan Perbaikan Sepeda Motor',
                'kategori' => 'Produktif',
                'kelas' => 'XI TSM, XII TSM',
                'jam_pelajaran' => 8,
                'kkm' => 78,
                'guru_pengampu' => 'Budi Hartono, S.T'
            ],
            [
                'id' => 12,
                'kode' => 'MESSIN',
                'nama' => 'Teknologi Mesin',
                'kategori' => 'Produktif',
                'kelas' => 'X TSM, XI TSM',
                'jam_pelajaran' => 6,
                'kkm' => 78,
                'guru_pengampu' => 'Agus Setiawan, S.T'
            ],

            // Mata Pelajaran Produktif AKL
            [
                'id' => 13,
                'kode' => 'AKPER',
                'nama' => 'Akuntansi Perusahaan',
                'kategori' => 'Produktif',
                'kelas' => 'XI AKL, XII AKL',
                'jam_pelajaran' => 8,
                'kkm' => 78,
                'guru_pengampu' => 'Dewi Sartika, S.E'
            ],
            [
                'id' => 14,
                'kode' => 'PERPAJ',
                'nama' => 'Perpajakan',
                'kategori' => 'Produktif',
                'kelas' => 'XII AKL',
                'jam_pelajaran' => 4,
                'kkm' => 78,
                'guru_pengampu' => 'Andi Wijaya, S.E'
            ]
        ];

        return view('admin.mata-pelajaran', compact('mapelData'));
    }

    public function jurusan()
    {
        $jurusanData = [
            [
                'id' => 1,
                'kode' => 'RPL',
                'nama' => 'Rekayasa Perangkat Lunak',
                'kepala_jurusan' => 'Ahmad Fauzi, S.Kom',
                'total_kelas' => 6,
                'total_siswa' => 215,
                'akreditasi' => 'A',
                'tahun_berdiri' => '2010',
                'deskripsi' => 'Program keahlian yang mempelajari pengembangan software, aplikasi web, mobile, dan sistem informasi',
                'kompetensi' => [
                    'Pemrograman Web (HTML, CSS, JavaScript, PHP)',
                    'Pemrograman Mobile (Android, Flutter)',
                    'Database Management (MySQL, PostgreSQL)',
                    'Framework Development (Laravel, React)',
                    'Version Control (Git, GitHub)'
                ],
                'prospek_kerja' => [
                    'Web Developer', 'Mobile Developer', 'Software Engineer',
                    'System Analyst', 'Database Administrator', 'UI/UX Designer'
                ]
            ],
            [
                'id' => 2,
                'kode' => 'MP',
                'nama' => 'Manajemen Perkantoran',
                'kepala_jurusan' => 'Siti Nurhaliza, S.Pd',
                'total_kelas' => 4,
                'total_siswa' => 142,
                'akreditasi' => 'A',
                'tahun_berdiri' => '1995',
                'deskripsi' => 'Program keahlian yang mempelajari administrasi perkantoran modern dan manajemen organisasi',
                'kompetensi' => [
                    'Administrasi Perkantoran Digital',
                    'Korespondensi dan Komunikasi Bisnis',
                    'Manajemen Kearsipan',
                    'Aplikasi Perkantoran (MS Office, Google Workspace)',
                    'Customer Service dan Public Relations'
                ],
                'prospek_kerja' => [
                    'Admin Officer', 'Secretary', 'Office Manager',
                    'Customer Service', 'Public Relations', 'Event Organizer'
                ]
            ],
            [
                'id' => 3,
                'kode' => 'TSM',
                'nama' => 'Teknik Sepeda Motor',
                'kepala_jurusan' => 'Budi Hartono, S.T',
                'total_kelas' => 3,
                'total_siswa' => 98,
                'akreditasi' => 'B',
                'tahun_berdiri' => '2008',
                'deskripsi' => 'Program keahlian yang mempelajari perawatan, perbaikan, dan modifikasi sepeda motor',
                'kompetensi' => [
                    'Sistem Mesin Sepeda Motor',
                    'Sistem Kelistrikan Motor',
                    'Sistem Transmisi dan Kopling',
                    'Fuel Injection System',
                    'Diagnosa Kerusakan dengan Scanner'
                ],
                'prospek_kerja' => [
                    'Mekanik Sepeda Motor', 'Service Advisor', 'Spare Part Specialist',
                    'Quality Control', 'Workshop Owner', 'Technical Support'
                ]
            ],
            [
                'id' => 4,
                'kode' => 'AKL',
                'nama' => 'Akuntansi dan Keuangan Lembaga',
                'kepala_jurusan' => 'Dewi Sartika, S.E',
                'total_kelas' => 5,
                'total_siswa' => 178,
                'akreditasi' => 'A',
                'tahun_berdiri' => '1998',
                'deskripsi' => 'Program keahlian yang mempelajari pencatatan, pelaporan, dan analisis keuangan',
                'kompetensi' => [
                    'Akuntansi Perusahaan Dagang dan Jasa',
                    'Perpajakan dan Pelaporan SPT',
                    'Aplikasi Akuntansi (MYOB, Accurate)',
                    'Analisis Laporan Keuangan',
                    'Audit dan Internal Control'
                ],
                'prospek_kerja' => [
                    'Staff Accounting', 'Tax Consultant', 'Financial Analyst',
                    'Auditor', 'Bookkeeper', 'Treasury Staff'
                ]
            ]
        ];

        return view('admin.jurusan', compact('jurusanData'));
    }

    public function nilaiHarian()
    {
        $nilaiData = [
            [
                'id' => 1,
                'siswa' => 'Ahmad Rizki Pratama',
                'nis' => '2024001',
                'kelas' => 'XI RPL 1',
                'mata_pelajaran' => 'Pemrograman Web',
                'guru' => 'Ahmad Fauzi, S.Kom',
                'nilai_harian' => [
                    ['tanggal' => '2024-01-08', 'materi' => 'HTML Dasar', 'nilai' => 85],
                    ['tanggal' => '2024-01-15', 'materi' => 'CSS Styling', 'nilai' => 88],
                    ['tanggal' => '2024-01-22', 'materi' => 'JavaScript DOM', 'nilai' => 82],
                    ['tanggal' => '2024-01-29', 'materi' => 'PHP Dasar', 'nilai' => 90],
                    ['tanggal' => '2024-02-05', 'materi' => 'Database MySQL', 'nilai' => 87]
                ],
                'rata_rata' => 86.4,
                'status' => 'Tuntas'
            ],
            [
                'id' => 2,
                'siswa' => 'Siti Nurhaliza',
                'nis' => '2024002',
                'kelas' => 'XI MP 1',
                'mata_pelajaran' => 'Administrasi Perkantoran',
                'guru' => 'Siti Nurhaliza, S.Pd',
                'nilai_harian' => [
                    ['tanggal' => '2024-01-10', 'materi' => 'Surat Menyurat', 'nilai' => 88],
                    ['tanggal' => '2024-01-17', 'materi' => 'Kearsipan Digital', 'nilai' => 85],
                    ['tanggal' => '2024-01-24', 'materi' => 'Protokoler', 'nilai' => 90],
                    ['tanggal' => '2024-01-31', 'materi' => 'Rapat dan Notulen', 'nilai' => 87],
                    ['tanggal' => '2024-02-07', 'materi' => 'Presentasi Bisnis', 'nilai' => 89]
                ],
                'rata_rata' => 87.8,
                'status' => 'Tuntas'
            ]
        ];

        return view('admin.nilai-harian', compact('nilaiData'));
    }

    public function nilaiPts()
    {
        $nilaiPtsData = [
            [
                'id' => 1,
                'siswa' => 'Ahmad Rizki Pratama',
                'nis' => '2024001',
                'kelas' => 'XI RPL 1',
                'mata_pelajaran' => 'Pemrograman Web',
                'nilai_pts' => 85,
                'tanggal_ujian' => '2024-03-15',
                'status' => 'Tuntas'
            ],
            [
                'id' => 2,
                'siswa' => 'Siti Nurhaliza',
                'nis' => '2024002',
                'kelas' => 'XI MP 1',
                'mata_pelajaran' => 'Administrasi Perkantoran',
                'nilai_pts' => 88,
                'tanggal_ujian' => '2024-03-16',
                'status' => 'Tuntas'
            ]
        ];

        return view('admin.nilai-pts', compact('nilaiPtsData'));
    }

    public function nilaiPas()
    {
        return view('admin.nilai-pas');
    }

    public function nilaiPsat()
    {
        return view('admin.nilai-psat');
    }

    public function nilaiPkl()
    {
        $nilaiPklData = [
            [
                'id' => 1,
                'siswa' => 'Ahmad Rizki Pratama',
                'nis' => '2024001',
                'kelas' => 'XII RPL 1',
                'tempat_pkl' => 'PT. Teknologi Nusantara',
                'alamat_pkl' => 'Jl. Sudirman No. 123, Jakarta',
                'pembimbing_pkl' => 'Budi Santoso, S.T',
                'periode' => '01 Juli - 30 September 2024',
                'nilai_sikap' => 88,
                'nilai_pengetahuan' => 85,
                'nilai_keterampilan' => 90,
                'nilai_akhir' => 87.7,
                'predikat' => 'B+',
                'status' => 'Lulus'
            ],
            [
                'id' => 2,
                'siswa' => 'Siti Nurhaliza',
                'nis' => '2024002',
                'kelas' => 'XII MP 1',
                'tempat_pkl' => 'Bank Mandiri Cabang Jakarta',
                'alamat_pkl' => 'Jl. Thamrin No. 456, Jakarta',
                'pembimbing_pkl' => 'Rina Sari, S.E',
                'periode' => '01 Juli - 30 September 2024',
                'nilai_sikap' => 92,
                'nilai_pengetahuan' => 88,
                'nilai_keterampilan' => 89,
                'nilai_akhir' => 89.7,
                'predikat' => 'A-',
                'status' => 'Lulus'
            ]
        ];

        return view('admin.nilai-pkl', compact('nilaiPklData'));
    }

    public function nilaiP5()
    {
        $nilaiP5Data = [
            [
                'id' => 1,
                'siswa' => 'Ahmad Rizki Pratama',
                'nis' => '2024001',
                'kelas' => 'XI RPL 1',
                'tema_projek' => 'Kewirausahaan - Aplikasi E-Commerce',
                'deskripsi' => 'Membuat aplikasi e-commerce untuk UMKM lokal dengan fitur lengkap',
                'dimensi_profil' => [
                    'Beriman, bertakwa kepada Tuhan YME, dan berakhlak mulia' => 'Berkembang Sesuai Harapan',
                    'Berkebinekaan global' => 'Berkembang Sesuai Harapan',
                    'Bergotong royong' => 'Sangat Berkembang',
                    'Mandiri' => 'Sangat Berkembang',
                    'Bernalar kritis' => 'Berkembang Sesuai Harapan',
                    'Kreatif' => 'Sangat Berkembang'
                ],
                'catatan' => 'Menunjukkan kreativitas tinggi dalam pengembangan aplikasi dan kemampuan kerja sama yang baik',
                'fase' => 'E'
            ]
        ];

        return view('admin.nilai-p5', compact('nilaiP5Data'));
    }

    public function nilaiEkstra()
    {
        $nilaiEkstraData = [
            [
                'id' => 1,
                'siswa' => 'Ahmad Rizki Pratama',
                'nis' => '2024001',
                'kelas' => 'XI RPL 1',
                'kegiatan' => 'Programming Club',
                'pembina' => 'Ahmad Fauzi, S.Kom',
                'nilai' => 'A',
                'predikat' => 'Sangat Baik',
                'keterangan' => 'Aktif dalam kegiatan club dan menjadi ketua divisi web development'
            ],
            [
                'id' => 2,
                'siswa' => 'Siti Nurhaliza',
                'nis' => '2024002',
                'kelas' => 'XI MP 1',
                'kegiatan' => 'English Club',
                'pembina' => 'Rina Sari, S.Pd',
                'nilai' => 'A',
                'predikat' => 'Sangat Baik',
                'keterangan' => 'Aktif dalam conversation practice dan menjadi MC dalam acara sekolah'
            ]
        ];

        return view('admin.nilai-ekstra', compact('nilaiEkstraData'));
    }

    public function tpAtp()
    {
        $tpAtpData = [
            [
                'id' => 1,
                'mata_pelajaran' => 'Pemrograman Web',
                'kelas' => 'XI RPL',
                'semester' => 'Ganjil',
                'cp_fase' => 'Fase E',
                'atp' => [
                    [
                        'nomor' => 1,
                        'tp' => 'Memahami konsep dasar HTML dan struktur dokumen web',
                        'materi' => 'HTML Dasar, Tag dan Atribut',
                        'jp' => 8
                    ],
                    [
                        'nomor' => 2,
                        'tp' => 'Menerapkan CSS untuk styling dan layout halaman web',
                        'materi' => 'CSS Selector, Box Model, Flexbox',
                        'jp' => 12
                    ],
                    [
                        'nomor' => 3,
                        'tp' => 'Mengimplementasikan JavaScript untuk interaktivitas web',
                        'materi' => 'JavaScript DOM, Event Handling',
                        'jp' => 16
                    ],
                    [
                        'nomor' => 4,
                        'tp' => 'Membangun aplikasi web dinamis dengan PHP',
                        'materi' => 'PHP Dasar, Form Processing, Session',
                        'jp' => 20
                    ]
                ],
                'total_jp' => 56
            ]
        ];

        return view('admin.tp-atp', compact('tpAtpData'));
    }

    public function deskripsi()
    {
        $deskripsiData = [
            [
                'id' => 1,
                'siswa' => 'Ahmad Rizki Pratama',
                'nis' => '2024001',
                'kelas' => 'XI RPL 1',
                'mata_pelajaran' => 'Pemrograman Web',
                'semester' => 'Ganjil',
                'tp_dicapai' => [
                    'Memahami konsep dasar HTML dan struktur dokumen web',
                    'Menerapkan CSS untuk styling dan layout halaman web',
                    'Mengimplementasikan JavaScript untuk interaktivitas web'
                ],
                'tp_belum_dicapai' => [
                    'Membangun aplikasi web dinamis dengan PHP'
                ],
                'deskripsi_pencapaian' => 'Ahmad menunjukkan pemahaman yang baik dalam konsep dasar HTML dan mampu membuat struktur dokumen web dengan tepat. Kemampuan dalam menerapkan CSS untuk styling sudah sangat baik, terutama dalam penggunaan flexbox untuk layout. Dalam JavaScript, Ahmad mampu membuat interaktivitas sederhana namun masih perlu bimbingan dalam konsep DOM yang kompleks.',
                'rekomendasi' => 'Disarankan untuk lebih memperdalam konsep JavaScript DOM dan mulai mempelajari PHP untuk persiapan semester genap.'
            ]
        ];

        return view('admin.deskripsi', compact('deskripsiData'));
    }

    public function rapor()
    {
        return view('admin.rapor');
    }

    public function cetakRapor()
    {
        return view('admin.cetak-rapor');
    }

    public function users()
    {
        return view('admin.users');
    }

    public function roles()
    {
        return view('admin.roles');
    }

    public function backup()
    {
        return view('admin.backup');
    }

    public function naikKelas()
    {
        return view('admin.naik-kelas');
    }

    public function semester()
    {
        return view('admin.semester');
    }

    public function laporan()
    {
        return view('admin.laporan');
    }

    public function statistik()
    {
        return view('admin.statistik');
    }

    public function settings()
    {
        return view('admin.settings');
    }
}