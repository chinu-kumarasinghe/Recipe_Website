<?php
include '../db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $ingredients = $_POST['ingredients'];
    $steps = $_POST['steps'];
    $photo = $_FILES['photo']['name'];
    
    move_uploaded_file($_FILES['photo']['tmp_name'], "../uploads/" . $photo);

    $sql = "INSERT INTO recipes (name, photo, ingredients, steps) VALUES ('$name', '$photo', '$ingredients', '$steps')";
    mysqli_query($conn, $sql);

    header('Location: dashboard.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Recipe</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <h2>Add New Recipe</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Name: <input type="text" name="name" required></label><br>
        <label>Ingredients: <textarea name="ingredients" required></textarea></label><br>
        <label>Steps: <textarea name="steps" required></textarea></label><br>
        <label>Photo: <input type="file" name="photo" required></label><br>
        <button type="submit">Add Recipe</button>
    </form>
</body>
</html>
