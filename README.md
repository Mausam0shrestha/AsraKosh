# AsraKosh# AsraKosh

**A web-based orphanage management and donor transparency system for Nepal.**

AsraKosh helps orphanages manage children's records, needs and expenses, and lets donors and sponsors see where their money goes. Donations are paid online through Khalti, every important action is written to an audit trail, and an AI service forecasts donations and flags unusual expenses.

> Final Year Project, BSc (Hons) Computing, London Metropolitan University (Nepal)
> Student: Mausam Shrestha | London Met ID: 24045923 | College ID: NP05CP4A240276
> Internal supervisor: Mr. Khilendra Chaudhary | External supervisor: Mr. Abhinab Shrestha

**Status:** In development (Agile Scrum, 6 sprints, target completion April 2027)

---

## The Problem

Many orphanages keep records on paper or in spreadsheets, and donors have little way to check how their donations are used. This leads to weak trust, little accountability and hard-to-spot misuse of funds.

## Key Features

**Public visitors**
- Browse the orphanage, current needs and child stories (no private details shown)
- View the public transparency page

**Donors**
- Donate to a specific need through Khalti (sandbox)
- Server-side payment verification
- Email and PDF receipt, plus donation history

**Sponsors**
- Send a sponsorship request for a child
- After admin approval, view milestone and health updates in a sponsor portal

**Staff and Admin**
- Manage children, needs, expenses and users
- Approve or reject sponsorship requests
- Role-based access (Spatie) from a single login page
- Reports and dashboards
- Audit trail: who did what, when, with old and new values

**AI Insights**
- **Holt-Winters** exponential smoothing to forecast donations
- **Isolation Forest** to detect unusual expenses

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel (PHP) |
| Frontend | Blade, Tailwind CSS |
| Database | MySQL |
| Auth and roles | Laravel Breeze, Spatie Permission |
| Payments | Khalti ePayment (sandbox) |
| AI service | Python, FastAPI, statsmodels, scikit-learn |
| Methodology | Agile Scrum |

## Architecture

```
Browser  ->  Laravel app  ->  MySQL
                 |
                 +--> Khalti API       (payment initiate and verify)
                 +--> FastAPI service  (forecast and anomaly detection)
```

The browser talks only to Laravel. Laravel calls the FastAPI service and shows the results on the admin AI Insights page.

## Project Structure

```
asrakosh/
├── laravel-app/   # Main web application
├── ai-service/    # Python FastAPI service (forecasting and anomaly detection)
└── docs/          # Diagrams, UI design, proposal, report, logbooks, planning
```

## Getting Started

> Setup steps will be filled in as development progresses.

**Requirements:** PHP 8.2+, Composer, Node.js 18+, MySQL, Python 3.10+

**Laravel app**
```bash
cd laravel-app
composer install
npm install
cp .env.example .env
php artisan key:generate
# set DB and Khalti sandbox keys in .env
php artisan migrate --seed
npm run dev
php artisan serve
```

**AI service**
```bash
cd ai-service
python -m venv venv
source venv/bin/activate      # Windows: venv\Scripts\activate
pip install -r requirements.txt
uvicorn app.main:app --reload --port 8001
```

## Documentation

Diagrams (ERD, use case, DFD, activity), UI/UX designs, planning (WBS and Gantt) and reports are in the [`docs/`](docs/) folder.

## Roadmap

- [x] Proposal, planning and UI/UX design
- [ ] Authentication and roles
- [ ] Children, needs and expense management
- [ ] Donations and Khalti payment
- [ ] Sponsorship workflow and sponsor portal
- [ ] Audit trail and reports
- [ ] AI forecasting and anomaly detection
- [ ] Testing, user manual and deployment

## Author

**Mausam Shrestha**, London Metropolitan University (Nepal)

## License

This project is developed for academic purposes. All rights reserved unless a license is added.
