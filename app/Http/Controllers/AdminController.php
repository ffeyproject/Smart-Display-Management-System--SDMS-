<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Device;
use App\Models\Media;
use App\Models\Product;
use App\Models\Playlist;
use App\Models\QrCode;
use App\Models\RunningText;
use App\Models\DeviceGroup;
use App\Models\Layout;
use App\Models\ProductCategory;
use App\Models\Schedule;

class AdminController extends Controller
{
    // Login
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            /** @var User $user */
            $user = Auth::user();
            $user->update(['last_login' => now()]);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password tidak cocok.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    // Dashboard
    public function dashboard()
    {
        $stats = [
            'total_devices' => Device::count(),
            'online_devices' => Device::where('status', 'online')->count(),
            'total_media' => Media::count(),
            'total_products' => Product::count(),
            'total_playlists' => Playlist::count(),
        ];

        $recent_devices = Device::with(['group', 'playlist'])->latest()->take(5)->get();
        return view('admin.dashboard', compact('stats', 'recent_devices'));
    }

    // Media Manager
    public function mediaIndex()
    {
        $medias = Media::latest()->get();
        return view('admin.media', compact('medias'));
    }

    public function mediaStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:image,video',
            'duration' => 'required|integer|min:1',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov,avi,mkv,webm|max:307200', // max 300MB
            'url' => 'nullable|url'
        ]);

        $filePath = '';
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('media_files', 'public');
            $filePath = '/storage/' . $path;
        } else {
            $filePath = $request->input('url', '/logo/logo_gap.jpg');
        }

        Media::create([
            'title' => $request->title,
            'type' => $request->type,
            'file_path' => $filePath,
            'thumbnail' => $filePath,
            'duration' => $request->duration,
            'status' => 'active'
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Media berhasil diunggah.'
            ]);
        }

        return redirect()->back()->with('success', 'Media berhasil diunggah.');
    }

    public function mediaUpdate(Request $request, Media $media)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'url' => 'nullable|string',
            'file' => 'nullable|file|mimes:mp4,webm,mov,jpeg,jpg,png|max:307200'
        ]);

        $data = [
            'title' => $request->title,
            'duration' => $request->duration,
        ];

        if ($request->filled('type')) {
            $data['type'] = $request->type;
        }

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('media', $filename, 'public');
            $data['file_path'] = '/storage/' . $path;
            $data['thumbnail'] = $media->type === 'video' ? 'https://images.unsplash.com/photo-1574717024653-61fd2cf4d44d' : '/storage/' . $path;
        } elseif ($request->filled('url')) {
            $data['file_path'] = $request->url;
            $data['thumbnail'] = $request->url;
        }

        $media->update($data);

        // Sync duration to playlist items
        $media->playlistItems()->update(['duration' => $request->duration]);

        return redirect()->back()->with('success', 'Media & durasi tayang berhasil diperbarui.');
    }

    public function mediaDestroy(Media $media)
    {
        $media->delete();
        return redirect()->back()->with('success', 'Media berhasil dihapus.');
    }

    // Product Manager
    public function productIndex()
    {
        $products = Product::with('category')->latest()->get();
        $categories = ProductCategory::all();
        return view('admin.products', compact('products', 'categories'));
    }

    public function productStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'category_id' => 'nullable|exists:product_categories,id',
            'code' => 'nullable|string',
            'description' => 'nullable|string',
            'discount' => 'nullable|numeric',
            'stock' => 'nullable|integer',
            'photo_url' => 'nullable|string'
        ]);

        Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'code' => $request->code ?: 'PRD-' . strtoupper(substr(md5(uniqid()), 0, 6)),
            'description' => $request->description,
            'price' => $request->price,
            'discount' => $request->discount ?: 0,
            'stock' => $request->stock ?: 10,
            'photo' => $request->photo_url ?: 'https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04',
            'status' => 'active'
        ]);

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan.');
    }

    public function productUpdate(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'category_id' => 'nullable|exists:product_categories,id',
            'description' => 'nullable|string',
            'discount' => 'nullable|numeric',
            'stock' => 'nullable|integer',
            'photo_url' => 'nullable|string'
        ]);

        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'discount' => $request->discount ?: 0,
            'stock' => $request->stock ?: 10,
            'photo' => $request->photo_url ?: $product->photo,
        ]);

        return redirect()->back()->with('success', 'Produk berhasil diperbarui.');
    }

    public function productDestroy(Product $product)
    {
        $product->delete();
        return redirect()->back()->with('success', 'Produk berhasil dihapus.');
    }

    // QR Manager
    public function qrIndex()
    {
        $qrs = QrCode::latest()->get();
        return view('admin.qr_codes', compact('qrs'));
    }

    public function qrStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string',
            'content' => 'nullable|string'
        ]);

        $content = trim($request->content);

        if ($request->type === 'wifi') {
            if ($request->filled('wifi_ssid')) {
                $ssid = addcslashes($request->wifi_ssid, ':=;,\\');
                $type = $request->input('wifi_type', 'WPA');
                $pass = addcslashes($request->wifi_password, ':=;,\\');
                $content = ($type === 'nopass') 
                    ? "WIFI:S:{$ssid};T:nopass;;" 
                    : "WIFI:S:{$ssid};T:{$type};P:{$pass};;";
            } elseif ($content && !str_starts_with($content, 'WIFI:')) {
                $content = "WIFI:S:{$content};T:WPA;P:;;";
            }
        }

        if (empty($content)) {
            return redirect()->back()->withErrors(['content' => 'Isi konten QR Code tidak boleh kosong.']);
        }

        $qrData = urlencode($content);
        $qrImageUrl = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={$qrData}";

        QrCode::create([
            'title' => $request->title,
            'type' => $request->type,
            'content' => $content,
            'image' => $qrImageUrl,
            'status' => 'active'
        ]);

        return redirect()->back()->with('success', 'QR Code berhasil di-generate.');
    }

    public function qrUpdate(Request $request, QrCode $qr)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string',
            'content' => 'nullable|string'
        ]);

        $content = trim($request->content);

        if ($request->type === 'wifi') {
            if ($request->filled('wifi_ssid')) {
                $ssid = addcslashes($request->wifi_ssid, ':=;,\\');
                $type = $request->input('wifi_type', 'WPA');
                $pass = addcslashes($request->wifi_password, ':=;,\\');
                $content = ($type === 'nopass') 
                    ? "WIFI:S:{$ssid};T:nopass;;" 
                    : "WIFI:S:{$ssid};T:{$type};P:{$pass};;";
            } elseif ($content && !str_starts_with($content, 'WIFI:')) {
                $content = "WIFI:S:{$content};T:WPA;P:;;";
            }
        }

        if (empty($content)) {
            return redirect()->back()->withErrors(['content' => 'Isi konten QR Code tidak boleh kosong.']);
        }

        $qrData = urlencode($content);
        $qrImageUrl = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={$qrData}";

        $qr->update([
            'title' => $request->title,
            'type' => $request->type,
            'content' => $content,
            'image' => $qrImageUrl,
        ]);

        return redirect()->back()->with('success', 'QR Code berhasil diperbarui.');
    }

    public function qrDestroy(QrCode $qr)
    {
        $qr->delete();
        return redirect()->back()->with('success', 'QR Code dihapus.');
    }

    // Playlist Manager
    public function playlistIndex()
    {
        $playlists = Playlist::with('items.media')->latest()->get();
        $medias = Media::all();
        return view('admin.playlists', compact('playlists', 'medias'));
    }

    public function playlistStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $playlist = Playlist::create([
            'name' => $request->name,
            'description' => $request->description,
            'loop' => true,
            'status' => 'active'
        ]);

        if ($request->has('media_ids')) {
            foreach ($request->media_ids as $idx => $mediaId) {
                $playlist->items()->create([
                    'media_id' => $mediaId,
                    'sequence' => $idx + 1,
                    'duration' => 10
                ]);
            }
        }

        return redirect()->back()->with('success', 'Playlist dibuat.');
    }

    public function playlistUpdate(Request $request, Playlist $playlist)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $playlist->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        // Sync media items
        $playlist->items()->delete();
        if ($request->has('media_ids')) {
            foreach ($request->media_ids as $idx => $mediaId) {
                $playlist->items()->create([
                    'media_id' => $mediaId,
                    'sequence' => $idx + 1,
                    'duration' => 10
                ]);
            }
        }

        return redirect()->back()->with('success', 'Playlist berhasil diperbarui.');
    }

    public function playlistDestroy(Playlist $playlist)
    {
        $playlist->items()->delete();
        $playlist->delete();

        return redirect()->back()->with('success', 'Playlist berhasil dihapus.');
    }

    // Devices Manager
    public function deviceIndex()
    {
        $devices = Device::with(['group', 'playlist', 'layout'])->latest()->get();
        $groups = DeviceGroup::all();
        $playlists = Playlist::all();
        $layouts = Layout::all();
        return view('admin.devices', compact('devices', 'groups', 'playlists', 'layouts'));
    }

    public function deviceStore(Request $request)
    {
        $request->validate([
            'device_name' => 'required|string',
            'device_code' => 'required|string|unique:devices,device_code',
            'device_group_id' => 'nullable|exists:device_groups,id',
            'playlist_id' => 'nullable|exists:playlists,id',
            'layout_id' => 'nullable|exists:layouts,id',
        ]);

        Device::create([
            'device_name' => $request->device_name,
            'device_code' => strtoupper($request->device_code),
            'device_group_id' => $request->device_group_id,
            'playlist_id' => $request->playlist_id,
            'layout_id' => $request->layout_id,
            'status' => 'offline'
        ]);

        return redirect()->back()->with('success', 'Device TV terdaftar.');
    }

    public function deviceUpdate(Request $request, Device $device)
    {
        $request->validate([
            'device_name' => 'required|string',
            'device_code' => 'required|string|unique:devices,device_code,' . $device->id,
            'device_group_id' => 'nullable|exists:device_groups,id',
            'playlist_id' => 'nullable|exists:playlists,id',
            'layout_id' => 'nullable|exists:layouts,id',
        ]);

        $device->update([
            'device_name' => $request->device_name,
            'device_code' => strtoupper($request->device_code),
            'device_group_id' => $request->device_group_id,
            'playlist_id' => $request->playlist_id,
            'layout_id' => $request->layout_id,
        ]);

        return redirect()->back()->with('success', 'Data Device TV berhasil diperbarui.');
    }

    public function deviceDestroy(Device $device)
    {
        $device->delete();
        return redirect()->back()->with('success', 'Device TV berhasil dihapus.');
    }

    // Running Text Manager
    public function runningTextIndex()
    {
        $texts = RunningText::latest()->get();
        return view('admin.running_texts', compact('texts'));
    }

    public function runningTextStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'font_color' => 'nullable|string',
            'background_color' => 'nullable|string',
        ]);

        RunningText::create([
            'title' => $request->title,
            'content' => $request->content,
            'speed' => $request->input('speed', 20),
            'font_size' => $request->input('font_size', 22),
            'font_color' => $request->input('font_color', '#fbbf24'),
            'background_color' => $request->input('background_color', '#0f172a'),
            'status' => 'active'
        ]);

        return redirect()->back()->with('success', 'Running text disimpan.');
    }

    public function runningTextUpdate(Request $request, RunningText $running_text)
    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'font_color' => 'nullable|string',
            'background_color' => 'nullable|string',
        ]);

        $running_text->update([
            'title' => $request->title,
            'content' => $request->content,
            'speed' => $request->input('speed', $running_text->speed ?: 20),
            'font_size' => $request->input('font_size', $running_text->font_size ?: 22),
            'font_color' => $request->input('font_color', $running_text->font_color ?: '#fbbf24'),
            'background_color' => $request->input('background_color', $running_text->background_color ?: '#0f172a'),
        ]);

        return redirect()->back()->with('success', 'Running text berhasil diperbarui.');
    }

    public function runningTextDestroy(RunningText $running_text)
    {
        $running_text->delete();
        return redirect()->back()->with('success', 'Running text berhasil dihapus.');
    }

    // Layout Manager
    public function layoutIndex()
    {
        $layouts = Layout::withCount('devices')->latest()->get();
        return view('admin.layouts', compact('layouts'));
    }

    public function layoutStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'preset' => 'required|string',
            'background' => 'nullable|string',
        ]);

        $jsonLayout = [
            'preset' => $request->preset,
            'show_sidebar' => $request->has('show_sidebar'),
            'show_ticker' => $request->has('show_ticker'),
            'show_products' => $request->has('show_products'),
            'show_qr' => $request->has('show_qr'),
        ];

        Layout::create([
            'name' => $request->name,
            'json_layout' => $jsonLayout,
            'background' => $request->background ?: '#090d16',
            'status' => 'active'
        ]);

        return redirect()->back()->with('success', 'Layout preset berhasil dibuat.');
    }

    public function layoutUpdate(Request $request, Layout $layout)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'preset' => 'required|string',
            'background' => 'nullable|string',
        ]);

        $jsonLayout = [
            'preset' => $request->preset,
            'show_sidebar' => $request->has('show_sidebar'),
            'show_ticker' => $request->has('show_ticker'),
            'show_products' => $request->has('show_products'),
            'show_qr' => $request->has('show_qr'),
        ];

        $layout->update([
            'name' => $request->name,
            'json_layout' => $jsonLayout,
            'background' => $request->background ?: '#090d16',
        ]);

        return redirect()->back()->with('success', 'Layout preset berhasil diperbarui.');
    }

    public function layoutDestroy(Layout $layout)
    {
        $layout->delete();
        return redirect()->back()->with('success', 'Layout preset berhasil dihapus.');
    }
}
