<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

include '../db.php';

$result = mysqli_query($conn, "SELECT * FROM recipes");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['logout'])) {
    session_destroy();
    header('Location: login.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <h2>Admin Dashboard</h2>
    <form method="POST">
        <button type="submit" name="logout">Logout</button>
    </form>
    <h3><a href="add_recipe.php">Add New Recipe</a></h3>
    <table border="1">
        <tr>
            <th>Name</th>
            <th>Photo</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><img src="../uploads/<?php echo $row['photo']; ?>" width="100" /></td>
            <td>
                <a href="edit_recipe.php?id=<?php echo $row['id']; ?>">Edit</a>
                <a href="delete_recipe.php?id=<?php echo $row['id']; ?>">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
