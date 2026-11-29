# Rencana Pengerjaan

Urutan commit di bawah adalah urutan wajib. Setiap langkah memiliki hasil
terukur dan satu commit tersendiri; judul commit menjadi pengenal langkah di
`git log`.

| Langkah | Hasil yang bisa dinyatakan selesai/gagal | Commit (satu commit per langkah) |
|---|---|---|
| 1. Tetapkan kebutuhan dan kontrak | `PRD.md` berisi masalah, pengguna, batasan, dan kriteria uji; `erd.md` mencatat tabel/relasi; `openapi.yaml` memuat operasi dan status respons. | `docs: define book favorites requirements and contract` |
| 2. Buktikan aturan batas sebelum implementasi | Tes fitur mengirim enam permintaan favorit, mengharapkan lima berhasil dan permintaan keenam `422`; tes dijalankan dan hasil merah dicatat sebelum kode fitur dibuat. | `test: enforce five-favorite limit before implementation` |
| 3. Implementasikan penyimpanan dan API | Migrasi membuat foreign key dan unique pair; API autentikasi menerapkan batas lima secara transaksional; tes batas menjadi hijau tanpa perubahan tes. | `feat: add per-user book favorites API` |
| 4. Tampilkan interaksi di katalog | Frontend menampilkan status/jumlah favorit, mendukung tambah/hapus, dan mencegah pilihan tambahan setelah batas tercapai. | `feat: add favorites controls to book catalog` |
| 5. Verifikasi Docker dan siapkan laporan | Docker Compose dicoba dan hasil/blocker dicatat; hasil tes, urutan commit, dan sumber LaTeX laporan disimpan. | `docs: add P11b report source and verification notes` |
| 6. Finalisasi laporan dan verifikasi | Laporan menjelaskan usulan AI yang ditolak serta mencatat kondisi runtime Docker dan blocker hasil verifikasi. | `docs: clarify rejected AI proposal in report` |

Setelah enam langkah, satu commit tindak lanjut dokumentasi
(`docs: record Docker backend verification blocker`) memperbarui laporan
berdasarkan percobaan Docker tambahan. Ini bukan langkah implementasi baru.

Tindak lanjut perbaikan runtime: Dockerfile backend hanya memasang utilitas
`curl` yang diperlukan health check, tanpa `git` dan `unzip` yang tidak
digunakan runtime. Driver `pdo_mysql` tetap dibangun agar API bisa terhubung
ke MySQL. Perubahan ini adalah perbaikan blocker verifikasi Docker, bukan
langkah fitur baru.

Jalankan tes merah dan hijau dari direktori `backend` dengan:

```sh
php artisan test --filter=test_user_cannot_have_more_than_five_favorite_books
```

Jalankan aplikasi untuk pembuktian UI dari root repository dengan:

```sh
docker compose up -d --build
```
