<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><?= esc($title) ?></h1>
</div>

<div class="row g-4">
    <?php foreach ($products as $p): ?>
        <div class="col-md-4 col-lg-3">
            <div class="card h-100 shadow-sm">
                <?php 
                $imagePath = 'uploads/products/' . esc($p['image']);
                $imageUrl = base_url($imagePath);
                ?>
                
                <?php if (!empty($p['image']) && file_exists(FCPATH . $imagePath)): ?>
                    <img src="<?= $imageUrl ?>" class="card-img-top" alt="<?= esc($p['name']) ?>" style="height: 200px; object-fit: cover;">
                <?php else: ?>
                    <div class="p-5 text-center bg-light" style="height: 200px; line-height: 150px;">No Image Available</div>
                <?php endif; ?>
                
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= esc($p['name']) ?></h5>
                    <p class="card-text text-muted mb-1 small"><?= esc($p['category']) ?></p>
                    <p class="card-text small flex-grow-1"><?= esc(substr($p['description'] ?? '', 0, 70)) ?><?= strlen($p['description'] ?? '') > 70 ? '...' : '' ?></p>
                    
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <span class="fs-4 text-primary">₱<?= number_format($p['price'], 2) ?></span>
                        <small class="text-success">Stock: <?= $p['stock'] > 0 ? esc($p['stock']) : 'Out of Stock' ?></small>
                    </div>
                    
                    <small class="text-secondary mt-1">Vendor: <?= esc($vendorMap[$p['vendor_id']] ?? 'Unknown') ?></small>
                    
                    <?php if (session('logged_in') && session('role') === 'customer'): ?>
                        <?= form_open('orders/create') ?>
                            <?= csrf_field() ?>
                            <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                            <input type="hidden" name="qty" value="1">

                            <button type="submit" class="btn btn-sm btn-outline-success mt-2 w-100" 
                                <?= $p['stock'] == 0 ? 'disabled' : '' ?>
                                onclick="return confirm('Place an instant order for 1 unit of <?= esc($p['name']) ?>?')">
                                <?= $p['stock'] > 0 ? 'Place Order (x1)' : 'Out of Stock' ?>
                            </button>
                        <?= form_close() ?>
                    <?php else: ?>
                        <a href="/login" class="btn btn-sm btn-outline-secondary mt-2 w-100">Log in to Order</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if (empty($products)): ?>
        <div class="col-12">
            <div class="alert alert-info">No products found from approved vendors.</div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>