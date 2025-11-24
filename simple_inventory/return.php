<?php
require 'db.php';
$db=get_db();
$id=$_GET['id'];

$trx=$db->prepare("SELECT * FROM transactions WHERE id=:id");
$trx->execute([':id'=>$id]);
$data=$trx->fetch(PDO::FETCH_ASSOC);

if(!$data) die("Data transaksi tidak ditemukan.");

// Kembalikan stok
$db->prepare("UPDATE items SET qty=qty+:q WHERE id=:i")
   ->execute([':q'=>$data['qty'], ':i'=>$data['item_id']]);

// Update status transaksi
$db->prepare("UPDATE transactions SET status='returned',return_date=NOW() WHERE id=:id")
   ->execute([':id'=>$id]);

header("Location: borrow.php");
exit;
