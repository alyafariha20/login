<?php
session_start();

/* hapus session */
session_destroy();

/* kembali ke login */
header("Location: login.php");
?>