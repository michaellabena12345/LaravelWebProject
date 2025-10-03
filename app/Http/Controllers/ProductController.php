<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display the main Home page (URL: /).
     * The index method is typically used for the main landing page.
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        return view('home');
    }

    /**
     * Display the Products page (URL: /products).
     * @return \Illuminate\Contracts\View\View
     */
    public function products()
    {
        // Example data to pass to the view
        $iceCreams = [
            ['name' => 'Vanilla Dream', 'description' => 'Classic, creamy vanilla made with real beans.'],
            ['name' => 'Strawberry Swirl', 'description' => 'Sweet strawberries layered in fresh cream.'],
            ['name' => 'Mint Chip Fusion', 'description' => 'Cool mint with dark chocolate chips.'],
            ['name' => 'Salted Caramel Crunch', 'description' => 'Perfect blend of sweet and salty caramel.'],
        ];

        return view('products', compact('iceCreams'));
    }

    /**
     * Display the Testimonials page (URL: /testimonials).
     * @return \Illuminate\Contracts\View\View
     */
    public function testimonials()
    {
        return view('testimonials');
    }

    /**
     * Display the Contact Us page (URL: /contact).
     * @return \Illuminate\Contracts\View\View
     */
    public function contact()
    {
        return view('contact');
    }
}
