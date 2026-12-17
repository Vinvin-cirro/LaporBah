# 🏙️ LAPOR BAH!

### Citizen-Based Urban Safety & Infrastructure Monitoring System

\<p align="center">
&#x20; \<img src="images/laporbah-logo.png" alt="LAPOR BAH! Logo" width="180">
\</p>

\<p align="center">
&#x20; \<strong>Untuk Warga Medan.\</strong>\<br>
&#x20; A Smart City Initiative for Safer Neighborhoods.
\</p>

\<p align="center">   ![Laravel]\([https://img.shields.io/badge/Laravel-PHP-red?style=for-the-badge&logo=laravel](https://img.shields.io/badge/Laravel-PHP-red?style=for-the-badge\&logo=laravel))   ![MySQL]\([https://img.shields.io/badge/Database-MySQL-blue?style=for-the-badge&logo=mysql](https://img.shields.io/badge/Database-MySQL-blue?style=for-the-badge\&logo=mysql))   ![OpenStreetMap]\([https://img.shields.io/badge/Maps-OpenStreetMap-green?style=for-the-badge&logo=openstreetmap](https://img.shields.io/badge/Maps-OpenStreetMap-green?style=for-the-badge\&logo=openstreetmap))   ![Docker]\([https://img.shields.io/badge/GraphHopper-Docker-blue?style=for-the-badge&logo=docker](https://img.shields.io/badge/GraphHopper-Docker-blue?style=for-the-badge\&logo=docker)) \</p>

\<p align="center">   \<a href="[https://laporbah.biz.id](https://laporbah.biz.id)">🌐 Live Demo\</a> •   \<a href="#-fitur-utama">Features\</a> •   \<a href="#-instalasi">Installation\</a> •   \<a href="#-dokumentasi">Documentation\</a> \</p>

---

## 📌 About The Project

**LAPOR BAH!** merupakan aplikasi berbasis web yang dikembangkan untuk mendukung pemantauan keamanan lingkungan dan kondisi infrastruktur penerangan jalan umum (PJU) di Kota Medan.

Aplikasi ini menghubungkan masyarakat dengan pemerintah melalui sistem pelaporan digital yang memungkinkan warga melaporkan permasalahan di lingkungan sekitar, memantau perkembangan laporan, serta memperoleh informasi mengenai kondisi keamanan suatu wilayah.

Tidak hanya berfungsi sebagai platform pengaduan, LAPOR BAH! juga memanfaatkan pemetaan geografis dan analisis wilayah untuk membantu proses pemantauan serta pengambilan keputusan.

### 🎯 Project Objectives

- Meningkatkan partisipasi masyarakat dalam pemantauan lingkungan.
- Mempermudah pemerintah dalam menerima dan mengelola laporan warga.
- Memvisualisasikan persebaran permasalahan keamanan dan infrastruktur.
- Membantu masyarakat menentukan rute perjalanan yang lebih aman.
- Mendukung penerapan konsep **Smart City** melalui pemanfaatan teknologi digital dan data geografis.

---

## ✨ Fitur Utama

### 🧑‍🤝‍🧑 Citizen – Masyarakat

- **Digital Reporting** – Mengirim laporan permasalahan lingkungan dengan deskripsi, foto, kategori, dan titik koordinat.
- **Report Tracking** – Memantau perkembangan laporan menggunakan kode pelacakan.
- **Security Map** – Melihat persebaran laporan dan kondisi keamanan berdasarkan wilayah.
- **Safe Navigation** – Mendapatkan rekomendasi rute alternatif dengan mempertimbangkan area berisiko.
- **Statistics Dashboard** – Melihat statistik laporan dan informasi penanganan.
- **Notifications** – Mendapatkan informasi mengenai perubahan status dan perkembangan laporan.

### 🏛️ Governance – Pemerintah

- **Report Management** – Mengelola dan memverifikasi laporan masyarakat.
- **Officer Assignment** – Menugaskan petugas untuk melakukan pemeriksaan atau penanganan.
- **Team Management** – Mengelola tim petugas dan pembagian tugas.
- **Geospatial Monitoring** – Memantau persebaran laporan melalui peta interaktif.
- **DBSCAN Clustering** – Mengidentifikasi konsentrasi laporan berdasarkan lokasi geografis.
- **Operational Monitoring** – Memantau perkembangan dan bukti penyelesaian pekerjaan petugas.
- **Statistics Dashboard** – Menganalisis data laporan untuk mendukung pengambilan keputusan.

### 👷 Officer – Petugas Lapangan

- **Task Management** – Melihat tugas pemeriksaan dan penanganan yang diberikan.
- **Field Inspection** – Melakukan pemeriksaan langsung terhadap kondisi di lapangan.
- **Progress Updates** – Mengirim pembaruan perkembangan pekerjaan.
- **Evidence Submission** – Mengunggah foto dokumentasi sebagai bukti pemeriksaan dan penanganan.

### ⚙️ Superadmin – Administrator

- **User Management** – Mengelola akun dan hak akses pengguna.
- **Role Management** – Mengatur peran pengguna dalam sistem.
- **System Settings** – Mengelola konfigurasi aplikasi.
- **Application Management** – Mengelola kebutuhan administratif sistem.

---

## 🔄 Report Workflow

LAPOR BAH! menerapkan alur pelaporan bertahap untuk memastikan setiap laporan melalui proses pemeriksaan dan validasi sebelum masuk ke tahap penanganan.

```mermaid
flowchart TD
    A([Citizen Submits Report]) --> B[Pending]
    B --> C{Governance Review}

    C -->|Assign Inspection| D[Verifying]
    D --> E[Officer Inspection]
    E --> F[Awaiting Approval]
    F --> G{Governance Approval}

    G -->|Approved| H[Verified]
    G -->|Reinspection| D
    G -->|Rejected| I[Rejected]

    C -->|Direct Verification| H

    H --> J[Investigating]
    J --> K[Field Handling]
    K --> L([Resolved])
```

### Report Status

| Status              | Description                             |
| ------------------- | --------------------------------------- |
| `pending`           | Laporan baru diterima.                  |
| `verifying`         | Laporan sedang diperiksa petugas.       |
| `awaiting_approval` | Hasil pemeriksaan menunggu persetujuan. |
| `verified`          | Laporan telah diverifikasi.             |
| `investigating`     | Laporan memasuki proses penanganan.     |
| `resolved`          | Permasalahan telah diselesaikan.        |
| `rejected`          | Laporan ditolak oleh Governance.        |

---

## 📍 Report Categories

LAPOR BAH! memiliki empat kategori utama laporan:

| Category       | Description                                               |
| -------------- | --------------------------------------------------------- |
| 💡 PJU Rusak   | Kerusakan fasilitas penerangan jalan umum.                |
| 🌑 Area Gelap  | Area yang memiliki pencahayaan kurang atau tidak memadai. |
| 🚨 Begal/Curas | Laporan kejadian atau indikasi tindak kejahatan jalanan.  |
| 📋 Lain-lain   | Permasalahan lingkungan lainnya.                          |

---

## 🗺️ Smart Mapping & Safe Navigation

Sistem pemetaan LAPOR BAH! memanfaatkan data geografis untuk memberikan informasi mengenai persebaran permasalahan di Kota Medan.

**1. Interactive Security Map**

Menampilkan lokasi laporan masyarakat menggunakan OpenStreetMap dan Leaflet.

**2. DBSCAN Clustering**

Menggunakan algoritma Density-Based Spatial Clustering of Applications with Noise (DBSCAN) untuk mengidentifikasi area dengan konsentrasi laporan tinggi.

**3. Risk Area Visualization**

Laporan yang telah berstatus `verified` atau `investigating` digunakan dalam perhitungan area risiko. Setiap titik laporan dikonversi menjadi zona berbentuk lingkaran dengan radius 300 meter.

**4. Safe Navigation**

Menggunakan GraphHopper untuk menghitung rute perjalanan dan mempertimbangkan zona risiko sehingga pengguna dapat memperoleh alternatif perjalanan yang lebih aman.

---

## 🛠️ Tech Stack

| Technology        | Usage                        |
| ----------------- | ---------------------------- |
| PHP 8.3           | Backend programming language |
| Laravel           | Web application framework    |
| MySQL             | Relational database          |
| JavaScript        | Frontend interactivity       |
| Bootstrap 5.3.3   | UI framework                 |
| Leaflet.js        | Interactive mapping          |
| OpenStreetMap     | Geographic map data          |
| GraphHopper       | Route calculation            |
| Docker            | GraphHopper containerization |
| Cloudflare Tunnel | Public application access    |

---

## 🏗️ System Architecture

```mermaid
flowchart TB
    A[Citizen] --> D[LAPOR BAH! Web Application]
    B[Officer] --> D
    C[Governance / Superadmin] --> D

    D --> E[Laravel Backend]
    E --> F[(MySQL Database)]

    E --> G[Mapping Service]
    G --> H[OpenStreetMap / Leaflet]

    E --> I[Geospatial Analysis]
    I --> J[DBSCAN Clustering]

    E --> K[Routing Service]
    K --> L[GraphHopper - Docker]

    M[Cloudflare Tunnel] --> D
    N[Public Internet] --> M
```

---

## 🚀 Instalasi

### Prerequisites

Pastikan perangkat telah memiliki:

- PHP 8.3 atau versi yang kompatibel.
- Composer.
- MySQL.
- Node.js dan NPM.
- Git.
- Docker Desktop (untuk menjalankan GraphHopper).

### 1. Clone Repository

```bash
git clone <YOUR_REPOSITORY_URL>
```

Masuk ke direktori project:

```bash
cd laporbah
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Environment Configuration

Salin file environment:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### 4. Database Configuration

Buat database MySQL dengan nama `laporbah`, kemudian sesuaikan konfigurasi database pada file `.env`.

```env
APP_NAME="LAPOR BAH!"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laporbah
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL lokal.

### 5. Run Migrations

```bash
php artisan migrate
```

Jika project menyediakan seeder:

```bash
php artisan db:seed
```

Untuk mengisi data demonstrasi laporan:

```bash
php artisan db:seed --class=DemoReportSeeder
```

Seeder demonstrasi membutuhkan minimal satu akun Governance dan dua akun Officer.

### 6. Storage Configuration

```bash
php artisan storage:link
```

### 7. Run Application

Jalankan server Laravel:

```bash
php artisan serve
```

Jalankan frontend development server:

```bash
npm run dev
```

Akses aplikasi melalui:

```text
http://127.0.0.1:8000
```

---

## 🐳 GraphHopper Setup

LAPOR BAH! menggunakan GraphHopper sebagai routing engine untuk mendukung fitur navigasi.

GraphHopper dijalankan menggunakan Docker agar layanan routing dapat berjalan secara terpisah dari aplikasi Laravel.

Pastikan Docker Desktop telah berjalan dan konfigurasi GraphHopper telah disiapkan, termasuk data peta OpenStreetMap serta konfigurasi routing yang digunakan aplikasi.

Pastikan URL layanan GraphHopper telah disesuaikan dengan konfigurasi aplikasi Laravel sebelum menggunakan fitur Safe Navigation.

---

## 🌐 Live Demo

Aplikasi dapat diakses melalui:

[**https://laporbah.biz.id**](https://laporbah.biz.id)

Aplikasi saat ini dipublikasikan menggunakan Cloudflare Tunnel yang menghubungkan server Laravel lokal dengan domain publik.

> Catatan: Ketersediaan demo bergantung pada kondisi server dan koneksi perangkat yang menjalankan aplikasi.

---

## 📂 Project Structure

Struktur utama aplikasi Laravel:

```text
laporbah/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Citizen/
│   │   │   ├── Governance/
│   │   │   └── Officer/
│   │   └── Middleware/
│   │
│   ├── Models/
│   ├── Services/
│   └── Providers/
│
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
│
├── public/
│   ├── images/
│   └── storage/
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── citizen/
│       ├── governance/
│       ├── officer/
│       └── superadmin/
│
├── routes/
│   └── web.php
│
├── storage/
├── tests/
├── .env.example
└── README.md
```

*Struktur di atas merupakan gambaran pengelompokan komponen utama; sesuaikan dengan struktur aktual repository.*

---

## 📖 Dokumentasi

Dokumentasi tambahan mengenai sistem dapat mencakup:

- System Requirements Specification (SRS).
- System Design and Architecture.
- Entity Relationship Diagram (ERD).
- Database Schema.
- User Interface Design.
- Testing Documentation.
- Deployment Documentation.

---

## 🎓 Project Information

| Information         | Details                                                       |
| ------------------- | ------------------------------------------------------------- |
| Project Name        | LAPOR BAH!                                                    |
| Full Name           | Citizen-Based Urban Safety & Infrastructure Monitoring System |
| Project Type        | Web-Based Application                                         |
| Domain              | Smart City                                                    |
| Implementation Area | Medan, North Sumatra, Indonesia                               |
| Main Focus          | Public Safety & Infrastructure Monitoring                     |

---

## 👩‍💻 Developer

**Developed by Elsya Vindy**
For Pemantauan Kota Cerdas Class in Pradita University
Team:
- Jessica Munir
- Rahmat Nur Fahrudin
- Galih Febriyan
- Ezra Reginald Budiqinthara
- Elsya Vindy



LAPOR BAH! — Untuk Warga Medan.

\<p align="center">
&#x20; \<strong>Building a Safer and Smarter City, Together. 💙\</strong>
\</p>

