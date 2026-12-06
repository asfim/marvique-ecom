@extends('layouts.app')

@section('title', 'My Account')

@section('content')
<div class="bg-[#FAF9F6] min-h-screen py-12 md:py-16">
    <div class="container mx-auto px-4 md:px-8 max-w-5xl">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 pb-6 border-b border-stone-200 gap-4">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-amber-700 mb-1">Welcome Back</p>
                <h1 class="text-3xl font-serif text-stone-900">{{ auth()->user()->name }}</h1>
                <p class="text-xs text-stone-500 mt-1">{{ auth()->user()->email }}</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('user.orders.index') }}" class="bg-stone-900 text-white px-5 py-3 text-[10px] font-bold uppercase tracking-[0.2em] hover:bg-rose-900 transition">My Orders</a>
                <form method="POST" action="{{ route('user.logout') }}">
                    @csrf
                    <button type="submit" class="border border-stone-300 bg-white text-stone-800 px-5 py-3 text-[10px] font-bold uppercase tracking-[0.2em] hover:bg-stone-100 transition">Log Out</button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white border border-stone-200 p-6 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-stone-400 mb-2">Total Orders</p>
                <p class="text-3xl font-serif text-stone-900">{{ $totalOrders }}</p>
            </div>
            <div class="bg-white border border-stone-200 p-6 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-stone-400 mb-2">Shopping Bag</p>
                <a href="{{ route('cart') }}" class="text-sm font-bold uppercase tracking-wider text-stone-900 hover:text-amber-700 underline">View Bag →</a>
            </div>
            <div class="bg-white border border-stone-200 p-6 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-stone-400 mb-2">Explore</p>
                <a href="{{ route('shop') }}" class="text-sm font-bold uppercase tracking-wider text-stone-900 hover:text-amber-700 underline">The Collection →</a>
            </div>
        </div>
    </div>
</div>
@endsection
