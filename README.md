# 🌐 TechNews ID — Automated Indonesian Technology News Portal

[![Joomla 6](https://img.shields.io/badge/CMS-Joomla%206.0-185b96?style=for-the-badge&logo=joomla&logoColor=white)](https://joomla.org)
[![PHP 8.3](https://img.shields.io/badge/PHP-8.3-777bb4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![WCAG 2.2 AA](https://img.shields.io/badge/A11y-WCAG%202.2%20AA-008000?style=for-the-badge&logo=w3c&logoColor=white)](https://www.w3.org/WAI/standards-guidelines/wcag/)
[![Live Demo](https://img.shields.io/badge/Live%20Demo-technews--id.rf.gd-cc0000?style=for-the-badge&logo=google-chrome&logoColor=white)](http://technews-id.rf.gd)

**TechNews ID** adalah portal kurasi dan agregasi berita teknologi modern berbahasa Indonesia yang dibangun di atas **CMS Joomla 6** dengan arsitektur **Automated Real-Time Multi-Source Ingestion Engine**, antarmuka editorial terinspirasi oleh **CNN International**, serta kepatuhan penuh terhadap standar aksesibilitas disabilitas **WCAG 2.1/2.2 Level AA**.

---

## 🚀 Fitur Unggulan

### 1. 🤖 Multi-Source News Aggregator Engine (v3.0)
* **11+ Feed Syndication:** Mengagregasi berita dari outlet global (*The Verge, TechCrunch, Wired, Ars Technica, Engadget*) dan media nasional ternama (*Jagat Review, Tech in Asia Indonesia, Antara News, CNN Indonesia, CNBC Indonesia, Hacker News*).
* **NLP & Word Boundary Classifier:** Menggunakan regex berbatas kata (`\b`) dan pembobotan skor kata kunci kontekstual untuk mencegah *misclassification* dan menyaring topik yang tidak relevan secara ketat.
* **Anti-Duplicate Hash Guard:** Melacak GUID dan alias unik sebelum injeksi ke database untuk mencegah duplikasi artikel.
* **Canonical Attribution Badge:** Menyematkan badge atribusi sumber asli dan link kanonikal secara transparan pada setiap artikel.

### 2. ♿ Comprehensive WCAG 2.2 AA Accessibility Suite
Widget aksesibilitas mengambang (*floating widget*) ramah disabilitas yang mendukung:
* **Pengaturan Ukuran Font:** Skala teks dinamis (-1, default, +1, +2).
* **Mode Kontras Tinggi & Dark Mode:** Kontras tinggi (*high-contrast*), mode gelap, *grayscale*, dan mode inversi warna.
* **Font Ramah Disleksia:** Integrasi font khusus disleksia (*OpenDyslexic*).
* **Peregangan Spasi Teks:** Mengatur *letter-spacing* dan *line-height* untuk kenyamanan membaca.
* **Penyorot Tautan (Highlight Links) & Kursor Besar.**
* **Text-to-Speech (TTS) Bahasa Indonesia:** Pembaca suara berbasis *Web Speech Synthesis API* dengan dialek `id-ID`.

### 3. 🎨 Editorial UI/UX ala CNN International & Mobile-First
* **Tipografi Modern:** Menggunakan Google Font *Plus Jakarta Sans*.
* **Header Kontras Tinggi:** Header hitam pekat dengan aksen garis merah khas CNN (`#cc0000`).
* **Mobile App-Style Navigation:** Menu kategori di layar HP menggunakan *horizontal swipeable pills* yang ringkas, mencegah header membengkak dan memastikan berita tampil *above the fold*.
* **Layout Grid 2 Kolom Responsif:** Dilengkapi *featured hero article*, sub-artikel terstruktur, dan sidebar *Trending News* bernomor merah (1–5).
* **Micro-Interactions & Social Sharing:** Tombol baca selengkapnya dengan *outline red border*, tombol bagikan instan ke WhatsApp dan LinkedIn, serta template override halaman artikel berstandar Schema.org `NewsArticle`.
* **Rich Social Media Card (Open Graph):** Banner pratinjau editorial 1200×630 px beresolusi tinggi otomatis terpasang saat link dibagikan di LinkedIn, WhatsApp, Facebook, dan X.

### 4. ⚡ Headless Lazy WebCron (Cloud Self-Hosting)
* Memecahkan keterbatasan hosting gratis (seperti *timeout* dan proteksi bot cookie `aes.js`) menggunakan mekanisme **Lazy WebCron**: eksekusi agregasi otomatis terpicu secara *asynchronous* 3 detik setelah halaman dimuat oleh pengunjung nyata.
* Dilengkapi *server-side cooldown lock* (maksimal 1 eksekusi per 30–60 menit) untuk menjaga efisiensi sumber daya server.

---

## 🏗️ Arsitektur Sistem

```mermaid
flowchart TD
    subgraph DataSources["Sumber Berita Eksternal"]
        A1["Global Tech Feeds (The Verge, TechCrunch, Wired, Ars Technica)"]
        A2["Indonesia Tech Feeds (Jagat Review, Tech in Asia, Antara, CNBC)"]
        A3["Community Aggregators (Hacker News YC)"]
    end

    subgraph AggregatorEngine["News Ingestion & Processing Core"]
        B1["Fetch Feeds (cURL / XML Parser)"]
        B2["Keyword & Word-Boundary Filter"]
        B3["Auto Translation & Normalizer (id-ID)"]
        B4["Anti-Duplicate Guard (GUID / Alias)"]
    end

    subgraph Storage["Database & CMS Core (Joomla 6)"]
        C1[("MySQL Database (kiriv_content)")]
        C2["Joomla 6 Content Routing & Category Blog"]
        C3["Smart Search Engine (com_finder)"]
    end

    subgraph Presentation["Frontend Editorial & A11y Suite"]
        D1["CNN-Style Responsive Grid Layout"]
        D2["Accessibility Engine (WCAG 2.2 AA)"]
        D3["Lazy WebCron Background Trigger"]
    end

    DataSources --> B1
    B1 --> B2
    B2 --> B3
    B3 --> B4
    B4 --> C1
    C1 --> C2
    C2 --> C3
    C2 --> D1
    D1 --> D2
    D1 -.->|"Async Trigger (Cooldown 30m)"| D3
    D3 -.->|"Background Ingest"| B1
```

---

## 📂 Struktur Direktori Utama

```text
├── cli/
│   ├── news_aggregator.php    # Core Multi-Source Ingestion & Classification Engine
│   ├── run_aggregator.bat     # Windows Batch Runner
│   └── silent_runner.vbs      # Headless Background Runner untuk Task Scheduler
├── media/templates/site/cassiopeia/
│   ├── css/
│   │   └── user.css           # Custom Editorial Theme (CNN Style & A11y Styles)
│   └── js/
│       └── user.js            # Accessibility Suite (WCAG AA) & Lazy WebCron Logic
├── images/technews/           # Asset visual beresolusi tinggi (Chip, Gadget, Cyber, Space)
├── configuration.php.dist     # Template konfigurasi Joomla (salin ke configuration.php; configuration.php di-gitignore)
└── technews_database_backup.sql # Dump Database Produksi (76 tabel)
```

---

## 🛠️ Instalasi & Menjalankan di Lokal

1. **Prasyarat:**
   * PHP >= 8.2 (dengan ekstensi `pdo_mysql`, `curl`, `simplexml`, `zip`)
   * MySQL >= 8.0
   * Apache / Nginx
   * Laragon / XAMPP (Rekomendasi: Laragon di Windows)

2. **Clone & Setup Database:**
   ```bash
   git clone https://github.com/dedyputra2024/technews-id.git
   cd technews-id
   ```
   * Buat database baru di MySQL (misalnya `joomla_db`).
   * Import file dump produksi [technews_database_backup.sql](technews_database_backup.sql) ke database tersebut.

3. **Konfigurasi Environment:**
   * Salin template `configuration.php.dist` menjadi `configuration.php` (karena `configuration.php` diabaikan oleh `.gitignore`):
     ```bash
     cp configuration.php.dist configuration.php
     ```
   * Sesuaikan kredensial database (`$host`, `$user`, `$password`, `$db`, `$dbprefix`) di dalam `configuration.php`.
   * Buka website di browser (misalnya `http://localhost/technews-id`).

4. **Eksekusi Penarikan Berita Manual:**
   ```bash
   php cli/news_aggregator.php
   ```

---

## 👨‍💻 Pengembang

Dikembangkan oleh **Dedy Saputra** ([@dedyputra2024](https://github.com/dedyputra2024)) sebagai proyek portofolio komprehensif yang mengintegrasikan rekayasa CMS modern, otomatisasi data pipeline, optimasi frontend editorial, dan standar aksesibilitas web internasional.

* **GitHub:** [https://github.com/dedyputra2024](https://github.com/dedyputra2024)
* **Live Website:** [http://technews-id.rf.gd](http://technews-id.rf.gd)
