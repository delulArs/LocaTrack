<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Customer Dashboard</h1>
</div>
<div class="row g-3">
    <div class="col-md-4">
        <a href="/vendors" class="btn btn-primary btn-lg w-100">Browse Vendors</a>
    </div>
    <div class="col-md-4">
        <a href="/orders" class="btn btn-outline-primary btn-lg w-100">My Orders</a>
    </div>
    <div class="col-md-4">
        <a href="/map" class="btn btn-outline-secondary btn-lg w-100">Campus Map</a>
    </div>
</div>
<?= $this->endSection() ?>