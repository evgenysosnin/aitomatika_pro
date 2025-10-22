@extends('layouts.admin')

@section('title', 'Дашборд')
@section('description', 'Обзор статистики и активности системы')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Stats Cards -->
        <div class="row row-cards">
            <!-- Обработанные статьи -->
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-blue text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    Обработанные статьи
                                </div>
                                <div class="text-muted">
                                    {{ number_format($processedArticlesStats['total']) }} всего
                                </div>
                                <div class="text-muted">
                                    {{ number_format($processedArticlesStats['recent']) }} за неделю
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Посты после ИИ -->
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-green text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    Посты после ИИ
                                </div>
                                <div class="text-muted">
                                    {{ number_format($postsAfterOpenaiStats['total']) }} всего
                                </div>
                                <div class="text-muted">
                                    {{ number_format($postsAfterOpenaiStats['recent']) }} за неделю
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Посты для продакшена -->
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-purple text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    Посты для продакшена
                                </div>
                                <div class="text-muted">
                                    {{ number_format($postsForProductionStats['total']) }} всего
                                </div>
                                <div class="text-muted">
                                    {{ number_format($postsForProductionStats['published']) }} опубликовано
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Запуски -->
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-orange text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    Запуски
                                </div>
                                <div class="text-muted">
                                    {{ number_format($launchesStats['total']) }} всего
                                </div>
                                <div class="text-muted">
                                    {{ number_format($launchesStats['completed']) }} завершено
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Stats -->
        <div class="row row-cards">
            <!-- Статистика по статусам продакшена -->
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Статусы продакшена</h3>
                        <div class="card-subtitle">Состояние постов</div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted">Черновики</span>
                                    <span class="badge bg-yellow">{{ $postsForProductionStats['drafts'] }}</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted">Опубликовано</span>
                                    <span class="badge bg-green">{{ $postsForProductionStats['published'] }}</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted">Запланировано</span>
                                    <span class="badge bg-blue">{{ $postsForProductionStats['scheduled'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts and Activities -->
        <div class="row row-cards">
            <!-- Chart -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Статистика за 30 дней</h3>
                        <div class="card-subtitle">Динамика обработки контента</div>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" style="position: relative; height: 400px;">
                            <canvas id="statsChart"></canvas>
                        </div>
                        <div class="mt-3">
                            <div class="row">
                                <div class="col-4 text-center">
                                    <div class="text-blue h4">{{ array_sum($chartData['datasets'][0]['data']) }}</div>
                                    <div class="text-muted small">Обработанные статьи</div>
                                </div>
                                <div class="col-4 text-center">
                                    <div class="text-green h4">{{ array_sum($chartData['datasets'][1]['data']) }}</div>
                                    <div class="text-muted small">Посты после ИИ</div>
                                </div>
                                <div class="col-4 text-center">
                                    <div class="text-purple h4">{{ array_sum($chartData['datasets'][2]['data']) }}</div>
                                    <div class="text-muted small">Посты для продакшена</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Последние активности</h3>
                        <div class="card-subtitle">Свежие события в системе</div>
                    </div>
                    <div class="card-body">
                        @if($recentActivities->count() > 0)
                            @foreach($recentActivities as $activity)
                            <div class="d-flex">
                                <div class="avatar avatar-sm me-3 bg-{{ $activity['color'] }} text-white">
                                    @if($activity['icon'] == 'file-text')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    @elseif($activity['icon'] == 'robot')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                        </svg>
                                    @elseif($activity['icon'] == 'edit')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                        </svg>
                                    @elseif($activity['icon'] == 'send')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M10 14l11-11M21 3l-11 11M21 3l-6 6M21 3l-6 6"/>
                                        </svg>
                                    @endif
                                </div>
                                <div class="flex-fill">
                                    <div class="font-weight-medium">{{ $activity['title'] }}</div>
                                    <div class="text-muted">{{ Str::limit($activity['description'], 50) }}</div>
                                    <small class="text-muted">{{ $activity['time']->diffForHumans() }}</small>
                                </div>
                            </div>
                            @if(!$loop->last)
                            <div class="hr-text"></div>
                            @endif
                            @endforeach
                        @else
                            <div class="empty">
                                <div class="empty-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                    </svg>
                                </div>
                                <p class="empty-title">Нет активности</p>
                                <p class="empty-subtitle">Последние события не найдены</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function initChart() {
    // Проверяем, что Chart.js загружен
    if (typeof Chart === 'undefined') {
        console.error('Chart.js не загружен');
        return;
    }
    
    const ctx = document.getElementById('statsChart').getContext('2d');
    const chartData = @json($chartData);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.labels,
            datasets: chartData.datasets.map((dataset, index) => ({
                ...dataset,
                tension: 0.4,
                fill: false,
                pointRadius: 3,
                pointHoverRadius: 6,
                pointBackgroundColor: dataset.borderColor,
                pointBorderColor: dataset.borderColor,
                pointHoverBackgroundColor: dataset.borderColor,
                pointHoverBorderColor: '#fff',
                pointHoverBorderWidth: 2
            }))
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                intersect: false,
                mode: 'index'
            },
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: {
                            size: 12
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    borderColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 1,
                    cornerRadius: 8,
                    displayColors: true,
                    callbacks: {
                        title: function(context) {
                            return 'Дата: ' + context[0].label;
                        },
                        label: function(context) {
                            return context.dataset.label + ': ' + context.parsed.y + ' шт.';
                        }
                    }
                }
            },
            scales: {
                x: {
                    display: true,
                    title: {
                        display: true,
                        text: 'Даты',
                        font: {
                            size: 12,
                            weight: 'bold'
                        }
                    },
                    grid: {
                        display: true,
                        color: 'rgba(0, 0, 0, 0.1)'
                    },
                    ticks: {
                        maxTicksLimit: 10,
                        font: {
                            size: 11
                        }
                    }
                },
                y: {
                    display: true,
                    title: {
                        display: true,
                        text: 'Количество',
                        font: {
                            size: 12,
                            weight: 'bold'
                        }
                    },
                    grid: {
                        display: true,
                        color: 'rgba(0, 0, 0, 0.1)'
                    },
                    ticks: {
                        beginAtZero: true,
                        font: {
                            size: 11
                        },
                        callback: function(value) {
                            return Number.isInteger(value) ? value : null;
                        }
                    }
                }
            },
            elements: {
                line: {
                    borderWidth: 2
                }
            },
            animation: {
                duration: 1000,
                easing: 'easeInOutQuart'
            }
        }
    });
}

// Инициализируем график после загрузки DOM и Chart.js
document.addEventListener('DOMContentLoaded', function() {
    // Проверяем, загружен ли Chart.js
    if (typeof Chart !== 'undefined') {
        initChart();
    } else {
        // Если Chart.js еще не загружен, ждем его загрузки
        const checkChart = setInterval(function() {
            if (typeof Chart !== 'undefined') {
                clearInterval(checkChart);
                initChart();
            }
        }, 100);
        
        // Таймаут на случай, если Chart.js не загрузится
        setTimeout(function() {
            clearInterval(checkChart);
            if (typeof Chart === 'undefined') {
                console.error('Chart.js не удалось загрузить');
                document.getElementById('statsChart').style.display = 'none';
                document.querySelector('.chart-container').innerHTML = '<div class="alert alert-warning">Не удалось загрузить график. Проверьте подключение к интернету.</div>';
            }
        }, 5000);
    }
});
</script>
@endsection


