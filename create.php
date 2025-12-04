<?php

include 'config.php';
include 'header.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $uname = $_POST['name'];
    $uemail = $_POST['email'];
    $uproPic = '';

    if (isset($_FILES['profile']) && $_FILES['profile']['error'] === 0) {
        $filepath = "profile/";
        $uproPic = time() . "_" . basename($_FILES["profile"]["name"]);
        $targetFile = $filepath . $uproPic;

        if (!file_exists($filepath)) {
            mkdir($filepath, 0777, true);
        }
        move_uploaded_file($_FILES["profile"]["tmp_name"], $targetFile);
    }

    $upass = $_POST['password'];
    $ucpass = $_POST['confirm_password'];

    if(!empty($uname) && !empty($uemail) && !empty($uproPic) && !empty($upass) && !empty($ucpass)){
        if($upass === $ucpass){
            // Generate slug from username
            $slug = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $uname));

            $sql = "INSERT INTO user (name, slug, email, profile, password) 
                    VALUES ('$uname', '$slug', '$uemail', '$uproPic', '$upass')";
            $conn->query($sql);
            header("Location: index.php");
        } else {
            header("Location: regibtn.php");
        }
    }
}

?>

    <div class="card shadow">
        <div class="card-body">
            <h2 class="card-title text-center mb-4">Registration Form</h2>
            <form action="#" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="uname" class="form-label">User Name</label>
                    <input type="text" class="form-control" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="profile_picture" class="form-label">Profile Picture</label>
                    <input type="file" class="form-control" name="profile" accept="image/*" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" required>
                </div>
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" name="confirm_password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Register</button>
            </form>
        </div>
    </div>


<?php 

    include 'footer.php'; 

?>
