<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Subscriber;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    /**
     * Display analytics dashboard.
     */
    public function index()
    {
        // Overall stats
        $stats = [
            'total_projects' => Project::count(),
            'published_projects' => Project::where('status', true)->count(),
            'draft_projects' => Project::where('status', false)->count(),
            'total_articles' => Article::count(),
            'published_articles' => Article::where('is_published', true)->count(),
            'draft_articles' => Article::where('is_published', false)->count(),
            'total_messages' => Contact::count(),
            'unread_messages' => Contact::where('is_read', false)->count(),
            'total_subscribers' => Subscriber::count(),
        ];

        // Monthly articles for chart (last 12 months)
        $articlesByMonth = Article::select(
            DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
            DB::raw('count(*) as count')
        )
        ->where('created_at', '>=', now()->subMonths(11))
        ->groupBy('month')
        ->orderBy('month')
        ->get()
        ->keyBy('month');

        $months = [];
        $articleCounts = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i)->format('Y-m');
            $months[] = now()->subMonths($i)->format('M Y');
            $articleCounts[] = $articlesByMonth->get($month)->count ?? 0;
        }

        // Monthly subscribers for chart
        $subscribersByMonth = Subscriber::select(
            DB::raw('DATE_FORMAT(subscribed_at, "%Y-%m") as month'),
            DB::raw('count(*) as count')
        )
        ->where('subscribed_at', '>=', now()->subMonths(11))
        ->groupBy('month')
        ->orderBy('month')
        ->get()
        ->keyBy('month');

        $subscriberCounts = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i)->format('Y-m');
            $subscriberCounts[] = $subscribersByMonth->get($month)->count ?? 0;
        }

        // Monthly messages for chart
        $messagesByMonth = Contact::select(
            DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
            DB::raw('count(*) as count')
        )
        ->where('created_at', '>=', now()->subMonths(11))
        ->groupBy('month')
        ->orderBy('month')
        ->get()
        ->keyBy('month');

        $messageCounts = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i)->format('Y-m');
            $messageCounts[] = $messagesByMonth->get($month)->count ?? 0;
        }

        // Projects by category
        $projectsByCategory = Project::with('category')
            ->get()
            ->groupBy(fn ($project) => $project->category ? $project->category->name : 'Uncategorized')
            ->map->count()
            ->sortDesc()
            ->take(8);

        // Top articles by view (if views column exists, otherwise by recent)
        $topArticles = Article::where('is_published', true)
            ->latest('published_at')
            ->take(5)
            ->get(['title', 'slug', 'published_at', 'view_count']);

        // Recent activity
        $recentActivity = collect()
            ->merge(Project::latest()->take(5)->get(['title', 'created_at'])->map(fn($p) => [
                'type' => 'project',
                'title' => $p->title,
                'date' => $p->created_at,
                'icon' => 'ph-folder-notch',
                'color' => 'primary',
            ]))
            ->merge(Article::latest()->take(5)->get(['title', 'created_at'])->map(fn($a) => [
                'type' => 'article',
                'title' => $a->title,
                'date' => $a->created_at,
                'icon' => 'ph-article',
                'color' => 'success',
            ]))
            ->merge(Contact::latest()->take(5)->get(['name', 'created_at'])->map(fn($c) => [
                'type' => 'message',
                'title' => 'Message from ' . $c->name,
                'date' => $c->created_at,
                'icon' => 'ph-envelope-simple',
                'color' => 'warning',
            ]))
            ->merge(Subscriber::latest()->take(5)->get(['email', 'subscribed_at'])->map(fn($s) => [
                'type' => 'subscriber',
                'title' => 'New subscriber: ' . $s->email,
                'date' => $s->subscribed_at ?? $s->created_at,
                'icon' => 'ph-users',
                'color' => 'info',
            ]))
            ->sortByDesc('date')
            ->take(10)
            ->values();

        return view('admin.analytics', [
            'stats' => $stats,
            'months' => $months,
            'articleCounts' => $articleCounts,
            'subscriberCounts' => $subscriberCounts,
            'messageCounts' => $messageCounts,
            'projectsByCategory' => $projectsByCategory,
            'topArticles' => $topArticles,
            'recentActivity' => $recentActivity,
            'pageTitle' => 'Analytics',
            'breadcrumbs' => [['label' => 'Resources'], ['label' => 'Analytics']],
        ]);
    }
}