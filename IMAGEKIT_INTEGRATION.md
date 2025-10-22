# ImageKit.io Integration

## Установка и настройка

Пакет ImageKit.io успешно интегрирован в проект Laravel. Вот что было сделано:

### 1. Установленные компоненты

- **Пакет**: `imagekit/imagekit` (версия 4.0.2)
- **Сервис-провайдер**: `App\Providers\ImageKitServiceProvider`
- **Сервис**: `App\Services\ImageKitService`
- **Контроллер**: `App\Http\Controllers\ImageKitController`
- **Маршруты**: `/imagekit/*` (только для администраторов)
- **Представление**: `resources/views/imagekit/index.blade.php`

### 2. Настройка

#### Переменные окружения (.env)
```env
IMAGEKIT_URL_ENDPOINT=https://ik.imagekit.io/your_imagekit_id/
```

#### Настройки в админ-панели
- `imagekit_public_key` - Public Key из ImageKit
- `imagekit_private_key` - Private Key из ImageKit
- `imagekit_endpoint_url` - URL endpoint для вашего ImageKit аккаунта

### 3. Использование

#### В контроллерах
```php
use App\Services\ImageKitService;

public function __construct(ImageKitService $imageKitService)
{
    $this->imageKitService = $imageKitService;
}

// Загрузка изображения
$result = $this->imageKitService->uploadImage($file, '/uploads/');

// Удаление изображения
$success = $this->imageKitService->deleteImage($fileId);

// Получение деталей
$details = $this->imageKitService->getImageDetails($fileId);

// Генерация URL с трансформациями
$url = $this->imageKitService->getTransformedUrl($path, [
    'width' => 300,
    'height' => 200,
    'crop' => 'maintain_ratio'
]);
```

#### Прямое использование ImageKit клиента
```php
use ImageKit\ImageKit;

public function __construct(ImageKit $imageKit)
{
    $this->imageKit = $imageKit;
}
```

### 4. API Endpoints

- `GET /imagekit` - Страница управления изображениями
- `POST /imagekit/upload` - Загрузка изображения
- `DELETE /imagekit/delete` - Удаление изображения
- `GET /imagekit/details` - Получение деталей изображения
- `GET /imagekit/list` - Список изображений
- `POST /imagekit/transform` - Генерация URL с трансформациями

### 5. Доступ

Все маршруты ImageKit доступны только администраторам (middleware: `admin`).

### 6. Логирование

Все операции с ImageKit логируются в Laravel Log с соответствующими уровнями:
- `info` - успешные операции
- `error` - ошибки операций

### 7. Примеры трансформаций

```php
// Изменение размера
$url = $imageKitService->getTransformedUrl($path, [
    'width' => 300,
    'height' => 200
]);

// Обрезка
$url = $imageKitService->getTransformedUrl($path, [
    'width' => 300,
    'height' => 200,
    'crop' => 'maintain_ratio'
]);

// Качество
$url = $imageKitService->getTransformedUrl($path, [
    'quality' => 80
]);

// Формат
$url = $imageKitService->getTransformedUrl($path, [
    'format' => 'webp'
]);
```

### 8. Безопасность

- Все ключи ImageKit хранятся в базе данных через админ-панель
- Доступ к функционалу только для администраторов
- Валидация загружаемых файлов (только изображения, максимум 10MB)
- CSRF защита для всех форм

### 9. Мониторинг

Проверьте логи Laravel для отслеживания операций с ImageKit:
```bash
tail -f storage/logs/laravel.log | grep ImageKit
```
