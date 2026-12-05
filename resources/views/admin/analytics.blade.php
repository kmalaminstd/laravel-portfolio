@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>Analytics</h1>
        <p>Dashboard overview and insights</p>
    </div>
</div>

{{-- Stats Cards --}}
<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="admin-card stat-card h-100">
            <div class="stat-icon primary"><i class="ph ph-folder-notch"></i></div>
            <div class="stat-content">
                <div class="stat-value">{{ number_format($stats['total_projects']) }}</div>
                <div class="stat-label">Total Projects</div>
            </div>
            <div class="stat-trend">
                <span class="text-success">{{ $stats['published_projects'] }} published</span>
                <span class="text-muted ms-2">{{ $stats['draft_projects'] }} drafts</span>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="admin-card stat-card h-100">
            <div class="stat-icon success"><i class="ph ph-article"></i></div>
            <div class="stat-content">
                <div class="stat-value">{{ number_format($stats['total_articles']) }}</div>
                <div class="stat-label">Total Articles</div>
            </div>
            <div class="stat-trend">
                <span class="text-success">{{ $stats['published_articles'] }} published</span>
                <span class="text-muted ms-2">{{ $stats['draft_articles'] }} drafts</span>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="admin-card stat-card h-100">
            <div class="stat-icon warning"><i class="ph ph-envelope-simple"></i></div>
            <div class="stat-content">
                <div class="stat-value">{{ number_format($stats['total_messages']) }}</div>
                <div class="stat-label">Messages</div>
            </div>
            <div class="stat-trend">
                <span class="text-danger">{{ $stats['unread_messages'] }} unread</span>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="admin-card stat-card h-100">
            <div class="stat-icon info"><i class="ph ph-users"></i></div>
            <div class="stat-content">
                <div class="stat-value">{{ number_format($stats['total_subscribers']) }}</div>
                <div class="stat-label">Subscribers</div>
            </div>
            <div class="stat-trend">
                <span class="text-success">Growing</span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Charts Row --}}
    <div class="col-xl-8">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Content & Engagement Trends</h2>
            </div>
            <div class="admin-card-body">
                <div class="chart-tabs mb-3" role="tablist">
                    <button class="btn btn-sm btn-outline-secondary active" data-bs-toggle="tab" data-bs-target="#chartArticles" role="tab">Articles</button>
                    <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tab" data-bs-target="#chartSubscribers" role="tab">Subscribers</button>
                    <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tab" data-bs-target="#chartMessages" role="tab">Messages</button>
                </div>
                <div class="tab-content" style="height: 350px;">
                    <div class="tab-pane fade show active" id="chartArticles" role="tabpanel">
                        <canvas id="articlesChart"></canvas>
                    </div>
                    <div class="tab-pane fade" id="chartSubscribers" role="tabpanel">
                        <canvas id="subscribersChart"></canvas>
                    </div>
                    <div class="tab-pane fade" id="chartMessages" role="tabpanel">
                        <canvas id="messagesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Projects by Category</h2>
            </div>
            <div class="admin-card-body">
                <canvas id="categoryChart" style="max-height: 350px;"></canvas>
            </div>
        </div>
    </div>

    {{-- Top Articles & Recent Activity --}}
    <div class="col-xl-6">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Top Articles</h2>
            </div>
            <div class="admin-card-body p-0">
                @if($topArticles->isEmpty())
                    <x-admin.empty-state
                        icon="ph-article"
                        title="No published articles"
                        description="Publish articles to see them here."
                    />
                @else
                    <div class="table-responsive">
                        <table class="table table-admin align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Published</th>
                                    <th>Views</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topArticles as $article)
                                    <tr>
                                        <td>
                                            <a href="{{ url('/article/' . $article->slug) }}" target="_blank" class="fw-medium">{{ $article->title }}</a>
                                        </td>
                                        <td class="text-secondary small">
                                            {{ $article->published_at ? $article->published_at->format('M j, Y') : '—' }}
                                        </td>
                                        <td>{{ $article->view_count ?? 0 }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Recent Activity</h2>
            </div>
            <div class="admin-card-body p-0">
                @if($recentActivity->isEmpty())
                    <x-admin.empty-state
                        icon="ph-clock"
                        title="No recent activity"
                        description="Activity will appear here as you work."
                    />
                @else
                    <div class="activity-list">
                        @foreach($recentActivity as $activity)
                            <div class="activity-item">
                                <div class="activity-icon {{ $activity['color'] }}"><i class="{{ $activity['icon'] }}"></i></div>
                                <div class="activity-content">
                                    <div class="activity-title">{{ $activity['title'] }}</div>
                                    <div class="activity-time">{{ $activity['date']->diffForHumans() }}</div>
                                </div>
                                <span class="badge bg-{{ $activity['color'] }} bg-opacity-10 text-{{ $activity['color'] }}">{{ ucfirst($activity['type']) }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const months = @json($months);
    const articleCounts = @json($articleCounts);
    const subscriberCounts = @json($subscriberCounts);
    const messageCounts = @json($messageCounts);

    const chartColors = {
        primary: '#0d6efd',
        success: '#198754',
        warning: '#ffc107',
        info: '#0dcaf0',
        danger: '#dc3545',
    };

    const gradientCache = {};

    function getGradient(ctx, color) {
        if (!gradientCache[color]) {
            const gradient = ctx.createLinearGradient(0, 0, 0, 300);
            gradient.addColorStop(0, hexToRgba(color, 0.3));
            gradient.addColorStop(1, hexToRgba(color, 0));
            gradientCache[color] = gradient;
        }
        return gradientCache[color];
    }

    function hexToRgba(hex, alpha) {
        const r = parseInt(hex.slice(1, 3), 16);
        const g = parseInt(hex.slice(3, 5), 16);
        const b = parseInt(hex.slice(5, 7), 16);
        return `rgba(${r}, ${g}, ${b}, ${alpha})`;
    }

    // Articles Chart
    const articlesCtx = document.getElementById('articlesChart').getContext('2d');
    new Chart(articlesCtx, {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Articles Published',
                data: articleCounts,
                borderColor: chartColors.primary,
                backgroundColor: getGradient(articlesCtx, chartColors.primary),
                fill: true,
                tension: 0.3,
                pointRadius: 4,
                pointHoverRadius: 6,
            }]
        },
        options: getChartOptions('Articles')
    });

    // Subscribers Chart
    const subsCtx = document.getElementById('subscribersChart').getContext('2d');
    new Chart(subsCtx, {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'New Subscribers',
                data: subscriberCounts,
                borderColor: chartColors.info,
                backgroundColor: getGradient(subsCtx, chartColors.info),
                fill: true,
                tension: 0.3,
                pointRadius: 4,
                pointHoverRadius: 6,
            }]
        },
        options: getChartOptions('Subscribers')
    });

    // Messages Chart
    const msgCtx = document.getElementById('messagesChart').getContext('2d');
    new Chart(msgCtx, {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Messages Received',
                data: messageCounts,
                borderColor: chartColors.warning,
                backgroundColor: getGradient(msgCtx, chartColors.warning),
                fill: true,
                tension: 0.3,
                pointRadius: 4,
                pointHoverRadius: 6,
            }]
        },
        options: getChartOptions('Messages')
    });

    // Category Chart (Doughnut)
    const categoryData = @json($projectsByCategory);
    const categoryLabels = Object.keys(categoryData);
    const categoryValues = Object.values(categoryData);
    const categoryColors = [
        chartColors.primary, chartColors.success, chartColors.info,
        chartColors.warning, chartColors.danger, '#6f42c1', '#fd7e14', '#20c997'
    ];

    const catCtx = document.getElementById('categoryChart').getContext('2d');
    new Chart(catCtx, {
        type: 'doughnut',
        data: {
            labels: categoryLabels,
            datasets: [{
                data: categoryValues,
                backgroundColor: categoryColors.slice(0, categoryLabels.length),
                borderWidth: 0,
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        padding: 16,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        font: { size: 12 },
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const pct = ((context.raw / total) * 100).toFixed(1);
                            return `${context.label}: ${context.raw} (${pct}%)`;
                        }
                    }
                }
            },
            cutout: '65%',
        }
    });

    function getChartOptions(title) {
        return {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    titleFont: { size: 13 },
                    bodyFont: { size: 12 },
                    padding: 12,
                    cornerRadius: 8,
                    displayColors: false,
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#6c757d', font: { size: 11 } },
                },
                y: {
                    grid: { color: '#e9ecef' },
                    ticks: { color: '#6c757d', font: { size: 11 }, stepSize: 1 },
                    beginAtZero: true,
                }
            }
        };
    }
});
</script>
<style>
.stat-card {
    display: flex;
    flex-direction: column;
    padding: 1.5rem;
}
.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: #fff;
    margin-bottom: 1rem;
}
.stat-icon.primary { background: linear-gradient(135deg, #0d6efd, #0b5ed7); }
.stat-icon.success { background: linear-gradient(135deg, #198754, #157347); }
.stat-icon.warning { background: linear-gradient(135deg, #ffc107, #e0a800); color: #000; }
.stat-icon.info { background: linear-gradient(135deg, #0dcaf0, #0bb5d7); }
.stat-content { flex: 1; }
.stat-value { font-size: 2rem; font-weight: 700; line-height: 1.2; color: #212529; }
.stat-label { font-size: 0.875rem; color: #6c757d; margin-top: 0.25rem; }
.stat-trend { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 1rem; font-size: 0.75rem; }

.chart-tabs .btn { font-size: 0.75rem; padding: 0.375rem 0.75rem; }
.chart-tabs .btn.active { background: #0d6efd; color: #fff; border-color: #0d6efd; }

.activity-list { max-height: 380px; overflow-y: auto; }
.activity-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.875rem 1rem;
    border-bottom: 1px solid #f1f3f5;
    transition: background 0.2s;
}
.activity-item:last-child { border-bottom: none; }
.activity-item:hover { background: #f8f9fa; }
.activity-icon {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    color: #fff;
    flex-shrink: 0;
}
.activity-icon.primary { background: #0d6efd; }
.activity-icon.success { background: #198754; }
.activity-icon.warning { background: #ffc107; color: #000; }
.activity-icon.info { background: #0dcaf0; }
.activity-content { flex: 1; min-width: 0; }
.activity-title { font-size: 0.875rem; font-weight: 500; color: #212529; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.activity-time { font-size: 0.75rem; color: #6c757d; margin-top: 0.125rem; }
.activity-item .badge { font-size: 0.65rem; padding: 0.25rem 0.5rem; white-space: nowrap; }
</style>
@endpush