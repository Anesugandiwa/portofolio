<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;


class PagesController extends Controller
{
    public function index(){
        $featuredProjects = Project::latest()->take(3)->get();

        return view('welcome', compact('featuredProjects'));
    }
    public function about(){
        return view('about');
    }

//    public function projects_details()
//    {
//        return view('projects_details');
//
//    }

    public function blog(){
        return view('blog');
    }
}
