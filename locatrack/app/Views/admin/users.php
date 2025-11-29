<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Users</h1>
</div>
<?php if (session('msg')): ?>
    <div class="alert alert-success"><?= esc(session('msg')) ?></div>
<?php endif; ?>
<button class="btn btn-sm btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#userModal">Add User</button>
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><?= esc($u['name']) ?></td>
                <td><?= esc($u['email']) ?></td>
                <td><?= esc($u['role']) ?></td>
                <td>
                    <button class="btn btn-sm btn-warning"
                        onclick="editUser(<?= htmlspecialchars(json_encode($u)) ?>)">Edit</button>
                    <?= form_open('admin/users/delete/' . $u['id']) ?>
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
                    <?= form_close() ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Modal -->
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">User</h5><button type="button" class="btn-close"
                    data-bs-dismiss="modal"></button>
            </div>
            <?= form_open('admin/users/save') ?>
            <div class="modal-body">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="uid">
                <div class="mb-3"><label>Name</label><input type="text" name="name" class="form-control" required></div>
                <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3"><label>Role</label>
                    <select name="role" class="form-select" required>
                        <option value="customer">Customer</option>
                        <option value="vendor">Vendor</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="mb-3"><label>Password (leave blank to keep)</label><input type="password" name="password"
                        class="form-control"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<script>
    function editUser(u) { $('#uid').val(u.id); $('input[name=name]').val(u.name); $('input[name=email]').val(u.email); $('select[name=role]').val(u.role); $('#userModal').modal('show'); }
</script>
<?= $this->endSection() ?>