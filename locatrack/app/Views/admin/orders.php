<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Orders</h1>
</div>
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Vendor</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td><?= $o['id'] ?></td>
                <td><?= esc($o['customer']) ?></td>
                <td><?= esc($o['vendor']) ?></td>
                <td><?= number_format($o['total'], 2) ?></td>
                <td><?= esc($o['status']) ?></td>
                <td><?= $o['created_at'] ?></td>
            </tr>
        <?php endforeach; ?>
</table>
<?= $this->endSection() ?>