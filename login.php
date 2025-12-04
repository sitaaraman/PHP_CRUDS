<?php
session_start();
// $conn = mysqli_connect("localhost", "root", "", "test"); 
require 'config.php';

include 'header.php';

$error = "";

// if (isset($_POST['login'])) {
//     $email = $_POST['email'];
//     $pass = $_POST['password'];

//     $sql = "SELECT * FROM user WHERE email='$email'";
//     $result = mysqli_query($conn, $sql);
//     $user = mysqli_fetch_assoc($result);

//     if ($user && password_verify($pass, $user['password'])) {
//         $_SESSION['user_id'] = $user['id'];
//         $_SESSION['user_name'] = $user['name'];
//         header("Location: index.php");
//         exit();
//     } else {
//         $error = "Invalid Email or Password";
//     }

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $pass  = $_POST['password'];

    // Get user by email
    $sql = "SELECT * FROM user WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    // Check user exists
    if ($user && $pass === $user['password']) {

        // Store session data
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_slug'] = $user['slug'];
        $_SESSION['profile']   = $user['profile'];

        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid Email or Password";
    }
}
?>

<div class="row justify-content-center">
        <div class="col-md-4">

            <div class="card p-4 shadow-sm">
                <h4 class="text-center mb-3">Login</h4>

                <?php if ($error != ""): ?>
                    <div class="alert alert-danger"><?= $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <input type="email" name="email" class="form-control mb-3" placeholder="Enter Email" required>
                    <input type="password" name="password" class="form-control mb-3" placeholder="Enter Password" required>
                    <button class="btn btn-primary w-100" name="login">Login</button>
                </form>

            </div>

        </div>
    </div>

<?php

    include 'footer.php';

?>