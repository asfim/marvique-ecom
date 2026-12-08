<?php

use App\Models\HomepageSetting;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows company details and page links in the footer', function () {
    HomepageSetting::set('company_settings', [
        'site_name' => 'Footer Store',
        'email' => 'help@example.com',
        'facebook' => 'facebook.com/footer-store',
    ]);
    Page::create(['slug' => 'return-policy', 'title' => 'Return Policy', 'content' => 'Text']);

    $this->get(route('contact'))
        ->assertSuccessful()
        ->assertSee('mv-footer', false)
        ->assertSee('help@example.com')
        ->assertSee('https://facebook.com/footer-store', false)
        ->assertSee(route('page.show', 'return-policy'), false);
});
