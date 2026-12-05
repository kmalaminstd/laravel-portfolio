<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\MyInfo;
use App\Models\Project;
use App\Models\TechStack;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalProjects = Project::count();
        $publishedProjects = Project::where('status', true)->count();
        $draftProjects = Project::where('status', false)->count();
        $totalMessages = Contact::count();
        $unreadMessages = Contact::where('is_read', false)->count();
        $totalTechStacks = TechStack::count();
        $totalCategories = Category::count();

        $recentProjects = Project::with(['category', 'projectMedia.media'])
            ->latest()
            ->take(5)
            ->get();

        $recentMessages = Contact::latest()
            ->take(5)
            ->get();

        $pageTitle = 'Dashboard';
        $breadcrumbs = [
            ['label' => 'Dashboard'],
        ];

        return view('admin.index', compact(
            'totalProjects',
            'publishedProjects',
            'draftProjects',
            'totalMessages',
            'unreadMessages',
            'totalTechStacks',
            'totalCategories',
            'recentProjects',
            'recentMessages',
            'pageTitle',
            'breadcrumbs'
        ));
    }

    public function project(Request $request)
    {
        $techStacks = TechStack::latest()->get();
        $categories = Category::latest()->get();

        $query = Project::query()
            ->with(['category', 'projectMedia.media', 'techStacks', 'challenge', 'feature', 'process'])
            ->latest();

        if ($search = trim((string) $request->get('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('client', 'like', "%{$search}%")
                    ->orWhere('short_summary', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'published') {
                $query->where('status', true);
            } elseif ($request->status === 'draft') {
                $query->where('status', false);
            }
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $projects = $query->paginate(30)->withQueryString();

        $publishedCount = Project::where('status', true)->count();
        $draftCount = Project::where('status', false)->count();

        $pageTitle = 'Projects';
        $breadcrumbs = [
            ['label' => 'Projects'],
        ];

        return view('admin.projects', compact(
            'techStacks',
            'categories',
            'projects',
            'publishedCount',
            'draftCount',
            'pageTitle',
            'breadcrumbs'
        ));
    }

    public function category()
    {
        $categories = Category::latest()->get();

        $pageTitle = 'Categories';
        $breadcrumbs = [
            ['label' => 'Categories'],
        ];

        return view('admin.category', compact('categories', 'pageTitle', 'breadcrumbs'));
    }

    public function seo()
    {
        $seo = \App\Models\SeoSettings::with('media')->first();

        $pageTitle = 'SEO Settings';
        $breadcrumbs = [
            ['label' => 'Settings', 'url' => url('/admin/general')],
            ['label' => 'SEO Settings'],
        ];

        return view('admin.seo', compact('seo', 'pageTitle', 'breadcrumbs'));
    }

    public function techStack()
    {
        $techStacks = TechStack::latest()->get();

        $pageTitle = 'Tech Stack';
        $breadcrumbs = [
            ['label' => 'Tech Stack'],
        ];

        return view('admin.tech-stack', compact('techStacks', 'pageTitle', 'breadcrumbs'));
    }

    public function messages(Request $request)
    {
        $query = Contact::query()->latest();

        if ($request->get('filter') === 'unread') {
            $query->where('is_read', false);
        } elseif ($request->get('filter') === 'read') {
            $query->where('is_read', true);
        }

        if ($search = trim((string) $request->get('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $messages = $query->paginate(20)->withQueryString();
        $totalMessages = Contact::count();
        $unreadMessages = Contact::where('is_read', false)->count();

        $pageTitle = 'Messages';
        $breadcrumbs = [
            ['label' => 'Messages'],
        ];

        return view('admin.messages', compact(
            'messages',
            'totalMessages',
            'unreadMessages',
            'pageTitle',
            'breadcrumbs'
        ));
    }

    public function general()
    {
        $myinfos = MyInfo::with('media')->first();

        $pageTitle = 'General Settings';
        $breadcrumbs = [
            ['label' => 'Settings', 'url' => url('/admin/general')],
            ['label' => 'General'],
        ];

        return view('admin.general', compact('myinfos', 'pageTitle', 'breadcrumbs'));
    }
}
