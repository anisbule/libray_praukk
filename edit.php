<?php
include "../../koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$d = mysqli_fetch_array($data);

if (isset($_POST['update'])) {

    mysqli_query($conn, "
        UPDATE users SET
        username='$_POST[username]',
        password='$_POST[password]',
        role='$_POST[role]'
        WHERE id='$id'
    ");

    header("Location: index.php");
    exit;
}
?>

<h2>Edit User</h2>

<form method="POST">
    <input type="text" name="username" value="<?= $d['username'] ?>"><br>
    <input type="text" name="password" value="<?= $d['password'] ?>"><br>

    <select name="role">
        <option value="admin" <?= $d['role']=='admin'?'selected':'' ?>>Admin</option>
        <option value="user" <?= $d['role']=='user'?'selected':'' ?>>User</option>
    </select><br>

    <button name="update">Update</button>
</form>