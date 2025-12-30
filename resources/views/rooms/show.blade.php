@extends('layouts.app')

@section('title', $room->name)
@section('meta_description', Str::limit($room->description, 160))

@section('content')
<!-- Breadcrumb -->
<section class="bg-gray-100 py-4">
    <div class="max-w-7xl mx-auto px-4">
        <nav class="text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-hotel-gold">Home</a>
            <span class="mx-2 text-gray-400">/</span>
            <a href="{{ route('rooms.index') }}" class="text-gray-500 hover:text-hotel-gold">Kamar</a>
            <span class="mx-2 text-gray-400">/</span>
            <span class="text-hotel-dark">{{ $room->name }}</span>
        </nav>
    </div>
</section>

<!-- Room Details -->
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Room Image & Info -->
            <div class="lg:col-span-2">
                <!-- Main Image -->
                <div class="rounded-lg overflow-hidden shadow-lg mb-6">
                    <img src="{{ $room->image ? Storage::url($room->image) : 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80' }}" 
                         alt="{{ $room->name }}" 
                         class="w-full h-96 object-cover">
                </div>
                
                <!-- Room Info -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h1 class="font-display text-3xl font-bold text-hotel-dark mb-4">{{ $room->name }}</h1>
                    
                    <!-- Quick Info -->
                    <div class="flex flex-wrap gap-4 mb-6 pb-6 border-b">
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-user-friends text-hotel-gold mr-2"></i>
                            <span>Kapasitas: {{ $room->capacity }} Tamu</span>
                        </div>
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-ruler-combined text-hotel-gold mr-2"></i>
                            <span>45 m²</span>
                        </div>
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-bed text-hotel-gold mr-2"></i>
                            <span>King Size Bed</span>
                        </div>
                    </div>
                    
                    <!-- Description -->
                    <div class="mb-6">
                        <h2 class="font-display text-xl font-semibold text-hotel-dark mb-3">Deskripsi</h2>
                        <p class="text-gray-600 leading-relaxed">{{ $room->description }}</p>
                    </div>
                    
                    <!-- Facilities -->
                    @if($room->facilities && count($room->facilities) > 0)
                        <div>
                            <h2 class="font-display text-xl font-semibold text-hotel-dark mb-3">Fasilitas Kamar</h2>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                @foreach($room->facilities as $facility)
                                    <div class="flex items-center text-gray-600">
                                        <i class="fas fa-check text-green-500 mr-2"></i>
                                        <span>{{ $facility }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Booking Card -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-lg p-6 sticky top-24">
                    <div class="text-center mb-6 pb-6 border-b">
                        <span class="text-3xl font-bold text-hotel-gold">Rp {{ number_format($room->price, 0, ',', '.') }}</span>
                        <span class="text-gray-500">/malam</span>
                    </div>
                    
                    @if($room->is_available)
                        <a href="{{ route('reservations.create', ['room_id' => $room->id]) }}" class="block w-full bg-hotel-gold text-white text-center py-3 rounded-md font-semibold hover:bg-yellow-600 transition mb-4">
                            <i class="fas fa-calendar-check mr-2"></i> Reservasi Sekarang
                        </a>
                    @else
                        <button disabled class="block w-full bg-gray-300 text-gray-500 text-center py-3 rounded-md font-semibold cursor-not-allowed mb-4">
                            <i class="fas fa-times-circle mr-2"></i> Tidak Tersedia
                        </button>
                    @endif
                    
                    <!-- Room Highlights -->
                    <div class="space-y-3 text-sm text-gray-600">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span>Pembatalan gratis 24 jam sebelum check-in</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span>Sarapan gratis untuk 2 orang</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span>WiFi gratis kecepatan tinggi</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span>Late check-out hingga 14:00</span>
                        </div>
                    </div>
                    
                    <!-- Contact -->
                    <div class="mt-6 pt-6 border-t text-center">
                        <p class="text-gray-500 text-sm mb-2">Ada pertanyaan?</p>
                        <a href="{{ route('contact') }}" class="text-hotel-gold hover:text-yellow-600 font-semibold">
                            <i class="fas fa-headset mr-1"></i> Hubungi Kami
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
