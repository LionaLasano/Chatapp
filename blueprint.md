# Cetak Biru (*Blueprint*) Aplikasi Chat App

> Dokumen ini berisi cetak biru super lengkap dan terstruktur untuk memandu perancangan dan pengembangan sistem. Gunakan sebagai referensi utama untuk memberikan perintah ke AI.

---

## BAGIAN 1: FITUR ALA TELEGRAM

Bagian ini berfokus pada infrastruktur *chatting*, fleksibilitas profil, kustomisasi visual, dan penyiaran massal.

### 1. Fitur Profil & Identitas Pengguna

- **Multimedia Avatar:** Mendukung pengunggahan banyak foto sekaligus atau video pendek (*looping*) sebagai avatar. Mengizinkan pemilihan *frame* statis untuk *thumbnail*.
- **Dynamic Bio & Status:** Kolom deskripsi diri yang mendukung *clickable link*. Memiliki fitur **Emoji Status** (ikon kecil di samping nama yang bisa diatur kedaluwarsa otomatis).
- **Granular Privacy Control:** Pengaturan akses ketat (Semua Orang, Hanya Kontak, Tidak Ada) untuk foto profil, nomor HP, status *Online*, dan *Last Seen*, lengkap dengan fitur **Pengecualian Khusus (Exceptions)**.
- **Alternative Profile Picture:** Memasang foto profil palsu/kosong untuk orang asing, sementara foto asli hanya bisa dilihat oleh kontak terdekat.
- **Forwarded Link Restriction:** Opsi untuk mematikan tautan profil saat pesan pengguna diteruskan (*forward*) oleh orang lain, demi menjaga privasi dari orang asing.

### 2. Fitur di Dalam Chat & Komunikasi Inti

- **Cloud-Based & Multi-Device Sync:** Semua histori pesan disimpan di *cloud* sehingga sinkronisasi antar-perangkat terjadi secara *real-time* tanpa perlu *backup* manual.
- **Pesan Multimedia & File Besar:** Mengirim teks, suara (*voice note*), video instan bundar (*video note*), dan dokumen/file apa pun dengan kapasitas hingga **2 GB per file**.
- **Flexible Editing:** Fitur untuk mengedit isi pesan yang sudah terkirim, serta fitur **Unsend Anything** (menghapus pesan kapan saja untuk dua belah pihak tanpa meninggalkan jejak).
- **Secret Chat (Enkripsi End-to-End):** Obrolan khusus non-cloud dengan fitur *Self-Destruct Timer* (pesan terhapus otomatis setelah dibaca), anti-*screenshot*, dan anti-*forward*.
- **Saved Messages:** Ruang *chat* pribadi dengan diri sendiri yang berfungsi sebagai *cloud storage* personal untuk menyimpan file, catatan, atau meneruskan pesan penting.

### 3. Kustomisasi Chat (Chat Customization)

- **Themes Engine:** Kebebasan penuh mengubah seluruh warna elemen aplikasi, latar belakang (*chat wallpaper*), ukuran teks, hingga sudut kelengkungan balon *chat* (*bubble corner*).
- **Chat Folders:** Fitur manajemen beranda untuk mengelompokkan ruang *chat* ke dalam tab/folder khusus (contoh: Folder "Kerja", "Teman", "Bot").
- **Stickers & Animated Emoji Platform:** Ekosistem terbuka yang mendukung stiker statis, stiker animasi ringan (`.tgs`), dan emoji interaktif yang bergetar/bergerak saat diklik.

### 4. Fitur Channel (Saluran Penyiaran Massal)

- **Unbounded Audience:** Publikasi satu arah yang mampu menampung jutaan pengikut tanpa batas maksimal.
- **Discussion Thread (Kolom Komentar):** Menghubungkan channel dengan sebuah grup diskusi, sehingga setiap postingan channel otomatis membuat utas komentar baru di bawahnya.
- **Advanced Scheduling & Silent Post:** Mengatur jadwal tayang postingan secara presisi atau mengirim pesan tanpa suara notifikasi agar tidak mengganggu pengikut.
- **Protected Content:** Fitur keamanan admin untuk memblokir tindakan *screenshot*, rekam layar, atau meneruskan (*forward*) konten ke luar channel.
- **Detailed Analytics & Tracking Links:** Dasbor grafik pertumbuhan channel, serta kemampuan membuat banyak tautan undangan (*invite links*) berbeda yang bisa dilacak performanya dan membutuhkan persetujuan admin (*Admin Approval*).

---

## BAGIAN 2: FITUR TWITTER TIMELINE (X)

Bagian ini berfokus pada lini masa sosial, kecepatan penyebaran informasi, dan hierarki diskusi publik yang bercabang.

### 1. Tampilan Awal: Timeline (Beranda)

- **Dual Tab Navigation:**
  - **Tab "For You":** Menggunakan algoritma rekomendasi untuk mencampur konten dari orang yang diikuti dan tren global yang relevan.
  - **Tab "Following":** Menampilkan konten murni secara kronologis (waktu terbaru) hanya dari akun yang diikuti.

- **Compose Tweet Box (Pembuat Tweet Cepat):**
  - Kotak input teks dengan batas karakter (misal 280) dilengkapi indikator visual melingkar.
  - Sistem lampiran media (maksimal 4 foto, video *autoplay*, atau GIF).
  - Kontrol audiens (*Public* atau *Circle*) dan kontrol siapa yang boleh membalas.

- **Tweet Card Component:** Komponen visual satu tweet di timeline yang memuat: Header profil, teks (otomatis mendeteksi `#hashtag`, `@mention`, *link*), media, dan **Baris Interaksi** (*Reply, Retweet/Quote, Like* dengan animasi, *Views*, dan *Bookmark/Share*).

### 2. Tampilan Detail & Percakapan (Saat Tweet Diklik)

- **Focal Tweet Display:** Tweet utama akan membesar dengan ukuran font lebih dominan, menampilkan lokasi/perangkat pengiriman, serta waktu dan tanggal lengkap. Statistik interaksi dipisahkan menjadi baris teks yang jelas.
- **Instant Reply Box:** Kolom input balasan yang langsung menempel di bawah tweet utama untuk mempermudah interaksi cepat.
- **The Thread Tree (Struktur Utas Bercabang):**
  - **Author's Thread Line:** Garis vertikal lurus tanpa putus di sebelah kiri foto profil untuk menghubungkan tweet beruntun yang dibuat oleh penulis yang sama.
  - **Nested Replies (Komentar Bersarang):** Komentar dari pengguna lain yang membalas sebuah komentar harus ditampilkan menjorok ke kanan (*indented*) dengan garis siku penghubung untuk menunjukkan hierarki sub-percakapan.
  - **Pagination ("Show more replies"):** Menyembunyikan percakapan yang terlalu dalam atau panjang di bawah tombol khusus untuk menghemat beban kerja *loading* halaman.

---

> **Rekomendasi Perintah Pertama untuk AI-mu:**
> "Gunakan cetak biru ini untuk merancang skema database SQL. Buat tabel `users`, `profiles`, `chats_messages`, `channels`, dan `tweets`. Pastikan tabel `tweets` memiliki relasi `parent_id` ke dirinya sendiri untuk menangani fitur **Thread Tree** ala Twitter dan kolom tipe chat untuk menangani **Secret Chat** ala Telegram."
