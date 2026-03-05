<?php
require 'db.php';
session_start();
require_once 'csrf_helper.php'; // Ensure csrf helper is available if we needed it, though purely reading data might not strictly need CSRF if public. But let's be safe if we add add-to-cart in valid form.

if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'Product ID required']);
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    echo json_encode(['error' => 'Product not found']);
    exit;
}
// Generate the HTML for the modal content
ob_start();
?>
<div class="modal-content-wrapper" style="display: flex; gap: 3rem; padding: 2.5rem; flex-wrap: wrap;">
    <div style="flex: 1.2; min-width: 300px;">
        <div style="background: #f8fafc; border-radius: var(--border-radius-lg); overflow: hidden; height: 450px;">
            <img src="<?php echo htmlspecialchars($product['image_url']); ?>"
                alt="<?php echo htmlspecialchars($product['name']); ?>"
                style="width: 100%; height: 100%; object-fit: cover; transition: var(--transition-base);">
        </div>
    </div>
    <div style="flex: 1; min-width: 300px; display: flex; flex-direction: column;">
        <span
            style="font-size: 0.75rem; font-weight: 700; color: var(--accent-color); text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.75rem;"><?php echo htmlspecialchars($product['category']); ?></span>
        <h2
            style="font-size: 2.5rem; margin-top: 0; margin-bottom: 1rem; font-family: 'Playfair Display', serif; color: var(--primary-color);">
            <?php echo htmlspecialchars($product['name']); ?>
        </h2>
        <p style="color: var(--gold-color); font-size: 1.75rem; font-weight: 700; margin-bottom: 1.5rem;">
            ₹<?php echo number_format($product['price'], 2); ?></p>

        <div style="height: 1px; background: #f1f5f9; margin-bottom: 1.5rem;"></div>

        <p style="color: var(--text-light); line-height: 1.7; margin-bottom: 2rem; font-size: 1rem;">
            <?php echo htmlspecialchars($product['description']); ?>
        </p>

        <div style="margin-top: auto;">
            <form id="modal-add-cart-form" action="cart_process.php" method="POST">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <input type="hidden" name="quantity" value="1">

                <?php if (!empty($product['sizes'])): ?>
                    <div style="margin-bottom: 2rem;">
                        <p
                            style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; color: var(--primary-color); margin-bottom: 1rem; letter-spacing: 0.05em;">
                            Select Size: <span class="modal-selected-size"
                                style="color: var(--accent-color); font-weight: 700;">Please Choose</span></p>
                        <div class="size-selection" style="margin-bottom: 0; display: flex; gap: 0.75rem; flex-wrap: wrap;">
                            <?php
                            $sizes = explode(',', $product['sizes']);
                            foreach ($sizes as $index => $size_val):
                                $size_val = trim($size_val);
                                if (empty($size_val))
                                    continue;
                                ?>
                                <label class="size-pill"
                                    style="min-width: 60px; text-align: center; border-radius: var(--border-radius-md); border: 2px solid #e2e8f0; padding: 0.75rem; cursor: pointer; transition: all 0.2s; position: relative;"
                                    onclick="this.parentNode.querySelectorAll('.size-pill').forEach(p => p.classList.remove('active')); this.classList.add('active'); this.querySelector('input').checked = true; this.closest('form').querySelector('.modal-selected-size').innerText = this.querySelector('input').value;">
                                    <input type="radio" name="size" value="<?php echo htmlspecialchars($size_val); ?>" required
                                        style="position: absolute; opacity: 0; width: 1px; height: 1px; top: 50%; left: 50%;">
                                    <span
                                        style="position: relative; z-index: 1;"><?php echo htmlspecialchars($size_val); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <button type="submit" class="btn-primary"
                    style="width: 100%; padding: 1.25rem; font-size: 1rem; letter-spacing: 0.05em;">ADD TO CART</button>
            </form>
            <div style="text-align: center; margin-top: 1.5rem;">
                <a href="product_details.php?id=<?php echo $product['id']; ?>"
                    style="color: var(--text-light); text-decoration: none; font-size: 0.85rem; font-weight: 500; transition: var(--transition-base);"
                    onmouseover="this.style.color='var(--primary-color)'"
                    onmouseout="this.style.color='var(--text-light)'">VIEW FULL DETAILS <i class="fas fa-arrow-right"
                        style="font-size: 0.7rem; margin-left: 0.5rem;"></i></a>
            </div>
        </div>
    </div>
</div>
<?php
$html = ob_get_clean();
header('Content-Type: application/json');
echo json_encode(['html' => $html]);
?>