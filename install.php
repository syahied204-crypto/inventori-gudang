<?php // Jalankan sekali, lalu HAPUS file ini.
$pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec('CREATE DATABASE IF NOT EXISTS inventori CHARACTER SET utf8mb4'); $pdo->exec('USE inventori');
$pdo->exec("CREATE TABLE IF NOT EXISTS users(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100),email VARCHAR(100) UNIQUE,password VARCHAR(255),role ENUM('Admin','Staf') DEFAULT 'Staf')");
$pdo->exec("CREATE TABLE IF NOT EXISTS branches(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100),address VARCHAR(200))");
$pdo->exec("CREATE TABLE IF NOT EXISTS categories(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100))");
$pdo->exec("CREATE TABLE IF NOT EXISTS suppliers(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100),phone VARCHAR(30))");
$pdo->exec("CREATE TABLE IF NOT EXISTS items(id INT AUTO_INCREMENT PRIMARY KEY,code VARCHAR(30) UNIQUE,name VARCHAR(120),category_id INT,supplier_id INT,unit VARCHAR(20),min_stock INT DEFAULT 0,FOREIGN KEY(category_id) REFERENCES categories(id),FOREIGN KEY(supplier_id) REFERENCES suppliers(id))");
$pdo->exec("CREATE TABLE IF NOT EXISTS stocks(item_id INT,branch_id INT,qty INT DEFAULT 0,PRIMARY KEY(item_id,branch_id),FOREIGN KEY(item_id) REFERENCES items(id),FOREIGN KEY(branch_id) REFERENCES branches(id))");
$pdo->exec("CREATE TABLE IF NOT EXISTS transactions(id INT AUTO_INCREMENT PRIMARY KEY,item_id INT,branch_id INT,type ENUM('Masuk','Keluar'),qty INT,note VARCHAR(200),user_id INT,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(item_id) REFERENCES items(id),FOREIGN KEY(branch_id) REFERENCES branches(id),FOREIGN KEY(user_id) REFERENCES users(id))");
if (!$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn()) {
  foreach ([['Administrator','admin@gudang.test','Admin'],['Staf Gudang','staf@gudang.test','Staf']] as $u)
    $pdo->prepare('INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)')->execute([$u[0], $u[1], password_hash('password123', PASSWORD_DEFAULT), $u[2]]);
  foreach ([['Surabaya','Jl. Ahmad Yani 10'],['Sidoarjo','Jl. Raya Sidoarjo 5'],['Malang','Jl. Veteran 22']] as $b) $pdo->prepare('INSERT INTO branches(name,address) VALUES(?,?)')->execute($b);
  foreach (['Elektronik','ATK','Makanan & Minuman'] as $c) $pdo->prepare('INSERT INTO categories(name) VALUES(?)')->execute([$c]);
  foreach ([['PT Maju Jaya','031-555101'],['CV Sumber Makmur','031-555202']] as $s) $pdo->prepare('INSERT INTO suppliers(name,phone) VALUES(?,?)')->execute($s);
  foreach ([['ELK-001','Kabel USB-C',1,1,'pcs',20],['ELK-002','Mouse Wireless',1,1,'pcs',10],['ATK-001','Kertas A4',2,2,'rim',30],['ATK-002','Pulpen (box)',2,2,'box',15],['MKN-001','Mie Instan (dus)',3,2,'dus',25],['MKN-002','Air Mineral (dus)',3,2,'dus',40]] as $i)
    $pdo->prepare('INSERT INTO items(code,name,category_id,supplier_id,unit,min_stock) VALUES(?,?,?,?,?,?)')->execute($i);
  // [barang, cabang, stok awal] - beberapa sengaja di bawah stok minimum agar peringatan terlihat
  foreach ([[1,1,50],[1,2,25],[1,3,30],[2,1,20],[2,2,15],[2,3,5],[3,1,60],[3,2,12],[3,3,45],[4,1,30],[4,2,20],[4,3,18],[5,1,40],[5,2,10],[5,3,35],[6,1,80],[6,2,50],[6,3,60]] as [$i, $b, $q]) {
    $pdo->prepare('INSERT INTO stocks(item_id,branch_id,qty) VALUES(?,?,?)')->execute([$i, $b, $q]);
    $pdo->prepare("INSERT INTO transactions(item_id,branch_id,type,qty,note,user_id) VALUES(?,?,'Masuk',?,'Stok awal',1)")->execute([$i, $b, $q]);
  }
}
echo 'Instalasi selesai. Login: admin@gudang.test / password123. Hapus install.php sekarang.';
