# Unsplash Image Search API Endpoint

## Описание

Создан новый публичный API эндпоинт для поиска изображений на Unsplash по ключевым словам. Эндпоинт не требует авторизации и возвращает ссылку на первое найденное изображение.

## Эндпоинт

```
GET /api/unsplash-search
```

## Параметры запроса

| Параметр | Тип | Обязательный | Описание |
|----------|-----|--------------|----------|
| `keywords` | string | Да | Ключевые слова для поиска изображений (максимум 255 символов) |

## Пример запроса

```bash
curl "https://your-domain.com/api/unsplash-search?keywords=nature%20landscape"
```

## Ответы

### Успешный ответ (200 OK)

```json
{
    "success": true,
    "data": {
        "id": "abc123",
        "url": "https://images.unsplash.com/photo-1234567890/regular.jpg",
        "thumb": "https://images.unsplash.com/photo-1234567890/thumb.jpg",
        "small": "https://images.unsplash.com/photo-1234567890/small.jpg",
        "full": "https://images.unsplash.com/photo-1234567890/full.jpg",
        "alt": "Beautiful nature landscape",
        "link": "https://unsplash.com/photos/abc123",
        "author": "John Doe",
        "author_link": "https://unsplash.com/@johndoe"
    }
}
```

### Ошибка: Ключевые слова не найдены (404 Not Found)

```json
{
    "error": "No images found",
    "message": "No images found for the given keywords"
}
```

### Ошибка: Не настроен Unsplash ключ (500 Internal Server Error)

```json
{
    "error": "Unsplash Access Key not configured",
    "message": "Unsplash Access Key is not set in settings"
}
```

### Ошибка: Ошибка поиска (500 Internal Server Error)

```json
{
    "error": "Search failed",
    "message": "Failed to search images on Unsplash"
}
```

## Настройка

Для работы эндпоинта необходимо настроить Unsplash Access Key в админ панели:

1. Перейдите в раздел "Настройки" (Settings)
2. Укажите `unsplash_access_key` в соответствующих полях
3. Сохраните настройки

## Особенности

- Эндпоинт возвращает только первое найденное изображение
- Поиск ограничен горизонтальными изображениями (landscape orientation)
- Таймаут запроса к Unsplash API: 10 секунд
- Логирование ошибок в Laravel лог файл
- Валидация входных параметров

## Использование в коде

```javascript
// Пример использования в JavaScript
fetch('/api/unsplash-search?keywords=mountain%20sunset')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('Image URL:', data.data.url);
            // Используйте data.data.url для отображения изображения
        } else {
            console.error('Error:', data.message);
        }
    });
```

```php
// Пример использования в PHP
$response = Http::get('/api/unsplash-search', [
    'keywords' => 'nature landscape'
]);

if ($response->successful()) {
    $data = $response->json();
    if ($data['success']) {
        $imageUrl = $data['data']['url'];
        // Используйте $imageUrl
    }
}
```
