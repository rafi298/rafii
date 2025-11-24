<?php
require 'db.php';
$db = get_db();

// Handle create
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']=='create') {
    $name = $_POST['name'] ?? '';
    $qty = intval($_POST['qty'] ?? 0);
    $price = floatval($_POST['price'] ?? 0);
    $desc = $_POST['description'] ?? '';
    $stmt = $db->prepare('INSERT INTO items (name, qty, price, description) VALUES (:name, :qty, :price, :desc)');
    $stmt->execute([':name'=>$name,':qty'=>$qty,':price'=>$price,':desc'=>$desc]);
    header('Location: index.php');
    exit;
}

// Handle update
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']=='update') {
    $id = intval($_POST['id']);
    $name = $_POST['name'] ?? '';
    $qty = intval($_POST['qty'] ?? 0);
    $price = floatval($_POST['price'] ?? 0);
    $desc = $_POST['description'] ?? '';
    $stmt = $db->prepare('UPDATE items SET name=:name, qty=:qty, price=:price, description=:desc WHERE id=:id');
    $stmt->execute([':name'=>$name,':qty'=>$qty,':price'=>$price,':desc'=>$desc,':id'=>$id]);
    header('Location: index.php');
    exit;
}

// Handle delete
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $db->prepare('DELETE FROM items WHERE id = :id');
    $stmt->execute([':id'=>$id]);
    header('Location: index.php');
    exit;
}

// For edit form
$editing = null;
if(isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $db->prepare('SELECT * FROM items WHERE id = :id');
    $stmt->execute([':id'=>$id]);
    $editing = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fetch all items
$items = $db->query('SELECT * FROM items ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Inventory Sederhana</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
  <h1>Inventory Sederhana</h1>

  <!-- 🚀 Tombol Navigasi Baru -->
  <div class="card" style="margin-bottom:20px; text-align:center;">
    <a href="borrowers.php" class="button">👤 Kelola Peminjam</a>
    <a href="borrow.php" class="button">📦 Peminjaman Barang</a>
    <a href="borrow.php#history" class="button">📜 Riwayat Transaksi</a>
  </div>

  <div class="card">
    <h2><?php echo $editing ? 'Edit Item' : 'Tambah Item'; ?></h2>
    <form method="post" action="index.php">
      <?php if($editing): ?>
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($editing['id']); ?>">
      <?php else: ?>
        <input type="hidden" name="action" value="create">
      <?php endif; ?>

      <label>Nama<br><input type="text" name="name" required value="<?php echo $editing ? htmlspecialchars($editing['name']) : ''; ?>"></label>
      <label>Jumlah<br><input type="number" name="qty" required value="<?php echo $editing ? htmlspecialchars($editing['qty']) : '0'; ?>"></label>
      <label>Harga (per unit)<br><input type="number" step="0.01" name="price" required value="<?php echo $editing ? htmlspecialchars($editing['price']) : '0.00'; ?>"></label>
      <label>Deskripsi<br><textarea name="description"><?php echo $editing ? htmlspecialchars($editing['description']) : ''; ?></textarea></label>
      <div class="actions">
        <button type="submit"><?php echo $editing ? 'Simpan Perubahan' : 'Tambah Item'; ?></button>
        <?php if($editing): ?><a class="button" href="index.php">Batal</a><?php endif; ?>
      </div>
    </form>
  </div>

  <div class="card">
    <h2>Daftar Item</h2>
    <table>
      <thead><tr><th>ID</th><th>Nama</th><th>Qty</th><th>Harga</th><th>Subtotal</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php foreach($items as $it): ?>
        <tr>
          <td><?php echo htmlspecialchars($it['id']); ?></td>
          <td><?php echo htmlspecialchars($it['name']); ?><br><small><?php echo htmlspecialchars($it['description']); ?></small></td>
          <td><?php echo htmlspecialchars($it['qty']); ?></td>
          <td><?php echo number_format($it['price'],2); ?></td>
          <td><?php echo number_format($it['price'] * $it['qty'],2); ?></td>
          <td>
            <a href="?edit=<?php echo $it['id']; ?>">Edit</a> |
            <a href="?delete=<?php echo $it['id']; ?>" onclick="return confirm('Hapus item ini?')">Hapus</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <footer>Simple Inventory · Prepared for you</footer>
</div>
</body>
</html>
