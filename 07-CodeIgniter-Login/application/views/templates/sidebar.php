<?php
$data = json_decode(json_encode($pageInfo), True);
?>

<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar" style="background : #0984e3;">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('/') ?>">
        <div class="sidebar-brand-icon">
            <i class="bi bi-building"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Test <sup>BTN</sup> </div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item <?php echo $data['active'] == 'Product' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('/') ?>">
            <i class="fas fa-fw fa-box"></i>
            <span>Product</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

</ul>
