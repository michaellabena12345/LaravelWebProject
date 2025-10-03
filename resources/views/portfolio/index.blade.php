@extends('layouts.app')

@section('title', 'All-in-One')

@section('content')

    <!-- 1. HOME SECTION -->
    <section id="home" class="scroll-mt-20">
        <div class="bg-white p-12 rounded-xl card text-center">
            <h1 class="text-6xl font-black text-pink-600 mb-4">Welcome to Scoop Delight!</h1>
            <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
                Where every scoop is a moment of pure, frozen bliss. We craft our ice cream with passion, using only the freshest ingredients to bring the most delightful flavors to your palate.
            </p>

            <a href="#products" class="inline-block px-8 py-3 bg-pink-500 text-white text-lg font-semibold rounded-full shadow-lg hover:bg-pink-600 transition duration-300 transform hover:scale-105">
                See Our Flavors!
            </a>
            <div class="mt-8 text-8xl" role="img" aria-label="Ice Cream Cone">🍦</div>
        </div>
    </section>

    <!-- 2. PRODUCTS SECTION -->
    <section id="products" class="scroll-mt-20 pt-8">
        <h2 class="text-4xl font-bold text-gray-800 mb-8 text-center">Our Irresistible Flavors</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            {{-- Data passed from the index method in the ProductController --}}
            @foreach ($iceCreams as $product)
                <div class="bg-white p-6 rounded-xl card text-center border-t-4 border-pink-500 transform hover:scale-105 transition duration-300">
                    <div class="text-5xl mb-4" role="img" aria-label="Ice Cream Icon">🍨</div>
                    <h3 class="text-2xl font-semibold text-gray-900 mb-2">{{ $product['name'] }}</h3>
                    <p class="text-gray-600">{{ $product['description'] }}</p>
                    <button class="mt-4 px-4 py-1.5 bg-pink-400 text-white rounded-full text-sm hover:bg-pink-500">I want this!</button>
                </div>
            @endforeach
        </div>
    </section>

    <!-- 3. TESTIMONIALS SECTION -->
    <section id="testimonials" class="scroll-mt-20 pt-8">
        <h2 class="text-4xl font-bold text-gray-800 mb-10 text-center">What Our Fans Are Saying</h2>

        <div class="space-y-6 max-w-4xl mx-auto">
            <!-- Testimonial 1 -->
            <div class="bg-white p-6 rounded-xl card border-l-4 border-yellow-500">
                <p class="text-lg italic text-gray-700">"The Salted Caramel Crunch is heaven in a pint. Seriously the best ice cream I have ever tasted—the texture is unbelievably smooth!"</p>
                <p class="mt-4 font-semibold text-pink-600">- Jessica L., Chicago</p>
            </div>

            <!-- Testimonial 2 -->
            <div class="bg-white p-6 rounded-xl card border-l-4 border-yellow-500">
                <p class="text-lg italic text-gray-700">"I tried the Mint Chip Fusion and it was perfectly balanced. Not too sweet, just the right amount of mint. A huge hit with my kids!"</p>
                <p class="mt-4 font-semibold text-pink-600">- Mark S., Seattle</p>
            </div>
        </div>
    </section>

    <!-- 4. CONTACT US SECTION (from the file you selected) -->
    <section id="contact" class="scroll-mt-20 pt-8">
        <div class="bg-white p-10 rounded-xl card max-w-xl mx-auto">
            <h2 class="text-4xl font-bold text-gray-800 mb-8 text-center">Get In Touch</h2>
            <p class="text-center text-gray-600 mb-8">Have a question about our flavors or want to inquire about catering? Drop us a message!</p>

            <!-- Simple Contact Form Mockup -->
            <form class="space-y-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Your Name</label>
                    <input type="text" id="name" name="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 border focus:border-pink-500 focus:ring-pink-500">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                    <input type="email" id="email" name="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 border focus:border-pink-500 focus:ring-pink-500">
                </div>
                <div>
                    <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
                    <textarea id="message" name="message" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 border focus:border-pink-500 focus:ring-pink-500"></textarea>
                </div>
                <button type="submit" class="w-full py-2 px-4 bg-pink-600 text-white font-semibold rounded-lg hover:bg-pink-700 transition duration-300">
                    Send Message
                </button>
            </form>
        </div>
    </section>

@endsection
