@extends('layouts.app')

@section('title', 'Kamar')
@section('meta_description', 'Pilih dari berbagai tipe kamar mewah di Grand Hotel. Kamar nyaman dengan fasilitas lengkap dan harga terjangkau.')

@section('content')
<!-- Page Header -->
<section class="bg-hotel-dark py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="font-display text-4xl font-bold text-white mb-4">
            Kamar <span class="text-hotel-gold">Kami</span>
        </h1>
        <p class="text-gray-300 max-w-2xl mx-auto">
            Pilih dari berbagai tipe kamar yang dirancang untuk kenyamanan maksimal Anda. 
            Setiap kamar dilengkapi dengan fasilitas modern dan pemandangan yang indah.
        </p>
    </div>
</section>

<!-- Filter Section -->
<section class="bg-white shadow-md py-6">
    <div class="max-w-7xl mx-auto px-4">
        <form action="{{ route('rooms.index') }}" method="GET" class="flex flex-wrap gap-4 items-end">
            <div class="flex-1 min-w-[150px]">
                <label class="block text-sm font-medium text-gray-700 mb-1">Harga Min</label>
                <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Rp 0" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold">
            </div>
            <div class="flex-1 min-w-[150px]">
                <label class="block text-sm font-medium text-gray-700 mb-1">Harga Max</label>
                <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Rp 10.000.000" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold">
            </div>
            <div class="flex-1 min-w-[150px]">
                <label class="block text-sm font-medium text-gray-700 mb-1">Kapasitas</label>
                <select name="capacity" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold">
                    <option value="">Semua</option>
                    @for($i = 1; $i <= 6; $i++)
                        <option value="{{ $i }}" {{ request('capacity') == $i ? 'selected' : '' }}>{{ $i }}+ Tamu</option>
                    @endfor
                </select>
            </div>
            <div>
                <button type="submit" class="bg-hotel-gold text-white px-6 py-2 rounded-md hover:bg-yellow-600 transition">
                    <i class="fas fa-filter mr-2"></i> Filter
                </button>
            </div>
            @if(request()->hasAny(['min_price', 'max_price', 'capacity']))
                <div>
                    <a href="{{ route('rooms.index') }}" class="text-gray-500 hover:text-hotel-gold px-4 py-2">
                        <i class="fas fa-times mr-1"></i> Reset
                    </a>
                </div>
            @endif
        </form>
    </div>
</section>

<!-- Rooms List -->
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        @if($rooms->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($rooms as $room)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                        <div class="relative h-56 bg-cover bg-center" style="background-image: url('{{ $room->image ? Storage::url($room->image) : 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}');">
                            @if(!$room->is_available)
                                <div class="absolute top-4 right-4 bg-red-500 text-white px-3 py-1 rounded-full text-sm">
                                    Tidak Tersedia
                                </div>
                            @endif
                        </div>
                        <div class="p-6">
                            <h3 class="font-display text-xl font-semibold text-hotel-dark mb-2">{{ $room->name }}</h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $room->description }}</p>
                            
                            <!-- Room Features -->
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="inline-flex items-center text-sm text-gray-500 bg-gray-100 px-2 py-1 rounded">
                                    <i class="fas fa-user-friends mr-1"></i> {{ $room->capacity }} Tamu
                                </span>
                                @if($room->facilities)
                                    @foreach(array_slice($room->facilities ?? [], 0, 2) as $facility)
                                        <span class="inline-flex items-center text-sm text-gray-500 bg-gray-100 px-2 py-1 rounded">
                                            {{ $facility }}
                                        </span>
                                    @endforeach
                                @endif
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-hotel-gold text-2xl font-bold">Rp {{ number_format($room->price, 0, ',', '.') }}</span>
                                    <span class="text-gray-500 text-sm">/malam</span>
                                </div>
                                <div class="flex gap-2">
                                    <a href="{{ route('rooms.show', $room) }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 transition">
                                        Detail
                                    </a>
                                    @if($room->is_available)
                                        <a href="{{ route('reservations.create', ['room_id' => $room->id]) }}" class="bg-hotel-gold text-white px-4 py-2 rounded-md hover:bg-yellow-600 transition">
                                            Pesan
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="mt-8">
                {{ $rooms->withQueryString()->links() }}
            </div>
        @else
            <div class="text-center py-16">
                <i class="fas fa-bed text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">Tidak ada kamar ditemukan</h3>
                <p class="text-gray-500">Coba ubah filter pencarian Anda</p>
            </div>
        @endif
    </div>
</section>
@endsection
