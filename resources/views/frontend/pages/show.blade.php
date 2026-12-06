@extends('layouts.app')

@section('title', $page->title)

@section('content')
<div class="bg-[#FAF9F6] min-h-screen py-12 md:py-16">
    <div class="container mx-auto px-4 md:px-8 max-w-4xl">
        <div class="bg-white border border-stone-200 p-6 md:p-10 shadow-sm">
            <h1 class="text-3xl md:text-4xl font-serif text-stone-900 mb-6 border-b border-stone-100 pb-4">{{ $page->title }}</h1>
            <div class="rich-text-content text-stone-700 text-sm md:text-base leading-relaxed">
                {!! $page->content !!}
            </div>
        </div>
    </div>
</div>
@endsection
