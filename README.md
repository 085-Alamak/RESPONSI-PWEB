# Homely — Recipes made by you

Aplikasi resep sederhana yang dibuat ulang menggunakan **HTML, CSS, JavaScript, dan PHP** murni (tanpa framework), meniru tampilan dan fungsi dari https://shimmering-otter-d9aa24.netlify.app/.

## Fitur
- Halaman utama menampilkan daftar resep (atau kondisi kosong "No recipes yet")
- Tambah resep baru: judul, kategori, URL gambar (opsional), deskripsi, waktu masak, porsi, bahan (satu per baris), dan langkah (satu per baris)
- Lihat detail resep
- Edit resep
- Hapus resep (dengan konfirmasi via JavaScript)
- Data disimpan di `data/recipes.json` (tidak perlu database)

## Cara menjalankan

Pastikan PHP sudah terpasang (PHP 7.4+ atau 8.x), lalu jalankan dari dalam folder proyek:

```bash
php -S localhost:8000
```

Kemudian buka `http://localhost:8000/` di browser.

Bisa juga dijalankan di server dengan Apache/Nginx + PHP (XAMPP, Laragon, dsb.), cukup taruh folder ini di direktori web server (misalnya `htdocs/homely`).

**Penting:** pastikan folder `data/` bisa ditulis oleh web server (permission write), karena resep disimpan dalam file `data/recipes.json`.

## Struktur proyek

```
homely/
├── index.php              # Halaman daftar resep
├── add-recipe.php         # Form tambah resep
├── edit-recipe.php        # Form edit resep
├── view-recipe.php        # Detail resep
├── delete-recipe.php      # Handler hapus resep
├── includes/
│   ├── config.php         # Konfigurasi (kategori, path data)
│   ├── functions.php       # Fungsi bantu (baca/tulis data, dsb.)
│   ├── header.php         # Layout bagian atas
│   └── footer.php         # Layout bagian bawah
├── assets/
│   ├── css/style.css      # Semua styling
│   └── js/script.js       # Konfirmasi hapus, dsb.
└── data/
    └── recipes.json       # Penyimpanan data resep (format JSON)
```
