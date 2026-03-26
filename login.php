<?php
session_start();

/* kalau sudah login */
if(isset($_SESSION['username'])){
    header("Location: dashboard.php");
}

/* proses login */
if(isset($_POST['username'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "admin" && $password == "12345"){
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
    }else{
        $error = "Username atau password salah";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login Page</title>

<style>
body{
    background:#f6efe6;
    font-family:Trebuchet MS;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.login-box{
    background:#fffaf3;
    padding:30px;
    border-radius:15px;
    width:280px;
    box-shadow:0 8px 18px rgba(0,0,0,0.15);
    text-align:center;
}

h2{
    color:#8b5e3c;
}

input{
    width:100%;
    height:35px;
    margin-top:10px;
    border-radius:8px;
    border:1px solid #e4d6c8;
    padding-left:8px;
}

button{
    width:100%;
    height:38px;
    margin-top:15px;
    background:#c89f7a;
    border:none;
    border-radius:8px;
    color:white;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#b88c65;
}

/* pesan error */
.error{
    color:red;
    font-size:13px;
}
</style>

</head>

<body>

<div class="login-box">

<h2>LOGIN</h2>

<!-- tampilkan error kalau login gagal -->
<?php if(isset($error)){ echo "<p class='error'>$error</p>"; } ?>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit">Login</button>

</form>

</div>

</body>
</html>