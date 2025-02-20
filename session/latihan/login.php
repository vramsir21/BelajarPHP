<?php
session_start();
$username = 'username1011001' ;
$password = '1111' ;

if(isset($_SESSION['username'])){
    header('location: dashboard.php');
    exit();
}

if(isset($_POST['username']) && isset($_POST['password'])){

    $ambil_username = $_POST['username'];
    $ambil_password = $_POST['password'];

    if($ambil_username == $username && $ambil_password == $password){
        $_SESSION['username'] = $ambil_username ;
        header('Location: dashboard.php');
        exit();
    } else{
        $error = "Username atau password Salah";
    }
}
?>
<html>
    <head>
        <title>Login</title>
    </head>
    <body>
        <h3>Silahkan masukkan username dan Password</h3>
        <form method="post">
            <input type="text" name="username" placeholder="Masukkan Username" require><br><br>
            <input type="text" name="password" placeholder="Masukkan Password" require><br><br>
            <input type="submit" value="Login">
        </form>
        <?php if(isset($error)) {echo "<p style='color: red'>$error</p>";} ?>
    </body>
</html>