@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
    <div class="bg-white p-10 rounded-xl card max-w-xl mx-auto">
        <h1 class="text-4xl font-bold text-gray-800 mb-8 text-center">Get In Touch</h1>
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
@endsection
