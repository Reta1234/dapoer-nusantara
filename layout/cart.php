<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$totalItem = 0;
if (!empty($_SESSION['cart'])) {
  foreach ($_SESSION['cart'] as $qty) {
    $totalItem += $qty;
  }
}
?>

<!-- CART OVERLAY -->
<div class="cart-overlay" id="cartOverlay"></div>

<!-- CART FLOATING BUTTON -->
<div class="cart-float" onclick="toggleCart()" title="Buka Keranjang">
  🛒
  <span class="cart-count" id="cartCount">
    <?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0 ?>
  </span>
</div>

<!-- CART SIDEBAR -->
<div class="cart-popup" id="cartPopup">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
    <h3 style="margin: 0;">🛒 Keranjang</h3>
    <button onclick="toggleCart()" style="background: none; border: none; font-size: 24px; cursor: pointer;">✕</button>
  </div>

  <div id="cartContent">
    <?php if (empty($_SESSION['cart'])) { ?>
      <p>Keranjang masih kosong</p>
    <?php } else { ?>
      <div style="margin-bottom: 15px;">
        <?php
        $grandTotal = 0;
        foreach ($_SESSION['cart'] as $id => $qty) {
          $q = mysqli_query($koneksi, "SELECT * FROM produk WHERE id=$id");
          $p = mysqli_fetch_assoc($q);
          $subtotal = $p['harga'] * $qty;
          $grandTotal += $subtotal;
        ?>
          <div style="padding: 10px 0; border-bottom: 1px solid #f0f0f0; margin-bottom: 10px;">
            <div style="font-weight: 600; margin-bottom: 5px;"><?= $p['nama_produk'] ?></div>
            <div style="display: flex; justify-content: space-between; font-size: 13px; color: #666; margin-bottom: 3px;">
              <span>Harga:</span>
              <span>Rp <?= number_format($p['harga'], 0, ',', '.') ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 13px; color: #666; margin-bottom: 8px;">
              <span>Jumlah:</span>
              <span><?= $qty ?> pcs</span>
            </div>

            <!-- QUANTITY CONTROL -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
              <div style="display: flex; gap: 8px; align-items: center;">
                <button type="button" class="qty-btn" onclick="updateQty(<?= $id ?>, -1)" style="background: #f0f0f0; border: none; width: 28px; height: 28px; border-radius: 4px; cursor: pointer; font-weight: 600;">−</button>
                <span class="qty-value" id="qty-<?= $id ?>" style="min-width: 20px; text-align: center;"><?= $qty ?></span>
                <button type="button" class="qty-btn" onclick="updateQty(<?= $id ?>, 1)" style="background: #f0f0f0; border: none; width: 28px; height: 28px; border-radius: 4px; cursor: pointer; font-weight: 600;">+</button>
              </div>
              <button type="button" onclick="removeItem(<?= $id ?>)" style="background: #ffebee; border: none; color: #c62828; padding: 4px 8px; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: 600;">Hapus</button>
            </div>

            <div style="display: flex; justify-content: space-between; font-weight: 600; color: #7a4a2e;">
              <span>Subtotal:</span>
              <span id="subtotal-<?= $id ?>">Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
            </div>
          </div>
        <?php } ?>
      </div>

      <div style="background: #f9f9f9; padding: 15px; border-radius: 8px; margin-bottom: 15px; border: 1px solid #eee;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
          <span style="font-weight: 600; font-size: 16px;">Total:</span>
          <span style="font-weight: 700; font-size: 18px; color: #7a4a2e;" id="cartTotal">Rp <?= number_format($grandTotal, 0, ',', '.') ?></span>
        </div>
      </div>

      <a href="checkout.php" class="btn-primary" style="display: block; width: 100%; text-align: center; padding: 12px; margin-top: 10px; background: #7a4a2e; color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">Lanjut Checkout</a>
    <?php } ?>
  </div>
</div>

<script>
function updateQty(produkId, change) {
  fetch('cart_update.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded'
    },
    body: `id=${produkId}&change=${change}`
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      // Update UI
      document.getElementById('qty-' + produkId).textContent = data.newQty;
      document.getElementById('subtotal-' + produkId).textContent = 'Rp ' + data.subtotal;
      document.getElementById('cartTotal').textContent = 'Rp ' + data.grandTotal;
      document.getElementById('cartCount').textContent = data.totalItems;
      
      // Reload jika qty jadi 0
      if (data.newQty === 0) {
        location.reload();
      }
    }
  })
  .catch(err => console.error('Error:', err));
}

function removeItem(produkId) {
  if (confirm('Hapus item ini dari keranjang?')) {
    fetch('cart_remove.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: `id=${produkId}`
    })
    .then(res => res.json())
    .then(data => {
      location.reload();
    });
  }
}
</script>
