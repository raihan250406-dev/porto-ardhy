<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;
use App\Models\Moment;
use App\Models\Certificate;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        Profile::truncate();
        Moment::truncate();
        Certificate::truncate();

        Profile::create([
            'full_name' => 'Muhammad Nurstyo Ardhy Prabowo',
            'display_name' => 'Ardhy Prabowo',
            'tagline' => 'Small Steps, Big Dreams • Disciplined Today, Wealthy Tomorrow',
            'university' => 'Mahasiswa Bisnis Digital — Universitas Muhammadiyah Surakarta (UMS)',
            'community_name' => 'Founder Circle Belajar Bareng (CBB)',
            'bio' => 'Mahasiswa Bisnis Digital UMS sekaligus Founder Circle Belajar Bareng (CBB) yang berfokus pada pengembangan ekosistem edukasi Business, Investment, Crypto, dan Self Development. Aktif membangun literasi aset digital & Web3 di Indonesia serta mengoleksi rekam jejak di berbagai ajang Web3 University Tour, Hackathon, dan forum kepemimpinan nasional.',
            'vision_quote' => 'Better Skills, Bigger Opportunities — More Experience, More Impact.',
            'hero_photo' => 'images/profile/ardhy-hero.jpg',
            'whatsapp_number' => '62881026387807',
            'instagram_url' => 'https://instagram.com',
            'pillars' => [
                'Education',
                'Organization & Leadership',
                'Business & Entrepreneurship',
                'Finance & Investment',
                'Digital & Technology',
                'Competition & Academic',
                'Personal Development',
            ],
            'roadmap_2028' => [
                ['label' => 'CBB System', 'status' => 'Active Ecosystem'],
                ['label' => '10x Wealth', 'status' => 'Target 2028'],
                ['label' => 'Family Business', 'status' => 'Legacy Pillar'],
                ['label' => 'BMW F30', 'status' => 'Milestone Goal'],
                ['label' => 'Freedom', 'status' => 'Time & Financial'],
            ],
        ]);

        Moment::create([
            'title' => 'VIP Pass & Supercars Paddock Showcase',
            'event_name' => 'Exclusive Web3 & Community Networking',
            'location' => 'Jakarta / Surakarta',
            'event_date' => '2025',
            'category' => 'Web3 & Crypto',
            'image_path' => 'images/profile/ardhy-hero.jpg',
            'is_featured' => true,
        ]);

        $certificates = [
            [
                'sort_order' => 1,
                'title' => 'Juara 2 Cumlaude Web3 — Web3 University Tour Yogyakarta',
                'role_badge' => 'Juara 2 Cumlaude Web3',
                'organizer' => 'Binance Academy × Tokocrypto × Coinvestasi',
                'category' => 'Web3 & Crypto',
                'date_label' => '29 April 2025',
                'location' => 'Universitas Gadjah Mada (UGM), Yogyakarta',
                'credential_number' => 'CUMLAUDE-WEB3-UGM-2025',
                'signatories' => 'Niki Sekar Dewayani (Ketua Penyelenggara)',
                'description' => 'Meraih posisi Juara 2 Cumlaude Web3 berkat kemampuan menyampaikan presentasi singkat selama 1 menit yang efektif, jelas, serta mencerminkan pemahaman mendalam mengenai industri Web3 dan literasi keuangan digital di Indonesia.',
                'is_highlight' => true,
            ],
            [
                'sort_order' => 2,
                'title' => 'Web3 University Tour Solo',
                'role_badge' => 'Peserta Seminar Edukatif',
                'organizer' => 'Binance Academy × Tokocrypto × Coinvestasi',
                'category' => 'Web3 & Crypto',
                'date_label' => '19 Oktober 2025',
                'location' => 'Universitas Sebelas Maret (UNS), Surakarta',
                'credential_number' => 'WEB3-TOUR-SOLO-2025',
                'signatories' => 'Niki Sekar Dewayani (Ketua Penyelenggara)',
                'description' => 'Belajar langsung dari ekosistem besar Binance Academy, Tokocrypto, dan Coinvestasi mengenai fondasi blockchain bagi masa depan ekonomi digital serta memperluas akses literasi kripto melalui Circle Belajar Bareng.',
                'is_highlight' => true,
            ],
            [
                'sort_order' => 3,
                'title' => 'Bybit Indonesia Web3 On Campus',
                'role_badge' => 'Certificate of Appreciation',
                'organizer' => 'Bybit Indonesia × IDNFT × PTIK UNS',
                'category' => 'Web3 & Crypto',
                'date_label' => '27 Juli 2026',
                'location' => 'Program Studi PTIK, Universitas Sebelas Maret',
                'credential_number' => 'BYBIT-W3OC-UNS-2026',
                'signatories' => 'Budi Santosa (Founder IDNFT) & Cucuk Wawan Budiyanto, ST., Ph.D.',
                'description' => 'Memperluas wawasan mengenai perkembangan teknologi blockchain, ekonomi digital, dan penerapan ekosistem Web3 di lingkungan akademik.',
                'is_highlight' => true,
            ],
            [
                'sort_order' => 4,
                'title' => 'Bulan Literasi Kripto 2026',
                'role_badge' => 'Peserta Resmi',
                'organizer' => 'Asosiasi Blockchain Indonesia (ABI)',
                'category' => 'Web3 & Crypto',
                'date_label' => 'April 2026',
                'location' => 'Nasional / Indonesia',
                'credential_number' => 'ABI-BLK-2026',
                'signatories' => 'Robby Bun (Ketua Umum Asosiasi Blockchain Indonesia)',
                'description' => 'Partisipasi aktif dalam rangkaian Bulan Literasi Kripto 2026 untuk meningkatkan pemahaman industri kripto, regulasi, serta ekosistem aset digital di Indonesia.',
                'is_highlight' => true,
            ],
            [
                'sort_order' => 5,
                'title' => 'BCA Berbagi Ilmu: Sharpening Your Edge',
                'role_badge' => 'Sertifikat Partisipasi',
                'organizer' => 'PT Bank Central Asia Tbk (BCA) × UMS',
                'category' => 'Business & Personal Dev',
                'date_label' => '26 November 2025',
                'location' => 'Universitas Muhammadiyah Surakarta',
                'credential_number' => 'No. 1429/A.4-VIII/SU/XI/2025',
                'signatories' => 'Prof. Dr. Harun Joko Prayitno, M.Hum. & Hera F. Haryn (EVP BCA)',
                'description' => 'Program "Sharpening Your Edge: Skills and Attitude for the Next Chapter" yang membekali pengembangan diri, sikap profesional, dan kepemimpinan untuk dunia bisnis modern.',
                'is_highlight' => false,
            ],
            [
                'sort_order' => 6,
                'title' => 'Crypto Class Online — Batch Mei 2025',
                'role_badge' => 'Certificate of Appreciation',
                'organizer' => 'Tokocrypto',
                'category' => 'Web3 & Crypto',
                'date_label' => '19 April – 24 Mei 2025',
                'location' => 'Online Intensive Class',
                'credential_number' => 'TKO-CLASS-01-2025',
                'signatories' => 'Wan Iqbal (CMO Tokocrypto)',
                'description' => 'Program intensif dasar-dasar investasi, analisis pasar aset digital, praktik trading, serta tren terbaru ekosistem blockchain.',
                'is_highlight' => false,
            ],
            [
                'sort_order' => 7,
                'title' => 'Crypto Class Online — Batch Agustus 2025',
                'role_badge' => 'Certificate of Appreciation',
                'organizer' => 'Tokocrypto',
                'category' => 'Web3 & Crypto',
                'date_label' => '13 Juli – 31 Agustus 2025',
                'location' => 'Online Intensive Class',
                'credential_number' => 'TKO-CLASS-02-2025',
                'signatories' => 'Wan Iqbal (CMO Tokocrypto)',
                'description' => 'Pendalaman fundamental blockchain & Bitcoin, keamanan aset digital, manajemen risiko trading, dan pengembangan komunitas edukasi crypto yang inklusif.',
                'is_highlight' => false,
            ],
            [
                'sort_order' => 8,
                'title' => 'Seminar Edukatif Web3 University Tour Yogyakarta',
                'role_badge' => 'Peserta Seminar',
                'organizer' => 'Binance Academy × Tokocrypto × Coinvestasi',
                'category' => 'Web3 & Crypto',
                'date_label' => '29 April 2025',
                'location' => 'Universitas Gadjah Mada, Yogyakarta',
                'credential_number' => 'WEB3-TOUR-UGM-2025',
                'signatories' => 'Niki Sekar Dewayani (Ketua Penyelenggara)',
                'description' => 'Membangun jejaring bersama praktisi dan komunitas Web3 serta memperdalam penerapan teknologi blockchain dalam keuangan digital.',
                'is_highlight' => false,
            ],
            [
                'sort_order' => 9,
                'title' => 'Ultimate Talk 3: Empowering Workers, Protecting Futures',
                'role_badge' => 'Certificate of Appreciation',
                'organizer' => 'IKA UMS × Talenta Unggul UMS',
                'category' => 'Business & Personal Dev',
                'date_label' => '9 Desember 2024',
                'location' => 'Universitas Muhammadiyah Surakarta',
                'credential_number' => 'No. 172/PP.IKAUMS/PAN.UT3/XII/2024',
                'signatories' => 'Dr. M. Aditya Warman, S.Psi., MBA & Bambang Sukoco, S.H., M.H.',
                'description' => 'Membahas kesetaraan gender, perlindungan anak, dan dinamika pasar kerja global bersama mitra strategis BPJS Kesehatan & BPJS Ketenagakerjaan.',
                'is_highlight' => false,
            ],
            [
                'sort_order' => 10,
                'title' => 'Diklat Kader Bela Negara (50 Jam Pelajaran)',
                'role_badge' => 'Predikat Baik • 50 JP',
                'organizer' => 'Kementerian Pertahanan RI (Badan Pendidikan dan Pelatihan)',
                'category' => 'Leadership & Diklat',
                'date_label' => '9 – 13 Mei 2023',
                'location' => 'SMA Taruna Nusantara, Magelang',
                'credential_number' => 'No. 24012/V/DIK-BN/BDK-KEMHAN/2023',
                'signatories' => 'Mayor Jenderal TNI Tandyo Budi R., S.Sos.',
                'description' => 'Diklat Kader Bela Negara lingkup pendidikan bagi perwakilan OSIS SMA se-Provinsi Jawa Tengah selama 50 jam pelajaran intensif mengenai kepemimpinan, kedisiplinan, dan wawasan kebangsaan.',
                'is_highlight' => true,
            ],
            [
                'sort_order' => 11,
                'title' => 'Apresiasi Pengabdian Pengurus OSIS SMAN 1 Petarukan',
                'role_badge' => 'Sertifikat Apresiasi',
                'organizer' => 'SMA Negeri 1 Petarukan',
                'category' => 'Leadership & Diklat',
                'date_label' => '6 Februari 2024 (Masa Bakti 2022/2023)',
                'location' => 'Petarukan, Pemalang',
                'credential_number' => 'No. 421.3/106/02024',
                'signatories' => 'Riyanto, S.Pd., M.Si. & Titik Kurniastuti, S.S., M.Pd.',
                'description' => 'Pengabdian sebagai Seksi Bidang Demokrasi HAM, Pendidikan Politik, Lingkungan Hidup, dan Toleransi Sosial dalam kepengurusan OSIS SMAN 1 Petarukan.',
                'is_highlight' => false,
            ],
            [
                'sort_order' => 12,
                'title' => 'Juara 1 Lomba Mobile Legends — Adhikari Chaitra',
                'role_badge' => 'Juara I E-Sport',
                'organizer' => 'OSIS SMA Negeri 1 Petarukan',
                'category' => 'Leadership & Diklat',
                'date_label' => '4 – 5 Maret 2024',
                'location' => 'SMAN 1 Petarukan, Pemalang',
                'credential_number' => 'PIAGAM-ML-2024',
                'signatories' => 'Riyanto, M.Pd., M.Si. & Galang Meliandrie A.',
                'description' => 'Meraih Juara 1 dalam ajang turnamen e-sport sekolah, melatih strategi tim, komunikasi cepat, koordinasi, dan pengambilan keputusan di bawah tekanan.',
                'is_highlight' => false,
            ],
        ];

        foreach ($certificates as $cert) {
            Certificate::create($cert);
        }
    }
}