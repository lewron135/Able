<?php

namespace Database\Seeders;

use App\Models\Accommodation;
use App\Models\Application;
use App\Models\Category;
use App\Models\Company;
use App\Models\Education;
use App\Models\Experience;
use App\Models\JobListing;
use App\Models\SeekerProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Illuminate\Support\Facades\Storage;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Di server, password akun demo wajib diatur sendiri lewat DEMO_PASSWORD.
        $plain = config('app.demo_password');
        if (! $plain && app()->isProduction()) {
            throw new RuntimeException('Isi variabel DEMO_PASSWORD dulu sebelum mengisi data awal di server.');
        }
        $password = Hash::make($plain ?: 'password');

        // 1. Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@setara.test'],
            [
                'name' => 'Admin Platform',
                'password' => $password,
                'role' => User::ROLE_ADMIN,
                'phone' => '081100000001',
            ]
        );

        // 2. Akun Pelamar (Dimas Pratama)
        $dimas = User::updateOrCreate(
            ['email' => 'dimas@setara.test'],
            [
                'name' => 'Dimas Pratama',
                'password' => $password,
                'role' => User::ROLE_SEEKER,
                'phone' => '081234567890',
            ]
        );

        SeekerProfile::updateOrCreate(
            ['user_id' => $dimas->id],
            [
                'headline' => 'UI/UX Designer & Accessibility Enthusiast',
                'location' => 'Jakarta Selatan',
                'about' => 'Desainer produk dengan fokus pada antarmuka yang inklusif dan ramah pembaca layar (WCAG 2.1 AA). Terbiasa berkolaborasi secara tertulis dan asinkron.',
                'disability_type' => 'Tuli / Hard of Hearing',
                'disability_visibility' => 'applied',
                'skills' => 'Figma, UI/UX Design, Wireframing, Accessibility Audit (WCAG), Design System, User Research',
            ]
        );

        Experience::updateOrCreate(
            ['user_id' => $dimas->id, 'title' => 'Junior Product Designer'],
            [
                'company_name' => 'Studio Karsa Digital',
                'start_date' => '2024-02-01',
                'end_date' => null,
                'description' => 'Merancang komponen design system yang aksesibel dan menguji prototipe bersama pengguna penyandang disabilitas.',
            ]
        );

        Education::updateOrCreate(
            ['user_id' => $dimas->id, 'institution' => 'Universitas Nusantara'],
            [
                'degree' => 'S1',
                'field_of_study' => 'Desain Komunikasi Visual',
                'start_year' => 2020,
                'end_year' => 2024,
            ]
        );

        // Kebutuhan akomodasi Dimas
        $accBySlug = Accommodation::pluck('id', 'slug');
        $dimasAccIds = array_values(array_filter([
            $accBySlug['juru-bahasa-isyarat-jbi'] ?? null,
            $accBySlug['caption-saat-rapat'] ?? null,
            $accBySlug['jam-kerja-fleksibel'] ?? null,
        ]));
        $dimas->accommodations()->sync($dimasAccIds);

        // 3. Akun Perusahaan & Profil Perusahaan
        // Urutan ID perusahaan disesuaikan dengan JobListing::PASTELS:
        // ['peach', 'mint', 'lavender', 'blue', 'pink', 'gray'] -> index = company_id % 6
        $companiesData = [
            // Perusahaan utama sesuai README
            [
                'email' => 'hr@nusantaradigital.test',
                'user_name' => 'HR Nusantara Digital',
                'name' => 'PT Nusantara Digital',
                'industry' => 'Teknologi Finansial',
                'location' => 'Jakarta Selatan',
                'website' => 'https://nusantaradigital.test',
                'description' => 'Perusahaan teknologi finansial yang membangun layanan pembayaran inklusif untuk jutaan pengguna di Indonesia dengan lingkungan kerja ramah disabilitas.',
                'is_verified' => true,
            ],
            [
                'email' => 'hr@lumbung.test',
                'user_name' => 'HR Lumbung Commerce',
                'name' => 'Lumbung Commerce',
                'industry' => 'E-Commerce & Logistik',
                'location' => 'Bandung',
                'website' => 'https://lumbung.test',
                'description' => 'Platform e-commerce produk lokal dengan tim layanan pelanggan 100% remote dan komunikasi berbasis teks.',
                'is_verified' => false,
            ],
            [
                'email' => 'hr@bankarunika.test',
                'user_name' => 'HR Bank Arunika',
                'name' => 'Bank Arunika',
                'industry' => 'Perbankan & Keuangan',
                'location' => 'Bandung',
                'website' => 'https://bankarunika.test',
                'description' => 'Lembaga perbankan modern yang menyediakan fasilitas kantor ramah kursi roda, toilet disabilitas, dan meja kerja ergonomis.',
                'is_verified' => true,
            ],
            [
                'email' => 'hr@kopikode.test',
                'user_name' => 'HR Kopi Kode Studio',
                'name' => 'Kopi Kode Studio',
                'industry' => 'Software House',
                'location' => 'Yogyakarta',
                'website' => 'https://kopikode.test',
                'description' => 'Studio pengembang aplikasi web dan mobile yang menerapkan budaya kerja remote-first serta ramah pembaca layar.',
                'is_verified' => true,
            ],
            [
                'email' => 'hr@rumahcerita.test',
                'user_name' => 'HR Rumah Cerita',
                'name' => 'Rumah Cerita',
                'industry' => 'Media & Kreatif',
                'location' => 'Surabaya',
                'website' => 'https://rumahcerita.test',
                'description' => 'Studio konten kreatif dan penerbitan digital yang mendukung jam kerja fleksibel serta juru bahasa isyarat.',
                'is_verified' => true,
            ],
            [
                'email' => 'hr@koperasisejahtera.test',
                'user_name' => 'HR Koperasi Sejahtera',
                'name' => 'Koperasi Sejahtera',
                'industry' => 'Koperasi & Keuangan Mikro',
                'location' => 'Medan',
                'website' => 'https://koperasisejahtera.test',
                'description' => 'Lembaga keuangan mikro dengan gedung kantor satu lantai yang ramah akses kursi roda dan perangkat pembaca layar.',
                'is_verified' => true,
            ],
        ];

        $companies = [];
        foreach ($companiesData as $data) {
            $employer = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['user_name'],
                    'password' => $password,
                    'role' => User::ROLE_EMPLOYER,
                    'phone' => '081122334455',
                ]
            );

            $companies[$data['name']] = Company::updateOrCreate(
                ['user_id' => $employer->id],
                [
                    'name' => $data['name'],
                    'industry' => $data['industry'],
                    'location' => $data['location'],
                    'website' => $data['website'],
                    'description' => $data['description'],
                    'is_verified' => $data['is_verified'],
                    'verified_at' => $data['is_verified'] ? Carbon::now()->subDays(10) : null,
                ]
            );
        }

        // 4. 6 Lowongan Kerja sesuai desain Figma
        $catBySlug = Category::pluck('id', 'slug');

        $jobsData = [
            [
                'company' => 'PT Nusantara Digital',
                'category' => 'desain-kreatif',
                'title' => 'UI/UX Designer',
                'description' => "Kamu akan merancang alur aplikasi pembayaran untuk jutaan pengguna, bersama tim produk yang terbiasa bekerja secara tertulis dan asinkron.\n\nYang akan kamu kerjakan:\n- Membuat wireframe, prototipe, dan desain akhir di Figma\n- Menjalankan riset pengguna, termasuk dengan pengguna disabilitas\n- Menjaga design system dan standar aksesibilitas WCAG",
                'requirements' => "- Pengalaman 2 tahun atau portofolio yang setara\n- Ijazah tidak wajib — portofolio lebih utama\n- Terbiasa menggunakan Figma dan memahami prinsip desain aksesibel",
                'location' => 'Jakarta Selatan',
                'work_type' => 'hybrid',
                'employment_type' => 'full_time',
                'salary_min' => 9_000_000,
                'salary_max' => 12_000_000,
                'status' => 'open',
                'created_at' => Carbon::parse('2026-11-20 09:00:00'),
                'accommodations' => [
                    'ramp-kursi-roda',
                    'juru-bahasa-isyarat-jbi',
                    'ramah-pembaca-layar',
                    'jam-kerja-fleksibel',
                ],
            ],
            [
                'company' => 'Lumbung Commerce',
                'category' => 'layanan-pelanggan',
                'title' => 'Customer Support (Chat)',
                'description' => "Menangani pertanyaan pelanggan sepenuhnya melalui live chat dan tiket email tanpa panggilan telepon suara.\n\nYang akan kamu kerjakan:\n- Menjawab kendala pesanan dan pengiriman pelanggan lewat chat tertulis\n- Berkoordinasi dengan tim gudang melalui sistem tiket internal\n- Menyusun panduan FAQ yang mudah dipahami",
                'requirements' => "- Mampu menulis bahasa Indonesia yang ramah, jelas, dan terstruktur\n- Memiliki koneksi internet stabil di rumah\n- Terbuka untuk kandidat tanpa pengalaman sebelumnya",
                'location' => 'Seluruh Indonesia',
                'work_type' => 'remote',
                'employment_type' => 'part_time',
                'salary_min' => 5_000_000,
                'salary_max' => 6_500_000,
                'status' => 'open',
                'created_at' => Carbon::parse('2026-11-18 10:00:00'),
                'accommodations' => [
                    'kerja-remote',
                    'ramah-pembaca-layar',
                    'jam-kerja-fleksibel',
                ],
            ],
            [
                'company' => 'Bank Arunika',
                'category' => 'administrasi',
                'title' => 'Data Entry Specialist',
                'description' => "Mengelola dan memverifikasi kelengkapan dokumen administrasi nasabah secara digital di sistem internal perbankan.\n\nYang akan kamu kerjakan:\n- Memasukkan dan memvalidasi data formulir nasabah ke sistem perbankan\n- Melakukan pengecekan silang dokumen digital\n- Menyusun laporan harian bersama tim operasional",
                'requirements' => "- Teliti dan terbiasa menggunakan spreadsheet (Excel / Google Sheets)\n- Mampu menjaga kerahasiaan data nasabah\n- Lulusan SMA/SMK/D3/S1 semua jurusan",
                'location' => 'Bandung',
                'work_type' => 'onsite',
                'employment_type' => 'full_time',
                'salary_min' => 4_500_000,
                'salary_max' => 5_500_000,
                'status' => 'open',
                'created_at' => Carbon::parse('2026-11-16 11:00:00'),
                'accommodations' => [
                    'ramp-kursi-roda',
                    'toilet-disabilitas',
                    'juru-bahasa-isyarat-jbi',
                    'meja-yang-bisa-diatur',
                ],
            ],
            [
                'company' => 'Kopi Kode Studio',
                'category' => 'teknologi-informasi',
                'title' => 'Frontend Developer',
                'description' => "Membangun antarmuka web modern yang cepat dan memenuhi standar aksesibilitas WCAG bersama tim engineering.\n\nYang akan kamu kerjakan:\n- Mengubah desain Figma menjadi HTML, CSS, dan JavaScript yang semantik\n- Menguji navigasi keyboard dan kompatibilitas screen reader\n- Berkolaborasi lewat pull request dan diskusi tertulis",
                'requirements' => "- Menguasai HTML semantik, CSS modern, dan JavaScript/Laravel Blade\n- Memahami dasar aksesibilitas web (ARIA, fokus keyboard, kontras warna)\n- Memiliki portofolio atau repositori GitHub",
                'location' => 'Yogyakarta',
                'work_type' => 'remote',
                'employment_type' => 'full_time',
                'salary_min' => 10_000_000,
                'salary_max' => 14_000_000,
                'status' => 'open',
                'created_at' => Carbon::parse('2026-11-15 14:00:00'),
                'accommodations' => [
                    'kerja-remote',
                    'jam-kerja-fleksibel',
                    'ramah-pembaca-layar',
                    'caption-saat-rapat',
                ],
            ],
            [
                'company' => 'Rumah Cerita',
                'category' => 'desain-kreatif',
                'title' => 'Ilustrator Konten',
                'description' => "Membuat ilustrasi editorial dan aset visual kampanye edukasi inklusivitas untuk media sosial dan artikel web.\n\nYang akan kamu kerjakan:\n- Merancang ilustrasi cerita mingguan sesuai brief tertulis\n- Menyiapkan alternatif teks deskriptif (alt text) untuk setiap karya visual\n- Berdiskusi secara asinkron dengan editor konten",
                'requirements' => "- Memiliki portofolio ilustrasi digital dengan gaya yang konsisten\n- Terbiasa bekerja dengan tenggat waktu yang disepakati bersama",
                'location' => 'Surabaya',
                'work_type' => 'remote',
                'employment_type' => 'contract',
                'salary_min' => 6_000_000,
                'salary_max' => 8_000_000,
                'status' => 'open',
                'created_at' => Carbon::parse('2026-11-12 09:30:00'),
                'accommodations' => [
                    'juru-bahasa-isyarat-jbi',
                    'jam-kerja-fleksibel',
                    'kerja-remote',
                ],
            ],
            [
                'company' => 'Koperasi Sejahtera',
                'category' => 'keuangan-akuntansi',
                'title' => 'Admin Keuangan',
                'description' => "Mengelola pencatatan transaksi harian, rekonsiliasi kas, dan pengarsipan bukti pembukuan koperasi.\n\nYang akan kamu kerjakan:\n- Mencatat pemasukan dan pengeluaran harian pada aplikasi akuntansi\n- Menyusun rekapitulasi laporan keuangan bulanan\n- Membantu verifikasi pencairan dana anggota",
                'requirements' => "- Memahami dasar pembukuan dan administrasi keuangan\n- Menguasai aplikasi pengolah angka yang kompatibel dengan pembaca layar",
                'location' => 'Medan',
                'work_type' => 'onsite',
                'employment_type' => 'full_time',
                'salary_min' => 4_000_000,
                'salary_max' => 5_000_000,
                'status' => 'open',
                'created_at' => Carbon::parse('2026-11-10 08:30:00'),
                'accommodations' => [
                    'ramp-kursi-roda',
                    'ramah-pembaca-layar',
                    'toilet-disabilitas',
                ],
            ],
        ];

        $createdJobs = [];
        foreach ($jobsData as $jobData) {
            $company = $companies[$jobData['company']];
            $categoryId = $catBySlug[$jobData['category']] ?? Category::first()?->id;

            $job = JobListing::updateOrCreate(
                [
                    'company_id' => $company->id,
                    'title' => $jobData['title'],
                ],
                [
                    'category_id' => $categoryId,
                    'description' => $jobData['description'],
                    'requirements' => $jobData['requirements'],
                    'location' => $jobData['location'],
                    'work_type' => $jobData['work_type'],
                    'employment_type' => $jobData['employment_type'],
                    'salary_min' => $jobData['salary_min'],
                    'salary_max' => $jobData['salary_max'],
                    'status' => $jobData['status'],
                ]
            );

            $job->timestamps = false;
            $job->created_at = $jobData['created_at'];
            $job->updated_at = $jobData['created_at'];
            $job->save();

            $accIds = array_values(array_filter(array_map(
                fn ($slug) => $accBySlug[$slug] ?? null,
                $jobData['accommodations']
            )));
            $job->accommodations()->sync($accIds);

            $createdJobs[$jobData['title']] = $job;
        }

        // 5. 2 Lamaran Contoh untuk Dimas Pratama
        $demoCvPath = 'cvs/demo-cv-dimas-pratama.pdf';
        if (! Storage::disk('local')->exists($demoCvPath)) {
            Storage::disk('local')->put(
                $demoCvPath,
                "%PDF-1.4\n1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n2 0 obj << /Type /Pages /Kids [] /Count 0 >> endobj\ntrailer << /Root 1 0 R >>\n%%EOF"
            );
        }

        if (isset($createdJobs['UI/UX Designer'])) {
            Application::updateOrCreate(
                [
                    'job_listing_id' => $createdJobs['UI/UX Designer']->id,
                    'user_id' => $dimas->id,
                ],
                [
                    'cv_path' => $demoCvPath,
                    'cv_original_name' => 'CV_Dimas_Pratama_UIUX.pdf',
                    'cover_letter' => 'Saya memiliki pengalaman 2 tahun merancang antarmuka aplikasi dengan fokus aksesibilitas WCAG 2.1 AA.',
                    'interview_preference' => 'video_jbi',
                    'accommodation_note' => 'Mohon disediakan juru bahasa isyarat (JBI) atau fitur live caption selama sesi wawancara video.',
                    'share_accommodation' => true,
                    'status' => 'interview',
                ]
            );
        }

        if (isset($createdJobs['Frontend Developer'])) {
            Application::updateOrCreate(
                [
                    'job_listing_id' => $createdJobs['Frontend Developer']->id,
                    'user_id' => $dimas->id,
                ],
                [
                    'cv_path' => $demoCvPath,
                    'cv_original_name' => 'CV_Dimas_Pratama_Frontend.pdf',
                    'cover_letter' => 'Terbiasa membangun komponen HTML/CSS semantik dan menguji navigasi keyboard.',
                    'interview_preference' => 'text_chat',
                    'accommodation_note' => 'Saya lebih nyaman melakukan sesi tanya-jawab teknis melalui chat tertulis.',
                    'share_accommodation' => true,
                    'status' => 'in_review',
                ]
            );
        }
    }
}
