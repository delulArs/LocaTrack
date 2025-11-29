<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Vendors</h1>
</div>
<?php if (session('msg')): ?>
    <div class="alert alert-success"><?= esc(session('msg')) ?></div>
<?php endif; ?>
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Business</th>
            <th>Owner Email</th>
            <th>Lat</th>
            <th>Lng</th>
            <th>Approved</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($vendors as $v): ?>
            <tr>
                <td><?= $v['id'] ?></td>
                <td><?= esc($v['name']) ?></td>
                <td><?= esc($v['email']) ?></td>
                <td><?= $v['lat'] ?></td>
                <td><?= $v['lng'] ?></td>
                <td><?= $v['is_approved'] ? '✅' : '⏳' ?></td>
                <td>
                    <?php if (!$v['is_approved']): ?>
                        <a href="/admin/vendors/approve/<?= $v['id'] ?>" class="btn btn-sm btn-success">Approve</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>