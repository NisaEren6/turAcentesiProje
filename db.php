<?php
$host= "localhost";
$user= "root";
$pass= "root";
$dbname= "tur_acentesi";
$port = 8889; // MAMP MySQL portu
$conn= new mysqli($host,$user,$pass,$dbname,$port);
if($conn->connect_error)
    {
        die("Bağlantı hatası: ".$conn->connect_error);
    }
?>