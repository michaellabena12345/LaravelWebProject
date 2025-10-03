@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="bg-white p-12 rounded-xl card text-center">
        <h1 class="text-6xl font-black text-pink-600 mb-4">Welcome to Scoop Delight!</h1>
        <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
            Where every scoop is a moment of pure, frozen bliss. We craft our ice cream with passion, using only the freshest ingredients to bring the most delightful flavors to your palate.
        </p>

        <a href="{{ route('products') }}" class="inline-block px-8 py-3 bg-pink-500 text-white text-lg font-semibold rounded-full shadow-lg hover:bg-pink-600 transition duration-300 transform hover:scale-105">
            See Our Flavors!
        </a>
        
    </div>
@endsection
