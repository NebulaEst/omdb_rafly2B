# OMDB Rafly 2B

Aplikasi web berbasis Laravel untuk menampilkan data film dari OMDb API, dilengkapi fitur autentikasi dan dashboard.

## Fitur

- Autentikasi pengguna (registrasi, login, logout)
- Dashboard pengguna
- Pencarian dan tampilan data film dari OMDb API
- [ISI: fitur lain, jika ada]

## Teknologi

- PHP, Laravel 12
- Tailwind CSS
- Vite
- OMDb API

## Prasyarat

- PHP 8.2 atau lebih baru
- Composer
- Node.js dan npm
- API key OMDb (gratis di https://www.omdbapi.com/apikey.aspx)

## Cara Menjalankan

1. Clone repositori:

   ```bash
   git clone https://github.com/NebulaEst/omdb_rafly2B.git
   cd omdb_rafly2B
   ```

2. Pasang dependensi:

   ```bash
   composer install
   npm install
   ```

3. Siapkan environment:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Isi API key OMDb di file `.env`:

   ```
   OMDB_API_KEY=[ISI: sesuaikan dengan nama variabel di kode]
   ```

5. Jalankan migrasi database:

   ```bash
   php artisan migrate
   ```

6. Jalankan aplikasi (dua terminal):

   ```bash
   php artisan serve
   npm run dev
   ```

   Buka http://127.0.0.1:8000

## Pengembang

Rafly Al Razaq, D3 Sistem Informasi, Politeknik Negeri Padang
GitHub: [@NebulaEst](https://github.com/NebulaEst)
