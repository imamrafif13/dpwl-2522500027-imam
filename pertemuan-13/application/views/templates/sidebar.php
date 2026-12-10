<?php
// Tentukan menu sidebar yang aktif berdasarkan URL yang sedang dibuka,
// memakai sumber yang sama dengan Router (index.php): route / PATH_INFO.
// admin => Dashboard, admin/madmin => Manajemen Admin, dst.
$menu_uri = trim((string) ($_GET['route'] ?? ($_SERVER['PATH_INFO'] ?? '')), '/');
$menu_parts = $menu_uri === '' ? [] : explode('/', $menu_uri);
$menu_segment = $menu_parts[1] ?? '';
$menu_sub = $menu_parts[2] ?? '';
$is_pelunasan = $menu_segment === 'pembayaran' && in_array($menu_sub, ['pelunasan', 'dokumen'], true);
$menu_aktif = static function (string $key) use ($menu_segment, $is_pelunasan): string {
  if ($key === 'pembayaran') {
    return ($menu_segment === 'pembayaran' && !$is_pelunasan) ? ' class="active"' : '';
  }
  if ($key === 'pelunasan') {
    return $is_pelunasan ? ' class="active"' : '';
  }
  return $menu_segment === $key ? ' class="active"' : '';
};
?>
<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
<!-- sidebar: style can be found in sidebar.less -->
<section class="sidebar">
<!-- Sidebar user panel (optional) -->
<div class="user-panel">
<div class="pull-left image">
<img src="<?= $adminlte_url . 'dist/img/user2-160x160.jpg' ?>" class="img-circle" alt="User Image">
</div>
<div class="pull-left info">
<p>
Login sebagai:
<strong><?= htmlspecialchars(
$username,
ENT_QUOTES,
'UTF-8'
) ?></strong>
</p>
<!-- Status -->
<a href="#"><i class="fa fa-circle text-success"></i> Online</a>
</div>
</div>
<!-- search form (Optional) -->
<form action="#" method="get" class="sidebar-form">
<div class="input-group">
<input type="text" name="q" class="form-control" placeholder="Search...">
<span class="input-group-btn">
<button type="submit" name="search" id="search-btn" class="btn btn-flat"><i class="fa fa-search"></i>
</button>
</span>
</div>
</form>
<!-- /.search form -->
<!-- Sidebar Menu -->
<ul class="sidebar-menu" data-widget="tree">
<li class="header">MENU ADMIN</li>
<li<?= $menu_aktif('') ?>>
<a href="<?= htmlspecialchars(site_url('admin'), ENT_QUOTES, 'UTF-8') ?>">
<i class="fa fa-dashboard"></i> <span>Dashboard</span>
</a>
</li>
<li<?= $menu_aktif('madmin') ?>>
<a href="<?= htmlspecialchars(site_url('admin/madmin'), ENT_QUOTES, 'UTF-8') ?>">
<i class="fa fa-users"></i> <span>Manajemen Admin</span>
</a>
</li>
<li<?= $menu_aktif('mobil') ?>>
<a href="<?= htmlspecialchars(site_url('admin/mobil'), ENT_QUOTES, 'UTF-8') ?>">
<i class="fa fa-car"></i> <span>Manajemen Kendaraan</span>
</a>
</li>
<li<?= $menu_aktif('pembayaran') ?>>
<a href="<?= htmlspecialchars(site_url('admin/pembayaran'), ENT_QUOTES, 'UTF-8') ?>">
<i class="fa fa-money"></i> <span>Verifikasi Pembayaran</span>
</a>
</li>
<li<?= $menu_aktif('pelunasan') ?>>
<a href="<?= htmlspecialchars(site_url('admin/pembayaran/pelunasan'), ENT_QUOTES, 'UTF-8') ?>">
<i class="fa fa-credit-card"></i> <span>Pelunasan Transaksi</span>
</a>
</li>
<li<?= $menu_aktif('serah-terima') ?>>
<a href="<?= htmlspecialchars(site_url('admin/serah-terima'), ENT_QUOTES, 'UTF-8') ?>">
<i class="fa fa-key"></i> <span>Serah Terima</span>
</a>
</li>
<li<?= $menu_aktif('pengembalian') ?>>
<a href="<?= htmlspecialchars(site_url('admin/pengembalian'), ENT_QUOTES, 'UTF-8') ?>">
<i class="fa fa-undo"></i> <span>Pengembalian Kendaraan</span>
</a>
</li>
<li<?= $menu_aktif('denda') ?>>
<a href="<?= htmlspecialchars(site_url('admin/denda'), ENT_QUOTES, 'UTF-8') ?>">
<i class="fa fa-money"></i> <span>Denda Keterlambatan</span>
</a>
</li>
</ul>
<!-- /.sidebar-menu -->
</section>
<!-- /.sidebar -->
</aside>