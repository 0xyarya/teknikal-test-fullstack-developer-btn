
<div style="padding: 20px 0;" class="container-fluid">
	<div class="header-area">
		<h2>Daftar Produk</h2>
	</div>

	<form action="<?= base_url('product/add') ?>" method="post" style="display: flex; gap: 10px; margin-bottom: 30px;">
		<input type="text" class="form-control" name="name" placeholder="Nama Produk" required style="margin:0">
		<input type="number" class="form-control" name="price" placeholder="Harga" required style="margin:0">
		<button type="submit" class="btn btn-primary">Tambah</button>
	</form>
	
	<table width="100%" style="border-collapse: collapse;">
		<tr style="background: #f8f9fa; text-align: left;">
			<th style="padding: 12px; border-bottom: 2px solid #dee2e6;">Produk</th>
			<th style="padding: 12px; border-bottom: 2px solid #dee2e6;">Harga</th>
			<th style="padding: 12px; border-bottom: 2px solid #dee2e6; text-align: center;">Aksi</th>
		</tr>
		<?php foreach($data['products'] as $p): ?>
		<tr>
			<td style="padding: 12px; border-bottom: 1px solid #eee;"><?= $p['name'] ?></td>
			<td style="padding: 12px; border-bottom: 1px solid #eee;">Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
			<!-- Bagian kolom aksi di loop foreach -->
			<td style="padding: 12px; border-bottom: 1px solid #eee; text-align: center;">
				<a href="<?= base_url('product/view/'.$p['id']) ?>" style="color: #28a745; margin-right: 10px; font-size: 14px;">Lihat</a>
				<a href="<?= base_url('product/edit/'.$p['id']) ?>" style="color: #0066cc; margin-right: 10px; font-size: 14px;">Edit</a>
				<a href="<?= base_url('product/delete/'.$p['id']) ?>" style="color: #ff4d4d; font-size: 14px;" onclick="return confirm('Hapus?')">Hapus</a>
			</td>
	
		</tr>
		<?php endforeach; ?>
	</table>
</div>
