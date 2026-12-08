@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
@php
    $phone = $companySettings['phone'] ?? '+880 1700-000000';
    $email = $companySettings['email'] ?? 'support@marviquebd.com';
    $address = $companySettings['address'] ?? 'Dhaka, Bangladesh';
    $whatsappNumber = preg_replace('/\D+/', '', $companySettings['whatsapp'] ?? '');

    $mapValue = trim($companySettings['google_map'] ?? '');
    $mapUrl = preg_match('/src=["\']([^"\']+)["\']/', $mapValue, $matches) ? html_entity_decode($matches[1]) : $mapValue;
    $isEmbeddableMap = \Illuminate\Support\Str::startsWith($mapUrl, ['https://www.google.com/maps/embed', 'https://maps.google.com/']);
@endphp
<div class="mv-blog mv-contact">
    <header class="mv-blog-hero">
        <p class="mv-blog-kicker">Get In Touch</p>
        <h1>Contact <span>Us</span></h1>
        <p>Questions about sizing, delivery or your order? We are happy to help.</p>
    </header>

    <div class="mv-blog-wrap">
        <div class="mv-contact-grid">
            <a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}" class="mv-contact-card">
                <span class="mv-contact-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.95.68l1.5 4.5a1 1 0 01-.5 1.2l-2.26 1.13a11 11 0 005.52 5.52l1.13-2.26a1 1 0 011.2-.5l4.5 1.5a1 1 0 01.68.95V19a2 2 0 01-2 2h-1C9.72 21 3 14.28 3 6V5z"/></svg>
                </span>
                <h2>Call Us</h2>
                <p>{{ $phone }}</p>
            </a>
            <a href="mailto:{{ $email }}" class="mv-contact-card">
                <span class="mv-contact-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 8l7.9 5.26a2 2 0 002.2 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </span>
                <h2>Email Us</h2>
                <p>{{ $email }}</p>
            </a>
            <div class="mv-contact-card">
                <span class="mv-contact-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M17.66 16.66L13.41 20.9a2 2 0 01-2.83 0l-4.24-4.24a8 8 0 1111.32 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </span>
                <h2>Visit Us</h2>
                <p>{{ $address }}</p>
            </div>
        </div>

        <div class="mv-contact-cta">
            <div>
                <h3>Need a quick answer?</h3>
                <p>{{ $whatsappNumber ? 'Message us on WhatsApp.' : 'Give us a call and we will sort it out.' }}</p>
            </div>
            <a href="{{ $whatsappNumber ? 'https://wa.me/' . $whatsappNumber : 'tel:' . preg_replace('/[^\d+]/', '', $phone) }}" class="mv-footer-cta">
                {{ $whatsappNumber ? 'Chat on WhatsApp' : 'Call Now' }} &rarr;
            </a>
        </div>

        @if($isEmbeddableMap)
            <iframe src="{{ $mapUrl }}" class="mv-contact-map" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Our location" allowfullscreen></iframe>
        @endif
    </div>
</div>
@endsection
