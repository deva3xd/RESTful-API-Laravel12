# RESTful API

Built as a backend service for to-do list apps, it provides structured and consistent endpoints, making it easy to integrate with multiple platforms.


## 🎯 Key Features

- RESTful architecture
- JSON-based request & response
- Proper HTTP status codes
- Validation & error handling
- Scalable & maintainable structure


## 🚀 Tech Stack

- **Framework** : Laravel
- **Language** : PHP
- **Database** : MySQL
- **Response Format** : JSON


## ⚙️ Installation

- Clone project
- Open terminal and navigate to project
- Install dependencies `composer install`
- Copy env file `cp .env.example .env`
- Generate key `php artisan key:generate`
- Migrate database `php artisan migrate`
- Run project `php artisan serve` 


## 🧭 API Routes

| Method | Endpoint | Description |
|----------|----------|----------|
| GET | /api/todos | Get data  |
| POST | /api/todos | Create data  |
| PATCH | /api/todos/{id} | Update data  |
| DELETE | /api/todos/{id} | Delete data  |

Just replace endpoint todos with users if you want to check other data


## 📤 Example Request
```
GET http://127.0.0.1:8000/api/todos
```


## 📥 Example Response
```
{
    "status": true,
    "message": "Data obtained",
    "data": [
        {
            "id": 1,
            "user_id": 1,
            "todo": "update readme file",
            "status": "done",
            "created_at": "2026-02-10T06:00:08.000000Z",
            "updated_at": "2026-02-10T06:01:12.000000Z"
        }
    ]
}
```