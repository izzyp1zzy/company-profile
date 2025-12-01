<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Company Profile' }}</title>

    <!-- Tailwind CSS via Vite -->
    @vite('resources/css/app.css', 'resources/js/app.js')

    <!-- Heroicons untuk ikon admin -->
    <script src="https://unpkg.com/heroicons@2.0.16/dist/outline.js"></script>
</head>

<body class="min-h-screen flex flex-col font-sans bg-white text-gray-800">

    <!-- Header / Navbar -->
    <header class="bg-blue-600 text-white shadow fixed w-full top-0 left-0 z-50">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">

            <!-- Logo -->
            <a href="{{ route('home') }}" 
               class="text-xl font-bold transform transition duration-300 hover:scale-110">
               COUNTENG PAES
            </a>

            <!-- Hamburger (Mobile) -->
            <button id="navToggle" class="md:hidden text-white text-3xl focus:outline-none">
                ☰
            </button>

            <!-- Navigation Menu -->
            <nav id="navMenu" 
                 class="hidden md:flex space-x-6 items-center transition-all duration-300">

                <a href="{{ route('home') }}" 
                   class="nav-item">Home</a>

                <a href="{{ route('about') }}" 
                   class="nav-item">About</a>

                <a href="{{ route('products') }}" 
                   class="nav-item">Products</a>

                <a href="{{ route('processing') }}" 
                   class="nav-item">Processing</a>

                <a href="{{ route('gallery') }}" 
                   class="nav-item">Gallery</a>

                <a href="{{ route('contact') }}" 
                   class="nav-item">Contact</a>

                <!-- ADMIN ICON -->
                <a href="{{ route('admin.dashboard') }}" 
                   class="ml-4 flex items-center gap-1 hover:text-yellow-300 transition">

                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2">
                        <use href="#user-circle"></use>
                    </svg>
                    <span class="hidden md:inline">Admin</span>
                </a>
            </nav>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden bg-blue-500 md:hidden px-6 pb-4 space-y-2">
            <a href="{{ route('home') }}" class="mobile-item">Home</a>
            <a href="{{ route('about') }}" class="mobile-item">About</a>
            <a href="{{ route('products') }}" class="mobile-item">Products</a>
            <a href="{{ route('processing') }}" class="mobile-item">Processing</a>
            <a href="{{ route('gallery') }}" class="mobile-item">Gallery</a>
            <a href="{{ route('contact') }}" class="mobile-item">Contact</a>

            <!-- Admin di mobile -->
            <a href="{{ route('admin.dashboard') }}" class="mobile-item">Admin</a>
        </div>
    </header>

    <!-- Main Content (padding top untuk hindari ketutup header) -->
    <main class="flex-grow pt-[50px]">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-gray-200 py-8 mt-16">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <p>&copy; {{ date('Y') }} COUNTENG PAES. All rights reserved.</p>
        </div>
    </footer>

    <!-- JavaScript Show/Hide Mobile Menu -->
    <script>
        document.getElementById('navToggle').onclick = () => {
            document.getElementById('mobileMenu').classList.toggle('hidden');
        };
    </script>

    <!-- Custom CSS for underline animation -->
    <style>
        .nav-item {
            position: relative;
            padding-bottom: 3px;
        }
        .nav-item::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0%;
            height: 2px;
            background: white;
            transition: 0.3s;
            opacity: 0.7;
        }
        .nav-item:hover::after {
            width: 100%;
        }

        .mobile-item {
            display: block;
            padding: 8px 0;
            color: white;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }
    </style>

</body>
</html>
