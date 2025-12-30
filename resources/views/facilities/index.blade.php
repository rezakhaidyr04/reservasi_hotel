@extends('layouts.app')

@section('title', 'Fasilitas')
@section('meta_description', 'Nikmati berbagai fasilitas premium di Grand Hotel. Kolam renang, spa, gym, restoran, dan layanan premium lainnya.')

@section('content')
<!-- Page Header -->
<section class="bg-hotel-dark py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="font-display text-4xl font-bold text-white mb-4">
            Fasilitas <span class="text-hotel-gold">Kami</span>
        </h1>
        <p class="text-gray-300 max-w-2xl mx-auto">
            Nikmati berbagai fasilitas premium yang kami sediakan untuk kenyamanan dan kepuasan Anda selama menginap.
        </p>
    </div>
</section>

<!-- Facilities List -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4">
        @if($facilities->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($facilities as $facility)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition group">
                        <div class="h-56 bg-cover bg-center relative overflow-hidden" style="background-image: url('{{ $facility->image ? Storage::url($facility->image) : 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}');">
                            <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition"></div>
                            @if($facility->icon)
                                <div class="absolute top-4 left-4 w-12 h-12 bg-hotel-gold rounded-full flex items-center justify-center">
                                    <i class="fas fa-{{ $facility->icon }} text-white text-xl"></i>
                                </div>
                            @endif
                        </div>
                        <div class="p-6">
                            <h3 class="font-display text-xl font-semibold text-hotel-dark mb-2">{{ $facility->name }}</h3>
                            <p class="text-gray-600">{{ $facility->description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <i class="fas fa-concierge-bell text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">Belum ada fasilitas</h3>
                <p class="text-gray-500">Data fasilitas sedang dipersiapkan</p>
            </div>
        @endif
    </div>
</section>

<!-- Additional Services -->
<section class="py-16 bg-gray-100">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="font-display text-3xl font-bold text-hotel-dark mb-4">
                Layanan <span class="text-hotel-gold">Tambahan</span>
            </h2>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition">
                <i class="fas fa-concierge-bell text-3xl text-hotel-gold mb-3"></i>
                <h4 class="font-semibold text-hotel-dark mb-1">Concierge 24 Jam</h4>
                <p class="text-gray-500 text-sm">Layanan personal sepanjang waktu</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition">
                <i class="fas fa-shuttle-van text-3xl text-hotel-gold mb-3"></i>
                <h4 class="font-semibold text-hotel-dark mb-1">Airport Shuttle</h4>
                <p class="text-gray-500 text-sm">Antar jemput bandara</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition">
                <i class="fas fa-broom text-3xl text-hotel-gold mb-3"></i>
                <h4 class="font-semibold text-hotel-dark mb-1">Laundry</h4>
                <p class="text-gray-500 text-sm">Layanan cuci & setrika</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition">
                <i class="fas fa-car text-3xl text-hotel-gold mb-3"></i>
                <h4 class="font-semibold text-hotel-dark mb-1">Rental Mobil</h4>
                <p class="text-gray-500 text-sm">Sewa mobil dengan sopir</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition">
                <i class="fas fa-baby text-3xl text-hotel-gold mb-3"></i>
                <h4 class="font-semibold text-hotel-dark mb-1">Babysitting</h4>
                <p class="text-gray-500 text-sm">Layanan pengasuh anak</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition">
                <i class="fas fa-briefcase text-3xl text-hotel-gold mb-3"></i>
                <h4 class="font-semibold text-hotel-dark mb-1">Business Center</h4>
                <p class="text-gray-500 text-sm">Ruang kerja & meeting</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition">
                <i class="fas fa-utensils text-3xl text-hotel-gold mb-3"></i>
                <h4 class="font-semibold text-hotel-dark mb-1">Room Service</h4>
                <p class="text-gray-500 text-sm">Layanan kamar 24 jam</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition">
                <i class="fas fa-wheelchair text-3xl text-hotel-gold mb-3"></i>
                <h4 class="font-semibold text-hotel-dark mb-1">Akses Difabel</h4>
                <p class="text-gray-500 text-sm">Fasilitas ramah disabilitas</p>
            </div>
        </div>
    </div>
</section>
@endsection
