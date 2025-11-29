<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Vendor Dashboard</h1>
</div>
<div class="row g-3">
    <div class="col-md-4">
        <a href="/products" class="btn btn-success btn-lg w-100">Manage Products</a>
    </div>
    <div class="col-md-4">
        <a href="/vendor/orders" class="btn btn-outline-success btn-lg w-100">Incoming Orders</a>
    </div>
    <div class="col-md-4">
        <a href="/vendor/location" class="btn btn-outline-warning btn-lg w-100">Set Booth Location</a>
    </div>
</div>
<?= $this->endSection() ?>