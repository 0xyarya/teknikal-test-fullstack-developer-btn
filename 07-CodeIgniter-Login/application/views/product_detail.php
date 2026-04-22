
<div style="padding: 20px 0;" class="container-fluid">
	<div class="header-area">
		<h2>Detail Produk</h2>
		<a href="<?= base_url('product') ?>" class="btn btn-secondary">Kembali</a>
	</div>
	
    <div style="margin-bottom: 20px;">
        <label style="color: #888; font-size: 12px; text-transform: uppercase;">ID Produk</label>
        <div style="font-size: 18px; font-weight: bold; color: #333;">#<?= $data['product']['id'] ?></div>
    </div>

    <div style="margin-bottom: 20px;">
        <label style="color: #888; font-size: 12px; text-transform: uppercase;">Nama Produk</label>
        <div style="font-size: 24px; color: #1a1a1a;"><?= $data['product']['name'] ?></div>
    </div>

    <div style="margin-bottom: 30px;">
        <label style="color: #888; font-size: 12px; text-transform: uppercase;">Harga Satuan</label>
        <div style="font-size: 24px; color: #0066cc; font-weight: 600;">
            Rp <?= number_format($data['product']['price'], 0, ',', '.') ?>
        </div>
    </div>

    <div style="border-top: 1px solid #eee; padding-top: 20px;">
        <a href="<?= base_url('product/edit/'.$data['product']['id']) ?>" class="btn btn-primary">Edit Data</a>
        <a href="<?= base_url('product/delete/'.$data['product']['id']) ?>" 
           class="btn btn-danger" 
           style="margin-left: 10px;" 
           onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus Produk</a>
    </div>
</div>
