## Git (Rebase Workflow)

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