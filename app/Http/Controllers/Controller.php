<?php

namespace App\Http\Controllers;

abstract class Controller
{
    //
}
//cd produk_app
//php artisan make:model Produk
//php artisan make:controller ProdukController
//php artisan make:model Pengguna -mcr

//create database 'nama-database';
//use 'nama_database';

// CREATE TABLE produk (
//     id_produk INT AUTO_INCREMENT PRIMARY KEY,
//     nama_produk VARCHAR(100),
//     kategori VARCHAR(50),
//     harga INT,
//     stok INT
// );

//show tables;

//desc produk

// INSERT INTO produk (nama_produk, kategori, harga, stok)
// VALUES
// ('Laptop Asus', 'Elektronik', 8500000, 10),
// ('Mouse Logitech', 'Aksesoris', 150000, 25),
// ('Keyboard Gaming', 'Aksesoris', 350000, 15),
// ('Printer Epson', 'Elektronik', 2200000, 8),
// ('Flashdisk 32GB', 'Penyimpanan', 75000, 40);

//select*from produk;

//drop database db_produk

//drop tbale produk;