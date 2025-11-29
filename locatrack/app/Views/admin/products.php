<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Products</h1>
</div>
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Vendor</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Category</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= esc($p['name']) ?></td>
                <td><?= esc($p['vendor']) ?></td>
                <td><?= number_format($p['price'], 2) ?></td>
                <td><?= $p['stock'] ?></td>
                <td><?= esc($p['category']) ?></td>
            </tr>
        <?php endforeach; ?>
</table>
<?= $this->endSection() ?>