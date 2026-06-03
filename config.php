<?php

declare(strict_types=1);

const DB_HOST = 'localhost';
const DB_NAME = 'apex_task3';
const DB_USER = 'root';
const DB_PASS = '';
const APP_NAME = 'Secure UserHub';
const UPLOAD_DIR = __DIR__ . '/../public/uploads/';
const UPLOAD_URL = 'uploads/';

session_start();

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $exception) {
    exit('Database connection failed. Import database.sql and check app/config.php.');
}
