
## Возможности

- **Аутентификация** — Sanctum API tokens (register, login, logout)
- **Управление транзакциями** —  CRUD (создание, просмотр, обновление, удаление), привязка к пользователю
- **Управление категориями** —  CRUD (создание, просмотр, обновление, удаление)
- **Поддержка валют** — RUB, USD, EUR, JPY с учётом разных масштабов (JPY — целое число)
- **Feature-тесты** — 19 тестов, покрывающих CRUD, валидацию, аутентификацию

---

## Структура проекта

```
├── app/
│   ├── Casts/                  # Кастомные касты Eloquent
│   │   └── MoneyCast.php
│   ├── Contracts/              # Интерфейсы сервисов
│   │   ├── CategoryServiceInterface.php
│   │   └── TransactionServiceInterface.php
│   ├── DTO/                    # Data Transfer Objects
│   │   ├── CategoryDTO.php
│   │   └── TransactionDTO.php
│   ├── Http/
│   │   ├── Controllers/        # API-контроллеры
│   │   │   ├── AuthController.php
│   │   │   ├── CategoryController.php
│   │   │   └── TransactionController.php
│   │   └── Requests/           # Form Requests (валидация)
│   │       ├── LoginRequest.php
│   │       ├── RegisterRequest.php
│   │       ├── StoreCategoryRequest.php
│   │       ├── UpdateCategoryRequest.php
│   │       ├── StoreTransactionRequest.php
│   │       └── UpdateTransactionRequest.php
│   ├── Models/                 # Eloquent-модели
│   │   ├── Category.php
│   │   ├── PersonalAccessToken.php
│   │   ├── Transaction.php
│   │   └── User.php
│   ├── Providers/              # Service Provider (биндинг интерфейсов)
│   ├── Services/               # Бизнес-логика
│   │   ├── CategoryService.php
│   │   └── TransactionService.php
│   ├── Currency.php            # Enum: RUB, USD, EUR, JPY
│   ├── TransactionType.php     # Enum: income, expense
│   └── ValuesObject/
│       └── Money.php           # Value Object для сумм
├── database/
│   └── migrations/             # Миграции БД
├── routes/
│   └── api.php                 # API-маршруты
└── tests/
    └── Feature/
        └── TransactionTest.php # Feature-тесты
```

---

## API Reference

### Аутентификация

| Метод    | Endpoint         | Описание             |
|----------|------------------|----------------------|
| `POST`   | `/api/register`  | Регистрация пользователя |
| `POST`   | `/api/login`     | Вход в систему       |
| `POST`   | `/api/logout`    | Выход (auth)         |


---

### Категории

| Метод    | Endpoint              | Описание                  |
|----------|-----------------------|---------------------------|
| `GET`    | `/api/categories`     | Получить все категории    |
| `GET`    | `/api/categories/{id}`| Получить категорию        |
| `POST`   | `/api/categories`     | Создать категорию         |
| `PUT`    | `/api/categories/{id}`| Обновить категорию        |
| `DELETE` | `/api/categories/{id}`| Удалить категорию         |


---

### Транзакции

| Метод    | Endpoint                  | Описание                  |
|----------|---------------------------|---------------------------|
| `GET`    | `/api/transactions`       | Получить все транзакции   |
| `GET`    | `/api/transactions/{id}`  | Получить транзакцию       |
| `POST`   | `/api/transactions`       | Создать транзакцию        |
| `PUT`    | `/api/transactions/{id}`  | Обновить транзакцию       |
| `DELETE` | `/api/transactions/{id}`  | Удалить транзакцию        |

---

## Схема базы данных

```
┌──────────────┐       ┌──────────────────┐
│    users     │       │   categories     │
├──────────────┤       ├──────────────────┤
│ id       PK  │       │ id           PK  │
│ name         │       │ name             │
│ email        │       │ type             │
│ password     │       │ timestamps       │
│ timestamps   │       └──────────────────┘
└──────────────┘               │
         │                     │
         │         ┌──────────┴───────────────┐
         │         │   transactions           │
         └────────▶├──────────────────────────┤
                   │ user_id            FK    │
                   │ category_id        FK    │
                   │ id               PK      │
                   │ amount                   │
                   │ type                     │
                   │ description              │
                   │ timestamps               │
                   └──────────────────────────┘
```

## Архитектурные решения

- **Sanctum API Authentication** — аутентификация через personal access tokens, все эндпоинты транзакций и категорий защищены middleware `auth:sanctum`
- **User-Transaction relationship** — транзакции привязаны к пользователям, каждый пользователь видит только свои транзакции
- **Service/Contract Pattern** — бизнес-логика вынесена в сервисы (`CategoryService`, `TransactionService`), контроллеры работают через интерфейсы
- **Dependency Injection** — интерфейсы биндятся в `AppServiceProvider`
- **DTO** — `TransactionDTO` и `CategoryDTO` инкапсулируют входные данные, `TransactionDTO` использует Value Object `Money` для суммы
- **Value Object `Money`** — суммы хранятся в минорных единицах (int), конвертация из десятичной строки через `Money::fromDecimalString()` и обратно через `toDecimalString()`
- **Custom Cast `MoneyCast`** — автоматическая конвертация Money ↔ decimal при чтении/записи в БД
- **Enum для типов** — `TransactionType` гарантирует типобезопасность (`income` / `expense`)
- **Enum для валют** — `Currency` определяет код и масштаб (`getMinorMoneyUnitScale()`), по умолчанию используется `RUB`
- **Custom PersonalAccessToken model** — `App\Models\PersonalAccessToken` для переопределения модели Sanctum
- **Form Requests** — вся валидация вынесена в отдельные классы
- **Нормализация данных** — категории вынесены в отдельную таблицу с уникальным ограничением `[name, type]`
