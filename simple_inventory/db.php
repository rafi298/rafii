<?php
function get_db(){
    $dbfile = __DIR__ . '/data/inventory.db';
    $isNew = !file_exists($dbfile);

    $pdo = new PDO('sqlite:' . $dbfile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if($isNew){
        // Tabel barang
        $pdo->exec("CREATE TABLE IF NOT EXISTS items (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            qty INTEGER NOT NULL DEFAULT 0,
            price REAL NOT NULL DEFAULT 0,
            description TEXT
        );");

        // Tabel peminjam
        $pdo->exec("CREATE TABLE IF NOT EXISTS borrowers (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            fullname TEXT NOT NULL,
            phone TEXT,
            address TEXT
        );");

        // Tabel transaksi peminjaman
        $pdo->exec("CREATE TABLE IF NOT EXISTS transactions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            borrower_id INTEGER NOT NULL,
            item_id INTEGER NOT NULL,
            qty INTEGER NOT NULL DEFAULT 1,
            status TEXT DEFAULT 'borrowed', -- borrowed / returned
            borrow_date DATETIME DEFAULT CURRENT_TIMESTAMP,
            return_date DATETIME,
            FOREIGN KEY(borrower_id) REFERENCES borrowers(id),
            FOREIGN KEY(item_id) REFERENCES items(id)
        );");
    } else {
        // Jika database lama, pastikan tabel baru terbuat juga
        $pdo->exec("CREATE TABLE IF NOT EXISTS borrowers (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            fullname TEXT NOT NULL,
            phone TEXT,
            address TEXT
        );");

        $pdo->exec("CREATE TABLE IF NOT EXISTS transactions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            borrower_id INTEGER NOT NULL,
            item_id INTEGER NOT NULL,
            qty INTEGER NOT NULL DEFAULT 1,
            status TEXT DEFAULT 'borrowed',
            borrow_date DATETIME DEFAULT CURRENT_TIMESTAMP,
            return_date DATETIME,
            FOREIGN KEY(borrower_id) REFERENCES borrowers(id),
            FOREIGN KEY(item_id) REFERENCES items(id)
        );");
    }

    return $pdo;
}
