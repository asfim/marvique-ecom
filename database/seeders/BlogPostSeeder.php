<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class BlogPostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = [
            [
                'title' => 'How to Style an Oversized Hoodie',
                'summary' => 'Three easy ways to wear an oversized hoodie without looking lost inside it.',
                'source' => 'frontend/images/promo-model.jpg',
                'body' => '<p>An oversized hoodie is the easiest piece in your wardrobe, as long as the rest of the outfit gives it some shape.</p><h3>1. Balance the volume</h3><p>Pair it with straight or slim jeans so the upper half stays the focus.</p><h3>2. Layer with a jacket</h3><p>A denim or zip jacket over a hoodie adds depth on colder evenings.</p><h3>3. Keep the colours calm</h3><p>If the hoodie carries a bold print, let everything else stay black, grey or washed blue.</p>',
            ],
            [
                'title' => 'Sweatshirt Season: Navy Prints That Work Anywhere',
                'summary' => 'A printed navy sweatshirt moves from campus to dinner with almost no effort.',
                'source' => 'frontend/images/categories/09r0saPUiqo1UYQTjallMtjjB83bA3tZubvAQTts.jpg',
                'body' => '<p>Navy is as versatile as black but softer in daylight, which makes it a natural base for tonal prints.</p><h3>For the day</h3><p>Wear it with light blue denim and clean sneakers.</p><h3>For the evening</h3><p>Switch to dark trousers and a simple watch. The print does the rest.</p>',
            ],
            [
                'title' => 'Caring for Heavyweight Fleece',
                'summary' => 'Simple washing habits that keep your fleece soft, full and true to colour.',
                'source' => 'frontend/images/categories/1qQHkmB3Aa1psAYWmLMt2Olha5I2LCSqkKAaQhtX.jpg',
                'body' => '<p>Heavyweight fleece lasts for years when it is treated gently.</p><ul><li>Turn the garment inside out before washing.</li><li>Use cold water and a mild detergent.</li><li>Dry flat in the shade instead of using high heat.</li><li>Never iron directly on a print.</li></ul>',
            ],
        ];

        foreach ($posts as $post) {
            $image = 'blogs/'.basename($post['source']);

            if (! Storage::disk('public')->exists($image) && File::exists(public_path($post['source']))) {
                Storage::disk('public')->put($image, File::get(public_path($post['source'])));
            }

            BlogPost::firstOrCreate(
                ['title' => $post['title']],
                [
                    'summary' => $post['summary'],
                    'body' => $post['body'],
                    'image' => $image,
                    'is_active' => true,
                ]
            );
        }
    }
}
