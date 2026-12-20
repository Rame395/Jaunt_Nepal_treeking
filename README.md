# Jaunt Nepal: React frontend + Laravel backend

```
jaunt-nepal/
├── backend/    Laravel 11 – REST API (Sanctum tokens) + admin dashboard (Blade)
└── frontend/   React (Vite) – the public website, now loading everything from the API
```

## Requirements
- PHP 8.2+ with the `pdo_mysql` (or `pdo_sqlite`), `mbstring`, `openssl`, `fileinfo`, `gd` extensions (XAMPP/Laragon have these)
- Composer
- MySQL (or SQLite)
- Node.js 18+

## 1. Backend (Laravel)

```bash
cd backend
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
```

Create an empty MySQL database called `jaunt_nepal` (e.g. in phpMyAdmin) and check `DB_USERNAME` / `DB_PASSWORD` in `.env`.
*SQLite instead:* set `DB_CONNECTION=sqlite`, remove the other `DB_` lines and create an empty file `database/database.sqlite`.

```bash
php artisan migrate --seed    # creates tables and copies all treks, tours, guides, posts… from the old data files
php artisan storage:link      # makes uploaded images public
php artisan serve             # http://localhost:8000
```

**Admin dashboard:** http://localhost:8000/admin
- Email: `admin@jauntnepal.com`
- Password: `password`

**Demo traveler (for the website):** `traveler@example.com` / `password`

Change both passwords before going live.

## 2. Frontend (React)

```bash
cd frontend
npm install
cp .env.example .env          # VITE_API_URL=http://localhost:8000/api
npm run dev                   # http://localhost:5173
```

Keep both servers running. Seeded images are served from the React app's `public/images/hero` folder, so the admin panel shows them only while the React dev server runs (the address is set by `FRONTEND_URL` in `backend/.env`). Images uploaded in the admin panel are stored in Laravel.

## What's dynamic now

| Website | Comes from |
|---|---|
| Home page (top treks, destinations, activities, guides, reviews, blog, FAQs) | `GET /api/home` |
| Trekking list + search filters | `GET /api/treks?destination=&activity=&duration=` |
| Trek detail + **Book this trek** form | `GET /api/treks/{slug}`, `POST /api/bookings` |
| Tours, Activities, Destinations, Guides, Blog, Blog article | `GET /api/tours`, `/activities`, `/destinations`, `/guides`, `/posts`, `/posts/{slug}` |
| Contact form | `POST /api/contact` |
| Customize trip form | `POST /api/trip-requests` |
| Login / Register | `POST /api/login`, `POST /api/register` |
| **Profile page** (`/profile`) | `GET /api/user`, `PUT /api/profile`, `POST /api/profile/avatar`, `PUT /api/profile/password`, `GET /api/my/bookings`, `POST /api/bookings/{id}/cancel`, `GET /api/my/trip-requests` |

The "Stats" numbers on the home page (15+ years, 5,000+ travelers…) stay in `src/sections/Stats.jsx`.

### Profile page
After logging in, the avatar in the navbar opens a menu → **My profile**. It has:
- Header with photo (click the camera to upload), name, email, location, member-since date and booking stats
- **Overview** – personal details, next upcoming trip, quick links
- **My bookings** – every booking with status, reference, total, the admin's note; pending ones can be cancelled
- **Trip requests** – custom-trip requests and their status
- **Edit profile** – name, email, phone, city, country, date of birth, bio
- **Password** – change password (signs out other devices)
- Admin users also get an **Admin dashboard** button

### Admin dashboard
- **Dashboard** – revenue from confirmed/completed bookings, booking counts, pending items, 6-month bookings chart, most booked treks, latest bookings and messages
- **Bookings** – search and filter, change status (pending → confirmed → completed / cancelled) and leave a note the traveler sees on their profile
- **Trip requests**, **Messages** (unread shown in bold), **Users** (view profile and bookings, make someone admin, delete)
- Full add/edit/delete for **Treks** (itinerary, includes/excludes, image upload, featured on home, hide/show), **Tours**, **Activities**, **Destinations**, **Guides** (with photo), **Blog posts** (draft/published), **Testimonials**, **FAQs**

## Deploying
- Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, `FRONTEND_URL` and `CORS_ALLOWED_ORIGINS=https://your-site.com` in `backend/.env`
- Build the frontend with `VITE_API_URL=https://api.your-site.com/api npm run build` and upload `frontend/dist`

## Theme, layout and search (admin-controlled)

**Admin → Site settings → Theme** now controls, with a live preview: brand colours, menu (background, text, *active* link, *hover*), titles (colour + hover), body text, buttons (normal / hover / gold), arrows, footer, fonts, one text size, title scale, section spacing, corner style and animation level. The admin panel itself uses the same colours.
**Admin → Site settings → Home layout** turns home sections on/off and reorders them.
After pulling these changes run nothing extra – no migration is needed (settings are stored in the existing `site_settings` JSON).

New public pages/endpoints: `/regions/:slug` (region page, same layout as category pages), `/search?q=` (site-wide search page), `GET /api/search?q=`, `GET /api/regions`; `GET /api/regions/{slug}` now also returns the region's treks and categories.
