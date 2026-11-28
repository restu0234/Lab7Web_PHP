# Lab7Web_PHP 
# LAPORAN PRAKTIKUM 7 Pemrograman Server-Side dengan PHP
* **`Nama`** : Restu Aji Prasetyo
* **`NIM`**  : 312510034
* **`Kelas`**: I253C

# Berikut adalah hasil dari Praktikum dengan perubahan step by step nya
![Gambar1](media/code_membuat_tampilan_PHP.png)
![Gambar2](media/tampilan_awal_php.png)
![Gambar3](media/code_variabel_operator_percabangan.png)
![Gambar4](media/tampilan_nilai.png)
![Gambar5](media/penambahan_mahasiswa.png)
![Gambar6](media/code_perulangan_array.png)
![Gambar7](media/tampilan_susunan_nama.png)
![Gambar8](media/penambahan_list.png)
![Gambar9](media/code_function.png)
![Gambar9.1](media/tampilan_function.png)
![Gambar10](media/code_penambahan_function.png)
![Gambar11](media/function_luas_persegi_panjang_dan_kelulusan_nilai.png)
![Gambar12](media/latihan_get.png)
![Gambar13](media/Get_kata_kunci.png)
![Gambar14](media/code_method_post.png)
![Gambar15](media/tampilan_form_post.png)
![Gambar16](media/input_kosong.png)
![Gambar17](media/code_pengolahan_data_sederhana.png)
![Gambar18](media/tampilan_form_pengolahan_data_sederhana.png)
![Gambar19](media/hasil_pengolahan_data.png)
![Gambar20](media/Input_proses.png)
![Gambar21](media/Hasil_proses.png)
![Gambar22](media/modifikasi_penambahan_rata2.png)
![Gambar23](media/rata_rata_mahasiswa.png)
![Gambar24](media/modifikasi_form_get.png)
![Gambar25](media/input_kata_kunci.png)
![Gambar26](media/code_ifendforeach.png)
![Gambar27](media/tampilan_form_get.png)
![Gambar28](media/tampilan_form_get_.png)
![Gambar29](media/code_function_rupiah.png)
![Gambar30](media/Tampilan_harga_rupiah.png)
![Gambar31](media/input_NIM_over.png)
![Gambar32](media/input_kosong_semua.png)
![Gambar33](media/tampilan_succes.png)
![Gambar34](media/tampilan_succes_after_reset.png)
### Berikut jawaban ringkas dan jelas untuk pertanyaan evaluasi pemrograman web berbasis PHP: ###

### 1. Apa perbedaan pemrosesan client-side dan server-side?

* **Client-side** dieksekusi langsung di peramban (*browser*) pengguna (misalnya dengan JavaScript). Cocok untuk interaksi antarmuka instan, animasi, atau validasi awal di layar tanpa memuat ulang halaman, tetapi kodenya bisa dilihat dan dimodifikasi oleh pengguna.
* **Server-side** dieksekusi di server web (misalnya dengan PHP) sebelum HTML dikirim ke *browser*. Cocok untuk memproses data form, mengakses database, autentikasi, dan menyembunyikan logika/kredensial penting dari pengguna.

### 2. Mengapa file PHP harus dijalankan melalui web server?

PHP adalah bahasa *server-side*, sehingga kode di dalam blok `<?php ... ?>` tidak dipahami langsung oleh *browser*. Web server (seperti Apache/Nginx) akan mencegat permintaan file `.php`, meneruskannya ke mesin PHP untuk dieksekusi, lalu mengirimkan hasil akhirnya (umumnya berupa HTML) ke *browser*. Jika dibuka langsung lewat *file path* (`file:///...`), kode PHP tidak akan dijalankan dan dapat tampil apa adanya atau tidak diproses.

### 3. Apa fungsi tanda `$` pada variabel PHP?

Tanda `$` berfungsi sebagai penanda (*prefix*) bahwa sebuah nama merupakan **variabel** di PHP (misalnya `$nama`, `$mahasiswa`, `$data`). Dengan tanda ini, PHP membedakan nama variabel dari nama fungsi, konstanta, kata kunci bahasa, atau teks biasa.

### 4. Apa perbedaan metode GET dan POST?

* **GET**: Mengirimkan data melalui *query string* di URL (contoh: `halaman.php?nama=Alya&prodi=TI`). Cocok untuk pencarian, filter, atau navigasi halaman; panjang data terbatas dan parameter tampak di URL (tidak disarankan untuk data sensitif).
* **POST**: Mengirimkan data di dalam *body* permintaan HTTP, tidak menempel di URL. Cocok untuk pengiriman form, data sensitif, atau operasi yang mengubah data (seperti input formulir mahasiswa atau penyimpanan data).

### 5. Mengapa input pengguna perlu divalidasi di sisi server?

Validasi *client-side* bisa dilewati (misalnya dengan mematikan JavaScript, mengedit HTML lewat *DevTools*, atau mengirim *request* langsung ke *endpoint* PHP). Validasi *server-side* memastikan data yang benar-benar diproses memenuhi aturan (wajib diisi, tipe/rentang angka sesuai, format email valid) demi **keamanan** dan **integritas data**.

### 6. Apa fungsi `htmlspecialchars()` ketika menampilkan data dari form?

Fungsi `htmlspecialchars()` mengubah karakter khusus HTML (seperti `<`, `>`, `&`, `"`, `'`) menjadi entitas HTML aman (seperti `&lt;`, `&gt;`, `&amp;`, `&quot;`). Tujuannya mencegah serangan **XSS (*Cross-Site Scripting*)** dan menjaga tata letak halaman tidak rusak jika pengguna mengetikkan karakter atau tag HTML pada input form.

### 7. Apa manfaat penggunaan `function` dalam program PHP?

* **Reusability (dapat dipakai berulang)**: Logika yang sama (seperti menghitung diskon, luas, atau format Rupiah) cukup ditulis sekali dan dipanggil berkali-kali.
* **Modularitas dan keterbacaan**: Kode terpecah menjadi bagian-bagian kecil dengan tugas jelas sehingga lebih mudah dibaca dan dipahami.
* **Kemudahan perawatan (*maintenance*)**: Jika ada aturan atau rumus yang berubah, cukup diperbarui di satu tempat (di dalam *function*) tanpa mencari ke seluruh baris kode.


