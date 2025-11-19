<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;


class PortfolioMainController extends Controller
{
    // =====================================================
    // HOME / LANDING PAGE
    // =====================================================

    /**
     * Menampilkan halaman utama/landing page JIGEL Studio
     *
     * @return \Illuminate\View\View
     */
    public function home()
    {
        $data = [
            // Informasi Perusahaan
            'company_name' => 'JIGEL',
            'tagline' => 'Bangun Masa Depan Digital Bersama JIGEL',
            'description' => 'Kami menghadirkan solusi digital inovatif untuk mengubah ide Anda menjadi teknologi yang berdampak.',
            'logo_image' => 'images/logo-jigel.png',

            // About Section
            'about_title' => 'Tentang JIGEL',
            'about_description' => 'JIGEL berdiri sebagai mitra teknologi yang mengubah ide menjadi produk digital yang bernilai tinggi. Kami percaya setiap baris kode adalah karya seni yang membangun masa depan.',

            // Services / Layanan
            'services' => [
                [
                    'icon' => 'code',
                    'title' => 'Software Development',
                    'description' => 'Kami membangun aplikasi web dan mobile dengan performa tinggi dan desain modern — dari ide hingga peluncuran.'
                ],
                [
                    'icon' => 'layout-dashboard',
                    'title' => 'UI/UX Design',
                    'description' => 'Desain intuitif yang memastikan pengalaman pengguna yang nyaman dan efisien.'
                ],
                [
                    'icon' => 'lightbulb',
                    'title' => 'Digital Consulting',
                    'description' => 'Membantu Anda menyusun strategi digital yang tepat untuk pertumbuhan dan daya saing jangka panjang.'
                ]
            ],

            // Vision & Mission
            'vision_title' => 'Visi',
            'vision' => 'Menjadi perusahaan pengembang perangkat lunak terdepan di Asia Tenggara yang dikenal karena inovasi dan keandalan teknologi.',

            'mission_title' => 'Misi',
            'missions' => [
                'Menghadirkan solusi digital sesuai kebutuhan bisnis.',
                'Menjaga keamanan, kualitas, dan kecepatan.',
                'Mendorong kolaborasi berkelanjutan dengan klien.',
                'Mengembangkan talenta muda teknologi.'
            ],

            // Why Choose Us / Keunggulan
            'advantages' => [
                [
                    'icon' => 'users',
                    'title' => 'Tim Profesional',
                    'description' => 'Developer, designer, dan analis berpengalaman dengan fokus hasil nyata.'
                ],
                [
                    'icon' => 'cpu',
                    'title' => 'Teknologi Terbaru',
                    'description' => 'Kami gunakan framework modern agar produk Anda tangguh dan scalable.'
                ],
                [
                    'icon' => 'handshake',
                    'title' => 'Kolaborasi Nyata',
                    'description' => 'Kami bekerja bersama Anda di setiap tahap — dari konsep hingga deploy.'
                ],
                [
                    'icon' => 'infinity',
                    'title' => 'Dukungan Berkelanjutan',
                    'description' => 'Kami tetap mendampingi Anda untuk pemeliharaan dan pengembangan lanjutan.'
                ]
            ],

            // Team Members
            'team' => [
                [
                    'name' => 'Jihan Manna',
                    'position' => 'CEO & Lead Developer',
                    'image' => 'images/team1.jpg',
                    'has_portfolio' => true,
                    'route' => 'portofolio'
                ],
                [
                    'name' => 'Jackson Wang',
                    'position' => 'CTO & System Architect',
                    'image' => 'images/team2.jpg',
                    'has_portfolio' => false,
                    'route' => null
                ],
                [
                    'name' => 'Jeon Somi',
                    'position' => 'UI/UX Designer',
                    'image' => 'images/team3.jpg',
                    'has_portfolio' => false,
                    'route' => null
                ]
            ],

            // CTA Section
            'cta_title' => 'Siap Membangun Solusi Digital Bersama?',
            'cta_description' => 'Mari ciptakan inovasi yang memberi dampak. Tim JIGEL siap berkolaborasi dengan Anda.',
            'cta_button_text' => 'Hubungi Kami'
        ];

        return view('home', $data);
    }

    // =====================================================
    // PORTFOLIO PERSONAL PAGE
    // =====================================================

    /**
     * Menampilkan halaman portfolio personal Jihan Mannatana
     *
     * @return \Illuminate\View\View
     */
    public function portofolio()
    {
        $data = [
            // Profile Information
            'profile' => [
                'name' => 'Jihan Mannatana',
                'position' => 'CEO & Lead Developer',
                'image' => 'images/team1.jpg',
                'bio' => 'Saya adalah pengembang perangkat lunak dan desainer digital yang berfokus pada menciptakan solusi berbasis teknologi dengan kombinasi kreativitas, efisiensi, dan pengalaman pengguna yang kuat.'
            ],

            // Personal Values & Principles
            'values_title' => 'Nilai & Prinsip Kerja',
            'values' => [
                [
                    'icon' => 'heart',
                    'title' => 'Integritas',
                    'description' => 'Menjaga kejujuran, komitmen, dan tanggung jawab dalam setiap kolaborasi.'
                ],
                [
                    'icon' => 'cpu',
                    'title' => 'Inovasi',
                    'description' => 'Mendorong ide-ide baru dan penerapan teknologi modern untuk hasil terbaik.'
                ],
                [
                    'icon' => 'users',
                    'title' => 'Kolaborasi',
                    'description' => 'Membangun sinergi positif dengan tim dan klien untuk solusi yang berdampak.'
                ]
            ],

            // Skills / Keahlian Utama
            'skills_title' => 'Keahlian Utama',
            'skills' => [
                [
                    'icon' => 'code',
                    'title' => 'Software Development',
                    'description' => 'Penguasaan backend (Laravel, Node.js) dan frontend (React, Vue) untuk sistem dinamis dan scalable.'
                ],
                [
                    'icon' => 'layout-dashboard',
                    'title' => 'UI/UX Design',
                    'description' => 'Mendesain antarmuka intuitif yang memadukan estetika dan kenyamanan pengguna.'
                ],
                [
                    'icon' => 'database',
                    'title' => 'System Architecture',
                    'description' => 'Merancang struktur sistem dan arsitektur data untuk kestabilan, keamanan, dan efisiensi aplikasi.'
                ]
            ],

            // Featured Projects
            'projects_title' => 'Proyek Unggulan',
            'featured_projects' => [
                [
                    'title' => 'Aplikasi Konsultasi Hukum Online',
                    'image' => 'images/project1.jpg',
                    'description' => 'Platform konsultasi berbasis web dengan fitur chat, jadwal, dan sistem pembayaran otomatis.',
                    'link' => '#'
                ],
                [
                    'title' => 'Desain Website Sekolah — Figma Project',
                    'image' => 'images/project2.jpg',
                    'description' => 'Proyek desain antarmuka website sekolah modern yang dikembangkan menggunakan Figma. Fokus utamanya adalah menampilkan citra sekolah yang profesional, interaktif, dan mudah diakses oleh siswa, guru, serta orang tua.',
                    'link' => '#'
                ]
            ],

            // CTA
            'cta_title' => 'Ingin Berkolaborasi dengan Saya?',
            'cta_description' => 'Mari wujudkan ide besar Anda menjadi produk digital yang berdampak dan berkelas.',
            'cta_button_text' => 'Hubungi Saya'
        ];

        return view('portofolio', $data);
    }

    // =====================================================
    // PROJECTS SHOWCASE PAGE
    // =====================================================

    /**
     * Menampilkan halaman showcase semua project/karya
     *
     * @return \Illuminate\View\View
     */
    public function projects()
    {
        $data = [
            // Page Header
            'page_title' => 'Proyek Unggulan & Karya Terbaik',
            'page_subtitle' => 'Jigel Studio',
            'page_description' => 'Setiap proyek adalah kolaborasi antara kreativitas, strategi, dan teknologi. Di Jigel Studio, kami menciptakan solusi digital yang berfungsi, memikat, dan memberi dampak nyata bagi klien.',

            // Filter Categories
            'categories' => [
                [
                    'id' => 'all',
                    'name' => 'Semua Proyek',
                    'active' => true
                ],
                [
                    'id' => 'uiux',
                    'name' => 'Desain UI/UX',
                    'active' => false
                ],
                [
                    'id' => 'web',
                    'name' => 'Web Development',
                    'active' => false
                ],
                [
                    'id' => 'app',
                    'name' => 'Aplikasi',
                    'active' => false
                ]
            ],

            // Projects List
            'projects' => [
                // Project 1: Dashboard Sekolah Digital
                [
                    'title' => 'Dashboard Sekolah Digital',
                    'image' => 'images/figma-design.jpg',
                    'description' => 'Desain antarmuka intuitif untuk sistem manajemen sekolah. Fokus pada kemudahan akses data, keseimbangan warna edukatif, dan pengalaman pengguna yang menyenangkan bagi guru, siswa, dan admin.',
                    'tags' => ['Figma', 'UI/UX'],
                    'category' => 'uiux',
                    'link' => '#',
                    'detail_available' => false
                ],

                // Project 2: Laundry Management System
                [
                    'title' => 'Laundry Management System',
                    'image' => 'images/csharp-laundry.jpg',
                    'description' => 'Aplikasi desktop untuk manajemen transaksi laundry, pelanggan, dan laporan keuangan. Dibangun dengan efisiensi alur kerja dan tampilan yang ramah pengguna.',
                    'tags' => ['C#', '.NET'],
                    'category' => 'app',
                    'link' => '#',
                    'detail_available' => false
                ],

                // Project 3: Aplikasi Konsultasi Hukum Online
                [
                    'title' => 'Aplikasi Konsultasi Hukum Online',
                    'image' => 'images/project1.jpg',
                    'description' => 'Platform konsultasi hukum dengan fitur chat real-time, jadwal janji, dan sistem pembayaran otomatis. Solusi digital untuk koneksi profesional antara klien dan konsultan hukum.',
                    'tags' => ['Web App', 'Laravel'],
                    'category' => 'web',
                    'link' => '#',
                    'detail_available' => false
                ]
            ],

            // CTA Section
            'cta_title' => 'Siap Mewujudkan Proyek Digital Anda?',
            'cta_description' => 'Baik untuk bisnis, personal brand, maupun startup — tim Jhens siap membantu merancang dan mengembangkan solusi digital yang menarik, efisien, dan berdaya guna.',
            'cta_button_text' => 'Diskusikan Proyek Sekarang →'
        ];

        return view('projects', $data);
    }

    // =====================================================
    // CONTACT PAGE
    // =====================================================

    /**
     * Menampilkan halaman contact/kontak
     *
     * @return \Illuminate\View\View
     */
    public function contact()
    {
        $data = [
            // Hero Section
            'hero_title' => 'Yuk, Ngobrol Tentang Proyekmu!',
            'hero_description' => 'Punya ide keren atau proyek yang ingin kamu wujudkan? Aku siap bantu kamu menciptakan sesuatu yang kreatif dan berkesan 💡',

            // Contact Info Section
            'contact_section_title' => 'Hubungi Aku ✉️',
            'contact_intro' => 'Aku selalu terbuka untuk kolaborasi, proyek freelance, atau sekadar ngobrol santai tentang desain dan teknologi. Kirim pesan aja — siapa tahu, obrolan kecil bisa jadi awal dari sesuatu yang besar 🚀',

            // Contact Information
            'contact_info' => [
                [
                    'icon' => 'mail',
                    'svg_path' => 'M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15A2.25 2.25 0 002.25 6.75m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91A2.25 2.25 0 012.25 6.993V6.75',
                    'title' => 'Email',
                    'value' => 'jihany111@gmail.com',
                    'type' => 'email',
                    'link' => 'mailto:jihany111@gmail.com'
                ],
                [
                    'icon' => 'phone',
                    'svg_path' => 'M2.25 6.75c0 8.284 6.716 15 15 15h2.25A2.25 2.25 0 0021.75 19.5v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106a1.125 1.125 0 00-1.173.417l-.97 1.293a1.125 1.125 0 01-1.21.38 12.035 12.035 0 01-7.143-7.143 1.125 1.125 0 01.38-1.21l1.293-.97a1.125 1.125 0 00.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z',
                    'title' => 'Telepon / WhatsApp',
                    'value' => '+62 822 9053 6135',
                    'type' => 'phone',
                    'link' => 'https://wa.me/6282290536135'
                ],
                [
                    'icon' => 'map-pin',
                    'svg_path' => 'M15 10.5a3 3 0 11-6 0 3 3 0 016 0z M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z',
                    'title' => 'Alamat',
                    'value' => 'Jl. Dirgantara No. 76 B, Makassar',
                    'type' => 'address',
                    'link' => null
                ]
            ],

            // Form Section
            'form_title' => 'Kirim Pesan',
            'form_description' => 'Ceritakan idemu, proyekmu, atau sekadar sapa! Aku akan segera membalas pesanmu secepat mungkin 😊',
            'form_button_text' => 'Kirim Sekarang 🚀'
        ];

        return view('contact', $data);
    }

    // =====================================================
    // CONTACT FORM SUBMISSION
    // =====================================================

    /**
     * Memproses form submission dari halaman contact
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function contactSubmit(Request $request)
    {
        // Validasi input form
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|min:10|max:5000'
        ], [
            // Custom error messages dalam Bahasa Indonesia
            'name.required' => 'Nama harus diisi',
            'name.max' => 'Nama maksimal 255 karakter',

            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.max' => 'Email maksimal 255 karakter',

            'message.required' => 'Pesan harus diisi',
            'message.min' => 'Pesan minimal 10 karakter',
            'message.max' => 'Pesan maksimal 5000 karakter'
        ]);

        // Jika validasi gagal, return error response
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal. Mohon periksa kembali form Anda.',
                'errors' => $validator->errors()
            ], 422); // 422 Unprocessable Entity
        }

        // Ambil data yang sudah divalidasi
        $validated = $validator->validated();

        // Sanitize input (keamanan tambahan)
        $cleanData = [
            'name' => strip_tags($validated['name']),
            'email' => filter_var($validated['email'], FILTER_SANITIZE_EMAIL),
            'message' => strip_tags($validated['message']),
            'submitted_at' => now()->format('Y-m-d H:i:s'),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent()
        ];

        Log::info('Pesan kontak diterima:', $cleanData);

        // Response sukses dengan data
        return response()->json([
            'success' => true,
            'message' => 'Pesan kamu sudah terkirim! Terima kasih telah menghubungi saya. 🚀',
            'data' => [
                'name' => $cleanData['name'],
                'email' => $cleanData['email'],
                'submitted_at' => $cleanData['submitted_at']
            ]
        ], 200); // 200 OK
    }


    /**
     * Method untuk mendapatkan statistik (bisa digunakan di dashboard)
     *
     * @return array
     */
    public function getStatistics()
    {
        return [
            'total_projects' => 3,
            'years_experience' => 5,
            'happy_clients' => 50,
            'technologies' => ['Laravel', 'Vue.js', 'React', 'Node.js', 'Figma']
        ];
    }

    /**
     * Method untuk mendapatkan semua project (untuk API endpoint)
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProjectsApi()
    {
        $projects = [
            [
                'id' => 1,
                'title' => 'Dashboard Sekolah Digital',
                'slug' => 'dashboard-sekolah-digital',
                'category' => 'uiux',
                'tags' => ['Figma', 'UI/UX'],
                'thumbnail' => 'images/figma-design.jpg'
            ],
            [
                'id' => 2,
                'title' => 'Laundry Management System',
                'slug' => 'laundry-management-system',
                'category' => 'app',
                'tags' => ['C#', '.NET'],
                'thumbnail' => 'images/csharp-laundry.jpg'
            ],
            [
                'id' => 3,
                'title' => 'Aplikasi Konsultasi Hukum Online',
                'slug' => 'konsultasi-hukum-online',
                'category' => 'web',
                'tags' => ['Web App', 'Laravel'],
                'thumbnail' => 'images/project1.jpg'
            ]
        ];

        return response()->json([
            'success' => true,
            'data' => $projects
        ]);
    }
}
