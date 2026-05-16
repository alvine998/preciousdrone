@extends('admin.layout')

@section('title', 'Pengaturan Situs')
@section('page_title', 'Pengaturan Situs')
@section('breadcrumb', 'Kelola teks dan konten landing page')

@section('content')

<form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf @method('PUT')

    {{-- BRANDING --}}
    <div class="card">
        <div class="settings-section-title"><i class="fas fa-tag"></i> Branding &amp; Navigasi</div>
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Nama Brand / Perusahaan</label>
                <input type="text" name="brand_name" class="form-input" value="{{ $settings['brand_name'] ?? 'Precious Drone' }}">
                <div class="form-hint">Tampil di navbar, footer, dan SEO</div>
            </div>
            <div class="form-group">
                <label class="form-label">Tagline / Slogan singkat</label>
                <input type="text" name="brand_tagline" class="form-input" value="{{ $settings['brand_tagline'] ?? 'Jasa Drone Profesional Indonesia' }}">
            </div>
        </div>
    </div>

    {{-- SEO --}}
    <div class="card">
        <div class="settings-section-title"><i class="fas fa-search"></i> SEO &amp; Meta Tags</div>
        <div class="form-group">
            <label class="form-label">SEO Title (judul di Google, maks 60 karakter)</label>
            <input type="text" name="seo_title" class="form-input" maxlength="70"
                value="{{ $settings['seo_title'] ?? 'Precious Drone — Jasa Drone Profesional Indonesia | Foto & Video Udara' }}">
            <div class="form-hint">Ideal: 50–60 karakter</div>
        </div>
        <div class="form-group">
            <label class="form-label">Meta Description (deskripsi di Google, maks 160 karakter)</label>
            <textarea name="seo_description" class="form-textarea" style="min-height:70px" maxlength="170">{{ $settings['seo_description'] ?? 'Precious Drone adalah jasa drone profesional di Indonesia. Layanan aerial photography, videography, pemetaan, inspeksi, wedding drone, dan sewa drone + pilot bersertifikat.' }}</textarea>
            <div class="form-hint">Ideal: 120–160 karakter</div>
        </div>
        <div class="form-group">
            <label class="form-label">Keywords (pisahkan dengan koma)</label>
            <input type="text" name="seo_keywords" class="form-input"
                value="{{ $settings['seo_keywords'] ?? 'jasa drone Indonesia, sewa drone Jakarta, drone photography, aerial videography, pemetaan drone, drone wedding' }}">
        </div>
        <div class="form-group">
            <label class="form-label">OG Image URL (gambar saat dibagikan di WhatsApp/Facebook, 1200×630px)</label>
            <input type="text" name="seo_og_image" class="form-input" placeholder="https://preciousdrone.id/og-image.jpg"
                value="{{ $settings['seo_og_image'] ?? '' }}">
        </div>
    </div>

    {{-- HERO --}}
    <div class="card">
        <div class="settings-section-title"><i class="fas fa-star"></i> Seksi Hero</div>
        <div class="form-group">
            <label class="form-label">Badge teks (kecil di atas judul)</label>
            <input type="text" name="hero_badge" class="form-input" value="{{ $settings['hero_badge'] ?? 'Professional Drone Services' }}">
        </div>
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Judul baris 1</label>
                <input type="text" name="hero_title_1" class="form-input" value="{{ $settings['hero_title_1'] ?? 'Abadikan Momen' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Judul baris 2 (aksen warna)</label>
                <input type="text" name="hero_title_accent" class="form-input" value="{{ $settings['hero_title_accent'] ?? 'Terbaik Anda' }}">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Judul baris 3 (suffix)</label>
            <input type="text" name="hero_title_suffix" class="form-input" value="{{ $settings['hero_title_suffix'] ?? 'Dari Udara' }}">
        </div>
        <div class="form-group">
            <label class="form-label">Deskripsi Hero</label>
            <textarea name="hero_desc" class="form-textarea">{{ $settings['hero_desc'] ?? '' }}</textarea>
        </div>
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Tombol CTA Utama (kiri)</label>
                <input type="text" name="hero_cta_primary" class="form-input" value="{{ $settings['hero_cta_primary'] ?? 'Pesan Sekarang' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Tombol CTA Sekunder (kanan)</label>
                <input type="text" name="hero_cta_secondary" class="form-input" value="{{ $settings['hero_cta_secondary'] ?? 'Lihat Portofolio' }}">
            </div>
        </div>
        <div class="form-grid-3">
            <div class="form-group">
                <label class="form-label">Statistik 1 — Angka</label>
                <input type="text" name="stat_1_number" class="form-input" value="{{ $settings['stat_1_number'] ?? '500+' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Statistik 2 — Angka</label>
                <input type="text" name="stat_2_number" class="form-input" value="{{ $settings['stat_2_number'] ?? '50+' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Statistik 3 — Angka</label>
                <input type="text" name="stat_3_number" class="form-input" value="{{ $settings['stat_3_number'] ?? '5' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Statistik 1 — Label</label>
                <input type="text" name="stat_1_label" class="form-input" value="{{ $settings['stat_1_label'] ?? 'Proyek Selesai' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Statistik 2 — Label</label>
                <input type="text" name="stat_2_label" class="form-input" value="{{ $settings['stat_2_label'] ?? 'Klien Puas' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Statistik 3 — Label</label>
                <input type="text" name="stat_3_label" class="form-input" value="{{ $settings['stat_3_label'] ?? 'Tahun Pengalaman' }}">
            </div>
        </div>
    </div>

    {{-- ABOUT --}}
    <div class="card">
        <div class="settings-section-title"><i class="fas fa-info-circle"></i> Seksi Tentang Kami</div>
        <div class="form-group">
            <label class="form-label">Tag kecil (di atas judul)</label>
            <input type="text" name="about_section_tag" class="form-input" value="{{ $settings['about_section_tag'] ?? 'Tentang Kami' }}">
        </div>
            <input type="text" name="about_title" class="form-input" value="{{ $settings['about_title'] ?? 'Tentang Precious Drone' }}">
        </div>
        <div class="form-group">
            <label class="form-label">Paragraf 1</label>
            <textarea name="about_desc_1" class="form-textarea">{{ $settings['about_desc_1'] ?? '' }}</textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Paragraf 2</label>
            <textarea name="about_desc_2" class="form-textarea">{{ $settings['about_desc_2'] ?? '' }}</textarea>
        </div>
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Badge Angka (misal: 5+)</label>
                <input type="text" name="about_badge_number" class="form-input" value="{{ $settings['about_badge_number'] ?? '5+' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Badge Label (misal: Tahun Pengalaman)</label>
                <input type="text" name="about_badge_label" class="form-input" value="{{ $settings['about_badge_label'] ?? 'Tahun Pengalaman' }}">
            </div>
        </div>

        <div class="settings-section-title" style="font-size:.8rem;margin-top:.5rem"><i class="fas fa-list"></i> Fitur Unggulan (4 item)</div>
        @for($i = 1; $i <= 4; $i++)
        <div style="background:#f8fbfe;border-radius:10px;padding:1rem;margin-bottom:1rem;border:1px solid #e2ecf5">
            <div style="font-size:.78rem;font-weight:700;color:#3b8fd4;margin-bottom:.75rem">Fitur #{{ $i }}</div>
            <div class="form-group">
                <label class="form-label">Icon (FA class)</label>
                <input type="text" name="feature_{{ $i }}_icon" class="form-input" value="{{ $settings['feature_'.$i.'_icon'] ?? 'fas fa-check' }}">
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Judul</label>
                    <input type="text" name="feature_{{ $i }}_title" class="form-input" value="{{ $settings['feature_'.$i.'_title'] ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi singkat</label>
                    <input type="text" name="feature_{{ $i }}_desc" class="form-input" value="{{ $settings['feature_'.$i.'_desc'] ?? '' }}">
                </div>
            </div>
        </div>
        @endfor
    </div>

    {{-- SECTION HEADINGS --}}
    <div class="card">
        <div class="settings-section-title"><i class="fas fa-heading"></i> Judul &amp; Deskripsi Setiap Seksi</div>

        <div style="background:#f8fbfe;border-radius:10px;padding:1rem;margin-bottom:1rem;border:1px solid #e2ecf5">
            <div style="font-size:.78rem;font-weight:700;color:#3b8fd4;margin-bottom:.75rem"><i class="fas fa-certificate"></i> Seksi Lisensi</div>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Tag kecil</label>
                    <input type="text" name="license_section_tag" class="form-input" value="{{ $settings['license_section_tag'] ?? 'Lisensi &amp; Sertifikasi' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Judul</label>
                    <input type="text" name="license_section_title" class="form-input" value="{{ $settings['license_section_title'] ?? 'Lisensi Kami' }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="license_section_desc" class="form-textarea" style="min-height:60px">{{ $settings['license_section_desc'] ?? 'Kami memiliki semua izin dan sertifikasi resmi untuk menjalankan layanan drone profesional di Indonesia.' }}</textarea>
            </div>
        </div>

        <div style="background:#f8fbfe;border-radius:10px;padding:1rem;margin-bottom:1rem;border:1px solid #e2ecf5">
            <div style="font-size:.78rem;font-weight:700;color:#3b8fd4;margin-bottom:.75rem"><i class="fas fa-concierge-bell"></i> Seksi Layanan</div>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Tag kecil</label>
                    <input type="text" name="service_section_tag" class="form-input" value="{{ $settings['service_section_tag'] ?? 'Layanan Kami' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Judul</label>
                    <input type="text" name="service_section_title" class="form-input" value="{{ $settings['service_section_title'] ?? 'Paket yang Kami Tawarkan' }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="service_section_desc" class="form-textarea" style="min-height:60px">{{ $settings['service_section_desc'] ?? 'Pilih paket yang sesuai dengan kebutuhanmu. Semua paket sudah termasuk pilot bersertifikat dan peralatan profesional.' }}</textarea>
            </div>
        </div>

        <div style="background:#f8fbfe;border-radius:10px;padding:1rem;margin-bottom:1rem;border:1px solid #e2ecf5">
            <div style="font-size:.78rem;font-weight:700;color:#3b8fd4;margin-bottom:.75rem"><i class="fas fa-images"></i> Seksi Portofolio</div>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Tag kecil</label>
                    <input type="text" name="portfolio_section_tag" class="form-input" value="{{ $settings['portfolio_section_tag'] ?? 'Portofolio' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Judul</label>
                    <input type="text" name="portfolio_section_title" class="form-input" value="{{ $settings['portfolio_section_title'] ?? 'Hasil Karya Terbaik Kami' }}">
                </div>
            </div>
        </div>

        <div style="background:#f8fbfe;border-radius:10px;padding:1rem;border:1px solid #e2ecf5">
            <div style="font-size:.78rem;font-weight:700;color:#3b8fd4;margin-bottom:.75rem"><i class="fas fa-phone"></i> Seksi Kontak — Teks Heading</div>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Tag kecil</label>
                    <input type="text" name="contact_section_tag" class="form-input" value="{{ $settings['contact_section_tag'] ?? 'Kontak' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Judul</label>
                    <input type="text" name="contact_section_title" class="form-input" value="{{ $settings['contact_section_title'] ?? 'Hubungi Kami' }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi singkat</label>
                <textarea name="contact_section_desc" class="form-textarea" style="min-height:60px">{{ $settings['contact_section_desc'] ?? 'Siap membantu mewujudkan proyek impianmu. Isi formulir atau hubungi kami langsung.' }}</textarea>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Judul kolom kiri ("Mari Berkolaborasi!")</label>
                    <input type="text" name="contact_collab_title" class="form-input" value="{{ $settings['contact_collab_title'] ?? 'Mari Berkolaborasi!' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Sub-teks kolom kiri</label>
                    <input type="text" name="contact_collab_desc" class="form-input" value="{{ $settings['contact_collab_desc'] ?? 'Ceritakan kebutuhan proyekmu dan kami akan memberikan penawaran terbaik dalam 24 jam.' }}">
                </div>
            </div>
        </div>
    </div>

    {{-- CONTACT --}}
    <div class="card">
        <div class="settings-section-title"><i class="fas fa-phone"></i> Seksi Kontak</div>
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Alamat</label>
                <input type="text" name="contact_address" class="form-input" value="{{ $settings['contact_address'] ?? '' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Nomor Telepon / WhatsApp</label>
                <input type="text" name="contact_phone" class="form-input" value="{{ $settings['contact_phone'] ?? '' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="text" name="contact_email" class="form-input" value="{{ $settings['contact_email'] ?? '' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Jam Operasional</label>
                <input type="text" name="contact_hours" class="form-input" value="{{ $settings['contact_hours'] ?? '' }}">
            </div>
        </div>
    </div>

    {{-- SOCIAL MEDIA --}}
    <div class="card">
        <div class="settings-section-title"><i class="fas fa-share-nodes"></i> Media Sosial &amp; Footer</div>
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label"><i class="fab fa-instagram" style="color:#e1306c"></i> URL Instagram</label>
                <input type="text" name="social_instagram" class="form-input" placeholder="https://instagram.com/youraccount"
                    value="{{ $settings['social_instagram'] ?? '' }}">
            </div>
            <div class="form-group">
                <label class="form-label"><i class="fab fa-youtube" style="color:#ff0000"></i> URL YouTube</label>
                <input type="text" name="social_youtube" class="form-input" placeholder="https://youtube.com/@yourchannel"
                    value="{{ $settings['social_youtube'] ?? '' }}">
            </div>
            <div class="form-group">
                <label class="form-label"><i class="fab fa-tiktok"></i> URL TikTok</label>
                <input type="text" name="social_tiktok" class="form-input" placeholder="https://tiktok.com/@youraccount"
                    value="{{ $settings['social_tiktok'] ?? '' }}">
            </div>
            <div class="form-group">
                <label class="form-label"><i class="fab fa-whatsapp" style="color:#25d366"></i> Link WhatsApp Footer</label>
                <input type="text" name="social_whatsapp" class="form-input" placeholder="https://wa.me/628xxx"
                    value="{{ $settings['social_whatsapp'] ?? '' }}">
                <div class="form-hint">Biarkan kosong untuk otomatis dari nomor WhatsApp di Kontak</div>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Teks copyright footer (ganti <code>{{ '{' }}{{ '{' }} year {{ '}' }}{{ '}' }}</code> untuk tahun otomatis)</label>
            <input type="text" name="footer_copyright" class="form-input"
                value="{{ $settings['footer_copyright'] ?? '© {year} Precious Drone. All rights reserved.' }}">
        </div>
    </div>

    <div style="display:flex;gap:.75rem">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Semua Pengaturan</button>
    </div>
</form>

@endsection
