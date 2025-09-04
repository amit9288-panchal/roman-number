# Roman Numerals API 

This Laravel-based API converts integers (1–3999) into Roman numerals

---------------
##  Features

- Convert number to roman 
- Tracks conversion counts
- First Version API for convert number to roman, get recent conversion, get top conversion
- User interface for convert number, view recent and top conversion
- It includes custom exception handling, logging, and test coverage, also stored on DB for each conversion

---
## Configuration

- PHP ^8.3
- Composer
- MySQL or compatible DB
- Laravel 12
- Node.js + Vue

---

##  Deployment Instructions

### 1. Clone the repository

```bash
https://github.com/amit9288-panchal/roman-number.git
cd roman-number
```

### 2. Install PHP and Node.js dependencies
```bash
composer install
npm install
```
### 3. Set up environment variables
Copy the example environment file:
```bash
cp .env.example .env
```

Generate Laravel application key:
```bash
php artisan key:generate
```

### 4. Set up your database and configure in .env than execute migration

```bash
php artisan migrate
```
### 5. Start the server

```bash
php artisan serve --port=8000
```

### It allows three ways to convert number to roman 

#### 1. Using command (eg : php artisan convert:roman 1999)

```bash
php artisan convert:roman {number}
```

#### 2. Using Convert API

```bash
curl --location 'http://localhost:8000/api/v1/convert' \
--header 'X-Auth-Token: {Token}' \
--header 'Content-Type: application/json' \
--data '{
  "integer": 1999
}'
```

#### 3. Using User Interface
![img.png](img.png)

## Running Tests

Note: Create a testing database and configure test environment
```bash
cp .env.example .env.testing

php artisan migrate --env=testing
```
```bash
php artisan test
```
![img_1.png](img_1.png)


---


## CURL TO EXECUTE API
Note: You need configure authentication key in your .env

### POST: Convert integer number to roman
```bash
REQUEST : 

curl --location 'http://localhost:8000/api/v1/convert' \
--header 'X-Auth-Token: *************' \
--header 'Content-Type: application/json' \
--data '{
  "integer": 1999
}'

RESPONSE : 

{
    "success": true,
    "errorCode": null,
    "message": "Converted successfully",
    "data": {
        "integer": 1999,
        "roman": "MCMXCIX",
        "count": 24,
        "last_converted_at": "2025-09-02T23:01:39.000000Z"
    }
}
```

### GET: Get Recently get Roman Number
```bash
REQUEST : 

curl --location 'http://localhost:8000/api/v1/recent' \
--header 'X-Auth-Token: *************'

RESPONSE : 

{
    "success": true,
    "errorCode": null,
    "message": "Recent conversions",
    "data": [
        {
            "integer": 1999,
            "roman": "MCMXCIX",
            "count": 23,
            "last_converted_at": "2025-09-02T21:57:38.000000Z"
        },
        {
            "integer": 9,
            "roman": "IX",
            "count": 6,
            "last_converted_at": "2025-09-02T21:26:23.000000Z"
        }
    ]
}
```
### GET: Get Top Fetched Roman Number
```bash
REQUEST : 

curl --location 'http://localhost:8000/api/v1/top' \
--header 'X-Auth-Token: ************'

RESPONSE : 

{
    "success": true,
    "errorCode": null,
    "message": "Top conversions",
    "data": [
        {
            "integer": 1999,
            "roman": "MCMXCIX",
            "count": 25,
            "last_converted_at": "2025-09-02T23:04:13.000000Z"
        },
        {
            "integer": 9,
            "roman": "IX",
            "count": 6,
            "last_converted_at": "2025-09-02T21:26:23.000000Z"
        },
        {
            "integer": 10,
            "roman": "X",
            "count": 4,
            "last_converted_at": "2025-09-01T23:29:48.000000Z"
        }
    ]
}
```

---

## Validation

### User Interface side validation
![img_2.png](img_2.png)

## Followed Approach
This API is built with modularity, clarity, and rollback-safe architecture:

- **Validation:** **_ConvertRequest_** ensures input is an integer between 1–3999.
- **Conversion Logic:** Encapsulated in **_RomanConverterService_** for clean separation.
- **Error Handling:** Out-of-range values trigger **_RomanConversionException_**, which logs to a dedicated channel **_(logs/roman.log)_** and returns a structured JSON response.
- **Routing:** Versioned under **_/api/v1_**, protected by **_auth.token_** middleware.
- **Frontend:** Vue app with inline error messaging and **_Axios-based API_** calls.
- **Logging:** Conversion failures and validation triggers are logged for traceability.

