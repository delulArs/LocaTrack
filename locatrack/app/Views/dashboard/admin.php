<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Admin Dashboard</h1>
</div>
<div class="row g-3">
    <div class="col-md-3"><a href="/admin/users" class="btn btn-warning btn-lg w-100">Users</a></div>
    <div class="col-md-3"><a href="/admin/vendors" class="btn btn-outline-warning btn-lg w-100">Vendors</a></div>
    <div class="col-md-3"><a href="/admin/orders" class="btn btn-outline-secondary btn-lg w-100">Orders</a></div>
    <div class="col-md-3"><a href="/admin/products" class="btn btn-info btn-lg w-100">Products</a></div>
</div>
<?= $this->endSection() ?>