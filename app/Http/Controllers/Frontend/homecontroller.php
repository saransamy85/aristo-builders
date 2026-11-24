<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class homecontroller extends Controller
{
    //
     public function index()
    {
        $services = [
            'Construction',
            'Architecture',
            'Real Estate',
            'Renovation',
            'Interior Design',
            'Project Management'
        ];

        
$projects = [
    [
        'title' => 'Luxury Villa',
        'slug' => 'luxury-villa',
        'category' => 'Residential',
        'image' => 'images/projects/villa.png',
    ],
    [
        'title' => 'Luxury Interior',
        'slug' => 'luxury-interior',
        'category' => 'Interior Design',
        'image' => 'images/projects/interior.png',
    ],
    [
        'title' => 'Commercial Building',
        'slug' => 'commercial-building',
        'category' => 'Commercial',
        'image' => 'images/projects/commercial.png',
    ],
    [
        'title' => 'Resort Architecture',
        'slug' => 'resort-architecture',
        'category' => 'Architecture',
        'image' => 'images/projects/resort.png',
    ],
    [
        'title' => 'Premium Lobby',
        'slug' => 'premium-lobby',
        'category' => 'Interior Design',
        'image' => 'images/projects/lobby.png',
    ],
    [
        'title' => 'Luxury Apartments',
        'slug' => 'luxury-apartments',
        'category' => 'Real Estate',
        'image' => 'images/projects/apartments.png',
    ],
];


        $stats = [
            'experience' => 15,
            'clients' => 200,
            'projects' => 100,
        ];

        return view('frontend.home', compact('services','projects','stats'));
    }
}
