<?php

namespace App\Http\Controllers;
use Illuminate\Routing\Controller;
use App\Models\About;

class AboutController extends Controller
{
    public function HalAbout()
    {
        $abouts = About::with('kampus')->get();
        return view('about',compact('abouts'));
    }
}
