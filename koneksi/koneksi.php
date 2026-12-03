<?php

function getKoneksi(): PDO
{
    static $pdo = null;   

    if ($pdo === null) {
        $host   = 'localhost';
        $dbname = 'db_sewa_camping';
        $user   = 'root';
        $pass   = 'sandi_baru';

        $pdo = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        
                PDO::ATTR_EMULATE_PREPARES   => false,                   
            ]
        );
    }

    return $pdo;
}