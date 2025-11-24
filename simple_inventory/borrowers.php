<?php
require 'db.php';
$db = get_db();

// Tambah peminjam
if($_SERVER['REQUEST_METHOD']==='POST'){
    $stmt=$db->prepare("INSERT INTO borrowers(fullname,phone,address) VALUES(:n,:p,:a)");
    $stmt->execute([
        ':n'=>$_POST['fullname'],
        ':p'=>$_POST['phone'],
        ':a'=>$_POST['address']
    ]);
    header("Location: borrowers.php");
    exit;
}

$borrowers=$db->query("SELECT * FROM borrowers ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head><title>Data Peminjam</title></head>
<body>
<h1>Data Peminjam</h1>

<form method="post">
<input type="text" name="fullname" required placeholder="Nama Peminjam"><br>
<input type="text" name="phone" placeholder="No HP"><br>
<textarea name="address" placeholder="Alamat"></textarea><br>
<button type="submit">Simpan</button>
</form>

<hr>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>Nama</th><th>Telepon</th><th>Alamat</th></tr>
<?php foreach($borrowers as $b): ?>
<tr>
<td><?= $b['id']?></td>
<td><?= htmlspecialchars($b['fullname'])?></td>
<td><?= htmlspecialchars($b['phone'])?></td>
<td><?= htmlspecialchars($b['address'])?></td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>
