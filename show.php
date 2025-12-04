<?php
require 'config.php';
require 'auth.php';
include 'header.php';

if(!isset($_GET['slug'])){
    echo "<div class='alert alert-danger'>No user specified!</div>";
    include 'footer.php';
    exit;
}

$slug = $_GET['slug'];
$result = $conn->query("SELECT * FROM user WHERE slug='$slug'");

if($result->num_rows == 0){
    echo "<div class='alert alert-warning'>User not found!</div>";
    include 'footer.php';
    exit;
}

$user = $result->fetch_assoc();
?>

<div class="card shadow mx-auto" style="max-width: 600px;">
    <div class="card-body text-center">
        <h2 class="card-title mb-4"><?= $user['name']; ?></h2>
        <img src="profile/<?= $user['profile']; ?>" width="120" height="120" class="rounded-circle mb-3">
        <p><strong>Slug:</strong> <?= $user['slug']; ?></p>
        <p><strong>Email:</strong> <?= $user['email']; ?></p>
        <p><strong>Password:</strong> <?= $user['password']; ?></p>
        <a href="index.php" class="btn btn-primary mt-3">Back to Users</a>
    </div>
</div>

<?php 

    include 'footer.php'; 
    
?>

