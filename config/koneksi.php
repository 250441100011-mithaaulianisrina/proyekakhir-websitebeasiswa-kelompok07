<?php

$host = "localhost";
$port = "3307";
$db = "db_scholarworld";
$user = "root";
$pass = "";

try {

    $conn = new PDO(
        "mysql:host=$host;port=$port;dbname=$db",
        $user,
        $pass
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    echo "
    
    <div style='
        font-family:Poppins;
        background: linear-gradient(135deg,#0F0E47,#0047AB);
        color:white;
        padding:30px;
        border-radius:20px;
        width:500px;
        margin:100px auto;
        text-align:center;
        box-shadow:0 10px 30px rgba(0,0,0,0.3);
    '>

        <h2>Koneksi Database Gagal!</h2>

        <p>
            " . $e->getMessage() . "
        </p>

    </div>

    ";

}

?>