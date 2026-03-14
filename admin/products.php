<?php
/**
 * Admin - Product Management Page
 */
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$db = getDB();

$products = [];
$result = $db->query("SELECT * FROM products ORDER BY created_at DESC");
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $products[] = $row;
}

$db->close();

$adminPage = 'products';
require_once __DIR__ . '/includes/admin-header.php';
?>

<!-- Product Management -->
<div class="admin-table-wrapper">
    <div class="admin-table-header">
        <h2>Products (<?php echo count($products); ?>)</h2>
        <div class="admin-table-actions">
            <input type="text" class="table-search" placeholder="Search products...">
            <button id="addProductBtn" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Add Product</button>
        </div>
    </div>

    <div style="overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Sizes</th>
                    <th>Featured</th>
                    <th>Top Selling</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr><td colspan="8" style="text-align: center; padding: 40px; color: var(--gray);">No products yet. Click "Add Product" to create one.</td></tr>
                <?php else: ?>
                    <?php foreach ($products as $product):
                        $images = json_decode($product['images'], true);
                    ?>
                    <tr id="product-row-<?php echo $product['id']; ?>">
                        <td>#<?php echo $product['id']; ?></td>
                        <td>
                            <?php if (!empty($images) && isset($images[0])): ?>
                                <img src="<?php echo htmlspecialchars($images[0]); ?>" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px;">
                            <?php else: ?>
                                <div style="width:50px;height:50px;background:var(--light-gray);border-radius:6px;display:flex;align-items:center;justify-content:center;color:var(--gray);"><i class="fas fa-image"></i></div>
                            <?php endif; ?>
                        </td>
                        <td><strong><?php echo htmlspecialchars($product['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($product['category']); ?></td>
                        <td><small><?php echo htmlspecialchars($product['sizes'] ?: '-'); ?></small></td>
                        <td><?php echo $product['is_featured'] ? '<i class="fas fa-star" style="color:var(--gold)"></i>' : '-'; ?></td>
                        <td><?php echo $product['is_top_selling'] ? '<i class="fas fa-fire" style="color:var(--accent)"></i>' : '-'; ?></td>
                        <td>
                            <div class="action-btns">
                                <button class="action-btn action-btn-edit" onclick="editProduct(<?php echo $product['id']; ?>)" title="Edit"><i class="fas fa-edit"></i></button>
                                <button class="action-btn action-btn-delete" onclick="deleteProduct(<?php echo $product['id']; ?>)" title="Delete"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Product Modal -->
<div id="productModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Product Details</h3>
            <button class="modal-close">&times;</button>
        </div>
        <div class="modal-body">
            <form id="productForm" class="admin-form" enctype="multipart/form-data">
                <input type="hidden" id="productId" name="id" value="">

                <div class="form-group">
                    <label for="productName">Product Name *</label>
                    <input type="text" id="productName" name="name" placeholder="Enter product name" required>
                </div>

                <div class="form-group">
                    <label for="productDescription">Description</label>
                    <textarea id="productDescription" name="description" placeholder="Enter product description" rows="3"></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="productCategory">Category *</label>
                        <select id="productCategory" name="category" required>
                            <option value="">Select Category</option>
                            <?php foreach (getProductCategories() as $cat): ?>
                                <option value="<?php echo $cat; ?>"><?php echo $cat; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="productSizes">Sizes (comma separated)</label>
                        <input type="text" id="productSizes" name="sizes" placeholder="e.g., 7x3 ft, 7x4 ft">
                    </div>
                </div>

                <div class="form-group">
                    <label>Product Images</label>
                    <input type="file" name="product_images[]" accept="image/*" multiple style="padding: 8px; border: 2px solid var(--light-gray); border-radius: var(--border-radius); width: 100%;">
                    <small style="color: var(--gray);">Upload one or more images (JPG, PNG, WebP)</small>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="checkbox" id="productFeatured" name="is_featured" value="1"> Featured Product
                        </label>
                    </div>
                    <div class="form-group">
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="checkbox" id="productTopSelling" name="is_top_selling" value="1"> Top Selling
                        </label>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline btn-sm" onclick="closeModal('productModal')">Cancel</button>
            <button class="btn btn-primary btn-sm" onclick="saveProduct()"><i class="fas fa-save"></i> Save Product</button>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
