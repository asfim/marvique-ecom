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
use Illuminate\Support\Str;
use Illuminate\View\View;

class TestimonialController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view-reviews|manage-homepage-settings,admin'),
        ];
    }

    /**
     * Load all configured Street Creed testimonials.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function allTestimonials(): array
    {
        $items = HomepageSetting::get('street_creed_testimonials', []);

        return is_array($items) ? array_values($items) : [];
    }

    public function index(): View
    {
        $testimonials = self::allTestimonials();

        return view('backend.testimonials.index', compact('testimonials'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'role' => ['nullable', 'string', 'max:60'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'max:400'],
            'image' => ['nullable', 'image', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('testimonials', 'public');
        }

        $items = self::allTestimonials();
        $items[] = [
            'id' => (string) Str::uuid(),
            'name' => trim($validated['name']),
            'role' => trim((string) ($validated['role'] ?: 'Verified Buyer')),
            'rating' => (int) $validated['rating'],
            'comment' => trim($validated['comment']),
            'image' => $imagePath,
            'is_active' => $request->boolean('is_active', true),
        ];

        HomepageSetting::set('street_creed_testimonials', $items);
        ActivityLog::log('testimonial_created', 'Added Street Creed testimonial: '.$validated['name']);

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimonial added and bound to Street Creed successfully.');
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $items = self::allTestimonials();
        $index = collect($items)->search(fn (array $item) => ($item['id'] ?? '') === $id);

        if ($index === false) {
            abort(404);
        }

        if ($request->filled('move')) {
            $dir = $request->input('move');
            if ($dir === 'up' && $index > 0) {
                [$items[$index - 1], $items[$index]] = [$items[$index], $items[$index - 1]];
            } elseif ($dir === 'down' && $index < count($items) - 1) {
                [$items[$index], $items[$index + 1]] = [$items[$index + 1], $items[$index]];
            }

            HomepageSetting::set('street_creed_testimonials', array_values($items));

            return redirect()
                ->route('admin.testimonials.index')
                ->with('success', 'Testimonial order updated.');
        }

        if ($request->boolean('toggle_active')) {
            $items[$index]['is_active'] = ! ($items[$index]['is_active'] ?? true);
            HomepageSetting::set('street_creed_testimonials', array_values($items));

            return redirect()
                ->route('admin.testimonials.index')
                ->with('success', 'Testimonial status updated.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'role' => ['nullable', 'string', 'max:60'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'max:400'],
            'image' => ['nullable', 'image', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = $items[$index]['image'] ?? null;
        if ($request->hasFile('image')) {
            if (is_string($imagePath) && $imagePath !== '' && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('testimonials', 'public');
        }

        $items[$index] = [
            'id' => $id,
            'name' => trim($validated['name']),
            'role' => trim((string) ($validated['role'] ?: 'Verified Buyer')),
            'rating' => (int) $validated['rating'],
            'comment' => trim($validated['comment']),
            'image' => $imagePath,
            'is_active' => $request->boolean('is_active', true),
        ];

        HomepageSetting::set('street_creed_testimonials', array_values($items));
        ActivityLog::log('testimonial_updated', 'Updated Street Creed testimonial: '.$validated['name']);

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimonial updated successfully.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $items = self::allTestimonials();
        $index = collect($items)->search(fn (array $item) => ($item['id'] ?? '') === $id);

        if ($index !== false) {
            $img = $items[$index]['image'] ?? null;
            if (is_string($img) && $img !== '' && Storage::disk('public')->exists($img)) {
                Storage::disk('public')->delete($img);
            }
            array_splice($items, (int) $index, 1);
            HomepageSetting::set('street_creed_testimonials', array_values($items));
            ActivityLog::log('testimonial_deleted', 'Removed a Street Creed testimonial');
        }

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimonial removed.');
    }
}
