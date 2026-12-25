<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SettingsController extends Controller
{
    private function storePath(): string
    {
        return storage_path('app/pharmacy_settings.json');
    }

    private function loadSettings(): array
    {
        $default = [
            'dashboard_banner' => config('pharmacy.dashboard_banner', 'images/dashboard-banner.png'),
        ];

        $file = $this->storePath();
        if (!File::exists($file)) {
            return $default;
        }

        $decoded = json_decode(File::get($file), true);
        if (!is_array($decoded)) {
            return $default;
        }

        return array_merge($default, $decoded);
    }

    private function saveSettings(array $data): void
    {
        File::ensureDirectoryExists(dirname($this->storePath()));
        File::put($this->storePath(), json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    public function index()
    {
        $settings = $this->loadSettings();
        $bannerRel = $settings['dashboard_banner'] ?? 'images/dashboard-banner.png';
        $bannerUrl = Str::startsWith($bannerRel, ['http://', 'https://'])
            ? $bannerRel
            : asset(ltrim($bannerRel, '/'));

        return response()->view('settings.index', [
            'settings' => $settings,
            'bannerUrl' => $bannerUrl,
        ]);
    }

    public function updateBanner(Request $request)
    {
        $request->validate([
            'banner' => ['required', 'file', 'mimes:png,jpg,jpeg,webp', 'max:5120'],
        ], [
            'banner.required' => 'অনুগ্রহ করে একটি ছবি নির্বাচন করুন।',
            'banner.mimes' => 'শুধু PNG, JPG, JPEG অথবা WEBP ছবি আপলোড করা যাবে।',
            'banner.max' => 'ছবির সাইজ সর্বোচ্চ ৫ MB হতে পারবে।',
        ]);

        $file = $request->file('banner');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
        $filename = 'banner-' . now()->format('Ymd-His') . '-' . Str::random(6) . '.' . $ext;

        $targetDir = public_path('images/banners');
        File::ensureDirectoryExists($targetDir);
        $file->move($targetDir, $filename);

        $relPath = 'images/banners/' . $filename;
        $settings = $this->loadSettings();
        $settings['dashboard_banner'] = $relPath;
        $this->saveSettings($settings);

        return back()->with('status', 'ড্যাশবোর্ডের ছবি সফলভাবে সেটিংসে সংরক্ষণ ও আপডেট হয়েছে।');
    }

    public function resetBanner()
    {
        $settings = $this->loadSettings();
        $settings['dashboard_banner'] = 'images/dashboard-banner.png';
        $this->saveSettings($settings);

        return back()->with('status', 'ড্যাশবোর্ডের ছবি ডিফল্ট ফার্মেসি ব্যানারে রিসেট করা হয়েছে।');
    }
}
