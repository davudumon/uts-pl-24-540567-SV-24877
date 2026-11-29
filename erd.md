# ERD: Favorit Buku

## Tabel

### `users` (sudah ada)

| Kolom | Tipe / aturan |
|---|---|
| `id` | BIGINT, primary key |
| `name` | VARCHAR, NOT NULL |
| `email` | VARCHAR, NOT NULL, UNIQUE |
| `email_verified_at` | TIMESTAMP, NULL |
| `password` | VARCHAR, NOT NULL |
| `remember_token` | VARCHAR, NULL |
| `created_at`, `updated_at` | TIMESTAMP |

### `books` (sudah ada)

| Kolom | Tipe / aturan |
|---|---|
| `id` | BIGINT, primary key |
| `title` | VARCHAR, NOT NULL |
| `author` | VARCHAR, NOT NULL |
| `published_year` | UNSIGNED SMALLINT, NOT NULL |
| `created_at`, `updated_at` | TIMESTAMP |

### `favorites` (baru)

| Kolom | Tipe / aturan |
|---|---|
| `user_id` | BIGINT, NOT NULL, foreign key ke `users.id`, cascade saat user dihapus |
| `book_id` | BIGINT, NOT NULL, foreign key ke `books.id`, cascade saat buku dihapus |
| `created_at`, `updated_at` | TIMESTAMP |
| `(user_id, book_id)` | UNIQUE, mencegah favorit ganda |

## Relasi

- `users` 1 — 0..N `favorites`
- `books` 1 — 0..N `favorites`
- `users` N — M `books` melalui `favorites`

Batas maksimal lima favorit per pengguna adalah aturan bisnis dan ditegakkan
oleh API dalam transaksi; ia bukan batas skema yang dapat dinyatakan dengan
constraint unik atau foreign key biasa.
