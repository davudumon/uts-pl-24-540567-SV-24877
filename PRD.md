# PRD: Favorit Buku

## Masalah
Pengelola katalog perlu menandai buku yang ingin diprioritaskan tanpa mengubah
data katalog. Saat ini daftar buku tidak menyimpan pilihan pribadi pengguna.

## Penggunanya siapa
Pengelola perpustakaan yang sudah login dan mengelola katalog buku.

## Out of scope
Fitur ini tidak menyediakan peminjaman, stok, rekomendasi otomatis, favorit
bersama antar pengguna, atau pengaturan jumlah favorit.

## Acceptance criteria
1. Pengguna terautentikasi dapat menambahkan favorit buku lewat
   `POST /api/books/{book}/favorite`; respons `201` dan buku muncul dalam
   `GET /api/favorites`.
2. Satu pengguna hanya boleh memiliki maksimal **lima** buku favorit. Upaya
   menambah buku keenam mendapat `422` dan jumlah favorit tetap lima.
3. Menambahkan favorit yang sudah ada mendapat `409`; tidak ada baris duplikat.
4. Menghapus favorit lewat `DELETE /api/books/{book}/favorite` mendapat `204`;
   buku tersebut tidak lagi muncul di `GET /api/favorites`.
5. Semua endpoint favorit menolak pengguna tanpa autentikasi dengan `401`.
