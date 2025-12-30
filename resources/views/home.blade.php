@extends('layouts.app')

@section('title', 'Home')
@section('meta_description', 'Grand Hotel - Hotel bintang 5 dengan fasilitas premium dan lokasi strategis di pusat kota. Pesan kamar sekarang untuk pengalaman menginap terbaik.')

@section('content')
<!-- Hero Section -->
<section class="relative h-[80vh] min-h-[600px] bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');">
    <div class="absolute inset-0 hero-gradient"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center">
        <div class="text-white max-w-2xl">
            <h1 class="font-display text-4xl md:text-6xl font-bold mb-4">
                Pengalaman <span class="text-hotel-gold">Mewah</span> Menanti Anda
            </h1>
            <p class="text-lg md:text-xl text-gray-300 mb-8">
                Nikmati kenyamanan hotel bintang 5 dengan fasilitas premium dan pelayanan terbaik. 
                Lokasi strategis di pusat kota Jakarta.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('reservations.create') }}" class="bg-hotel-gold text-white px-8 py-3 rounded-md text-lg font-semibold hover:bg-yellow-600 transition inline-flex items-center">
                    <i class="fas fa-calendar-check mr-2"></i> Pesan Sekarang
                </a>
                <a href="{{ route('rooms.index') }}" class="border-2 border-white text-white px-8 py-3 rounded-md text-lg font-semibold hover:bg-white hover:text-hotel-dark transition inline-flex items-center">
                    <i class="fas fa-door-open mr-2"></i> Lihat Kamar
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Quick Booking Form -->
<section class="bg-white shadow-xl -mt-16 relative z-10 max-w-5xl mx-auto rounded-lg">
    <form action="{{ route('reservations.create') }}" method="GET" class="p-6 md:p-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Check-in</label>
                <input type="date" name="check_in" min="{{ date('Y-m-d') }}" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Check-out</label>
                <input type="date" name="check_out" min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tamu</label>
                <select name="guests" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold">
                    @for($i = 1; $i <= 6; $i++)
                        <option value="{{ $i }}">{{ $i }} Tamu</option>
                    @endfor
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-hotel-gold text-white px-6 py-2 rounded-md font-semibold hover:bg-yellow-600 transition">
                    <i class="fas fa-search mr-2"></i> Cari Kamar
                </button>
            </div>
        </div>
    </form>
</section>

<!-- Highlights Section -->
<section class="py-16 px-4 max-w-7xl mx-auto">
    <div class="text-center mb-12">
        <h2 class="font-display text-3xl md:text-4xl font-bold text-hotel-dark mb-4">
            Mengapa Memilih <span class="text-hotel-gold">Grand Hotel</span>?
        </h2>
        <p class="text-gray-600 max-w-2xl mx-auto">
            Kami berkomitmen memberikan pengalaman menginap terbaik dengan fasilitas premium dan pelayanan yang ramah.
        </p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Highlight 1 -->
        <div class="bg-white rounded-lg shadow-lg p-8 text-center hover:shadow-xl transition">
            <div class="w-16 h-16 bg-hotel-gold/10 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-map-marker-alt text-3xl text-hotel-gold"></i>
            </div>
            <h3 class="font-display text-xl font-semibold text-hotel-dark mb-3">Lokasi Strategis</h3>
            <p class="text-gray-600">
                Terletak di pusat kota Jakarta, dekat dengan pusat perbelanjaan, restoran, dan tempat wisata terkenal.
            </p>
        </div>
        
        <!-- Highlight 2 -->
        <div class="bg-white rounded-lg shadow-lg p-8 text-center hover:shadow-xl transition">
            <div class="w-16 h-16 bg-hotel-gold/10 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-star text-3xl text-hotel-gold"></i>
            </div>
            <h3 class="font-display text-xl font-semibold text-hotel-dark mb-3">Fasilitas Premium</h3>
            <p class="text-gray-600">
                Kolam renang infinity, spa & wellness center, restoran fine dining, gym modern, dan layanan concierge 24 jam.
            </p>
        </div>
        
        <!-- Highlight 3 -->
        <div class="bg-white rounded-lg shadow-lg p-8 text-center hover:shadow-xl transition">
            <div class="w-16 h-16 bg-hotel-gold/10 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-tags text-3xl text-hotel-gold"></i>
            </div>
            <h3 class="font-display text-xl font-semibold text-hotel-dark mb-3">Harga Terjangkau</h3>
            <p class="text-gray-600">
                Dapatkan pengalaman mewah dengan harga yang kompetitif. Tersedia berbagai promo dan paket spesial.
            </p>
        </div>
    </div>
</section>

<!-- Featured Rooms Section -->
<section class="py-16 bg-gray-100">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="font-display text-3xl md:text-4xl font-bold text-hotel-dark mb-4">
                Kamar <span class="text-hotel-gold">Unggulan</span>
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Pilih dari berbagai tipe kamar yang dirancang untuk kenyamanan maksimal Anda.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($featuredRooms as $room)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                    <div class="h-48 bg-cover bg-center" style="background-image: url('{{ $room->image ? Storage::url($room->image) : 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}');">
                    </div>
                    <div class="p-6">
                        <h3 class="font-display text-xl font-semibold text-hotel-dark mb-2">{{ $room->name }}</h3>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $room->description }}</p>
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center text-gray-500 text-sm">
                                <i class="fas fa-user-friends mr-1"></i>
                                <span>{{ $room->capacity }} Tamu</span>
                            </div>
                            <div class="text-hotel-gold font-bold">
                                Rp {{ number_format($room->price, 0, ',', '.') }}<span class="text-gray-500 text-sm font-normal">/malam</span>
                            </div>
                        </div>
                        <a href="{{ route('rooms.show', $room) }}" class="block text-center bg-hotel-dark text-white py-2 rounded-md hover:bg-hotel-gold transition">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12">
                    <i class="fas fa-bed text-6xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500">Belum ada kamar tersedia</p>
                </div>
            @endforelse
        </div>
        
        <div class="text-center mt-8">
            <a href="{{ route('rooms.index') }}" class="inline-flex items-center text-hotel-gold hover:text-yellow-600 font-semibold">
                Lihat Semua Kamar <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Facilities Preview -->
<section class="py-16 max-w-7xl mx-auto px-4">
    <div class="text-center mb-12">
        <h2 class="font-display text-3xl md:text-4xl font-bold text-hotel-dark mb-4">
            Fasilitas <span class="text-hotel-gold">Hotel</span>
        </h2>
        <p class="text-gray-600 max-w-2xl mx-auto">
            Nikmati berbagai fasilitas premium yang kami sediakan untuk kenyamanan Anda.
        </p>
    </div>
    
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
        <div class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition">
            <i class="fas fa-swimming-pool text-3xl text-hotel-gold mb-3"></i>
            <h4 class="font-semibold text-hotel-dark">Kolam Renang</h4>
        </div>
        <div class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition">
            <i class="fas fa-utensils text-3xl text-hotel-gold mb-3"></i>
            <h4 class="font-semibold text-hotel-dark">Restoran</h4>
        </div>
        <div class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition">
            <i class="fas fa-spa text-3xl text-hotel-gold mb-3"></i>
            <h4 class="font-semibold text-hotel-dark">Spa</h4>
        </div>
        <div class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition">
            <i class="fas fa-dumbbell text-3xl text-hotel-gold mb-3"></i>
            <h4 class="font-semibold text-hotel-dark">Gym</h4>
        </div>
        <div class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition">
            <i class="fas fa-wifi text-3xl text-hotel-gold mb-3"></i>
            <h4 class="font-semibold text-hotel-dark">Free WiFi</h4>
        </div>
        <div class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition">
            <i class="fas fa-parking text-3xl text-hotel-gold mb-3"></i>
            <h4 class="font-semibold text-hotel-dark">Parkir</h4>
        </div>
    </div>
    
    <div class="text-center mt-8">
        <a href="{{ route('facilities.index') }}" class="inline-flex items-center text-hotel-gold hover:text-yellow-600 font-semibold">
            Lihat Semua Fasilitas <i class="fas fa-arrow-right ml-2"></i>
        </a>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-hotel-dark">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="font-display text-3xl md:text-4xl font-bold text-white mb-4">
            Siap untuk Menginap di <span class="text-hotel-gold">Grand Hotel</span>?
        </h2>
        <p class="text-gray-300 mb-8">
            Pesan sekarang dan dapatkan penawaran terbaik untuk pengalaman menginap yang tak terlupakan.
        </p>
        <a href="{{ route('reservations.create') }}" class="inline-flex items-center bg-hotel-gold text-white px-8 py-3 rounded-md text-lg font-semibold hover:bg-yellow-600 transition">
            <i class="fas fa-calendar-check mr-2"></i> Reservasi Sekarang
        </a>
    </div>
</section>
@endsection
