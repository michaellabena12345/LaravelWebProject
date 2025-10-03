@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <h1 class="text-4xl font-bold text-gray-800 mb-8 text-center">Our Irresistible Flavors</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        @foreach ($iceCreams as $product)
            <div class="bg-white p-6 rounded-xl card text-center border-t-4 border-pink-500 transform hover:scale-105 transition duration-300">
                <div class="text-5xl mb-4" role="img" aria-label="Ice Cream Icon">🍦</div>
                <h2 class="text-2xl font-semibold text-gray-900 mb-2">{{ $product['name'] }}</h2>
                <p class="text-gray-600">{{ $product['description'] }}</p>
                <button class="mt-4 px-4 py-1.5 bg-pink-400 text-white rounded-full text-sm hover:bg-pink-500">I want this!</button>
            </div>
        @endforeach
    </div>
@endsection
