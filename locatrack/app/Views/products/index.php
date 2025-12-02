<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><?= esc($title) ?></h1>
</div>

<?php if (session('msg')): ?>
    <div class="alert alert-success"><?= esc(session('msg')) ?></div>
<?php endif; ?>
<?php if (session('error')): ?>
    <div class="alert alert-danger"><?= esc(session('error')) ?></div>
<?php endif; ?>
<?php if (session()->has('errors')): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach (session('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<button class="btn btn-sm btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#productModal"
    onclick="clearForm()">Add New Product</button>

<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Category</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><?= esc($p['name']) ?></td>
                <td><?= esc(substr($p['description'] ?? '', 0, 50)) ?><?= strlen($p['description'] ?? '') > 50 ? '...' : '' ?>
                </td>
                <td>₱<?= number_format($p['price'], 2) ?></td>
                <td><?= $p['stock'] ?></td>
                <td><?= esc($p['category']) ?></td>
                <td>
                    <?php if (!empty($p['image'])): ?>
                        <img src="<?= base_url('uploads/products/' . esc($p['image'])) ?>" alt="Product Image"
                            style="max-height: 50px;">
                    <?php else: ?>
                        N/A
                    <?php endif; ?>
                </td>
                <td>
                    <button class="btn btn-sm btn-warning"
                        onclick="editProduct(<?= htmlspecialchars(json_encode($p)) ?>)">Edit</button>
                    <?= form_open('products/delete/' . $p['id'], ['class' => 'd-inline', 'onsubmit' => 'return confirm(\'Are you sure you want to delete this product?\')']) ?>
                    <button class="btn btn-sm btn-danger">Delete</button>
                    <?= form_close() ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open_multipart('products/save', ['id' => 'productForm']) ?>
            <div class="modal-body">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" id="productId">
                <input type="hidden" name="vendor_id" value="<?= esc($vendorId) ?>">

                <div class="mb-3">
                    <label>Product Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Category</label>
                    <input type="text" name="category" class="form-control" required
                        placeholder="e.g. Snacks, Drinks, Electronics">
                </div>
                <div class="mb-3">
                    <label>Price (PHP)</label>
                    <input type="number" step="0.01" name="price" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Stock Quantity</label>
                    <input type="number" name="stock" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control"></textarea>
                </div>

                <div class="mb-3">
                    <label>Current/New Product Image</label>
                    <div id="currentImageContainer" class="mb-2" style="display:none;">
                        **Current Image:** <br>
                        <img id="currentImage" src=""
                            style="max-height: 100px; border: 1px solid #ccc; margin-top: 5px;">
                    </div>
                    <input type="file" name="image" id="imageInput" class="form-control" accept="image/*"
                        onchange="previewImage(event)">
                    <img id="imagePreview" src="#" alt="Image Preview"
                        style="display:none; max-height: 100px; margin-top: 10px;">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save Product</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<script>
    // Global variable to store the base URL (CodeIgniter function not available in JS)
    const BASE_URL = '<?= base_url() ?>';

    function clearForm() {
        document.getElementById('modalTitle').innerText = 'Add Product';
        document.getElementById('productForm').reset();
        document.getElementById('productId').value = '';

        // Hide and clear previews
        document.getElementById('currentImageContainer').style.display = 'none';
        document.getElementById('imagePreview').style.display = 'none';
        document.getElementById('imagePreview').src = '';
    }

    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function () {
            var preview = document.getElementById('imagePreview');
            preview.src = reader.result;
            preview.style.display = 'block';
            document.getElementById('currentImageContainer').style.display = 'none';
        }
        reader.readAsDataURL(event.target.files[0]);
    }

    function editProduct(p) {
        document.getElementById('modalTitle').innerText = 'Edit Product: ' + p.name;
        document.getElementById('productId').value = p.id;

        // Populate the form fields
        document.querySelector('#productModal input[name="name"]').value = p.name;
        document.querySelector('#productModal input[name="category"]').value = p.category;
        document.querySelector('#productModal input[name="price"]').value = p.price;
        document.querySelector('#productModal input[name="stock"]').value = p.stock;
        document.querySelector('#productModal textarea[name="description"]').value = p.description || '';

        // Handle existing image preview
        const currentImageContainer = document.getElementById('currentImageContainer');
        const currentImage = document.getElementById('currentImage');

        if (p.image) {
            currentImage.src = BASE_URL + '/uploads/products/' + p.image;
            currentImageContainer.style.display = 'block';
        } else {
            currentImage.src = '';
            currentImageContainer.style.display = 'none';
        }

        // Clear the file input and new preview when opening the edit modal
        document.getElementById('imageInput').value = '';
        document.getElementById('imagePreview').style.display = 'none';
        document.getElementById('imagePreview').src = '';


        var productModal = new bootstrap.Modal(document.getElementById('productModal'));
        productModal.show();
    }
</script>
<?= $this->endSection() ?>