<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Job;


class HomeController extends Controller
{
    public function index(){
         $categories = Category::where('status', 1)
        ->withCount(['jobs' => function($query){
            $query->where('status', 1); // only active jobs
        }])
        ->orderBy('name', 'ASC')
        ->take(9)
        ->get();

        $featuredJobs = Job::where('status', 1)->orderBy('created_at', 'DESC')->where('isFeatured', 1)->take(6)->get();
        $latestJobs = Job::where('status', 1)->orderBy('created_at', 'DESC')->take(6)->get();

        return view('front.home', [
            'categories' => $categories,
            'featuredJobs' => $featuredJobs,
            'latestJobs' => $latestJobs
        ]);
    }
}
