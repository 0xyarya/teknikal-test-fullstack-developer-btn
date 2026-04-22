<div style="padding: 20px 0;" class="container-fluid">
	<div class="header-area">
		<h2>Edit Produk</h2>
		<a href="<?= base_url('product') ?>" class="btn btn-secondary">Batal</a>
	</div>

    <form action="<?= base_url('product/update') ?>" method="post">
        <!-- Input Hidden untuk menyimpan ID produk yang akan diupdate -->
        <input type="hidden" name="id" value="<?= $data['product']['id'] ?>">

        <div style="margin-bottom: 20px;">
            <label>Nama Produk</label>
            <input type="text" class="form-control" name="name" value="<?= $data['product']['name'] ?>" placeholder="Masukkan nama produk" required>
        </div>

        <div style="margin-bottom: 25px;">
            <label>Harga Produk (Rp)</label>
            <input type="number" class="form-control" name="price" value="<?= $data['product']['price'] ?>" placeholder="Masukkan harga" required>
        </div>

        <div style="border-top: 1px solid #eee; padding-top: 20px;">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <p style="font-size: 12px; color: #999; margin-top: 15px;">
                *Pastikan data sudah benar sebelum menekan tombol simpan.
            </p>
        </div>
    </form>
</div>
