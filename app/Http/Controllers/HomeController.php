<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Récupère les témoignages vedettes (is_featured = true)
        $featuredTestimonials = Testimonial::where('is_featured', true)->take(3)->get();

        // Récupère tous les témoignages si besoin (pour "voir plus")
        $testimonials = Testimonial::all();

        return view('pages.home', compact('featuredTestimonials', 'testimonials'));
    }
}