<?php
require 'conexao.php';


$pdo->exec("CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT,
    email TEXT UNIQUE,
    password TEXT,
    role TEXT DEFAULT 'clerk'
);");

$pdo->exec("CREATE TABLE IF NOT EXISTS filmes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    titulo TEXT NOT NULL,
    genero TEXT,
    ano INTEGER,
    quantidade INTEGER DEFAULT 0,
    rented INTEGER DEFAULT 0
);");

$pdo->exec("CREATE TABLE IF NOT EXISTS customers (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    phone TEXT,
    email TEXT
);");

$pdo->exec("CREATE TABLE IF NOT EXISTS rentals (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    movie_id INTEGER,
    customer_id INTEGER,
    rented_by INTEGER,
    rent_date TEXT,
    due_date TEXT,
    return_date TEXT,
    status TEXT DEFAULT 'rented',
    notes TEXT,
    FOREIGN KEY(movie_id) REFERENCES filmes(id),
    FOREIGN KEY(customer_id) REFERENCES customers(id),
    FOREIGN KEY(rented_by) REFERENCES users(id)
);");


$stmt = $pdo->prepare('SELECT COUNT(*) as c FROM users WHERE email = ?');
$stmt->execute(['admin@locadora.test']);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if($row['c'] == 0){
    $pass = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)')
        ->execute(['Administrador','admin@locadora.test',$pass,'admin']);
}


$cnt = $pdo->query('SELECT COUNT(*) as c FROM filmes')->fetch(PDO::FETCH_ASSOC)['c'];
if($cnt == 0){
    $pdo->prepare('INSERT INTO filmes (titulo,genero,ano,quantidade) VALUES (?,?,?,?)')->execute(['De Volta para o Futuro','Aventura',1985,5]);
    $pdo->prepare('INSERT INTO filmes (titulo,genero,ano,quantidade) VALUES (?,?,?,?)')->execute(['Matrix','Ficção Científica',1999,3]);
    $pdo->prepare('INSERT INTO filmes (titulo,genero,ano,quantidade) VALUES (?,?,?,?)')->execute(['O Poderoso Chefão','Crime',1972,2]);
}


$cntc = $pdo->query('SELECT COUNT(*) as c FROM customers')->fetch(PDO::FETCH_ASSOC)['c'];
if($cntc == 0){
    $pdo->prepare('INSERT INTO customers (name,phone,email) VALUES (?,?,?)')->execute(['João Silva','(11) 99999-0001','joao@exemplo.com']);
    $pdo->prepare('INSERT INTO customers (name,phone,email) VALUES (?,?,?)')->execute(['Maria Souza','(11) 98888-0002','maria@exemplo.com']);
}

echo 'BD criado / atualizado com dados iniciais.';
?>