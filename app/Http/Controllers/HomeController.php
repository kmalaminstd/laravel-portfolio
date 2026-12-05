<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\MyInfo;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\TechStack;

class HomeController extends Controller
{
    public function home()
    {
        $projects = Project::latest()
            ->where('status', true)
            ->with(['projectMedia.media', 'techStacks'])
            ->take(2)
            ->get();

        $techs = TechStack::all();
        $myinfo = MyInfo::with('media')->first();
        $experiences = Experience::published()->ordered()->get();
        $educations = Education::published()->ordered()->get();
        $certifications = Certification::published()->ordered()->get();
        $services = Service::published()->ordered()->get();
        $testimonials = Testimonial::published()->ordered()->take(6)->get();

        return view('home.index', compact(
            'projects',
            'techs',
            'myinfo',
            'experiences',
            'educations',
            'certifications',
            'services',
            'testimonials'
        ));
    }

    public function contact()
    {
        return view('home.contact');
    }

    public function projects()
    {
        $projects = Project::latest()
            ->where('status', true)
            ->with(['projectMedia.media', 'techStacks', 'category'])
            ->paginate(30);
        $categories = Category::get();

        return view('home.projects', compact('projects', 'categories'));
    }

    public function services()
    {
        $services = Service::published()->ordered()->get();

        return view('home.services', compact('services'));
    }
}
