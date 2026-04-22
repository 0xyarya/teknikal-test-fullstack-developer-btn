# Analisis Model SDLC: Waterfall vs Agile

Dalam pengembangan software, pemilihan metodologi sangat bergantung pada skala proyek dan fleksibilitas requirement. Menurut pemahaman yang saya miliki, perbedaan Waterfall dan Agile adalah sebagai berikut:

# 1. Waterfall (Sequential Model)
Waterfall bekerja dengan pendekatan linear di mana satu fase (Requirements, Design, Implementation, Testing, Deployment, dan Maintenance) harus benar-benar sign-off sebelum fase berikutnya dimulai.

- Keuntungan:
Predictability: Estimasi biaya, jadwal, time-line, dan resource lebih terukur di awal karena cakupan proyek sudah dikunci.
Disciplined Documentation: Sangat kuat dalam dokumentasi teknis, yang sangat krusial untuk sistem perbankan atau audit regulasi.
- Kelemahan:
Rigidity: Sulit mengakomodasi perubahan requirement di tengah jalan; perubahan berarti harus mengulang siklus dari awal.
Late Testing: Produk hanya bisa dites setelah tahap development selesai sepenuhnya, sehingga risiko bug fatal baru ditemukan di akhir.

# 2. Agile (Iterative Model)
Agile berfokus pada pengembangan inkremental dalam siklus pendek (biasanya 2-4 minggu per sprint). Fokus utamanya adalah adaptasi cepat dan continuous delivery.

- Keuntungan:
Adaptability: Sangat responsif terhadap perubahan kebutuhan atau feedback pengguna di setiap iterasi.
Early Value: Produk minimal (MVP) bisa segera diluncurkan tanpa harus menunggu seluruh fitur selesai.
- Kelemahan:
Scope Creep (Ruang likup tidak terkendali): Tanpa kontrol yang ketat, lingkup proyek bisa melebar terus-menerus (never-ending project).
Resource Intensive: Butuh keterlibatan penuh dari tim dan produk owner agar komunikasi tetap lancar dan tidak ada hambatan saat ada perubahan mendadak.

# Kesimpulan untuk Konteks Perbankan:
Untuk sistem inti (core banking) yang membutuhkan akurasi tinggi dan regulasi yang ketat, Waterfall bisa lebih aman. Namun, untuk aplikasi mobile banking atau layanan digital nasabah, Agile jauh lebih unggul karena memungkinkan pembaruan fitur secara cepat berdasarkan kebutuhan.
