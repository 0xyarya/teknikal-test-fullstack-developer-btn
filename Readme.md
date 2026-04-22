# BTN Technical Test - Full Stack Developer

Dokumentasi ini berisi hasil pengerjaan Technical Test untuk posisi Full Stack Developer di Bank BTN. Proyek ini mencakup implementasi Frontend (React), Backend (Node.js & PHP), serta pengerjaan Query Database.

---

## 📂 Struktur Proyek
- `/01-btn-frontend`: Implementasi ReactJS dengan Vite & Debounce.
- `/02-btn-backend`: Backend modern menggunakan NodeJs Express, TypeScript, & TypeORM (MySql).
- `/03-database-mysql`: Query untuk menghitung total nilai pesanan per pelanggan pada tahun 2025.
- `/04-git`: Langkah-langkah **Rebase** untuk menjaga riwayat komit tetap linear.
- `/05-sdlc`: Perbedaan Metodologi perancangan sistem Waterfall dan Agile.
- `/06-btn-php-crud`: Backend menggunakan CodeIgniter 3 & MySQL (XAMPP).

---

## 🛠️ Detail Implementasi

### 1. Frontend (ReactJS + Vite)
Fitur pencarian produk dengan optimasi performa.
- **Fitur**: Pencarian real-time, implementasi **Debounce (500ms)** untuk efisiensi render.
- **Tech**: React Hooks (`useState`, `useEffect`).
- **Cara Jalankan**:
  ```bash
  cd 01-btn-frontend
  npm install
  npm run dev
  ```

---

### 2. Backend Modern (Node.js + TypeORM)
API CRUD dengan arsitektur **Entities Controller, Service, Request**.
- **Tech**: Node.js, Express, TypeScript, Zod (Validation), MySql.
- **Fitur**: Centralized Error Handling, Input Validation, Standarisasi Response API.
- **Cara Jalankan**:
  ```bash
  cd 02-btn-backend
  npm install
  # Sesuaikan kredensial DB di src/data-source.ts
  npm run dev
  ```

---

### 3. Database Query
Query untuk menghitung total nilai pesanan per pelanggan pada tahun 2025:

```sql
SELECT 
    customer_id, 
    SUM(total_price) AS total_nilai_pesanan
FROM 
    orders
WHERE 
    YEAR(order_date) = 2025
GROUP BY 
    customer_id;
```

---

### 4. Git (Rebase Workflow)

Berikut adalah langkah-langkah yang saya lakukan untuk menyelaraskan branch feature-xyz dengan master agar commit history tetap rapi dan linear:

1. Pindah ke branch master: Pertama, saya beralih ke branch utama (master) untuk memastikan saya bekerja dengan basis data yang paling baru.
`git checkout master`

2. Ambil update terbaru: Saya melakukan pull dari server (remote) untuk menarik semua perubahan terbaru yang telah diselesaikan oleh tim lain.
`git pull origin master`

3. Kembali ke branch fitur: Setelah master lokal saya sudah yang paling baru, saya kembali ke branch feature-xyz yang sedang saya kerjakan.
`git checkout feature-xyz`

4. Proses Rebase: Saya menjalankan perintah rebase untuk memindahkan seluruh commit di branch fitur saya agar berada tepat di atas commit terbaru dari master. Ini membuat alur kerja kita terlihat lurus tanpa ada commit "sampah" hasil penggabungan (merge commit).
`git rebase master`

5. Menangani Konflik: Jika ada kode yang bentrok, saya akan memperbaikinya secara manual di editor, menyimpannya, lalu melanjutkan proses rebase hingga selesai.
Tangani konflik jika ada, lalu `git rebase --continue`.

6. Update ke Server: Terakhir, karena commit history saya sudah berubah (menjadi lebih rapi), saya melakukan force push untuk memperbarui branch fitur saya di server.
`git push origin feature-xyz --force`.

---

### 5. SDLC Analysis
### Analisis Model SDLC: Waterfall vs Agile

Dalam pengembangan software, pemilihan metodologi sangat bergantung pada skala proyek dan fleksibilitas requirement. Menurut pemahaman yang saya miliki, perbedaan Waterfall dan Agile adalah sebagai berikut:

#### 1. Waterfall (Sequential Model)
Waterfall bekerja dengan pendekatan linear di mana satu fase (Requirements, Design, Implementation, Testing, Deployment, dan Maintenance) harus benar-benar sign-off sebelum fase berikutnya dimulai.

- Keuntungan:
Predictability: Estimasi biaya, jadwal, time-line, dan resource lebih terukur di awal karena cakupan proyek sudah dikunci.
Disciplined Documentation: Sangat kuat dalam dokumentasi teknis, yang sangat krusial untuk sistem perbankan atau audit regulasi.
- Kelemahan:
Rigidity: Sulit mengakomodasi perubahan requirement di tengah jalan; perubahan berarti harus mengulang siklus dari awal.
Late Testing: Produk hanya bisa dites setelah tahap development selesai sepenuhnya, sehingga risiko bug fatal baru ditemukan di akhir.

#### 2. Agile (Iterative Model)
Agile berfokus pada pengembangan inkremental dalam siklus pendek (biasanya 2-4 minggu per sprint). Fokus utamanya adalah adaptasi cepat dan continuous delivery.

- Keuntungan:
Adaptability: Sangat responsif terhadap perubahan kebutuhan atau feedback pengguna di setiap iterasi.
Early Value: Produk minimal (MVP) bisa segera diluncurkan tanpa harus menunggu seluruh fitur selesai.
- Kelemahan:
Scope Creep (Ruang likup tidak terkendali): Tanpa kontrol yang ketat, lingkup proyek bisa melebar terus-menerus (never-ending project).
Resource Intensive: Butuh keterlibatan penuh dari tim dan produk owner agar komunikasi tetap lancar dan tidak ada hambatan saat ada perubahan mendadak.

### Kesimpulan untuk Konteks Perbankan:
Untuk sistem inti (core banking) yang membutuhkan akurasi tinggi dan regulasi yang ketat, Waterfall bisa lebih aman. Namun, untuk aplikasi mobile banking atau layanan digital nasabah, Agile jauh lebih unggul karena memungkinkan pembaruan fitur secara cepat berdasarkan kebutuhan.

---

### 6. PHP CodeIgniter 3 - CRUD Produk
CRUD tradisional sesuai standar sistem internal perbankan.
- **Tech**: PHP, CodeIgniter 3, MySQL.
- **Fitur**: MVC Pattern, Layout Wrapper (Header/Footer), Daftar Produk, Tambah Produk, Ubah Produk & Hapus Produk.
- **Cara Jalankan**:
  1. Pindahkan folder ke `C:/xampp/htdocs/`.
  2. Buat database `test_btn_backend`.
  3. Akses via `http://localhost/06-CodeIgniter-Crud-Produk`.

---

### 7. PHP CodeIgniter 3 - Login Sederhana
CRUD tradisional sesuai standar sistem internal perbankan.
- **Tech**: PHP, CodeIgniter 3, MySQL.
- **Fitur**: MVC Pattern, Layout Wrapper (Header/Footer), Registrasi, Login & Produk.
- **Cara Jalankan**:
  1. Pindahkan folder ke `C:/xampp/htdocs/`.
  2. Buat database `test_btn_backend`.
  3. Akses via `http://localhost/07-CodeIgniter-Login`.

---

**Yusuf Aryadilla**  
*Technical Test - Bank BTN*
