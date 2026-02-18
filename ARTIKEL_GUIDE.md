# Panduan Manajemen Artikel

Fitur manajemen artikel memungkinkan Anda untuk membuat, membaca, mengedit, dan menghapus artikel di Pondok Pesantren Darul Futuh.

## Setup Awal

### 1. Jalankan Migration
Sebelum menggunakan fitur artikel, jalankan migration untuk membuat tabel articles:

```bash
php artisan migrate
```

### 2. Konfigurasi Storage (Opsional)
Jika ingin menggunakan file storage untuk menyimpan gambar artikel, jalankan:

```bash
php artisan storage:link
```

## Fitur Utama

### Melihat Daftar Artikel
- **URL:** `/artikel`
- **Deskripsi:** Menampilkan semua artikel yang telah dipublikasikan
- **Akses:** Publik (tidak perlu login)

### Membuat Artikel Baru
- **URL:** `/artikel/create`
- **Deskripsi:** Form untuk membuat artikel baru
- **Akses:** Perlu login
- **Field yang bisa diisi:**
  - Judul Artikel (required)
  - Kategori (required): Wisuda, Kajian, Ekstra, Berita, Pengumuman, Prestasi, Kerjasama, Baksos
  - Ringkasan Artikel (opsional)
  - Konten Artikel (required)
  - Gambar Artikel (opsional): Max 2MB, format PNG/JPG/GIF

### Melihat Detail Artikel
- **URL:** `/artikel/{article}`
- **Deskripsi:** Menampilkan detail lengkap artikel beserta statistik (views, likes, comments)
- **Akses:** Publik (tidak perlu login)

### Mengedit Artikel
- **URL:** `/artikel/{article}/edit`
- **Deskripsi:** Form untuk mengedit artikel
- **Akses:** Hanya penulis artikel (pemilik/author)
- **Field yang bisa diubah:** Sama seperti form create

### Menghapus Artikel
- **URL:** DELETE `/artikel/{article}`
- **Deskripsi:** Menghapus artikel dan gambarnya dari sistem
- **Akses:** Hanya penulis artikel (pemilik/author)

## Struktur Database

### Tabel: articles

| Field | Type | Deskripsi |
|-------|------|-----------|
| id | BIGINT | Primary Key |
| title | STRING | Judul artikel |
| slug | STRING | URL-friendly title (unique) |
| content | TEXT | Isi artikel |
| category | STRING | Kategori artikel |
| image | STRING | Path gambar artikel |
| excerpt | TEXT | Ringkasan artikel |
| likes | INT | Jumlah like |
| comments | INT | Jumlah komentar |
| views | INT | Jumlah views |
| user_id | BIGINT | Foreign Key ke users |
| published | BOOLEAN | Status publikasi |
| published_at | TIMESTAMP | Tanggal publikasi |
| created_at | TIMESTAMP | Tanggal dibuat |
| updated_at | TIMESTAMP | Tanggal diupdate |

## Routes

| Method | URL | Controller | Name |
|--------|-----|-----------|------|
| GET | /artikel | ArticleController@index | articles.index |
| GET | /artikel/create | ArticleController@create | articles.create |
| POST | /artikel | ArticleController@store | articles.store |
| GET | /artikel/{article} | ArticleController@show | articles.show |
| GET | /artikel/{article}/edit | ArticleController@edit | articles.edit |
| PUT | /artikel/{article} | ArticleController@update | articles.update |
| DELETE | /artikel/{article} | ArticleController@destroy | articles.destroy |

## Contoh Penggunaan

### Membuat Artikel dari Blade Template

```blade
<a href="{{ route('articles.create') }}" class="btn btn-primary">
    Buat Artikel Baru
</a>
```

### Menampilkan Link ke Artikel

```blade
<a href="{{ route('articles.show', $article) }}">
    {{ $article->title }}
</a>
```

### Menampilkan List Artikel

```blade
@foreach ($articles as $article)
    <h2>{{ $article->title }}</h2>
    <p>{{ $article->excerpt }}</p>
    <a href="{{ route('articles.show', $article) }}">Baca selengkapnya</a>
@endforeach
```

## Model Relationships

### User Model
```php
public function articles()
{
    return $this->hasMany(Article::class);
}
```

### Article Model
```php
public function user()
{
    return $this->belongsTo(User::class);
}
```

## Authorization/Policy

Artikel dilindungi dengan policy yang mengatur:
- **Create:** Hanya user yang login
- **Update:** Hanya penulis/author dari artikel
- **Delete:** Hanya penulis/author dari artikel
- **View:** Publik untuk semua

Gunakan authorization check di controller atau blade:
```php
$this->authorize('update', $article); // Di controller
```

```blade
@can('update', $article)
    <a href="{{ route('articles.edit', $article) }}">Edit</a>
@endcan
```

## Tips & Tricks

1. **Slug Otomatis:** Slug artikel dibuat otomatis dari judul
2. **Views Counter:** Setiap kali artikel dibuka, view counter otomatis bertambah
3. **Gambar Storage:** Gambar disimpan di `storage/app/public/articles/`
4. **Related Articles:** Di halaman detail artikel, ditampilkan artikel terkait dengan kategori yang sama
5. **Excerpt Otomatis:** Jika excerpt tidak diisi, akan menggunakan 100 karakter pertama dari konten

## Troubleshooting

### Gambar tidak muncul
1. Pastikan sudah menjalankan `php artisan storage:link`
2. Cek folder `storage/app/public/articles/`
3. Pastikan permission folder sudah benar

### Migration Error
```bash
php artisan migrate:refresh  # Reset dan jalankan ulang
```

### Authorization Error
Pastikan user yang login adalah pemilik artikel untuk mengedit/menghapus.

## Versi Laravel
Fitur ini menggunakan Laravel 11+ dengan Eloquent ORM dan Authorization Policy.
