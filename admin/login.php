<?php
session_start();
include '../config/db.php';

if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $q = mysqli_query($conn,"SELECT * FROM admin WHERE username='$user'");
    $admin = mysqli_fetch_assoc($q);

    if($admin && password_verify($pass, $admin['password'])){
        $_SESSION['admin'] = $admin['username'];
        header("Location: dashboard.php");
    }else{
        $error = "Invalid login";
    }

}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="col-md-4 mx-auto card p-4">
            <h4>Admin Login</h4>

            <?php if(isset($error)) echo "<p class='text-danger'>$error</p>"; ?>

            <form method="post">
                <input type="text" name="username" class="form-control mb-2" placeholder="Username">
                <input type="password" name="password" class="form-control mb-2" placeholder="Password">
                <button name="login" class="btn btn-success w-100">Login</button>
            </form>
        </div>
    </div>

</body>

</html>