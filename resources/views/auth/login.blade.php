@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<h2 class="font-display text-2xl font-bold text-hotel-dark text-center mb-6">Masuk ke Akun Anda</h2>

@if ($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf
    
    <div class="mb-4">
        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold" placeholder="email@example.com">
    </div>
    
    <div class="mb-4">
        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
        <input type="password" name="password" id="password" required class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold" placeholder="••••••••">
    </div>
    
    <div class="flex items-center justify-between mb-6">
        <label class="flex items-center">
            <input type="checkbox" name="remember" class="rounded border-gray-300 text-hotel-gold focus:ring-hotel-gold">
            <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
        </label>
        
        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="text-sm text-hotel-gold hover:underline">
                Lupa password?
            </a>
        @endif
    </div>
    
    <button type="submit" class="w-full bg-hotel-gold text-white py-3 rounded-md font-semibold hover:bg-yellow-600 transition">
        <i class="fas fa-sign-in-alt mr-2"></i> Masuk
    </button>
</form>

<div class="mt-6 text-center">
    <p class="text-gray-600 text-sm">
        Belum punya akun? 
        <a href="{{ route('register') }}" class="text-hotel-gold hover:underline font-semibold">Daftar Sekarang</a>
    </p>
</div>
@endsection
