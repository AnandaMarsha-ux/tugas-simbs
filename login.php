<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="col-md-4 mx-auto">
        <div class="card p-4">
            <h3 class="text-center">Login</h3>
            <form method="post">
                <input type="text" name="username" class="form-control mt-3" placeholder="Username">
                <input type="password" name="password" class="form-control mt-3" placeholder="Password">
                <button class="btn btn-primary w-100 mt-3" name="login">Login</button>
            </form>

            <p class="mt-3 text-center">
                Belum punya akun? <a href="register.php">Register</a>
            </p>
        </div>
    </div>
</div>

<?php
if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$user'");
    $data = mysqli_fetch_array($cek);

    if($data && password_verify($pass, $data['password'])){
        $_SESSION['user'] = $data['username'];
        header("Location: index.php");
    } else {
        echo "<script>alert('Login gagal');</script>";
    }
}
?>

</body>
</html>
