<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="col-md-4 mx-auto">
        <div class="card p-4">
            <h3 class="text-center">Register</h3>
            <form method="post">
                <input type="text" name="username" class="form-control mt-3" placeholder="Username">
                <input type="password" name="password" class="form-control mt-3" placeholder="Password">
                <button class="btn btn-success w-100 mt-3" name="register">Register</button>
            </form>
        </div>
    </div>
</div>

<?php
if(isset($_POST['register'])){
    $user = $_POST['username'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($koneksi, "INSERT INTO users VALUES('', '$user', '$pass')");
    header("Location: login.php");
}
?>
</body>
</html>
