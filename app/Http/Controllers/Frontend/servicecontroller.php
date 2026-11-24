<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class servicecontroller extends Controller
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

        return view('frontend.services', compact('services'));
    }
}
