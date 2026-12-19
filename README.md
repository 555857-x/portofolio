# Portofolio Muhammad Ardra Wirya

Proyek akhir Praktikum Pemrograman Web Lanjut (PPW2), TRPL Sekolah Vokasi UGM.
Dikerjakan individu oleh **Muhammad Ardra Wirya (NIM 555857)**.

## Deskripsi domain

Aplikasi web portofolio pribadi berbasis Laravel 12. Pengunjung bisa melihat daftar
project, mencari dan memfilter project, membuka detail project beserta galerinya, dan
mengirim pesan lewat form kontak. Admin mengelola isi portofolio dari panel `/post`.

Padanan istilah panduan UAS dengan domain ini:

| Istilah panduan UAS | Di aplikasi ini | URL / tabel |
| --- | --- | --- |
| Item | Project | `/projects`, tabel `projects` |
| Kategori | Category | tabel `categories` |
| Tag | Technology (many-to-many) | tabel `technologies`, pivot `project_technology` |
| Galeri | ProjectImage | tabel `project_images` |
| Pesan masuk | Contact | tabel `contacts`, `/post/contacts` |
| Panel admin `/post/items` | `/post/projects` | |

**Field khusus domain:** `project_date` (tanggal project dibuat). Kolom ini ada di
migration, `$fillable` model `Project`, aturan validasi `nullable|date`, form admin,
filter sort `?sort=tanggal`, halaman publik, dan API Resource.

## Fitur per pertemuan

| Pertemuan | Fitur |
| --- | --- |
| 4-6 | Routing, view Blade, controller, CRUD project |
| 7 | Eloquent ORM, scope `published()` / `draft()`, soft delete (trash, restore, force delete) |
| 8 | Seeder (8 project nyata + 25 dari factory) dan pagination |
| 9 | Login Breeze, middleware `auth` + `admin` pada grup `/post` |
| 10 | Dashboard admin (card total project, kategori, technology, project terbaru, pesan belum dibaca), upload thumbnail, galeri gambar |
| 11 | Search judul dan deskripsi, filter kategori dan technology, sorting, `withQueryString()`, slug |
| 12 | REST API + API Resource, rate limit API 60/menit dan form kontak 3/menit, pesan masuk admin |
| 13 | Cache (`Cache::remember` + `Cache::forget`), queue job `SendContactNotification`, failed job |
| 14 | Factory, 85 test (Feature + Unit), Docker Compose (app, queue, db) |

## Instalasi lokal

Kebutuhan: PHP 8.2+, Composer, Node.js 20+, MySQL/MariaDB (XAMPP) atau SQLite.

```bash
git clone <url-repository> portofolio
cd portofolio
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Atur database di `.env`, dan pastikan `QUEUE_CONNECTION=database`. Lalu:

```bash
php artisan migrate:fresh --seed
php artisan storage:link
npm run build        # atau npm run dev saat pengembangan
```

Jalankan di tiga terminal:

```bash
php artisan serve
php artisan queue:work
php artisan test
```

## Akun contoh

| Peran | Email | Password |
| --- | --- | --- |
| Admin | admin@example.com | password123 |
| User biasa (dapat 403 di `/post`) | test@example.com | password |

Ganti password admin di server production.

## Halaman utama

| URL | Keterangan |
| --- | --- |
| `/` | Beranda (project unggulan, skill, pengalaman; di-cache) |
| `/projects?search=&category=&technology=&sort=` | Daftar project, 9 per halaman. `sort`: `terlama`, `az`, `judul`, `tanggal` |
| `/projects/{slug}` | Detail project + galeri |
| `/contact` | Form kontak (POST dibatasi 3 kali per menit per IP) |
| `/login` | Login admin |
| `/post/dashboard` | Dashboard admin |
| `/post/projects` | CRUD project, upload thumbnail, galeri, trash |
| `/post/categories`, `/post/skills`, `/post/experiences`, `/post/educations` | CRUD data portofolio |
| `/post/contacts` | Pesan masuk |

## Endpoint API

Semua endpoint publik, format JSON lewat API Resource, dibatasi 60 request per menit per IP
(limiter `portfolio-api`). Lewat batas, respons HTTP 429.

| Method | Endpoint | Keterangan |
| --- | --- | --- |
| GET | `/api/projects?search=&category=` | Daftar project published, paginasi 9 |
| GET | `/api/projects/{slug}` | Detail satu project |
| GET | `/api/categories` | Daftar kategori |
| GET | `/api/technologies` | Daftar technology (tag) |

`ProjectResource` sengaja tidak mengirim `id`, `budget`, `status`, dan `deleted_at`
karena itu data internal.

## Cache dan queue

- Key cache: `portfolio.featured`, `portfolio.skills`, `portfolio.categories`,
  `portfolio.experiences`, `portfolio.educations`. Di-`forget` saat data terkait diubah
  di panel admin. Dashboard punya tombol untuk membersihkan key tersebut.
- Form kontak menyimpan pesan lalu men-dispatch job `SendContactNotification` ke tabel
  `jobs`. Worker `php artisan queue:work` memprosesnya. Job gagal masuk `failed_jobs`
  dan bisa diulang dengan `php artisan queue:retry all`.

## ERD

Gambar: [`docs/erd.png`](docs/erd.png). Sumber Mermaid: [`docs/erd.mmd`](docs/erd.mmd).

```mermaid
erDiagram
    CATEGORIES ||--o{ PROJECTS : "punya"
    PROJECTS ||--o{ PROJECT_IMAGES : "galeri"
    PROJECTS ||--o{ PROJECT_TECHNOLOGY : ""
    TECHNOLOGIES ||--o{ PROJECT_TECHNOLOGY : ""

    USERS {
        bigint id PK
        string email UK
        string role "admin / user"
    }
    CATEGORIES {
        bigint id PK
        string name
        string slug UK
    }
    PROJECTS {
        bigint id PK
        bigint category_id FK
        string name
        string slug UK
        string status "draft / published"
        date project_date "field khusus domain"
        string thumbnail
        timestamp deleted_at "soft delete"
    }
    PROJECT_IMAGES {
        bigint id PK
        bigint project_id FK
        string image
        string caption
    }
    TECHNOLOGIES {
        bigint id PK
        string name
        string slug UK
    }
    PROJECT_TECHNOLOGY {
        bigint project_id PK,FK
        bigint technology_id PK,FK
    }
    CONTACTS {
        bigint id PK
        string email
        text message
        boolean is_read
    }
    SKILLS {
        bigint id PK
        string name
        int level
    }
    EXPERIENCES {
        bigint id PK
        string position
        string company
    }
    EDUCATION {
        bigint id PK
        string institution
        string major
    }
```

## Testing

```bash
php artisan test
```

85 test lulus, termasuk Feature Test untuk halaman publik, akses admin (`/post` redirect ke
`/login`), login, CRUD dan upload, search dan filter, API dan rate limit, form kontak
dengan `Queue::fake()`, serta cache. Test memakai SQLite in-memory (lihat `phpunit.xml`).

## Deployment (Docker Compose)

Service di `docker-compose.yml`:

| Service | Peran |
| --- | --- |
| `app` | PHP 8.3 + Apache, melayani web di port 8012 |
| `queue` | Image yang sama, menjalankan `php artisan queue:work` |
| `db` | MariaDB 11.4, data di volume `db-data` |

Bila container `queue` mati, form kontak tetap tersimpan dan job menumpuk di tabel `jobs`
sampai worker hidup lagi.

Langkah di server:

```bash
git clone <url-repository> ~/portfolio
cd ~/portfolio
nano .env        # isi seperti contoh di bawah
docker compose up -d --build
docker compose exec -u www-data app php artisan migrate --seed --force
docker compose exec -u www-data app php artisan optimize
docker compose ps
```

Contoh isi `.env` production (nilai rahasia diganti sendiri, file ini tidak di-commit):

```
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...        # dari php artisan key:generate --show
APP_URL=http://IP-SERVER:8012
DB_CONNECTION=mariadb
DB_HOST=db
DB_PORT=3306
DB_DATABASE=portfolio_db
DB_USERNAME=portfolio_user
DB_PASSWORD=...
DB_ROOT_PASSWORD=...
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

Redeploy setelah ada perubahan kode:

```bash
git pull
docker compose up -d --build
docker compose exec -u www-data app php artisan migrate --force
docker compose exec -u www-data app php artisan optimize
```

URL server: `http://IP-SERVER:8012` (isi setelah deploy).

## Video UAS

- Video demo dan bedah kode: <link>
