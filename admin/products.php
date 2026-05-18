<?php
include '../includes/header.php'; 

// ✅ Restrict access to admins only
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../public/login.php");
    exit();
}

$messageText = null;
$messageClass = null;

function uploadProductImage(): string {
    if (!isset($_FILES['image_file']) || $_FILES['image_file']['error'] !== UPLOAD_ERR_OK) {
        return '';
    }

    $uploadDir = __DIR__ . '/../public/images/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $originalName = $_FILES['image_file']['name'];
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg'];
    if (!in_array($extension, $allowedExtensions, true)) {
        return '';
    }

    $safeBase = preg_replace('/[^A-Za-z0-9_-]/', '_', pathinfo($originalName, PATHINFO_FILENAME));
    $filename = time() . '_' . $safeBase . '.' . $extension;
    $target = $uploadDir . $filename;

    if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target)) {
        return $filename;
    }

    return '';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['delete_product_id'])) {
        $productId = intval($_POST['delete_product_id']);
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $productId);

        if ($stmt->execute()) {
            $messageText = '✅ Product removed successfully.';
            $messageClass = 'success';
        } else {
            $messageText = '❌ Could not remove product: ' . htmlspecialchars($stmt->error);
            $messageClass = 'error';
        }
    } elseif (isset($_POST['update_product_id'])) {
        $productId     = intval($_POST['update_product_id']);
        $name          = trim($_POST['name']);
        $description   = trim($_POST['description']);
        $price         = floatval($_POST['price']);
        $stock         = intval($_POST['stock']);
        $imageFilename = trim($_POST['image']);
        $existingImage = trim($_POST['existing_image'] ?? '');

        $uploadedImage = uploadProductImage();
        if ($uploadedImage !== '') {
            $imageFilename = $uploadedImage;
        } elseif ($imageFilename === '') {
            $imageFilename = $existingImage;
        }

        $stmt = $conn->prepare("UPDATE products SET name = ?, description = ?, price = ?, stock = ?, image = ? WHERE id = ?");
        $stmt->bind_param("ssdisi", $name, $description, $price, $stock, $imageFilename, $productId);

        if ($stmt->execute()) {
            $messageText = '✅ Product updated successfully.';
            $messageClass = 'success';
        } else {
            $messageText = '❌ Could not update product: ' . htmlspecialchars($stmt->error);
            $messageClass = 'error';
        }
    } else {
        $name          = trim($_POST['name']);
        $description   = trim($_POST['description']);
        $price         = floatval($_POST['price']);
        $stock         = intval($_POST['stock']);
        $imageFilename = trim($_POST['image']);

        $uploadedImage = uploadProductImage();
        if ($uploadedImage !== '') {
            $imageFilename = $uploadedImage;
        }

        $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdis", $name, $description, $price, $stock, $imageFilename);

        if ($stmt->execute()) {
            $messageText = '✅ Product added successfully!';
            $messageClass = 'success';
        } else {
            $messageText = '❌ Error: ' . htmlspecialchars($stmt->error);
            $messageClass = 'error';
        }
    }
}

$editId = isset($_GET['edit_id']) ? intval($_GET['edit_id']) : null;
$products = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>

<section class="admin-panel">
    <div class="admin-card">
        <header class="admin-card-header">
            <h2>Add New Product</h2>
            <p class="text-muted">Create a new firearm product listing for Black Iron Armory.</p>
        </header>

        <?php if ($messageText): ?>
            <div class="admin-message <?php echo $messageClass; ?>">
                <?php echo $messageText; ?>
            </div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="admin-form">
            <div class="form-row">
                <label>Product Name</label>
                <input type="text" name="name" placeholder="Item Name" required>
            </div>
            <div class="form-row">
                <label>Description</label>
                <textarea name="description" placeholder="Short product description"></textarea>
            </div>
            <div class="form-grid">
                <div class="form-row">
                    <label>Price</label>
                    <input type="number" step="0.01" name="price" placeholder="0.00" required>
                </div>
                <div class="form-row">
                    <label>Stock</label>
                    <input type="number" name="stock" placeholder="0" required>
                </div>
            </div>
            <div class="form-row">
                <label>Attach Image</label>
                <input type="file" name="image_file" accept="image/*">
                <small>Upload a product image file.</small>
            </div>
            <div class="form-row">
                <label>Or Image Filename</label>
                <input type="text" name="image" placeholder="gun1.svg">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn">Add Product</button>
            </div>
        </form>
        <div class="admin-table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($products && $products->num_rows > 0): ?>
                        <?php while ($product = $products->fetch_assoc()): ?>
                            <?php if ($editId === intval($product['id'])): ?>
                                <tr>
                                    <td colspan="6">
                                        <form method="post" enctype="multipart/form-data" class="admin-form" style="padding: 16px; gap: 16px; display: grid;">
                                            <input type="hidden" name="update_product_id" value="<?php echo intval($product['id']); ?>">
                                            <div class="form-row">
                                                <label>Product Name</label>
                                                <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                                            </div>
                                            <div class="form-row">
                                                <label>Description</label>
                                                <textarea name="description" rows="3"><?php echo htmlspecialchars($product['description']); ?></textarea>
                                            </div>
                                            <div class="form-grid">
                                                <div class="form-row">
                                                    <label>Price</label>
                                                    <input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($product['price']); ?>" required>
                                                </div>
                                                <div class="form-row">
                                                    <label>Stock</label>
                                                    <input type="number" name="stock" value="<?php echo htmlspecialchars($product['stock']); ?>" required>
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <label>Current Image</label>
                                                <?php if (!empty($product['image'])): ?>
                                                    <img src="../public/images/<?php echo htmlspecialchars($product['image']); ?>" alt="Current product image" style="max-width:120px;max-height:90px;display:block;margin-bottom:8px;object-fit:contain;border:1px solid rgba(255,255,255,0.08);padding:4px;">
                                                <?php else: ?>
                                                    <div class="text-muted">No current image</div>
                                                <?php endif; ?>
                                                <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($product['image']); ?>">
                                            </div>
                                            <div class="form-row">
                                                <label>Upload New Image</label>
                                                <input type="file" name="image_file" accept="image/*">
                                                <small>Leave empty to keep the current image.</small>
                                            </div>
                                            <div class="form-row">
                                                <label>Image Filename</label>
                                                <input type="text" name="image" value="<?php echo htmlspecialchars($product['image']); ?>">
                                            </div>
                                            <div class="form-actions" style="gap:12px;">
                                                <button type="submit" class="btn">Save Changes</button>
                                                <a class="btn secondary" href="products.php">Cancel</a>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <tr>
                                    <td><?php echo $product['id']; ?></td>
                                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                                    <td><?php echo formatCurrency($product['price']); ?></td>
                                    <td><?php echo htmlspecialchars($product['stock']); ?></td>
                                    <td>
                                        <?php echo htmlspecialchars($product['image']); ?>
                                        <?php if (!empty($product['image'])): ?>
                                            <div style="margin-top:8px;">
                                                <img src="../public/images/<?php echo htmlspecialchars($product['image']); ?>" alt="Product image" style="max-width:100px;max-height:70px;object-fit:contain;border:1px solid rgba(255,255,255,0.08);padding:4px;">
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div style="display:flex;gap:8px;flex-wrap:wrap;">
                                            <a class="btn secondary compact" href="products.php?edit_id=<?php echo intval($product['id']); ?>">Edit</a>
                                            <form method="post" style="margin:0;">
                                                <input type="hidden" name="delete_product_id" value="<?php echo intval($product['id']); ?>">
                                                <button type="submit" class="btn secondary" onclick="return confirm('Remove this product?');">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">No products found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

