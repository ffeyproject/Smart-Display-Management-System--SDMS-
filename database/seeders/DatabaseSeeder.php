<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use App\Models\DeviceGroup;
use App\Models\Layout;
use App\Models\Media;
use App\Models\Playlist;
use App\Models\PlaylistItem;
use App\Models\Device;
use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\QrCode;
use App\Models\RunningText;
use App\Models\Setting;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles & Admin User
        $adminRole = Role::firstOrCreate(
            ['name' => 'Administrator'],
            ['description' => 'Akses penuh modul SDMS Textile Industry']
        );

        User::firstOrCreate(
            ['email' => 'admin@sdms.com'],
            [
                'role_id' => $adminRole->id,
                'name' => 'Textile Admin',
                'password' => Hash::make('password'),
                'status' => 'active',
                'last_login' => now(),
            ]
        );

        // 2. Device Group
        $lobbyGroup = DeviceGroup::firstOrCreate(
            ['name' => 'Lobby & Showroom Tekstil'],
            ['description' => 'Display area pameran produk & ruang tamu utama']
        );

        $factoryGroup = DeviceGroup::firstOrCreate(
            ['name' => 'Area Pabrik & Produksi'],
            ['description' => 'Display informasi keselamatan kerja & progress kain']
        );

        // 3. Layout Presets
        $defaultLayout = Layout::firstOrCreate(
            ['name' => 'Layout Showroom Tekstil (70:30)'],
            [
                'json_layout' => [
                    'preset' => 'standard',
                    'show_sidebar' => true,
                    'show_ticker' => true,
                    'show_products' => true,
                    'show_qr' => true
                ],
                'background' => '#090d16',
                'status' => 'active'
            ]
        );

        $fullscreenLayout = Layout::firstOrCreate(
            ['name' => 'Layout Cinema Fullscreen (100%)'],
            [
                'json_layout' => [
                    'preset' => 'fullscreen',
                    'show_sidebar' => false,
                    'show_ticker' => true,
                    'show_products' => false,
                    'show_qr' => true
                ],
                'background' => '#000000',
                'status' => 'active'
            ]
        );

        $splitLayout = Layout::firstOrCreate(
            ['name' => 'Layout Dual Split Katalog (50:50)'],
            [
                'json_layout' => [
                    'preset' => 'split_equal',
                    'show_sidebar' => true,
                    'show_ticker' => true,
                    'show_products' => true,
                    'show_qr' => true
                ],
                'background' => '#0f172a',
                'status' => 'active'
            ]
        );

        $portraitLayout = Layout::firstOrCreate(
            ['name' => 'Layout Totem Vertikal (9:16)'],
            [
                'json_layout' => [
                    'preset' => 'portrait',
                    'show_sidebar' => true,
                    'show_ticker' => true,
                    'show_products' => true,
                    'show_qr' => true
                ],
                'background' => '#090d16',
                'status' => 'active'
            ]
        );

        // 4. Sample Media (Textile Industry)
        $m1 = Media::create([
            'title' => 'Logo PT. Gajah Angkasa Perkasa',
            'type' => 'image',
            'file_path' => '/logo/logo_gap.jpg',
            'thumbnail' => '/logo/logo_gap.jpg',
            'duration' => 10,
            'status' => 'active'
        ]);

        $m2 = Media::create([
            'title' => 'Proses Weaving & Tenun Modern Stork Machine',
            'type' => 'video',
            'file_path' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4',
            'thumbnail' => 'https://images.unsplash.com/photo-1606744837616-56c9a5c6a6eb?auto=format&fit=crop&w=300&q=80',
            'duration' => 30,
            'status' => 'active'
        ]);

        $m3 = Media::create([
            'title' => 'Sertifikasi Eco-Friendly Textile & OEKO-TEX',
            'type' => 'image',
            'file_path' => 'https://images.unsplash.com/photo-1604176354204-9268737828e4?auto=format&fit=crop&w=1200&q=80',
            'thumbnail' => 'https://images.unsplash.com/photo-1604176354204-9268737828e4?auto=format&fit=crop&w=300&q=80',
            'duration' => 12,
            'status' => 'active'
        ]);

        // 5. Playlist
        $playlist = Playlist::create([
            'name' => 'Company Profile Textile & Fabrication Showcase',
            'description' => 'Showcase mesin tenun, sertifikasi ramah lingkungan, dan jenis kain',
            'loop' => true,
            'status' => 'active'
        ]);

        PlaylistItem::create(['playlist_id' => $playlist->id, 'media_id' => $m1->id, 'sequence' => 1, 'duration' => 10]);
        PlaylistItem::create(['playlist_id' => $playlist->id, 'media_id' => $m2->id, 'sequence' => 2, 'duration' => 30]);
        PlaylistItem::create(['playlist_id' => $playlist->id, 'media_id' => $m3->id, 'sequence' => 3, 'duration' => 12]);

        // 6. Device Sample
        Device::create([
            'device_group_id' => $lobbyGroup->id,
            'layout_id' => $defaultLayout->id,
            'playlist_id' => $playlist->id,
            'device_name' => 'Smart TV Showroom Tekstil Utama',
            'device_code' => 'TV-LOBBY-01',
            'ip_address' => '192.168.1.105',
            'status' => 'online',
            'last_online' => now()
        ]);

        // 7. Categories & Products (Textile Fabrics & Yarn)
        $catFabric = ProductCategory::create(['name' => 'Kain & Fabric Roll', 'icon' => 'scroll', 'status' => 'active']);
        $catYarn = ProductCategory::create(['name' => 'Benang & Spun Yarn', 'icon' => 'aperture', 'status' => 'active']);

        Product::create([
            'category_id' => $catFabric->id,
            'name' => 'Cotton Combed 30s Reaktif (Grade A)',
            'code' => 'FAB-CC30-01',
            'description' => 'Kain katun lembut untuk pakaian kaos distro & fashion premium.',
            'price' => 125000,
            'discount' => 10000,
            'stock' => 500,
            'photo' => 'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?auto=format&fit=crop&w=600&q=80',
            'status' => 'active'
        ]);

        Product::create([
            'category_id' => $catFabric->id,
            'name' => 'Polyester Microfiber Soft Touch',
            'code' => 'FAB-POLY-02',
            'description' => 'Kain serat sintetik tahan lama & cepat kering untuk sportswear.',
            'price' => 85000,
            'discount' => 5000,
            'stock' => 800,
            'photo' => 'https://images.unsplash.com/photo-1604176354204-9268737828e4?auto=format&fit=crop&w=600&q=80',
            'status' => 'active'
        ]);

        Product::create([
            'category_id' => $catYarn->id,
            'name' => 'Rayon Spun Yarn Ne 30/1 Organic',
            'code' => 'YRN-RY30-03',
            'description' => 'Benang rajut serat alami berkilau tinggi untuk bahan pakaian sutra sintetis.',
            'price' => 65000,
            'discount' => 0,
            'stock' => 1200,
            'photo' => 'https://images.unsplash.com/photo-1606744837616-56c9a5c6a6eb?auto=format&fit=crop&w=600&q=80',
            'status' => 'active'
        ]);

        // 8. QR Codes (Textile Catalogue & WhatsApp Sales)
        QrCode::create([
            'title' => 'E-Katalog PT GAP 2026 (PDF)',
            'type' => 'pdf',
            'content' => 'https://gajahangkasaperkasa.com/katalog-textile-2026.pdf',
            'image' => 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=https://gajahangkasaperkasa.com/katalog-textile-2026.pdf',
            'status' => 'active'
        ]);

        QrCode::create([
            'title' => 'Hubungi Sales PT. Gajah Angkasa Perkasa',
            'type' => 'whatsapp',
            'content' => 'https://wa.me/6281234567890?text=Halo%20Sales%20PT%20Gajah%20Angkasa%20Perkasa',
            'image' => 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=https://wa.me/6281234567890',
            'status' => 'active'
        ]);

        // 9. Running Text (Textile Announcement)
        RunningText::create([
            'title' => 'Pengumuman Profil PT. Gajah Angkasa Perkasa',
            'content' => 'Selamat datang di PT. Gajah Angkasa Perkasa - Industri Tekstil & Fabrikasi Kain Berkualitas Tinggi. Hubungi Tim Sales Kami untuk Pemesanan Sample Roll & Informasi Produk Terbaru.',
            'speed' => 20,
            'font_size' => 22,
            'font_color' => '#fbbf24',
            'background_color' => '#0f172a',
            'status' => 'active'
        ]);

        // 10. Settings
        Setting::create(['key' => 'app_title', 'value' => 'PT. Gajah Angkasa Perkasa - SDMS', 'group' => 'general']);
        Setting::create(['key' => 'company_name', 'value' => 'PT. Gajah Angkasa Perkasa', 'group' => 'general']);
        Setting::create(['key' => 'refresh_interval', 'value' => '30', 'group' => 'player']);
    }
}
