<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\HomepageSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HomepageSettingController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:manage-homepage-settings,admin'),
        ];
    }

    /**
     * Section definitions: key => max images
     *
     * @var array<string, int>
     */
    private array $sections = [
        'hero_banners' => 20,
        'best_selling_banners' => 3,
        'discounted_products_banner' => 1,
    ];

    /**
     * Default Hero section text & CTA configuration.
     *
     * @return array<string, string>
     */
    public static function defaultHeroConfig(): array
    {
        return [
            'badge_text' => 'New Collection '.date('Y'),
            'title_line_1' => 'Wear Your',
            'title_line_2' => 'Attitude.',
            'subtitle' => 'Elevate your everyday style with heavyweight oversized hoodies crafted for fearless streetwear presence. Designed for comfort, built for confidence.',
            'primary_btn_text' => 'Shop Collection',
            'primary_btn_url' => '/shop',
            'secondary_btn_text' => 'Explore More',
            'secondary_btn_url' => '#shop',
            'featured_tag' => 'Featured Drop',
            'spec_tag' => '400 GSM Heavyweight',
            'trust_1_title' => '100%',
            'trust_1_sub' => 'Premium Quality',
            'trust_2_title' => 'Fast',
            'trust_2_sub' => 'Nationwide Delivery',
            'trust_3_title' => 'Easy',
            'trust_3_sub' => 'Returns',
        ];
    }

    /**
     * Merged Hero configuration from DB with sensible defaults.
     *
     * @return array<string, string>
     */
    public static function heroConfig(): array
    {
        $saved = HomepageSetting::get('hero_config', []);
        if (! is_array($saved)) {
            $saved = [];
        }

        return array_merge(self::defaultHeroConfig(), array_filter($saved, fn ($v) => $v !== null && $v !== ''));
    }

    public function index(): View
    {
        $settings = [];
        foreach (array_keys($this->sections) as $key) {
            $val = HomepageSetting::get($key, []);
            $settings[$key] = is_array($val) ? $val : [];
        }

        $heroConfig = self::heroConfig();

        return view('backend.settings.homepage', compact('settings', 'heroConfig'));
    }

    public function update(Request $request, string $section): RedirectResponse
    {
        if ($section === 'hero_config') {
            $validated = $request->validate([
                'badge_text' => 'required|string|max:100',
                'title_line_1' => 'required|string|max:80',
                'title_line_2' => 'required|string|max:80',
                'subtitle' => 'required|string|max:400',
                'primary_btn_text' => 'required|string|max:60',
                'primary_btn_url' => 'required|string|max:255',
                'secondary_btn_text' => 'nullable|string|max:60',
                'secondary_btn_url' => 'nullable|string|max:255',
                'featured_tag' => 'nullable|string|max:60',
                'spec_tag' => 'nullable|string|max:80',
                'trust_1_title' => 'nullable|string|max:40',
                'trust_1_sub' => 'nullable|string|max:60',
                'trust_2_title' => 'nullable|string|max:40',
                'trust_2_sub' => 'nullable|string|max:60',
                'trust_3_title' => 'nullable|string|max:40',
                'trust_3_sub' => 'nullable|string|max:60',
            ]);

            HomepageSetting::set('hero_config', $validated);
            ActivityLog::log('homepage_updated', 'Updated dynamic Hero section text & settings');

            return redirect()
                ->route('admin.settings.homepage', ['tab' => 'hero_config'])
                ->with('success', 'Hero section text & settings updated successfully.');
        }

        if (! array_key_exists($section, $this->sections)) {
            abort(404);
        }

        $request->validate([
            'images' => 'nullable|array',
            'images.*' => 'image|max:10240',
        ]);

        $maxImages = $this->sections[$section];
        $existing = HomepageSetting::get($section, []);
        $images = is_array($existing) ? array_values($existing) : [];

        // Handle reorder left / right
        if ($request->filled('move_left')) {
            $idx = (int) $request->input('move_left');
            if ($idx > 0 && isset($images[$idx])) {
                [$images[$idx - 1], $images[$idx]] = [$images[$idx], $images[$idx - 1]];
            }
        } elseif ($request->filled('move_right')) {
            $idx = (int) $request->input('move_right');
            if ($idx >= 0 && isset($images[$idx]) && isset($images[$idx + 1])) {
                [$images[$idx], $images[$idx + 1]] = [$images[$idx + 1], $images[$idx]];
            }
        }

        // Handle deletions
        if ($request->has('delete_images')) {
            foreach ((array) $request->input('delete_images') as $path) {
                if (is_string($path) && Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
                $images = array_values(array_filter($images, fn ($i) => $i !== $path));
            }
        }

        // Handle new uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                if (count($images) >= $maxImages) {
                    break;
                }
                $path = $file->store('homepage', 'public');
                $images[] = $path;
            }
        }

        HomepageSetting::set($section, $images);
        ActivityLog::log('homepage_updated', "Updated homepage section: {$section}");

        return redirect()
            ->route('admin.settings.homepage', ['tab' => $section])
            ->with('success', 'Hero showcase images updated successfully.');
    }
}
