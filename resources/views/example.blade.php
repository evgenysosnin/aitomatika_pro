<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shadcn/UI Example - {{ config('app.name', 'Laravel') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    
    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-foreground min-h-screen">
    <div class="container mx-auto p-8">
        <div class="max-w-2xl mx-auto space-y-8">
            <!-- Header -->
            <div class="text-center space-y-4">
                <h1 class="text-4xl font-bold">Shadcn/UI Components</h1>
                <p class="text-muted-foreground text-lg">Пример использования компонентов shadcn/ui в Laravel</p>
            </div>

            <!-- Cards Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-card>
                    <x-card-header>
                        <x-card-title>Основная карточка</x-card-title>
                        <x-card-description>
                            Это пример основной карточки с использованием shadcn/ui компонентов.
                        </x-card-description>
                    </x-card-header>
                    <x-card-content>
                        <p class="text-sm text-muted-foreground">
                            Здесь может быть любой контент - текст, изображения, формы и другие элементы.
                        </p>
                    </x-card-content>
                    <x-card-footer>
                        <x-button variant="outline" size="sm">Подробнее</x-button>
                    </x-card-footer>
                </x-card>

                <x-card>
                    <x-card-header>
                        <x-card-title>Карточка с бейджами</x-card-title>
                        <x-card-description>
                            Демонстрация различных вариантов бейджей.
                        </x-card-description>
                    </x-card-header>
                    <x-card-content class="space-y-4">
                        <div class="flex flex-wrap gap-2">
                            <x-badge>По умолчанию</x-badge>
                            <x-badge variant="secondary">Вторичный</x-badge>
                            <x-badge variant="destructive">Ошибка</x-badge>
                            <x-badge variant="outline">Контур</x-badge>
                        </div>
                    </x-card-content>
                </x-card>
            </div>

            <!-- Form Section -->
            <x-card>
                <x-card-header>
                    <x-card-title>Форма с shadcn/ui</x-card-title>
                    <x-card-description>
                        Пример формы с использованием компонентов shadcn/ui.
                    </x-card-description>
                </x-card-header>
                <x-card-content>
                    <form class="space-y-6">
                        <div class="space-y-2">
                            <x-label for="name">Имя</x-label>
                            <x-input id="name" name="name" placeholder="Введите ваше имя" />
                        </div>
                        
                        <div class="space-y-2">
                            <x-label for="email">Email</x-label>
                            <x-input id="email" name="email" type="email" placeholder="Введите ваш email" />
                        </div>
                        
                        <div class="space-y-2">
                            <x-label for="message">Сообщение</x-label>
                            <textarea 
                                id="message" 
                                name="message" 
                                class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                                placeholder="Введите ваше сообщение"
                            ></textarea>
                        </div>
                        
                        <div class="flex gap-4">
                            <x-button type="submit">Отправить</x-button>
                            <x-button type="button" variant="outline">Отмена</x-button>
                        </div>
                    </form>
                </x-card-content>
            </x-card>

            <!-- Buttons Section -->
            <x-card>
                <x-card-header>
                    <x-card-title>Кнопки</x-card-title>
                    <x-card-description>
                        Различные варианты кнопок shadcn/ui.
                    </x-card-description>
                </x-card-header>
                <x-card-content>
                    <div class="flex flex-wrap gap-4">
                        <x-button>По умолчанию</x-button>
                        <x-button variant="secondary">Вторичная</x-button>
                        <x-button variant="outline">Контур</x-button>
                        <x-button variant="ghost">Призрачная</x-button>
                        <x-button variant="destructive">Опасная</x-button>
                        <x-button variant="link">Ссылка</x-button>
                    </div>
                    
                    <div class="mt-6">
                        <h4 class="text-sm font-medium mb-3">Размеры кнопок:</h4>
                        <div class="flex flex-wrap items-center gap-4">
                            <x-button size="sm">Маленькая</x-button>
                            <x-button size="default">Обычная</x-button>
                            <x-button size="lg">Большая</x-button>
                        </div>
                    </div>
                </x-card-content>
            </x-card>

            <!-- Navigation -->
            <div class="text-center">
                <a href="{{ url('/') }}" 
                   class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2">
                    ← Вернуться на главную
                </a>
            </div>
        </div>
    </div>
</body>
</html>
