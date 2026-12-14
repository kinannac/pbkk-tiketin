# Laporan Detail Fitur Aplikasi TIKETIN

## 1. Manajemen Katalog Acara & Kategori Tiket
* **Katalog Acara Publik:** Menampilkan daftar acara berstatus `published` secara kronologis berdasarkan tanggal acara (`event_date`), lengkap dengan informasi penyelenggara, kategori acara, tanggal, waktu mulai, lokasi (*venue*), serta rentang harga tiket aktif.
* **Detail Acara & Pemilihan Kategori:** Menyajikan informasi lengkap acara beserta daftar kategori tiket aktif (`ticket_categories`) yang diurutkan dari harga terendah, mencakup kuota tersedia, harga satuan, dan batas maksimal pembelian per transaksi (`max_per_order`).

## 2. Sistem Pemesanan & Manajemen Kuota (*Real-Time Stock Reservation*)
* **Validasi Kuota Otomatis:** Menghitung sisa stok bersih berdasarkan rumus $\text{Kuota Tersedia} = \text{quota} - \text{sold\_qty} - \text{reserved\_qty}$, serta membatasi jumlah pembelian sesuai `max_per_order`.
* **Kalkulasi Biaya Transparan:** Menghitung subtotal harga tiket, biaya admin tetap (`Rp 5.000`), potongan diskon, dan total tagihan (`total_amount`) secara otomatis.
* **Penguncian Stok Sementara (*15-Minute Hold*):** Saat transaksi dibuat (`status = Pending`), sistem menambahkan jumlah tiket ke kolom `reserved_qty` selama 15 menit (`expired_at`) menggunakan *database transaction* (`transStart`/`transComplete`) untuk mencegah *overselling*.
* **Pengembalian Stok Otomatis (*Auto-Release*):** Jika batas waktu 15 menit terlewati (*Expired*) atau pengguna membatalkan pesanan secara manual (*Cancelled*), sistem secara otomatis melepas kembali `reserved_qty` ke kuota tersedia dan memperbarui status `bookings` serta `payments`.

## 3. Pembayaran & Verifikasi Bukti Transfer
* **Instruksi Pembayaran Dinamis:** Mendukung simulasi metode pembayaran **QRIS** (menampilkan QR Code unik sesuai `payment_reference`) maupun **Virtual Account / Transfer** dengan nomor referensi transaksi unik.
* **Countdown Timer Real-Time:** Menampilkan hitung mundur batas waktu pembayaran di sisi antarmuka pengguna dan menonaktifkan tombol konfirmasi secara otomatis ketika waktu habis.
* **Wajib Unggah Bukti Pembayaran (`payment_proof`):**
  * **Validasi Sisi Klien & Server:** Menyediakan pratinjau gambar langsung sebelum dikirim, serta memvalidasi tipe file (`JPG`, `JPEG`, `PNG`) dan ukuran maksimal `2 MB` di sisi *backend*.
  * **Penyimpanan Terstruktur:** File bukti transfer disimpan ke direktori `uploads/proofs/` dengan penamaan terikat pada `booking_code` untuk kebutuhan audit/administrasi.

## 4. Penerbitan E-Ticket & Riwayat Transaksi (`My Tickets`)
* **Konversi Stok ke Terjual:** Setelah pembayaran terkonfirmasi (`Paid`), sistem memindahkan jumlah tiket dari `reserved_qty` ke `sold_qty` dan mencatat waktu pelunasan (`paid_at`).
* **Generasi E-Ticket Unik:** Menerbitkan entri pada tabel `e_tickets` sesuai kuantitas tiket yang dibeli, masing-masing dilengkapi kode tiket unik (`ETIX-...`), identitas peserta (`attendee_name`, `attendee_email`), status `Valid`, dan `qr_token` terenkripsi **SHA-256**.
* **Dashboard Tiket Pengguna:** Mengelompokkan seluruh riwayat pemesanan dan daftar E-Ticket aktif berdasarkan `booking_code` agar mudah diakses oleh pengguna.
