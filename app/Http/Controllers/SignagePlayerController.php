<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Device;
use App\Models\Playlist;
use App\Models\Media;
use App\Models\Product;
use App\Models\QrCode;
use App\Models\RunningText;
use App\Models\Layout;

class SignagePlayerController extends Controller
{
    // Web Player Interface (/player)
    public function index(Request $request)
    {
        $deviceCode = $request->query('device_code');
        return view('player.index', compact('deviceCode'));
    }

    // API Configuration Endpoint for TV Player
    public function getConfig(Request $request)
    {
        $deviceCode = $request->input('device_code');

        if (!$deviceCode) {
            return response()->json([
                'status' => 'unregistered',
                'message' => 'Device code is missing.'
            ], 400);
        }

        $device = Device::with(['playlist.items.media', 'layout'])
            ->where('device_code', $deviceCode)
            ->first();

        if (!$device) {
            return response()->json([
                'status' => 'not_found',
                'message' => 'Device code not registered in SDMS database.'
            ], 444);
        }

        // Update heart-beat last online
        $device->update([
            'status' => 'online',
            'last_online' => now(),
            'ip_address' => $request->ip()
        ]);

        // Log ping event
        $device->logs()->create([
            'event' => 'ping',
            'description' => 'Player Heartbeat Sync'
        ]);

        $playlistMedia = [];
        if ($device->playlist) {
            foreach ($device->playlist->items as $item) {
                if ($item->media && $item->media->status === 'active') {
                    $playlistMedia[] = [
                        'id' => $item->media->id,
                        'title' => $item->media->title,
                        'type' => $item->media->type,
                        'url' => $item->media->file_path,
                        'duration' => $item->duration ?: $item->media->duration,
                    ];
                }
            }
        }

        $products = Product::where('status', 'active')->with('category')->take(10)->get();
        $qrCodes = QrCode::where('status', 'active')->latest()->take(3)->get();
        $runningText = RunningText::where('status', 'active')->latest()->first();

        return response()->json([
            'status' => 'success',
            'device' => [
                'name' => $device->device_name,
                'code' => $device->device_code,
                'status' => $device->status
            ],
            'layout' => $device->layout ? [
                'id' => $device->layout->id,
                'name' => $device->layout->name,
                'background' => $device->layout->background,
                'config' => $device->layout->json_layout,
            ] : null,
            'playlist' => $playlistMedia,
            'products' => $products,
            'qr_codes' => $qrCodes,
            'running_text' => $runningText ? [
                'content' => $runningText->content,
                'speed' => $runningText->speed,
                'font_size' => $runningText->font_size,
                'font_color' => $runningText->font_color,
                'background_color' => $runningText->background_color,
            ] : null,
            'timestamp' => now()->toIso8601String()
        ]);
    }

    // Auto registration from TV Screen
    public function registerDevice(Request $request)
    {
        $request->validate([
            'device_name' => 'required|string',
        ]);

        $newCode = 'TV-' . strtoupper(substr(md5(uniqid()), 0, 6));

        $device = Device::create([
            'device_name' => $request->device_name,
            'device_code' => $newCode,
            'status' => 'online',
            'ip_address' => $request->ip(),
            'last_online' => now()
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Device registered successfully.',
            'device_code' => $device->device_code
        ]);
    }
}
