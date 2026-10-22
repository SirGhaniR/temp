<?php

namespace Database\Seeders;

use App\Models\CurriculumGrade;
use App\Models\CurriculumModule;
use App\Models\CurriculumSemester;
use Illuminate\Database\Seeder;

class CurriculumTableSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'order' => 1,
                'title' => 'Struktur Kurikulum Kelas X: Dasar-Dasar PPLG & Logika Pemrograman',
                'intro' => 'Fokus utama kelas X adalah membangun fondasi logika pemrograman yang kuat, pemahaman UI/UX menggunakan Figma, serta implementasi dasar aplikasi desktop dan gim sederhana dengan C#.',
                'semesters' => [
                    [
                        'order' => 1,
                        'title' => 'Semester 1: UI/UX Design & Dasar Pemrograman C#',
                        'modules' => [
                            ['title' => 'UI/UX Prototyping with Figma', 'description' => 'Siswa mempelajari prinsip dasar desain antarmuka pengguna, pembuatan wireframe, komponen, varian, dan pembuatan prototipe interaktif aplikasi di Figma.', 'goal' => 'Mampu merancang cetak biru aplikasi desktop dan gim sebelum masuk ke tahap pengodean.'],
                            ['title' => 'Dasar Algoritma & Logika Pemrograman', 'description' => 'Pengenalan konsep berpikir komputasional, flowchart, tipe data, variabel, operator, dan struktur kontrol keputusan (if-else, switch-case).', 'goal' => 'Memiliki kemampuan dasar memecahkan masalah komputasi secara terstruktur.'],
                            ['title' => 'Sintaksis & Struktur C#', 'description' => 'Pengenalan lingkungan kerja (.NET/Visual Studio), sintaksis dasar C#, struktur perulangan (for, while, do-while), dan penggunaan array.', 'goal' => 'Mampu menulis kode program berbasis teks (Console Application) dengan C#.'],
                        ],
                    ],
                    [
                        'order' => 2,
                        'title' => 'Semester 2: Pemrograman Berorientasi Objek (OOP) & Fundamental Gim',
                        'modules' => [
                            ['title' => 'Object-Oriented Programming (OOP)', 'description' => 'Konsep Class, Object, Encapsulation, Inheritance, dan Polymorphism dalam bahasa pemrograman C#.', 'goal' => 'Mampu mengorganisasi kode program secara modular dan profesional sesuai standar industri.'],
                            ['title' => 'Aplikasi Desktop Sederhana (Windows Forms / WPF)', 'description' => 'Pengembangan aplikasi GUI desktop menggunakan C#, menangani event handling, dan integrasi komponen UI berdasarkan desain Figma.', 'goal' => 'Mampu membangun aplikasi kasir, manajemen perpustakaan, atau utilitas desktop mandiri.'],
                            ['title' => 'Fundamental Game Development', 'description' => 'Pengenalan game engine (Unity), logika pergerakan objek, sistem koordinat, dan manipulasi aset 2D sederhana menggunakan skrip C#.', 'goal' => 'Mampu membuat gim berbasis 2D sederhana seperti Flappy Bird clone atau Pong.'],
                        ],
                    ],
                ],
            ],
            [
                'order' => 2,
                'title' => 'Struktur Kurikulum Kelas XI: Full-Stack Web Development & Mobile App',
                'intro' => 'Fokus utama kelas XI adalah membangun pemahaman arsitektur client-server, pengembangan web berskala penuh terintegrasi API AI, serta transisi ke pemrograman aplikasi mobile.',
                'semesters' => [
                    [
                        'order' => 1,
                        'title' => 'Semester 1: Full-Stack Web Development & Integrasi AI',
                        'modules' => [
                            ['title' => 'Modern Frontend (HTML, CSS, Tailwind)', 'description' => 'Penyusunan struktur halaman web, styling modern dengan utility-first framework Tailwind CSS, dan penerapan JavaScript modern (ES6+).', 'goal' => 'Mampu mengonversi desain Figma secara presisi menjadi tampilan web responsif.'],
                            ['title' => 'Backend Framework & Database (Laravel / Express)', 'description' => 'Pengembangan logika server, routing, arsitektur MVC, manajemen basis data relasional (MySQL) menggunakan Eloquent ORM atau Query Builder.', 'goal' => 'Mampu membangun sistem autentikasi, operasi CRUD, dan sistem manajemen data yang aman.'],
                            ['title' => 'AI API Integration', 'description' => 'Mempelajari cara mengonsumsi RESTful API dari penyedia kecerdasan buatan (OpenAI / Gemini API) untuk membuat fitur cerdas di dalam website.', 'goal' => 'Mampu menciptakan produk web inovatif seperti Generator Konten Otomatis atau Chatbot Rekomendasi Pintar.'],
                        ],
                    ],
                    [
                        'order' => 2,
                        'title' => 'Semester 2: Cross-Platform Mobile App Development',
                        'modules' => [
                            ['title' => 'Hybrid Mobile Framework (React Native / Flutter)', 'description' => 'Arsitektur aplikasi mobile lintas platform, manajemen state, penanganan navigasi, dan integrasi komponen UI native.', 'goal' => 'Mampu membangun aplikasi Android dan iOS dari satu basis kode tunggal menggunakan JavaScript/TypeScript/Dart.'],
                            ['title' => 'Mobile API Consumption', 'description' => 'Menghubungkan aplikasi mobile dengan API backend yang telah dibangun pada Semester 1, manajemen penyimpanan lokal (Local Storage/AsyncStorage).', 'goal' => 'Mampu membuat aplikasi mobile dinamis yang terhubung langsung dengan server internet global.'],
                        ],
                    ],
                ],
            ],
            [
                'order' => 3,
                'title' => 'Struktur Kurikulum Kelas XII: Advanced Engineering, DevOps & Portofolio',
                'intro' => 'Fokus utama kelas XII adalah standardisasi industri, kesiapan karir global, pengelolaan infrastruktur cloud, serta penyelesaian proyek akhir berskala besar.',
                'semesters' => [
                    [
                        'order' => 1,
                        'title' => 'Semester 1: DevOps, Cloud Administration & Efisiensi AI',
                        'modules' => [
                            ['title' => 'Docker & Containerization', 'description' => 'Konsep kontainerisasi aplikasi, pembuatan Dockerfile, isolasi environment pengembangan agar konsisten dari lokal hingga server produksi.', 'goal' => 'Mampu membungkus microservices atau aplikasi web ke dalam kontainer mandiri yang siap distribusi.'],
                            ['title' => 'Cloud Server Administration (Ubuntu)', 'description' => 'Manajemen Virtual Private Server (VPS) berbasis Linux Ubuntu Server, pengamanan akses SSH Key, dan konfigurasi reverse proxy menggunakan Nginx.', 'goal' => 'Mampu melakukan deployment aplikasi secara mandiri ke infrastruktur cloud publik (DigitalOcean, AWS, dll).'],
                            ['title' => 'AI Tools for Advanced Coding', 'description' => 'Pemanfaatan alat bantu kecerdasan buatan (GitHub Copilot/Cursor) untuk optimasi performa query database, refactoring kode, dan penulisan otomatis unit testing.', 'goal' => 'Mampu meningkatkan efisiensi dan produktivitas pemrograman harian setara standar developer berpengalaman.'],
                        ],
                    ],
                    [
                        'order' => 2,
                        'title' => 'Semester 2: Capstone Project & Kesiapan Karir Industri',
                        'modules' => [
                            ['title' => 'Capstone Project (AI-Based Software Solution)', 'description' => 'Kerja tim kolaboratif untuk memecahkan studi kasus nyata menggunakan arsitektur perangkat lunak yang telah dipelajari, dilengkapi dengan modul kecerdasan buatan.', 'goal' => 'Menghasilkan produk perangkat lunak atau gim utuh berskala industri yang siap dipresentasikan.'],
                            ['title' => 'Professional Portfolio Development', 'description' => 'Standardisasi repositori GitHub secara profesional, pembuatan dokumentasi proyek (README.md), kurasi resume (CV), serta optimalisasi profil LinkedIn.', 'goal' => 'Siswa memiliki portofolio digital yang solid dan kredibel untuk memikat recruiter perusahaan teknologi nasional maupun global.'],
                            ['title' => 'Uji Kompetensi Keahlian (Ujikom) Mandiri', 'description' => 'Simulasi live coding, uji ketahanan aplikasi, pengujian fitur keamanan, serta presentasi teknis di hadapan penguji eksternal dari praktisi industri tech terkemuka.', 'goal' => 'Kelulusan bersertifikasi industri yang membuktikan kesiapan kerja penuh (Full-Stack / AI-Junior Dev).'],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($data as $gradeData) {
            $grade = CurriculumGrade::updateOrCreate(
                ['order' => $gradeData['order']],
                ['title' => $gradeData['title'], 'intro' => $gradeData['intro']]
            );

            foreach ($gradeData['semesters'] as $semData) {
                $semester = CurriculumSemester::updateOrCreate(
                    ['grade_id' => $grade->id, 'order' => $semData['order']],
                    ['title' => $semData['title']]
                );

                foreach ($semData['modules'] as $i => $moduleData) {
                    CurriculumModule::updateOrCreate(
                        ['semester_id' => $semester->id, 'order' => $i + 1],
                        $moduleData
                    );
                }
            }
        }
    }
}
