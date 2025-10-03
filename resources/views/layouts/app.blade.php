<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ice Cream Delight | @yield('title')</title>
    <!-- Load Tailwind CSS via CDN for modern styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom styles for a nicer look */
        body { font-family: 'Inter', sans-serif; background-color: #f7f7f7; }
        .nav-link { transition: color 0.2s, background-color 0.2s; }
        .nav-link:hover { color: #f97316; /* Tailwind orange-600 */ }
        .active-link { font-weight: 700; color: #f97316; }
        .card { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.06); }
    </style>
</head>
<body>

    <!-- Navigation Bar -->
    <nav class="bg-white card sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo/Brand Name -->
                <div class="flex-shrink-0">
                    <a href="{{ route('home') }}" class="text-2xl font-extrabold text-pink-600 tracking-wider">
                        SCOOP <span class="text-gray-900">DELIGHT</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="flex space-x-6">
                    <a href="home" class="nav-link text-gray-700 hover:text-pink-600 {{ request()->routeIs('home') ? 'active-link' : '' }}">Home</a>
                    <a href="products" class="nav-link text-gray-700 hover:text-pink-600 {{ request()->routeIs('products') ? 'active-link' : '' }}">Products</a>
                    <a href="testimonials" class="nav-link text-gray-700 hover:text-pink-600 {{ request()->routeIs('testimonials') ? 'active-link' : '' }}">Testimonials</a>
                    <a href="contact" class="nav-link text-gray-700 hover:text-pink-600 {{ request()->routeIs('contact') ? 'active-link' : '' }}">Contact Us</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white p-6 mt-12">
        <div class="max-w-7xl mx-auto text-center">
            &copy; {{ date('Y') }} Scoop Delight Ice Cream Co. | All Rights Reserved.
        </div>
    </footer>

</body>
</html>
