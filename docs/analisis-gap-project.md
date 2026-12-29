# Analisis Gap Project Gudang Parfum

Tanggal analisis: 29 Desember 2026

## Cakupan dan validasi

Analisis ini berdasarkan source code, migration, routes, tests, dan workflow CI di repository. Database lokal dan file `.env` tidak dibaca atau diubah, dan tidak ada perintah migrasi yang dijalankan.

Validasi terakhir di workspace:

- `php artisan test`: 25 passed, 61 assertions.
- `npm run build`: berhasil.
- Pemeriksaan Pint sebelumnya melaporkan masalah format. Pemeriksaan ulang terpisah tidak selesai, jadi status Pint saat ini belum terverifikasi.

## Sudah ditangani di working tree

- Model, factory, autentikasi, registrasi, dan profil diselaraskan dengan tabel `master_users`.
- Migration `master_users` membuat tabel jika belum ada dan menambahkan kolom auth yang belum ada jika tabel sudah tersedia.
- Registrasi publik membuat akun aktif dengan role `produksi`.
- Akses varian di controller produksi disesuaikan dengan kolom `varian_produk`.
- Petunjuk menjalankan aplikasi melalui Laragon dan Vite ditambahkan ke README.

Perubahan tersebut belum di-commit.

## Gap yang masih perlu ditangani

### Prioritas tinggi

1. **Migration untuk skema bisnis belum tersedia.** Selain migration `master_users`, repository hanya memiliki migration tabel Laravel (`users`, cache, jobs, dan sessions). Tabel berikut dipakai model/controller tetapi belum didefinisikan dalam migration:

   | Tabel | Kolom yang terlihat dipakai model |
   | --- | --- |
   | `master_supplier` | `id`, `nama_sup` |
   | `master_material` | `id`, `id_supplier`, `nama_barang`, `satuan`, `stok`, `jenis_bahan`, `kategori`, `varian` |
   | `master_customer` | `id`, `nama`, `alamat`, `no_hp` |
   | `nama_produk` | `id`, `nama`, `varian_produk` |
   | `order` | `id`, `id_customer`, `status`, `tanggal` |
   | `detail_order` | `id`, `id_order`, `id_produk`, `jumlah` |
   | `bahan_masuk` | `id`, `no_nota`, `id_sup`, `tanggal` |
   | `detail_bahan_masuk` | `id`, `id_bahan_masuk`, `id_material`, `jumlah` |
   | `bahan_keluar` | `id`, `id_material`, `id_order`, `jumlah` |
   | `produksi` | `id`, `id_produk`, `id_order`, `jumlah`, `tgl_produksi`, `jenis_produksi` |

   Sebelum membuat migration, bandingkan definisi kolom, tipe ID, foreign key, dan nilai status dengan skema database Laragon yang sebenarnya. Jangan mengarang struktur atau menjalankan migration pada database berisi data tanpa meninjau dampaknya.

2. **Riwayat produksi belum dicatat oleh alur produksi aktif.** Route produksi memakai `App\Http\Controllers\ProduksiController`. Method `proses()` memperbarui stok dan status order, tetapi tidak membuat record `Produksi`; sementara `riwayat()` membaca tabel tersebut. Akibatnya, proses melalui route aktif tidak mengisi riwayat produksi.

3. **Belum ada test untuk proses bisnis gudang.** Test saat ini mencakup auth, profil, dan contoh dasar. Belum ada test untuk order, perubahan stok, penerimaan bahan, konfirmasi produksi, pembatalan, maupun akses per role.

4. **Seeder akun operasional tidak dipanggil oleh seeder utama.** `DatabaseSeeder` membuat user factory, tetapi tidak memanggil `UserSeeder`. Jika akun operasional memang dibutuhkan saat bootstrap, tentukan cara pemanggilan yang aman. Seeder juga berisi password default; ganti atau batasi sebelum deployment produksi.

### Prioritas menengah

5. **CI belum berjalan pada pull request dan belum memeriksa format.** [Workflow tests](../.github/workflows/tests.yml) hanya memiliki trigger `push`, belum `pull_request`. Workflow menjalankan test dan asset build, tetapi tidak menjalankan Pint. Karena tersedia `package-lock.json`, pertimbangkan `npm ci` agar instalasi frontend reproducible.

6. **Versi Laravel di manifest berbeda dari target yang disebutkan.** `composer.json` mensyaratkan `laravel/framework` `^12.0`, sedangkan target pekerjaan sebelumnya disebut Laravel 11. Pastikan versi target yang benar sebelum mengubah dependency atau workflow.

7. **Ada salinan controller di `app/Http/Controllers/Controllers/`.** File di direktori ini memiliki namespace yang sama dengan controller utama, sementara routes mengimpor controller dari direktori induk. Dua salinan dengan nama class serupa berisiko membuat perubahan diterapkan ke file yang tidak dipakai. Pastikan seluruh salinan tidak direferensikan sebelum menghapus atau mengarsipkannya.

8. **Ada controller customer kosong yang tidak dipakai route saat ini.** `CustomerController` berisi method resource kosong, sedangkan routes customer diarahkan ke method di `AdminController`. Hapus stub atau satukan implementasinya setelah memastikan tidak ada integrasi eksternal yang memakainya.

9. **Dashboard admin mengirim variabel yang tidak didefinisikan.** `AdminController::dashboard()` memasukkan `$orders` ke `compact()` tanpa membuat variabel tersebut. View dashboard saat ini tidak memakai `orders`, sehingga ini tampak seperti sisa implementasi; hapus parameter tersebut atau implementasikan data yang memang dimaksud.

10. **Tabel auth bawaan `users` masih dibuat tetapi provider memakai `master_users`.** Migration Laravel awal tetap membuat `users`, sedangkan konfigurasi auth mengarah ke model pada `master_users`. Jangan menghapus migration lama jika sudah pernah diterapkan; evaluasi sebagai cleanup terpisah berdasarkan riwayat deployment.

11. **Rollback migration `master_users` sengaja tidak membatalkan perubahan skema.** `down()` tidak menghapus tabel atau kolom agar data lama tidak hilang. Ini memenuhi kebutuhan non-destruktif, tetapi berarti rollback tidak mengembalikan skema ke kondisi sebelumnya.

## Urutan tindak lanjut yang disarankan

1. Dapatkan definisi skema bisnis dari database Laragon tanpa membagikan kredensial atau isi `.env`.
2. Rancang migration non-destruktif untuk tabel bisnis dan uji pada SQLite/DB sementara sebelum memakai database lokal.
3. Perbaiki pencatatan riwayat produksi dan tambahkan test untuk transaksi stok serta role.
4. Rapikan seeder, controller duplikat/stub, dan dashboard.
5. Putuskan target Laravel 11 atau 12; setelah itu lengkapi trigger pull request dan pemeriksaan Pint di CI.
6. Jalankan aplikasi di Laragon: aktifkan Apache/MySQL, jalankan `npm run dev`, lalu verifikasi virtual host lokal.
