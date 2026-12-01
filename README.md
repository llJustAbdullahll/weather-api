# Weather API

A RESTful API built with Laravel that fetches weather data from the Visual Crossing Weather API and returns it as JSON.

This project focuses on working with Third-Party APIs, Caching, Environment Variables, and Rate Limiting.

Project Challenge: https://roadmap.sh/projects/weather-api-wrapper-service
## Features

- Fetch weather data for any city.
- Integrate with the Visual Crossing Weather API.
- Cache weather data for one hour to reduce external API requests.
- Use environment variables to store the API key securely.
- Apply Rate Limiting to prevent excessive requests.
- Return JSON responses with appropriate HTTP status codes.

## Requirements

- PHP
- Composer
- MySQL
- Visual Crossing API Key

## Installation

1. Clone the repository:

```bash
git clone https://github.com/llJustAbdullahll/weather-api.git
```

2. Navigate to the project directory:

```bash
cd weather-api
```

3. Install dependencies:

```bash
composer install
```

4. Create your environment file:

```bash
cp .env.example .env
```

5. Generate the application key:

```bash
php artisan key:generate
```

6. Configure your database and API key in the `.env` file:

```env
DB_DATABASE=weather-api
WEATHER_API_KEY=your_api_key
```

7. Run database migrations:

```bash
php artisan migrate
```

8. Start the development server:

```bash
php artisan serve
```

## API Endpoint

### Get Weather by City

**GET** `/api/weather/{city}`

Example:

```http
GET http://127.0.0.1:8000/api/weather/Cairo
```

## External API

This project uses [Visual Crossing Weather API](https://www.visualcrossing.com/weather-api/) to retrieve weather data.
