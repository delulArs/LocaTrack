<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h2>Customer Dashboard</h2>
<a class="btn btn-primary" href="/vendors">Browse Vendors</a>
<a class="btn btn-outline-primary" href="/orders">My Orders</a>
<?= $this->endSection() ?>