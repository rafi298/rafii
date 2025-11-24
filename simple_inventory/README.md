# Simple Inventory (PHP + SQLite)

Versi sederhana dari aplikasi inventory. Fitur:
- Tambah, edit, hapus item
- Menyimpan data ke SQLite (file `data/inventory.db`)
- Tampilan sederhana, tidak menggunakan JavaScript

Cara pakai:
1. Pastikan server PHP Anda mendukung SQLite (PDO SQLite).
2. Upload seluruh folder isi zip ke direktori web server.
3. Pastikan folder `data/` dapat ditulis oleh PHP (chmod 755 atau 775).
4. Buka `index.php` di browser. Jika file database belum ada, aplikasi akan mencoba membuatnya.
