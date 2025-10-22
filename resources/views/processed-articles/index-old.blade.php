@extends('layouts.admin')

@section('title', 'Обработанные AI статьи')

@section('breadcrumb')
    <span class="text-muted-foreground">/</span>
    <span>Обработанные AI статьи</span>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">Обработанные AI статьи</h1>
            <p class="text-muted-foreground">Просмотр всех обработанных статей</p>
        </div>
    </div>

    <!-- Search and Filters -->
    <x-card class="p-6">
        <form method="GET" action="{{ route('processed_articles.index') }}" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <x-input 
                    type="text" 
                    name="search" 
                    placeholder="Поиск по заголовку статьи или AI поста..." 
                    value="{{ request('search') }}"
                    class="w-full"
                />
            </div>
            <div class="flex gap-2">
                <x-button type="submit" variant="outline">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Поиск
                </x-button>
                @if(request('search'))
                    <x-button type="button" variant="ghost" onclick="window.location.href='{{ route('processed_articles.index') }}'">
                        Очистить
                    </x-button>
                @endif
            </div>
        </form>
    </x-card>

    <!-- Articles List -->
    <x-card class="p-0">
        @if($articles->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="border-b border-border">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">
                                Обработка
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">
                                Статья источник
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">
                                AI обработка
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">
                                Действия
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach($articles as $article)
                        <tr class="hover:bg-muted/50">
                            <!-- Обработка -->
                            <td class="px-6 py-4">
                                <div class="space-y-1">
                                    <div class="text-sm font-medium text-foreground">
                                        @if($article->launch)
                                            #{{ $article->launch->id }}
                                        @else
                                            Без запуска
                                        @endif
                                    </div>
                                    <div class="text-xs text-muted-foreground">
                                        {{ $article->created_at->format('d.m.Y H:i') }}
                                    </div>
                                </div>
                            </td>
                            
                            <!-- Статья источник -->
                            <td class="px-6 py-4">
                                <div class="space-y-1">
                                    <div class="text-sm font-medium text-foreground">
                                        {{ $article->title }}
                                    </div>
                                    @if($article->link)
                                        <div class="text-xs">
                                            <a href="{{ $article->link }}" target="_blank" 
                                               class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 break-all">
                                                {{ Str::limit($article->link, 60) }}
                                            </a>
                                        </div>
                                    @else
                                        <div class="text-xs text-muted-foreground">Нет ссылки</div>
                                    @endif
                                </div>
                            </td>
                            
                            <!-- AI обработка -->
                            <td class="px-6 py-4">
                                @if($article->postsAfterOpenai->count() > 0)
                                    @php $aiPost = $article->postsAfterOpenai->first(); @endphp
                                    <div class="space-y-1">
                                        @if($aiPost->title)
                                            <div class="text-sm font-medium text-foreground">
                                                {{ Str::limit($aiPost->title, 50) }}
                                            </div>
                                        @endif
                                        
                                        @if($aiPost->image_url)
                                            <div class="text-xs">
                                                <a href="{{ $aiPost->image_url }}" target="_blank" 
                                                   class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 underline">
                                                    {{ Str::limit($aiPost->image_url, 60) }}
                                                </a>
                                            </div>
                                        @endif
                                        
                                        @if($aiPost->hashtags)
                                            <div class="text-xs text-muted-foreground">
                                                Хештеги: {{ $aiPost->hashtags }}
                                            </div>
                                        @endif
                                        
                                        @if($aiPost->photo_keywords)
                                            <div class="text-xs text-muted-foreground">
                                                Ключевые слова: {{ $aiPost->photo_keywords }}
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-xs text-muted-foreground">Нет обработки</span>
                                @endif
                            </td>
                            
                            <!-- Действия -->
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <button 
                                        onclick="window.location.href='{{ route('processed_articles.show', $article) }}'"
                                        class="p-2 text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 hover:bg-blue-100 dark:hover:bg-blue-900/20 rounded-md transition-colors"
                                        title="Редактировать"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </button>
                                    
                                    <button 
                                        onclick="confirmDeleteArticle({{ $article->id }}, '{{ addslashes($article->title) }}', '{{ $article->postsAfterOpenai->count() > 0 ? addslashes($article->postsAfterOpenai->first()->title) : 'Нет AI поста' }}')"
                                        class="p-2 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 hover:bg-red-100 dark:hover:bg-red-900/20 rounded-md transition-colors"
                                        title="Удалить статью и AI посты"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-border">
                {{ $articles->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="w-16 h-16 text-muted-foreground mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="text-lg font-medium text-foreground mb-2">Обработанные посты не найдены</h3>
                <p class="text-muted-foreground mb-4">
                    @if(request('search'))
                        По вашему запросу "{{ request('search') }}" ничего не найдено.
                    @else
                        Пока нет обработанных статей.
                    @endif
                </p>
                @if(request('search'))
                    <x-button variant="outline" onclick="window.location.href='{{ route('processed_articles.index') }}'">
                        Показать все посты
                    </x-button>
                @endif
            </div>
        @endif
    </x-card>
</div>

<!-- Image Modal -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-lg max-w-4xl max-h-full overflow-auto">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
            <h3 class="text-lg font-semibold">Просмотр изображения</h3>
            <button onclick="closeImageModal()" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div class="p-4">
            <img id="modalImage" src="" alt="Изображение" class="max-w-full h-auto rounded">
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-lg max-w-md w-full">
        <div class="p-6">
            <div class="flex items-center mb-4">
                <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 dark:bg-red-900/20">
                    <svg class="h-6 w-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </div>
            </div>
            <div class="text-center">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">Подтверждение удаления</h3>
                <div class="text-sm text-gray-500 dark:text-gray-400 mb-4 space-y-2">
                    <p>Вы уверены, что хотите удалить:</p>
                    <div class="bg-gray-50 dark:bg-gray-700 p-3 rounded-md text-left">
                        <p class="font-medium text-gray-900 dark:text-gray-100">
                            Статья: <span id="deleteArticleTitle" class="font-semibold"></span>
                        </p>
                        <p class="text-gray-600 dark:text-gray-300 mt-1">
                            AI пост: <span id="deleteAiPostTitle" class="font-medium"></span>
                        </p>
                    </div>
                    <p class="text-red-600 dark:text-red-400 font-medium">
                        Это действие удалит статью и связанный с ней AI подготовленный пост.
                    </p>
                </div>
                <div class="flex space-x-3 justify-center">
                    <button onclick="closeDeleteModal()" 
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-md transition-colors">
                        Отмена
                    </button>
                    <button onclick="deleteArticle()" 
                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-md transition-colors">
                        Удалить
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentArticleId = null;

// Image modal functions
function openImageModal(imageUrl) {
    document.getElementById('modalImage').src = imageUrl;
    document.getElementById('imageModal').classList.remove('hidden');
}

function closeImageModal() {
    document.getElementById('imageModal').classList.add('hidden');
}

// Delete modal functions
function confirmDeleteArticle(articleId, articleTitle, aiPostTitle) {
    currentArticleId = articleId;
    document.getElementById('deleteArticleTitle').textContent = articleTitle;
    document.getElementById('deleteAiPostTitle').textContent = aiPostTitle;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    currentArticleId = null;
}

function deleteArticle() {
    if (!currentArticleId) return;
    
    fetch(`/processed_articles/${currentArticleId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Reload the page to show updated data
            window.location.reload();
        } else {
            alert('Ошибка при удалении: ' + (data.message || 'Неизвестная ошибка'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Ошибка при удалении статьи');
    });
    
    closeDeleteModal();
}

// Close modals on escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeImageModal();
        closeDeleteModal();
    }
});

// Close modals on background click
document.getElementById('imageModal').addEventListener('click', function(event) {
    if (event.target === this) {
        closeImageModal();
    }
});

document.getElementById('deleteModal').addEventListener('click', function(event) {
    if (event.target === this) {
        closeDeleteModal();
    }
});
</script>
@endsection
