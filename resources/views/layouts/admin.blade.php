<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Admin Grand Hotel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Inter', 'sans-serif'],
                    },
                    colors: {
                        'hotel': {
                            'gold': '#C9A227',
                            'dark': '#1a1a2e',
                        }
                    }
                }
            }
        }
    </script>
    @stack('styles')
</head>
<body class="font-sans bg-gray-100">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-hotel-dark text-white fixed h-full hidden lg:block">
            <div class="p-6 border-b border-gray-700">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center">
                    <i class="fas fa-hotel text-hotel-gold text-2xl mr-2"></i>
                    <span class="text-xl font-bold">Grand<span class="text-hotel-gold">Hotel</span></span>
                </a>
                <p class="text-gray-400 text-xs mt-1">Admin Panel</p>
            </div>
            
            <nav class="p-4">
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-hotel-gold text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                            <i class="fas fa-tachometer-alt w-5"></i>
                            <span class="ml-3">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.rooms.index') }}" class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.rooms.*') ? 'bg-hotel-gold text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                            <i class="fas fa-bed w-5"></i>
                            <span class="ml-3">Kamar</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.reservations.index') }}" class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.reservations.*') ? 'bg-hotel-gold text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                            <i class="fas fa-calendar-check w-5"></i>
                            <span class="ml-3">Reservasi</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.facilities.index') }}" class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.facilities.*') ? 'bg-hotel-gold text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                            <i class="fas fa-concierge-bell w-5"></i>
                            <span class="ml-3">Fasilitas</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.contacts.index') }}" class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.contacts.*') ? 'bg-hotel-gold text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                            <i class="fas fa-envelope w-5"></i>
                            <span class="ml-3">Pesan</span>
                            @php $unreadCount = \App\Models\Contact::unread()->count(); @endphp
                            @if($unreadCount > 0)
                                <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full">{{ $unreadCount }}</span>
                            @endif
                        </a>
                    </li>
                </ul>
                
                <div class="mt-8 pt-8 border-t border-gray-700">
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('home') }}" class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700 transition">
                                <i class="fas fa-external-link-alt w-5"></i>
                                <span class="ml-3">Lihat Website</span>
                            </a>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700 transition">
                                    <i class="fas fa-sign-out-alt w-5"></i>
                                    <span class="ml-3">Logout</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <div class="flex-1 lg:ml-64">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm sticky top-0 z-10">
                <div class="flex items-center justify-between px-6 py-4">
                    <div class="flex items-center">
                        <button id="sidebar-toggle" class="lg:hidden text-gray-600 mr-4">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <h1 class="text-xl font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                    </div>
                    <div class="flex items-center">
                        <span class="text-gray-600 mr-4">{{ auth()->user()->name }}</span>
                        <div class="w-10 h-10 bg-hotel-gold rounded-full flex items-center justify-center text-white font-bold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Flash Messages -->
            <div class="px-6 pt-4">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                        <button class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                        <button class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif
            </div>
            
            <!-- Page Content -->
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>
    
    <!-- Mobile Sidebar Overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden"></div>
    
    <!-- Mobile Sidebar -->
    <div id="mobile-sidebar" class="fixed inset-y-0 left-0 w-64 bg-hotel-dark text-white z-50 transform -translate-x-full transition-transform lg:hidden">
        <div class="p-6 border-b border-gray-700 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center">
                <i class="fas fa-hotel text-hotel-gold text-2xl mr-2"></i>
                <span class="text-xl font-bold">Grand<span class="text-hotel-gold">Hotel</span></span>
            </a>
            <button id="close-sidebar" class="text-gray-400">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <!-- Same nav as desktop -->
        <nav class="p-4">
            <ul class="space-y-2">
                <li><a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700"><i class="fas fa-tachometer-alt w-5"></i><span class="ml-3">Dashboard</span></a></li>
                <li><a href="{{ route('admin.rooms.index') }}" class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700"><i class="fas fa-bed w-5"></i><span class="ml-3">Kamar</span></a></li>
                <li><a href="{{ route('admin.reservations.index') }}" class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700"><i class="fas fa-calendar-check w-5"></i><span class="ml-3">Reservasi</span></a></li>
                <li><a href="{{ route('admin.facilities.index') }}" class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700"><i class="fas fa-concierge-bell w-5"></i><span class="ml-3">Fasilitas</span></a></li>
                <li><a href="{{ route('admin.contacts.index') }}" class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700"><i class="fas fa-envelope w-5"></i><span class="ml-3">Pesan</span></a></li>
            </ul>
        </nav>
    </div>
    
    <script>
        document.getElementById('sidebar-toggle').addEventListener('click', function() {
            document.getElementById('mobile-sidebar').classList.remove('-translate-x-full');
            document.getElementById('sidebar-overlay').classList.remove('hidden');
        });
        
        document.getElementById('close-sidebar').addEventListener('click', closeSidebar);
        document.getElementById('sidebar-overlay').addEventListener('click', closeSidebar);
        
        function closeSidebar() {
            document.getElementById('mobile-sidebar').classList.add('-translate-x-full');
            document.getElementById('sidebar-overlay').classList.add('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>
