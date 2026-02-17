# DHL Domestic Rate Calculator MVP

Please note down the time you're working on this task.
We think you shouldn't need to work for more than ~1 day on it. If you think that's not enough, please get in touch with us and we'll discuss whether we can skip some of the acceptance criteria.
It's OK if not everything is perfect, we can discuss those things in our meeting.


**Background**

Imagine Pirate Ship wants to expand to the German market. In that case we'd need to implement a public rate calculator, that offers our potential German users a means to rate their packages and compare options.


**Acceptance Criteria**

* Users are able to rate the following services: `DHL Paket 2 kg`, `DHL Paket 5 kg`, `DHL Paket 10 kg`, `DHL Paket 31,5 kg`, `Päckchen S`, `Päckchen M`
* Only domestic rates (shipping from Germany to Germany) are presented, no international options needed as of now
* Users can enter Weight and Dimensions
* Based on Weight and Dimensions, available services should be shown including a price in Euro
* Relevant restrictions and limits are shown (dimensions, weight, insured value, ...)
* Rates are displayed in Euro
* Weights are entered in KG
* Dimensions are entered in CM


**Technical Details**

* Your code should be committed to this git repository.
* You should use PHP but you may choose the rest of the technology stack freely, including frameworks (if any), libraries, front-end technology, tools, etc.
* The frontend must be HTML in a web browser.
* You can choose how to implement the requirements technically. The following extra points are for inspiration only, **but not compulsory**. **The main objective is to fulfil the Acceptance Criteria.**
  * Provide ideas or features that improve UX ("What is the best option to ship my package? What is the cheapest option to ship my package? What is the easiest UX we can think of?") that go beyond the MVP acceptance criteria (either implemented or presented as ideas)
  * Make it possible to perform all user actions via a (REST) API (no authentication needed)
  * Make the frontend talk to the API, using AJAX requests, instead of full page refreshes.
  * Create a testing strategy, including manual and/or automated tests.
* It's fine if the requirements are not completed fully. However, we would like you to be able to talk about all of them.


**References**

* DHL Pricing: https://www.dhl.de/de/privatkunden/pakete-versenden/deutschlandweit-versenden/paket-und-paeckchen.html
* Existing Pirate Ship Rates Calculator for shipping from US for inspiration: https://www.pirateship.com/rates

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

---

## API

### Calculate Rates

```
POST /api/rates
Content-Type: application/json

{
  "weight": 1.5,
  "length": 30,
  "width": 20,
  "height": 10
}
```

**Response:**
```json
[
  {
    "name": "DHL Paket 2 kg",
    "price": 4.99,
    "maxWeight": 2,
    "maxLength": 60,
    "maxGirth": 90,
    "insuredValue": 500
  }
]
```
