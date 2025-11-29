<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h2>Register</h2>

<?= form_open('register') ?>
<?= csrf_field() ?>

<div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" class="form-control" value="<?= old('name') ?>" required>
</div>

<div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" value="<?= old('email') ?>" required>
</div>

<div class="mb-3">
    <label>Password</label>
    <input type="password" name="password" class="form-control" required minlength="6">
</div>

<div class="mb-3">
    <label>Register as</label>
    <select name="role" class="form-select" required>
        <option value="customer" <?= old('role') === 'customer' ? 'selected' : '' ?>>Customer</option>
        <option value="vendor" <?= old('role') === 'vendor' ? 'selected' : '' ?>>Vendor</option>
    </select>
</div>

<button class="btn btn-success">Create Account</button>
<?= form_close() ?>

<!-- show errors -->
<?php if (session()->has('errors')): ?>
    <div class="alert alert-danger mt-3">
        <?= implode('<br>', session('errors')) ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>