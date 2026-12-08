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

    /**
     * Default New Arrival & Exclusive (Drop Showcase) configuration.
     *
     * @return array<string, string>
     */
    public static function defaultDropConfig(): array
    {
        return [
            'kicker' => 'New Arrival & Exclusive',
            'title_line_1' => 'DROP #02 //',
            'title_line_2' => 'URBAN ARMOR',
            'description' => 'Reinforced outerwear & puff-print fleece engineered for cold city nights, bold proportions, and uncompromising comfort.',
            'btn_text' => 'Shop The Drop',
            'btn_url' => '/shop',
            'upcoming_heading' => 'Upcoming Releases',
            'featured_image' => '',
        ];
    }

    /**
     * Merged Drop Showcase configuration from DB with sensible defaults.
     *
     * @return array<string, string>
     */
    public static function dropConfig(): array
    {
        $saved = HomepageSetting::get('drop_config', []);
        if (! is_array($saved)) {
            $saved = [];
        }

        return array_merge(self::defaultDropConfig(), array_filter($saved, fn ($v) => $v !== null && $v !== ''));
    }

    /**
     * Default post-Hero homepage section headings & Our Philosophy story settings.
     *
     * @return array<string, string>
     */
    public static function defaultHomeSectionsConfig(): array
    {
        return [
            'cat_eyebrow' => 'Curated Collections',
            'cat_title' => 'Shop By Category',
            'cat_subtitle' => 'Signature streetwear silhouettes engineered for heavyweight comfort, clean proportions, and bold everyday presence.',
            'cat_btn_text' => 'View All Categories',
            'trending_title' => 'Trending Menswear',
            'trending_all_label' => 'All Styles',
            'trending_btn_text' => 'View All Products',
            'story_kicker' => 'Our Philosophy',
            'story_title_1' => 'BORN ON THE STREETS.',
            'story_title_2' => 'CRAFTED FOR THE BOLD.',
            'story_description' => "We don't follow trends — we build heavyweight essentials engineered for everyday confidence. Precision tailoring, breathable 400 GSM fleece, and fearless silhouettes built to stand out.",
            'story_btn_text' => 'Read Our Story',
            'story_btn_url' => '/shop',
            'story_image_1' => '',
            'story_image_2' => '',
            'reviews_title' => 'Street Creed',
            'reviews_subtitle' => 'Customer Reviews',
        ];
    }

    /**
     * Merged homepage sections & story configuration from DB with defaults.
     *
     * @return array<string, string>
     */
    public static function homeSectionsConfig(): array
    {
        $saved = HomepageSetting::get('home_sections_config', []);
        if (! is_array($saved)) {
            $saved = [];
        }

        return array_merge(self::defaultHomeSectionsConfig(), array_filter($saved, fn ($v) => $v !== null && $v !== ''));
    }

    public function index(): View
    {
        $settings = [];
        foreach (array_keys($this->sections) as $key) {
            $val = HomepageSetting::get($key, []);
            $settings[$key] = is_array($val) ? $val : [];
        }

        $heroConfig = self::heroConfig();
        $dropConfig = self::dropConfig();
        $homeSections = self::homeSectionsConfig();

        return view('backend.settings.homepage', compact('settings', 'heroConfig', 'dropConfig', 'homeSections'));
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

        if ($section === 'drop_config') {
            $validated = $request->validate([
                'kicker' => 'required|string|max:100',
                'title_line_1' => 'required|string|max:80',
                'title_line_2' => 'required|string|max:80',
                'description' => 'required|string|max:400',
                'btn_text' => 'required|string|max:60',
                'btn_url' => 'required|string|max:255',
                'upcoming_heading' => 'required|string|max:80',
                'featured_image' => 'nullable|image|max:10240',
            ]);

            $existing = HomepageSetting::get('drop_config', []);
            $currentImage = is_array($existing) ? ($existing['featured_image'] ?? '') : '';

            if ($request->boolean('remove_featured_image') && $currentImage !== '') {
                if (Storage::disk('public')->exists($currentImage)) {
                    Storage::disk('public')->delete($currentImage);
                }
                $currentImage = '';
            }

            if ($request->hasFile('featured_image')) {
                if ($currentImage !== '' && Storage::disk('public')->exists($currentImage)) {
                    Storage::disk('public')->delete($currentImage);
                }
                $currentImage = $request->file('featured_image')->store('homepage', 'public');
            }

            unset($validated['featured_image']);
            $validated['featured_image'] = $currentImage;

            HomepageSetting::set('drop_config', $validated);
            ActivityLog::log('homepage_updated', 'Updated New Arrival & Exclusive (Drop Showcase) settings');

            return redirect()
                ->route('admin.settings.homepage', ['tab' => 'drop_config'])
                ->with('success', 'New Arrival & Exclusive drop showcase updated successfully.');
        }

        if ($section === 'home_sections_config') {
            $validated = $request->validate([
                'cat_eyebrow' => 'required|string|max:80',
                'cat_title' => 'required|string|max:80',
                'cat_subtitle' => 'required|string|max:300',
                'cat_btn_text' => 'required|string|max:60',
                'trending_title' => 'required|string|max:80',
                'trending_all_label' => 'required|string|max:40',
                'trending_btn_text' => 'required|string|max:60',
                'story_kicker' => 'required|string|max:80',
                'story_title_1' => 'required|string|max:100',
                'story_title_2' => 'required|string|max:100',
                'story_description' => 'required|string|max:500',
                'story_btn_text' => 'required|string|max:60',
                'story_btn_url' => 'required|string|max:255',
                'story_image_1' => 'nullable|image|max:10240',
                'story_image_2' => 'nullable|image|max:10240',
                'reviews_title' => 'required|string|max:80',
                'reviews_subtitle' => 'required|string|max:120',
            ]);

            $existing = HomepageSetting::get('home_sections_config', []);
            $img1 = is_array($existing) ? ($existing['story_image_1'] ?? '') : '';
            $img2 = is_array($existing) ? ($existing['story_image_2'] ?? '') : '';

            if ($request->hasFile('story_image_1')) {
                if ($img1 !== '' && Storage::disk('public')->exists($img1)) {
                    Storage::disk('public')->delete($img1);
                }
                $img1 = $request->file('story_image_1')->store('homepage', 'public');
            }
            if ($request->hasFile('story_image_2')) {
                if ($img2 !== '' && Storage::disk('public')->exists($img2)) {
                    Storage::disk('public')->delete($img2);
                }
                $img2 = $request->file('story_image_2')->store('homepage', 'public');
            }

            unset($validated['story_image_1'], $validated['story_image_2']);
            $validated['story_image_1'] = $img1;
            $validated['story_image_2'] = $img2;

            HomepageSetting::set('home_sections_config', $validated);
            ActivityLog::log('homepage_updated', 'Updated Homepage Sections & Story settings');

            return redirect()
                ->route('admin.settings.homepage', ['tab' => 'home_sections_config'])
                ->with('success', 'Homepage sections & story updated successfully.');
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
