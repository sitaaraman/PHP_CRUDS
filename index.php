<?php
require 'config.php';
require 'auth.php';

include 'header.php';

$sl = 1;
$result = $conn->query("SELECT * FROM user ORDER BY name ASC");

?>

    <h2 class="mb-4 text-center">Registered Users</h2>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Sl No.</th>
                <th>User Name</th>
                <th>Slug</th>
                <th>Email</th>
                <th>Profile Picture</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $sl++; ?></td>
                <td><?= $row['name']; ?></td>
                <td><?= $row['slug']; ?></td>
                <td><?= $row['email']; ?></td>
                <td>
                    <img src="profile/<?= $row['profile']; ?>" width="50" height="50" class="rounded-circle img-fluid d-block mx-auto">
                </td>
                <td>
                    <a href="edit.php?slug=<?= $row['slug']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="show.php?slug=<?= $row['slug']; ?>" class="btn btn-success btn-sm"><?= $row['name']; ?></a>
                    <a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

<?php

    include 'footer.php';

?>
