<?php
session_start();

/* kalau belum login, balik ke login */
if(!isset($_SESSION['username'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<style>
body{
    background:#f6efe6;
    font-family:Trebuchet MS;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

/* kotak tengah */
.box{
    background:#fffaf3;
    padding:30px;
    border-radius:15px;
    width:300px;
    box-shadow:0 8px 18px rgba(0,0,0,0.15);
    text-align:center;
}

/* tombol logout pojok kanan atas */
.logout{
    position:absolute;
    top:20px;
    right:20px;
    padding:8px 15px;
    background:#c89f7a;
    color:white;
    text-decoration:none;
    border-radius:8px;
}

.logout:hover{
    background:#b88c65;
}
</style>

</head>

<body>

<a href="logout.php" class="logout">Logout</a>

<div class="box">
<h2>Selamat datang, <?php echo $_SESSION['username']; ?></h2>
</div>

</body>
</html>