<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\License;
use App\Models\PortfolioItem;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::updateOrCreate(
            ['email' => 'admin@preciousdrone.id'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
            ]
        );

        // Services
        $services = [
            ['icon' => 'fas fa-camera', 'title' => 'Aerial Photography', 'description' => 'Foto udara beresolusi tinggi untuk kebutuhan komersial, properti, pariwisata, dan event. Menggunakan drone profesional dengan kamera 4K.', 'price' => 'Mulai dari Rp 500.000', 'sort_order' => 1],
            ['icon' => 'fas fa-video', 'title' => 'Aerial Videography', 'description' => 'Rekaman video udara sinematik berkualitas tinggi untuk iklan, dokumentasi, film pendek, hingga siaran langsung.', 'price' => 'Mulai dari Rp 800.000', 'sort_order' => 2],
            ['icon' => 'fas fa-map', 'title' => 'Pemetaan & Survei', 'description' => 'Pemetaan topografi dan survei lahan menggunakan drone dengan teknologi GPS presisi tinggi untuk hasil peta akurat.', 'price' => 'Hubungi kami', 'sort_order' => 3],
            ['icon' => 'fas fa-building', 'title' => 'Inspeksi Infrastruktur', 'description' => 'Inspeksi menara, jembatan, atap gedung, dan infrastruktur sulit dijangkau secara aman dan efisien dengan drone.', 'price' => 'Hubungi kami', 'sort_order' => 4],
            ['icon' => 'fas fa-tree', 'title' => 'Pertanian Presisi', 'description' => 'Pemantauan lahan pertanian, analisis kesehatan tanaman, dan penyemprotan pestisida menggunakan drone agrikultur.', 'price' => 'Hubungi kami', 'sort_order' => 5],
            ['icon' => 'fas fa-ring', 'title' => 'Wedding & Event', 'description' => 'Abadikan momen pernikahan dan event spesial Anda dengan sudut pandang udara yang memukau dan tak terlupakan.', 'price' => 'Mulai dari Rp 1.200.000', 'sort_order' => 6],
        ];

        foreach ($services as $s) {
            Service::updateOrCreate(['title' => $s['title']], array_merge($s, ['is_active' => true]));
        }

        // Categories
        $categoryData = [
            ['name' => 'Landscape',  'slug' => 'landscape',  'sort_order' => 1],
            ['name' => 'Urban',      'slug' => 'urban',      'sort_order' => 2],
            ['name' => 'Nature',     'slug' => 'nature',     'sort_order' => 3],
            ['name' => 'Marine',     'slug' => 'marine',     'sort_order' => 4],
            ['name' => 'Wedding',    'slug' => 'wedding',    'sort_order' => 5],
            ['name' => 'Real Estate','slug' => 'real-estate','sort_order' => 6],
            ['name' => 'Event',      'slug' => 'event',      'sort_order' => 7],
            ['name' => 'Agrikultur', 'slug' => 'agrikultur', 'sort_order' => 8],
        ];
        foreach ($categoryData as $c) {
            Category::updateOrCreate(['slug' => $c['slug']], array_merge($c, ['is_active' => true]));
        }

        // Portfolio
        $portfolio = [
            ['category' => 'Urban', 'slug' => 'urban', 'name' => 'Jakarta Skyline', 'icon' => 'fas fa-city', 'bg_from' => '#1a4a7a', 'bg_to' => '#0d2a45', 'is_featured' => false, 'sort_order' => 2],
            ['category' => 'Nature', 'slug' => 'nature', 'name' => 'Tegalalang Rice', 'icon' => 'fas fa-leaf', 'bg_from' => '#1a5c2a', 'bg_to' => '#0d3518', 'is_featured' => false, 'sort_order' => 3],
            ['category' => 'Marine', 'slug' => 'marine', 'name' => 'Raja Ampat Beach', 'icon' => 'fas fa-water', 'bg_from' => '#0a3d62', 'bg_to' => '#0c7b93', 'is_featured' => false, 'sort_order' => 4],
            ['category' => 'Wedding', 'slug' => 'wedding', 'name' => 'Garden Wedding', 'icon' => 'fas fa-heart', 'bg_from' => '#6d1a3c', 'bg_to' => '#a84266', 'is_featured' => false, 'sort_order' => 5],
        ];

        foreach ($portfolio as $p) {
            $cat = Category::where('slug', $p['slug'])->first();
            $pData = [
                'category'    => $p['category'],
                'category_id' => $cat?->id,
                'name'        => $p['name'],
                'icon'        => $p['icon'],
                'bg_from'     => $p['bg_from'],
                'bg_to'       => $p['bg_to'],
                'is_featured' => $p['is_featured'],
                'sort_order'  => $p['sort_order'],
                'is_active'   => true,
            ];
            PortfolioItem::updateOrCreate(['name' => $p['name']], $pData);
        }

        // Licenses
        $licenses = [
            ['icon' => 'fas fa-certificate', 'title' => 'KNPU Certified Pilot', 'description' => 'Pilot kami bersertifikat resmi dari Komite Nasional Penerbangan Udara (KNPU), memastikan operasi drone yang aman dan legal.', 'sort_order' => 1],
            ['icon' => 'fas fa-helicopter', 'title' => 'Izin Operasi DGCA', 'description' => 'Memiliki izin operasional resmi dari Direktorat Jenderal Penerbangan Udara untuk penerbangan komersial.', 'sort_order' => 2],
            ['icon' => 'fas fa-shield-alt', 'title' => 'Asuransi Penerbangan', 'description' => 'Setiap misi dilindungi oleh asuransi penerbangan komprehensif untuk ketenangan pikiran klien kami.', 'sort_order' => 3],
            ['icon' => 'fas fa-check-circle', 'title' => 'ISO 9001:2015', 'description' => 'Manajemen kualitas bersertifikat ISO 9001:2015, menjamin layanan profesional dan konsisten di setiap proyek.', 'sort_order' => 4],
        ];

        foreach ($licenses as $l) {
            License::updateOrCreate(['title' => $l['title']], array_merge($l, ['is_active' => true]));
        }

        // Site Settings
        $settings = [
            // Branding
            'brand_name'          => 'Precious Drone',
            'brand_tagline'       => 'Jasa Drone Profesional Indonesia',
            // SEO
            'seo_title'           => 'Precious Drone — Jasa Drone Profesional Indonesia | Foto & Video Udara',
            'seo_description'     => 'Precious Drone adalah jasa drone profesional di Indonesia. Layanan aerial photography, videography, pemetaan, inspeksi infrastruktur, wedding drone, dan sewa drone + pilot bersertifikat KNPU.',
            'seo_keywords'        => 'jasa drone Indonesia, sewa drone Jakarta, drone photography, aerial videography, pemetaan drone, drone wedding, pilot drone bersertifikat, foto udara, video drone profesional',
            'seo_og_image'        => '',
            'hero_badge'          => 'Professional Drone Services',
            'hero_title_1'        => 'Abadikan Momen',
            'hero_title_accent'   => 'Terbaik Anda',
            'hero_title_suffix'   => 'Dari Udara',
            'hero_desc'           => 'Precious Drone menghadirkan layanan fotografi dan videografi udara profesional di Indonesia. Tim pilot bersertifikat dengan teknologi drone terkini siap mewujudkan visi Anda.',
            'hero_cta_primary'    => 'Pesan Sekarang',
            'hero_cta_secondary'  => 'Lihat Portofolio',
            'stat_1_number'       => '500+',
            'stat_1_label'        => 'Proyek Selesai',
            'stat_2_number'       => '50+',
            'stat_2_label'        => 'Klien Puas',
            'stat_3_number'       => '5',
            'stat_3_label'        => 'Tahun Pengalaman',
            'about_title'         => 'Tentang Precious Drone',
            'about_section_tag'   => 'Tentang Kami',
            'about_desc_1'        => 'Precious Drone adalah perusahaan layanan drone profesional yang berpusat di Indonesia. Didirikan oleh para pilot berpengalaman dan fotografer udara, kami menghadirkan solusi aerial terbaik untuk berbagai kebutuhan.',
            'about_desc_2'        => 'Dengan armada drone terkini dan tim yang berdedikasi, kami telah menyelesaikan ratusan proyek dari pemetaan lahan hingga dokumentasi wedding yang memukau.',
            'about_badge_number'  => '5+',
            'about_badge_label'   => 'Tahun Pengalaman',
            'feature_1_icon'      => 'fas fa-shield-alt',
            'feature_1_title'     => 'Pilot Bersertifikat',
            'feature_1_desc'      => 'Semua pilot memiliki lisensi resmi KNPU',
            'feature_2_icon'      => 'fas fa-camera',
            'feature_2_title'     => 'Kamera 4K Pro',
            'feature_2_desc'      => 'Resolusi tinggi untuk hasil memukau',
            'feature_3_icon'      => 'fas fa-clock',
            'feature_3_title'     => 'Tepat Waktu',
            'feature_3_desc'      => 'Pengiriman hasil sesuai jadwal',
            'feature_4_icon'      => 'fas fa-headset',
            'feature_4_title'     => 'Dukungan Penuh',
            'feature_4_desc'      => 'Konsultasi dari awal hingga akhir',
            'contact_address'     => 'Jakarta Selatan, DKI Jakarta, Indonesia',
            'contact_phone'       => '+62 812 3456 7890',
            'contact_email'       => 'hello@preciousdrone.id',
            'contact_hours'       => 'Senin – Sabtu, 08.00 – 20.00 WIB',
            // Section headings
            'license_section_tag'   => 'Lisensi & Sertifikasi',
            'license_section_title' => 'Lisensi Kami',
            'license_section_desc'  => 'Kami memiliki semua izin dan sertifikasi resmi untuk menjalankan layanan drone profesional di Indonesia.',
            'service_section_tag'   => 'Layanan Kami',
            'service_section_title' => 'Paket yang Kami Tawarkan',
            'service_section_desc'  => 'Pilih paket yang sesuai dengan kebutuhanmu. Semua paket sudah termasuk pilot bersertifikat dan peralatan profesional.',
            'portfolio_section_tag'   => 'Portofolio',
            'portfolio_section_title' => 'Hasil Karya Terbaik Kami',
            'contact_section_tag'   => 'Kontak',
            'contact_section_title' => 'Hubungi Kami',
            'contact_section_desc'  => 'Siap membantu mewujudkan proyek impianmu. Isi formulir atau hubungi kami langsung.',
            'contact_collab_title'  => 'Mari Berkolaborasi!',
            'contact_collab_desc'   => 'Ceritakan kebutuhan proyekmu dan kami akan memberikan penawaran terbaik dalam 24 jam.',
            // Social media
            'social_instagram'    => '',
            'social_youtube'      => '',
            'social_tiktok'       => '',
            'social_whatsapp'     => '',
            'footer_copyright'    => '© {year} <span>Precious Drone</span>. All rights reserved.',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::setValue($key, $value);
        }
    }
}
