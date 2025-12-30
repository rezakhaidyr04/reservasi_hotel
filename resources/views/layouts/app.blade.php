<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Grand Hotel - Hotel bintang 5 dengan fasilitas premium dan lokasi strategis. Pesan kamar sekarang untuk pengalaman menginap terbaik.')">
    <meta name="keywords" content="hotel, reservasi hotel, penginapan, kamar hotel, Grand Hotel">
    <meta name="author" content="Grand Hotel">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Grand Hotel') - Pengalaman Menginap Terbaik</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'display': ['Playfair Display', 'serif'],
                        'sans': ['Inter', 'sans-serif'],
                    },
                    colors: {
                        'hotel': {
                            'gold': '#C9A227',
                            'dark': '#1a1a2e',
                            'light': '#f5f5f5',
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, rgba(26, 26, 46, 0.9) 0%, rgba(26, 26, 46, 0.7) 100%);
        }
    </style>
    
    @stack('styles')
</head>
<body class="font-sans bg-gray-50 min-h-screen flex flex-col">
    <!-- Navigation -->
    <nav class="bg-hotel-dark shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <!-- Logo -->
                    <a href="{{ route('home') }}" class="flex items-center">
                        <i class="fas fa-hotel text-hotel-gold text-2xl mr-2"></i>
                        <span class="font-display text-xl font-bold text-white">Grand<span class="text-hotel-gold">Hotel</span></span>
                    </a>
                </div>
                
                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-300 hover:text-hotel-gold transition {{ request()->routeIs('home') ? 'text-hotel-gold' : '' }}">
                        Home
                    </a>
                    <a href="{{ route('rooms.index') }}" class="text-gray-300 hover:text-hotel-gold transition {{ request()->routeIs('rooms.*') ? 'text-hotel-gold' : '' }}">
                        Kamar
                    </a>
                    <a href="{{ route('facilities.index') }}" class="text-gray-300 hover:text-hotel-gold transition {{ request()->routeIs('facilities.*') ? 'text-hotel-gold' : '' }}">
                        Fasilitas
                    </a>
                    <a href="{{ route('contact') }}" class="text-gray-300 hover:text-hotel-gold transition {{ request()->routeIs('contact') ? 'text-hotel-gold' : '' }}">
                        Kontak
                    </a>
                    
                    @auth
                        <a href="{{ route('reservations.index') }}" class="text-gray-300 hover:text-hotel-gold transition {{ request()->routeIs('reservations.*') ? 'text-hotel-gold' : '' }}">
                            Reservasi Saya
                        </a>
                        
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-300 hover:text-hotel-gold transition">
                                <i class="fas fa-cog mr-1"></i> Admin
                            </a>
                        @endif
                        
                        <div class="relative group">
                            <button class="flex items-center text-gray-300 hover:text-hotel-gold transition">
                                <i class="fas fa-user-circle mr-1"></i>
                                {{ auth()->user()->name }}
                                <i class="fas fa-chevron-down ml-1 text-xs"></i>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-300 hover:text-hotel-gold transition">Login</a>
                        <a href="{{ route('register') }}" class="bg-hotel-gold text-white px-4 py-2 rounded-md hover:bg-yellow-600 transition">
                            Daftar
                        </a>
                    @endauth
                </div>
                
                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="text-gray-300 hover:text-hotel-gold">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Navigation -->
        <div id="mobile-menu" class="hidden md:hidden bg-hotel-dark border-t border-gray-700">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="{{ route('home') }}" class="block px-3 py-2 text-gray-300 hover:text-hotel-gold">Home</a>
                <a href="{{ route('rooms.index') }}" class="block px-3 py-2 text-gray-300 hover:text-hotel-gold">Kamar</a>
                <a href="{{ route('facilities.index') }}" class="block px-3 py-2 text-gray-300 hover:text-hotel-gold">Fasilitas</a>
                <a href="{{ route('contact') }}" class="block px-3 py-2 text-gray-300 hover:text-hotel-gold">Kontak</a>
                
                @auth
                    <a href="{{ route('reservations.index') }}" class="block px-3 py-2 text-gray-300 hover:text-hotel-gold">Reservasi Saya</a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-gray-300 hover:text-hotel-gold">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left px-3 py-2 text-gray-300 hover:text-hotel-gold">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block px-3 py-2 text-gray-300 hover:text-hotel-gold">Login</a>
                    <a href="{{ route('register') }}" class="block px-3 py-2 text-hotel-gold">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>
    
    <!-- Flash Messages -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative max-w-7xl mx-auto mt-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
            <button class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif
    
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative max-w-7xl mx-auto mt-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
            <button class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif
    
    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>
    
    <!-- Footer -->
    <footer class="bg-hotel-dark text-gray-300 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- About -->
                <div>
                    <div class="flex items-center mb-4">
                        <i class="fas fa-hotel text-hotel-gold text-2xl mr-2"></i>
                        <span class="font-display text-xl font-bold text-white">Grand<span class="text-hotel-gold">Hotel</span></span>
                    </div>
                    <p class="text-sm">Hotel bintang 5 dengan fasilitas premium dan pelayanan terbaik untuk pengalaman menginap yang tak terlupakan.</p>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="font-display text-lg font-semibold text-white mb-4">Link Cepat</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-hotel-gold transition">Home</a></li>
                        <li><a href="{{ route('rooms.index') }}" class="hover:text-hotel-gold transition">Kamar</a></li>
                        <li><a href="{{ route('facilities.index') }}" class="hover:text-hotel-gold transition">Fasilitas</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-hotel-gold transition">Kontak</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div>
                    <h4 class="font-display text-lg font-semibold text-white mb-4">Hubungi Kami</h4>
                    <ul class="space-y-2 text-sm">
                        <li class="flex items-center">
                            <i class="fas fa-map-marker-alt w-5 text-hotel-gold"></i>
                            <span>Jl. Sudirman No. 123, Jakarta</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone w-5 text-hotel-gold"></i>
                            <span>+62 21 1234 5678</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope w-5 text-hotel-gold"></i>
                            <span>info@grandhotel.com</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Social Media -->
                <div>
                    <h4 class="font-display text-lg font-semibold text-white mb-4">Ikuti Kami</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-hotel-gold transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-hotel-gold transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-hotel-gold transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-hotel-gold transition">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-sm">
                <p>&copy; {{ date('Y') }} Grand Hotel. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
    
    @stack('scripts')
</body>
</html>
