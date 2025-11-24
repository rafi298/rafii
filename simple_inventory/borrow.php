<?php
require 'db.php';
$db = get_db();

$items=$db->query("SELECT * FROM items ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
$borrowers=$db->query("SELECT * FROM borrowers ORDER BY fullname")->fetchAll(PDO::FETCH_ASSOC);

if($_SERVER['REQUEST_METHOD']==='POST'){
    $db->prepare("UPDATE items SET qty=qty-:q WHERE id=:id")
       ->execute([':q'=>$_POST['qty'],':id'=>$_POST['item']]);

    $db->prepare("INSERT INTO transactions(borrower_id,item_id,qty,status) VALUES(:b,:i,:q,'borrowed')")
       ->execute([
           ':b'=>$_POST['borrower'],
           ':i'=>$_POST['item'],
           ':q'=>$_POST['qty']
       ]);

    header("Location: borrow.php");
    exit;
}

$transactions=$db->query("
    SELECT t.*, i.name AS item, b.fullname AS borrower 
    FROM transactions t
    JOIN items i ON t.item_id=i.id
    JOIN borrowers b ON t.borrower_id=b.id 
    ORDER BY t.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head><title>Peminjaman Barang</title></head>
<body>
<h1>Peminjaman Barang</h1>

<form method="post">
<select name="borrower" required>
<option value="">-- Pilih Peminjam --</option>
<?php foreach($borrowers as $u): ?>
<option value="<?= $u['id'];?>"><?= htmlspecialchars($u['fullname']);?></option>
<?php endforeach; ?>
</select><br>

<select name="item" required>
<option value="">-- Pilih Barang --</option>
<?php foreach($items as $it): ?>
<option value="<?= $it['id'];?>"><?= htmlspecialchars($it['name']);?> (stok: <?= $it['qty'];?>)</option>
<?php endforeach; ?>
</select><br>

<input type="number" name="qty" required min="1" value="1"><br>
<button type="submit">Pinjam</button>
</form>

<hr>

<h2>Riwayat Transaksi</h2>
<table border="1" cellpadding="5">
<tr>
<th>ID</th><th>Peminjam</th><th>Barang</th><th>Qty</th><th>Status</th><th>Aksi</th>
</tr>
<?php foreach($transactions as $t): ?>
<tr>
<td><?= $t['id'];?></td>
<td><?= $t['borrower'];?></td>
<td><?= $t['item'];?></td>
<td><?= $t['qty'];?></td>
<td><?= $t['status'];?></td>
<td>
<?php if($t['status']=='borrowed'): ?>
<a href="return.php?id=<?= $t['id'];?>">Kembalikan</a>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>
