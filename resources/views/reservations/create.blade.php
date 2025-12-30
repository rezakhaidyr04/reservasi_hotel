@extends('layouts.app')

@section('title', 'Buat Reservasi')
@section('meta_description', 'Buat reservasi kamar hotel Anda di Grand Hotel. Proses pemesanan mudah dan cepat.')

@section('content')
<!-- Page Header -->
<section class="bg-hotel-dark py-12">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="font-display text-3xl font-bold text-white mb-2">
            Buat <span class="text-hotel-gold">Reservasi</span>
        </h1>
        <p class="text-gray-300">Lengkapi formulir di bawah untuk melakukan reservasi</p>
    </div>
</section>

<!-- Reservation Form -->
<section class="py-12 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4">
        <div class="bg-white rounded-lg shadow-lg p-8">
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ route('reservations.store') }}" method="POST">
                @csrf
                
                <!-- User Information -->
                <div class="mb-8">
                    <h2 class="font-display text-xl font-semibold text-hotel-dark mb-4 pb-2 border-b">
                        <i class="fas fa-user text-hotel-gold mr-2"></i> Informasi Tamu
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" value="{{ auth()->user()->name }}" class="w-full border border-gray-300 rounded-md px-4 py-2 bg-gray-100" disabled>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" value="{{ auth()->user()->email }}" class="w-full border border-gray-300 rounded-md px-4 py-2 bg-gray-100" disabled>
                        </div>
                        <div class="md:col-span-2">
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon <span class="text-red-500">*</span></label>
                            <input type="tel" name="phone" id="phone" value="{{ old('phone', auth()->user()->phone) }}" required class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold @error('phone') border-red-500 @enderror" placeholder="08xxxxxxxxxx">
                            @error('phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <!-- Reservation Details -->
                <div class="mb-8">
                    <h2 class="font-display text-xl font-semibold text-hotel-dark mb-4 pb-2 border-b">
                        <i class="fas fa-calendar-alt text-hotel-gold mr-2"></i> Detail Reservasi
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="room_id" class="block text-sm font-medium text-gray-700 mb-2">Pilih Kamar <span class="text-red-500">*</span></label>
                            <select name="room_id" id="room_id" required class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold @error('room_id') border-red-500 @enderror">
                                <option value="">-- Pilih Kamar --</option>
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}" 
                                            data-price="{{ $room->price }}" 
                                            data-capacity="{{ $room->capacity }}"
                                            {{ (old('room_id') == $room->id || ($selectedRoom && $selectedRoom->id == $room->id)) ? 'selected' : '' }}>
                                        {{ $room->name }} - Rp {{ number_format($room->price, 0, ',', '.') }}/malam (Max: {{ $room->capacity }} tamu)
                                    </option>
                                @endforeach
                            </select>
                            @error('room_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="guests" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Tamu <span class="text-red-500">*</span></label>
                            <select name="guests" id="guests" required class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold @error('guests') border-red-500 @enderror">
                                @for($i = 1; $i <= 6; $i++)
                                    <option value="{{ $i }}" {{ old('guests') == $i ? 'selected' : '' }}>{{ $i }} Tamu</option>
                                @endfor
                            </select>
                            @error('guests')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="check_in" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Check-in <span class="text-red-500">*</span></label>
                            <input type="date" name="check_in" id="check_in" value="{{ old('check_in', request('check_in')) }}" min="{{ date('Y-m-d') }}" required class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold @error('check_in') border-red-500 @enderror">
                            @error('check_in')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="check_out" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Check-out <span class="text-red-500">*</span></label>
                            <input type="date" name="check_out" id="check_out" value="{{ old('check_out', request('check_out')) }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold @error('check_out') border-red-500 @enderror">
                            @error('check_out')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label for="special_requests" class="block text-sm font-medium text-gray-700 mb-2">Permintaan Khusus (Opsional)</label>
                            <textarea name="special_requests" id="special_requests" rows="3" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold" placeholder="Contoh: Kamar di lantai tinggi, extra bed, dll.">{{ old('special_requests') }}</textarea>
                        </div>
                    </div>
                </div>
                
                <!-- Price Estimate -->
                <div class="bg-gray-50 rounded-lg p-6 mb-8">
                    <h3 class="font-display text-lg font-semibold text-hotel-dark mb-4">Estimasi Biaya</h3>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Harga per malam:</span>
                            <span id="price-per-night" class="font-semibold">Rp 0</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Jumlah malam:</span>
                            <span id="total-nights" class="font-semibold">0 malam</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t">
                            <span class="text-gray-800 font-semibold">Total:</span>
                            <span id="total-price" class="text-xl font-bold text-hotel-gold">Rp 0</span>
                        </div>
                    </div>
                </div>
                
                <!-- Terms -->
                <div class="mb-6">
                    <label class="flex items-start">
                        <input type="checkbox" required class="mt-1 mr-3 rounded border-gray-300 text-hotel-gold focus:ring-hotel-gold">
                        <span class="text-sm text-gray-600">
                            Saya menyetujui <a href="#" class="text-hotel-gold hover:underline">syarat dan ketentuan</a> yang berlaku. 
                            Pembatalan gratis dapat dilakukan maksimal 24 jam sebelum tanggal check-in.
                        </span>
                    </label>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" class="w-full bg-hotel-gold text-white py-3 rounded-md font-semibold hover:bg-yellow-600 transition">
                    <i class="fas fa-check mr-2"></i> Konfirmasi Reservasi
                </button>
            </form>
        </div>
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const roomSelect = document.getElementById('room_id');
        const checkInInput = document.getElementById('check_in');
        const checkOutInput = document.getElementById('check_out');
        const pricePerNightEl = document.getElementById('price-per-night');
        const totalNightsEl = document.getElementById('total-nights');
        const totalPriceEl = document.getElementById('total-price');
        
        function formatCurrency(amount) {
            return 'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }
        
        function calculatePrice() {
            const selectedOption = roomSelect.options[roomSelect.selectedIndex];
            const pricePerNight = selectedOption ? parseInt(selectedOption.dataset.price) || 0 : 0;
            
            const checkIn = new Date(checkInInput.value);
            const checkOut = new Date(checkOutInput.value);
            
            let nights = 0;
            if (checkInInput.value && checkOutInput.value && checkOut > checkIn) {
                nights = Math.ceil((checkOut - checkIn) / (1000 * 60 * 60 * 24));
            }
            
            const totalPrice = pricePerNight * nights;
            
            pricePerNightEl.textContent = formatCurrency(pricePerNight);
            totalNightsEl.textContent = nights + ' malam';
            totalPriceEl.textContent = formatCurrency(totalPrice);
        }
        
        // Update check-out min date when check-in changes
        checkInInput.addEventListener('change', function() {
            const checkInDate = new Date(this.value);
            checkInDate.setDate(checkInDate.getDate() + 1);
            checkOutInput.min = checkInDate.toISOString().split('T')[0];
            
            if (checkOutInput.value && new Date(checkOutInput.value) <= new Date(this.value)) {
                checkOutInput.value = checkInDate.toISOString().split('T')[0];
            }
            
            calculatePrice();
        });
        
        roomSelect.addEventListener('change', calculatePrice);
        checkOutInput.addEventListener('change', calculatePrice);
        
        // Initial calculation
        calculatePrice();
    });
</script>
@endpush
@endsection
