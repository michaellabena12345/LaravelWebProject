@extends('layouts.app')

@section('title', 'Testimonials')

@section('content')
    <h1 class="text-4xl font-bold text-gray-800 mb-10 text-center">What Our Fans Are Saying</h1>

    <div class="space-y-6 max-w-4xl mx-auto">
        <!-- Testimonial 1 -->
        <div class="bg-white p-6 rounded-xl card border-l-4 border-yellow-500">
            <p class="text-lg italic text-gray-700">"The Salted Caramel Crunch is heaven in a pint. Seriously the best ice cream I have ever tasted—the texture is unbelievably smooth!"</p>
            <p class="mt-4 font-semibold text-pink-600">- Labena, John Michael</p>
        </div>

        <!-- Testimonial 2 -->
        <div class="bg-white p-6 rounded-xl card border-l-4 border-yellow-500">
            <p class="text-lg italic text-gray-700">"I tried the Mint Chip Fusion and it was perfectly balanced. Not too sweet, just the right amount of mint. A huge hit with my kids!"</p>
            <p class="mt-4 font-semibold text-pink-600">- Joneil, Hernandez</p>
        </div>

        <!-- Testimonial 3 -->
        <div class="bg-white p-6 rounded-xl card border-l-4 border-yellow-500">
            <p class="text-lg italic text-gray-700">"Finally, a strawberry ice cream that tastes like real strawberries. Scoop Delight is our new go-to for family treats."</p>
            <p class="mt-4 font-semibold text-pink-600">- carl Dela Druz</p>
        </div>
    </div>
@endsection
