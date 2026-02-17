# DHL Domestic Rate Calculator MVP

![Tests](https://img.shields.io/badge/tests-22%20passed-brightgreen)
![Coverage](https://img.shields.io/badge/coverage-80.3%25-green)
![PHPStan](https://img.shields.io/badge/PHPStan-level%205-blueviolet)

**Time spent:** ~7 hours

**Note:** AI assistance (GitHub Copilot) was used during development.

---

Please note down the time you're working on this task.
We think you shouldn't need to work for more than ~1 day on it. If you think that's not enough, please get in touch with us and we'll discuss whether we can skip some of the acceptance criteria.
It's OK if not everything is perfect, we can discuss those things in our meeting.

**Background**

Imagine Pirate Ship wants to expand to the German market. In that case we'd need to implement a public rate calculator, that offers our potential German users a means to rate their packages and compare options.

**Acceptance Criteria**

- Users are able to rate the following services: `DHL Paket 2 kg`, `DHL Paket 5 kg`, `DHL Paket 10 kg`, `DHL Paket 31,5 kg`, `Päckchen S`, `Päckchen M`
- Only domestic rates (shipping from Germany to Germany) are presented, no international options needed as of now
- Users can enter Weight and Dimensions
- Based on Weight and Dimensions, available services should be shown including a price in Euro
- Relevant restrictions and limits are shown (dimensions, weight, insured value, ...)
- Rates are displayed in Euro
- Weights are entered in KG
- Dimensions are entered in CM

**Technical Details**

- Your code should be committed to this git repository.
- You should use PHP but you may choose the rest of the technology stack freely, including frameworks (if any), libraries, front-end technology, tools, etc.
- The frontend must be HTML in a web browser.
- You can choose how to implement the requirements technically. The following extra points are for inspiration only, **but not compulsory**. **The main objective is to fulfil the Acceptance Criteria.**
    - Provide ideas or features that improve UX ("What is the best option to ship my package? What is the cheapest option to ship my package? What is the easiest UX we can think of?") that go beyond the MVP acceptance criteria (either implemented or presented as ideas)
    - Make it possible to perform all user actions via a (REST) API (no authentication needed)
    - Make the frontend talk to the API, using AJAX requests, instead of full page refreshes.
    - Create a testing strategy, including manual and/or automated tests.
- It's fine if the requirements are not completed fully. However, we would like you to be able to talk about all of them.

**References**

- DHL Pricing: https://www.dhl.de/de/privatkunden/pakete-versenden/deutschlandweit-versenden/paket-und-paeckchen.html
- Existing Pirate Ship Rates Calculator for shipping from US for inspiration: https://www.pirateship.com/rates

---

## Implementation Summary

All acceptance criteria are implemented:

| Criteria                                                | Status |
| ------------------------------------------------------- | ------ |
| Rate all 6 services (Paket 2/5/10/31.5kg, Päckchen S/M) | ✅     |
| Domestic rates only                                     | ✅     |
| Weight/Dimensions input                                 | ✅     |
| Show services with Euro prices                          | ✅     |
| Show restrictions and limits                            | ✅     |
| Weights in KG, Dimensions in CM                         | ✅     |

**Extra Features:**

- REST API with AJAX frontend (no page reloads)
- Automated testing (22 tests, 118 assertions)
- OpenAPI/Swagger documentation
- Rate limiting (60 req/min)
- API versioning (`/api/v1/rates`)
- Health check endpoint

---

## Setup

### Requirements

- PHP 8.2+
- Composer

### Installation

```bash
git clone <repository-url>
cd deep-dive-sibylle
composer install
cp .env.example .env
php artisan key:generate
```

### Run

```bash
php artisan serve
```

Open http://localhost:8000

**Swagger API Documentation:**

```bash
php artisan l5-swagger:generate
```

Open http://localhost:8000/api/documentation

### Development

**Run Tests:**

```bash
php artisan test
```

**Run Tests with Coverage:**

```bash
php artisan test --coverage
```

**Coverage Summary:**

| Component | Coverage |
|-----------|----------|
| DhlRateCalculator | 100% |
| RateController | 100% |
| RateRequestData | 100% |
| RateCalculatorInterface | 100% |
| **Total** | **80.3%** |

*Note: Unused Laravel scaffolding (User model, TelescopeServiceProvider) lowers overall coverage.*

**Code Style (Pint):**

```bash
./vendor/bin/pint
```

**Static Analysis (PHPStan Level 5):**

```bash
./vendor/bin/phpstan analyse
```

---

## API

### Calculate Rates

Returns available DHL shipping services for a given package.

**Endpoint:** `POST /api/rates`

**Headers:**
| Header | Value |
|--------|-------|
| Content-Type | application/json |
| Accept | application/json |

**Request Body:**
| Field | Type | Required | Constraints | Description |
|-------|------|----------|-------------|-------------|
| weight | number | ✓ | 0.01 – 31.5 | Package weight in kg |
| length | number | ✓ | 1 – 120 | Length in cm |
| width | number | ✓ | 1 – 60 | Width in cm |
| height | number | ✓ | 1 – 60 | Height in cm |

**Example Request:**

```bash
curl -X POST http://localhost:8000/api/rates \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"weight": 1.5, "length": 40, "width": 25, "height": 15}'
```

**Success Response (200):**

```json
{
    "input": {
        "weight": 1.5,
        "length": 40,
        "width": 25,
        "height": 15
    },
    "services": [
        {
            "id": "paeckchen_m",
            "name": "Päckchen M",
            "price": 5.19,
            "max_weight": 2,
            "max_dimensions": {
                "length": 60,
                "width": 30,
                "height": 15
            },
            "insured_value": null,
            "tracking": false
        },
        {
            "id": "paket_2kg",
            "name": "DHL Paket 2 kg",
            "price": 6.19,
            "max_weight": 2,
            "max_dimensions": {
                "length": 60,
                "width": 30,
                "height": 15
            },
            "insured_value": 500,
            "tracking": true
        }
    ]
}
```

**Validation Error Response (422):**

```json
{
    "message": "The weight field is required.",
    "errors": {
        "weight": ["The weight field is required."]
    }
}
```

**Response Fields:**
| Field | Type | Description |
|-------|------|-------------|
| id | string | Unique service identifier |
| name | string | Display name |
| price | number | Price in EUR (online price) |
| max_weight | number | Maximum weight in kg |
| max_dimensions | object | Maximum dimensions (length, width, height) in cm |
| insured_value | number \| null | Liability coverage in EUR (null = no coverage) |
| tracking | boolean | Shipment tracking available |

**Business Rules:**

- Dimensions are normalized (longest side = length)
- Girth formula: length + 2×width + 2×height (max 300 cm)
- Services sorted by price (cheapest first)
- Empty array if no services match

### API Versioning

The API supports versioning via URL prefix:

| Version | Endpoint        | Status              |
| ------- | --------------- | ------------------- |
| v1      | `/api/v1/rates` | Current             |
| -       | `/api/rates`    | Legacy (same as v1) |

### Health Check

**Endpoint:** `GET /api/health`

```bash
curl http://localhost:8000/api/health
```

**Response:**

```json
{
    "status": "ok",
    "timestamp": "2026-02-17T12:00:00+00:00",
    "version": "1.0.0"
}
```

### Rate Limiting

API requests are limited to **60 requests per minute** per IP address.

When exceeded, the API returns HTTP 429 with headers:

- `X-RateLimit-Limit: 60`
- `X-RateLimit-Remaining: 0`
- `Retry-After: <seconds>`

---

## Architecture

```
app/
├── Contracts/
│   └── RateCalculatorInterface.php   # Service interface (DI)
├── Data/
│   └── RateRequestData.php           # Request DTO with validation
├── Http/Controllers/Api/
│   └── RateController.php            # API endpoint
├── Providers/
│   └── AppServiceProvider.php        # Service bindings
└── Services/
    └── DhlRateCalculator.php         # DHL rate calculation logic

config/
└── dhl_services.php                  # DHL service definitions

tests/
├── Unit/DhlRateCalculatorTest.php    # Service unit tests
└── Feature/RateApiTest.php           # API integration tests
```

### Tech Stack

- **Framework:** Laravel 11
- **PHP:** 8.2+
- **Frontend:** Tailwind CSS (CDN), Vanilla JavaScript
- **Testing:** PHPUnit (22 tests, 118 assertions)
- **Code Quality:** Laravel Pint, PHPStan Level 5
- **API Docs:** OpenAPI/Swagger (L5-Swagger)

### Design Patterns

- **Dependency Injection:** `RateCalculatorInterface` allows swapping implementations
- **DTOs:** `RateRequestData` for typed request validation
- **Config-driven:** Service definitions in config for easy updates
