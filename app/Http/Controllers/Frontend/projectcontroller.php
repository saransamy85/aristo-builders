<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class projectcontroller extends Controller
{
    //
    public function index()
    {
        $projects = [
            [
                'title' => 'Luxury Villa',
                'slug' => 'luxury-villa',
                'category' => 'Residential',
                'image' => 'images/projects/villa.jpg',
            ],
            [
                'title' => 'Commercial Building',
                'slug' => 'commercial-building',
                'category' => 'Commercial',
                'image' => 'images/projects/commercial.jpg',
            ],
        ];

        return view('frontend.projects', compact('projects'));
    }

    public function show($slug)
    {
        return view('frontend.project-details', compact('slug'));
    }
}
