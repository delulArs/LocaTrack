<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h2>Vendor Dashboard</h2>
<a class="btn btn-success" href="/products">Manage Products</a>
<a class="btn btn-outline-success" href="/orders">Incoming Orders</a>
<?= $this->endSection() ?>