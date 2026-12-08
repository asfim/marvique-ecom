<?php

use App\Models\BlogPost;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeBlogPost(array $attributes = []): BlogPost
{
    return BlogPost::create([
        'title' => 'Winter Layering',
        'summary' => 'How to layer a hoodie.',
        'body' => "First line.\nSecond line.",
        'is_active' => true,
        ...$attributes,
    ]);
}

it('shows the admin written summary and body on the blog pages', function () {
    $post = makeBlogPost();

    $this->get(route('blogs.index'))->assertSuccessful()->assertSee('How to layer a hoodie.');

    $this->get(route('blogs.show', $post->slug))
        ->assertSuccessful()
        ->assertSee("First line.<br />\nSecond line.", false);
});

it('hides drafts from visitors', function () {
    $post = makeBlogPost(['is_active' => false]);

    $this->get(route('blogs.index'))->assertDontSee('Winter Layering');
    $this->get(route('blogs.show', $post->slug))->assertNotFound();
});

it('creates unique slugs for repeated and bangla titles', function () {
    expect(makeBlogPost()->slug)->toBe('winter-layering')
        ->and(makeBlogPost()->slug)->toBe('winter-layering-2');

    $bangla = makeBlogPost(['title' => 'শীতের পোশাক']);

    expect($bangla->slug)->toBe('শীতের-পোশাক');
    $this->get(route('blogs.show', $bangla->slug))->assertSuccessful();
});
