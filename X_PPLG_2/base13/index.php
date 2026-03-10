<?php include 'proses.php';
if(cek_data_get("status") == "imigran"){
    echo "
    <script>
    alert('JANGAN MASUK, ANDA ILEGAL!')
    </script>
    ";
}
?>
<html>
    <head>
        <title>Login dan Register Menggunakan MySql</title>
    </head>
    <body>
        <h1>Login</h1>
        <form action="" method="post">
            <label>Username</label>
            <input type="text" name="user">
            <br>
            <label>Password</label>
            <input type="password" name="pass">
            <br>
            <input type="submit" name="dor" value="login">
        </form>
        <h2>Tidak punya akun? buat <a href="register.php">disini</a></h2>
    </body>
</html>