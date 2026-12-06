@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<div class="bg-[#FAF9F6] min-h-screen py-12 md:py-16">
    <div class="container mx-auto px-4 md:px-8 max-w-4xl">
        <div class="text-center mb-12">
            <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-amber-700 mb-2">Get In Touch</p>
            <h1 class="text-3xl md:text-5xl font-serif text-stone-900">Contact Marvique</h1>
        </div>
        <div class="bg-white border border-stone-200 p-8 md:p-10 shadow-sm grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-stone-400 mb-2">Phone</p>
                <p class="text-sm font-medium text-stone-900">{{ $companySettings['phone'] ?? '+880 1700-000000' }}</p>
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-stone-400 mb-2">Email</p>
                <p class="text-sm font-medium text-stone-900">{{ $companySettings['email'] ?? 'support@marviquebd.com' }}</p>
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-stone-400 mb-2">Address</p>
                <p class="text-sm font-medium text-stone-900">{{ $companySettings['address'] ?? 'Dhaka, Bangladesh' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
