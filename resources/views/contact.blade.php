@extends('layouts.app')

@section('title', 'Kontak')
@section('meta_description', 'Hubungi Grand Hotel untuk informasi lebih lanjut tentang reservasi dan layanan kami. Kami siap membantu Anda.')

@section('content')
<!-- Page Header -->
<section class="bg-hotel-dark py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="font-display text-4xl font-bold text-white mb-4">
            Hubungi <span class="text-hotel-gold">Kami</span>
        </h1>
        <p class="text-gray-300 max-w-2xl mx-auto">
            Ada pertanyaan atau butuh bantuan? Tim kami siap membantu Anda 24/7. Silakan hubungi kami melalui form di bawah atau kunjungi langsung.
        </p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Form -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h2 class="font-display text-2xl font-bold text-hotel-dark mb-6">Kirim Pesan</h2>
                
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <div class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name ?? '') }}" required class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold @error('name') border-red-500 @enderror" placeholder="Nama Anda">
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email ?? '') }}" required class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold @error('email') border-red-500 @enderror" placeholder="email@example.com">
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subjek</label>
                            <input type="text" name="subject" id="subject" value="{{ old('subject') }}" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold" placeholder="Subjek pesan">
                        </div>
                        
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Pesan <span class="text-red-500">*</span></label>
                            <textarea name="message" id="message" rows="5" required class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold @error('message') border-red-500 @enderror" placeholder="Tulis pesan Anda di sini...">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <button type="submit" class="w-full bg-hotel-gold text-white py-3 rounded-md font-semibold hover:bg-yellow-600 transition">
                            <i class="fas fa-paper-plane mr-2"></i> Kirim Pesan
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Contact Info & Map -->
            <div class="space-y-8">
                <!-- Contact Info -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h2 class="font-display text-2xl font-bold text-hotel-dark mb-6">Informasi Kontak</h2>
                    
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-hotel-gold/10 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-hotel-gold text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-hotel-dark mb-1">Alamat</h4>
                                <p class="text-gray-600">Jl. Jend. Sudirman No. 123<br>Jakarta Pusat, DKI Jakarta 10110</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-hotel-gold/10 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                                <i class="fas fa-phone text-hotel-gold text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-hotel-dark mb-1">Telepon</h4>
                                <p class="text-gray-600">+62 21 1234 5678</p>
                                <p class="text-gray-600">+62 812 3456 7890 (WhatsApp)</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-hotel-gold/10 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                                <i class="fas fa-envelope text-hotel-gold text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-hotel-dark mb-1">Email</h4>
                                <p class="text-gray-600">info@grandhotel.com</p>
                                <p class="text-gray-600">reservasi@grandhotel.com</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-hotel-gold/10 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                                <i class="fas fa-clock text-hotel-gold text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-hotel-dark mb-1">Jam Operasional</h4>
                                <p class="text-gray-600">24 Jam (Front Desk)</p>
                                <p class="text-gray-600">Reservasi: 08:00 - 22:00 WIB</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Google Maps -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.3661089648994!2d106.82281661476882!3d-6.211254995497744!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e6534dc6c9%3A0x5e6b7df7c4c1c6b3!2sJl.%20Jend.%20Sudirman%2C%20Jakarta!5e0!3m2!1sid!2sid!4v1638426548927!5m2!1sid!2sid" 
                        width="100%" 
                        height="300" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy"
                        title="Lokasi Grand Hotel">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-16 bg-gray-100">
    <div class="max-w-4xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="font-display text-3xl font-bold text-hotel-dark mb-4">
                Pertanyaan <span class="text-hotel-gold">Umum</span>
            </h2>
        </div>
        
        <div class="space-y-4">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-hotel-dark mb-2">Bagaimana cara melakukan reservasi?</h3>
                <p class="text-gray-600">Anda dapat melakukan reservasi melalui website kami dengan membuat akun terlebih dahulu, lalu pilih kamar dan tanggal yang diinginkan.</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-hotel-dark mb-2">Berapa lama sebelum check-in saya bisa membatalkan reservasi?</h3>
                <p class="text-gray-600">Pembatalan gratis dapat dilakukan hingga 24 jam sebelum tanggal check-in. Pembatalan setelah itu akan dikenakan biaya sesuai ketentuan.</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-hotel-dark mb-2">Jam check-in dan check-out berapa?</h3>
                <p class="text-gray-600">Check-in mulai pukul 14:00 WIB dan check-out maksimal pukul 12:00 WIB. Late check-out dapat diatur dengan biaya tambahan.</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-hotel-dark mb-2">Apakah tersedia parkir?</h3>
                <p class="text-gray-600">Ya, kami menyediakan area parkir gratis untuk tamu hotel dengan kapasitas yang memadai dan keamanan 24 jam.</p>
            </div>
        </div>
    </div>
</section>
@endsection
