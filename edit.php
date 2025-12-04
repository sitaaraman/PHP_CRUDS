<?php
require 'config.php';
require 'auth.php';
include 'header.php';

$slug = $_GET['slug'];
$result = $conn->query("SELECT * FROM user WHERE slug='$slug'");
$rowData = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $uname = $_POST['name'];
    $uemail = $_POST['email'];
    $upass = $_POST['password'];

    $uproPic = $rowData['profile']; // Keep old picture by default

    if (isset($_FILES['profile']) && $_FILES['profile']['error'] === 0) {
        $filepath = "profile/";
        $uproPic = time() . "_" . basename($_FILES["profile"]["name"]);
        $targetFile = $filepath . $uproPic;

        if (!file_exists($filepath)) {
            mkdir($filepath, 0777, true);
        }
        move_uploaded_file($_FILES["profile"]["tmp_name"], $targetFile);
    }

    // Generate slug from updated username
    $slug = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $uname));

    $sql = "UPDATE user SET name='$uname', slug='$slug', email='$uemail', profile='$uproPic', password='$upass' WHERE slug='$slug'";
    $conn->query($sql);
    header("Location: index.php");
}
?>

    <div class="card shadow">
        <div class="card-body">
            <h2 class="card-title text-center mb-4">Edit User</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">User Name</label>
                    <input type="text" class="form-control" name="name" value="<?= $rowData['name']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" value="<?= $rowData['email']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Profile Picture</label><br>
                    <img src="profile/<?= $rowData['profile']; ?>" width="80" height="80" class="rounded-circle mb-2"><br>
                    <input type="file" class="form-control" name="profile" accept="image/*">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" value="<?= $rowData['password']; ?>" required>
                </div>
                <button type="submit" class="btn btn-success w-100">Update</button>
            </form>
        </div>
    </div>

<?php 

    include 'footer.php';  

?>
