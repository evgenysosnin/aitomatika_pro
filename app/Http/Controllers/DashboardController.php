<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProcessedArticle;
use App\Models\PostAfterOpenai;
use App\Models\PostForProduction;
use App\Models\Launch;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Показать дашборд
     */
    public function index()
    {
        // Статистика по обработанным статьям
        $processedArticlesStats = [
            'total' => ProcessedArticle::count(),
            'recent' => ProcessedArticle::recent(7)->count(),
            'by_launch' => ProcessedArticle::selectRaw('launch_id, COUNT(*) as count')
                ->groupBy('launch_id')
                ->pluck('count', 'launch_id'),
        ];

        // Статистика по постам после OpenAI
        $postsAfterOpenaiStats = [
            'total' => PostAfterOpenai::count(),
            'recent' => PostAfterOpenai::recent(7)->count(),
        ];

        // Статистика по постам для продакшена
        $postsForProductionStats = [
            'total' => PostForProduction::count(),
            'drafts' => PostForProduction::draft()->count(),
            'published' => PostForProduction::published()->count(),
            'scheduled' => PostForProduction::scheduled()->count(),
        ];

        // Статистика по запускам
        $launchesStats = [
            'total' => Launch::count(),
            'completed' => Launch::completed()->count(),
            'pending' => Launch::pending()->count(),
        ];

        // Последние активности
        $recentActivities = $this->getRecentActivities();

        // График статистики за последние 30 дней
        $chartData = $this->getChartData();

        return view('dashboard', compact(
            'processedArticlesStats',
            'postsAfterOpenaiStats', 
            'postsForProductionStats',
            'launchesStats',
            'recentActivities',
            'chartData'
        ))->with('chartDataJson', json_encode($chartData));
    }

    /**
     * Получить последние активности
     */
    private function getRecentActivities()
    {
        $activities = collect();

        // Последние обработанные статьи
        $recentArticles = ProcessedArticle::with('launch')
            ->latest()
            ->limit(3)
            ->get();

        foreach ($recentArticles as $article) {
            $activities->push([
                'type' => 'article',
                'title' => 'Новая статья обработана',
                'description' => $article->title,
                'time' => $article->created_at,
                'icon' => 'file-text',
                'color' => 'blue'
            ]);
        }

        // Последние посты после OpenAI
        $recentPosts = PostAfterOpenai::latest()
            ->limit(3)
            ->get();

        foreach ($recentPosts as $post) {
            $activities->push([
                'type' => 'post_ai',
                'title' => 'Пост обработан ИИ',
                'description' => $post->title,
                'time' => $post->created_at,
                'icon' => 'robot',
                'color' => 'green'
            ]);
        }

        // Последние посты для продакшена
        $recentProductionPosts = PostForProduction::with('creator')
            ->latest()
            ->limit(3)
            ->get();

        foreach ($recentProductionPosts as $post) {
            $activities->push([
                'type' => 'post_production',
                'title' => $post->is_draft ? 'Черновик создан' : 'Пост опубликован',
                'description' => $post->title,
                'time' => $post->created_at,
                'icon' => $post->is_draft ? 'edit' : 'send',
                'color' => $post->is_draft ? 'yellow' : 'purple'
            ]);
        }

        return $activities->sortByDesc('time')->take(10)->values();
    }

    /**
     * Получить данные для графика
     */
    private function getChartData()
    {
        $labels = [];
        $articlesData = [];
        $postsData = [];
        $productionData = [];

        // Генерируем данные за последние 30 дней
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $labels[] = $date->format('M d');
            
            $articlesData[] = ProcessedArticle::whereDate('created_at', $date)->count();
            $postsData[] = PostAfterOpenai::whereDate('created_at', $date)->count();
            $productionData[] = PostForProduction::whereDate('created_at', $date)->count();
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Обработанные статьи',
                    'data' => $articlesData,
                    'borderColor' => 'rgb(59, 130, 246)',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                ],
                [
                    'label' => 'Посты после ИИ',
                    'data' => $postsData,
                    'borderColor' => 'rgb(16, 185, 129)',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                ],
                [
                    'label' => 'Посты для продакшена',
                    'data' => $productionData,
                    'borderColor' => 'rgb(168, 85, 247)',
                    'backgroundColor' => 'rgba(168, 85, 247, 0.1)',
                ]
            ]
        ];
    }
}