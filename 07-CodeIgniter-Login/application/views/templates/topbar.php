<?php 
	$data = json_decode(json_encode($pageInfo), True);
	$user = $data['userData'] ?? null;
?>

<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

	<ul class="navbar-nav ml-auto">

		<div class="topbar-divider d-none d-sm-block"></div>

		<?php if ($user) { ?>
			<li class="nav-item dropdown no-arrow">
				<a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
					data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<span class="mr-2 shadow-sm px-4 d-none d-lg-inline text-gray-600 small"><?php echo $user['username'] ?></span>
				</a>
				
				<div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
					aria-labelledby="userDropdown">
					<a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
						<i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
						Logout
					</a>
				</div>
			</li>
		<?php } else { ?>
			<li class="nav-item">
				<a class="nav-link" href="<?= base_url('auth/login') ?>">
					<i class="fas fa-sign-in-alt fa-sm fa-fw mr-2 text-gray-400"></i>
					Login
				</a>
			</li>
		<?php } ?>
	</ul>

</nav>
