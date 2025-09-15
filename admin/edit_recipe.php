<?php
// Include the database connection file
include '../db.php';

// Check if ID is set in the URL and fetch the recipe
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Debugging: Print the ID to make sure it's being passed correctly
    echo "Recipe ID: " . $id . "<br>";

    // Fetch the recipe details from the database
    $query = "SELECT * FROM recipes WHERE id = $id";
    $result = mysqli_query($conn, $query);

    // Check if the recipe exists
    if ($result && mysqli_num_rows($result) > 0) {
        $recipe = mysqli_fetch_assoc($result);
    } else {
        echo "Recipe not found in the database.";
        exit;
    }
} else {
    echo "ID not set in the URL.";
    exit;
}

// Update the recipe if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $ingredients = $_POST['ingredients'];
    $steps = $_POST['steps'];

    // Check if a new photo was uploaded
    if ($_FILES['photo']['name']) {
        $photo = $_FILES['photo']['name'];
        $photo_temp = $_FILES['photo']['tmp_name'];
        move_uploaded_file($photo_temp, "../uploads/" . $photo); // Correct path to uploads folder

        // Update the recipe with a new photo
        $query = "UPDATE recipes SET name = '$name', ingredients = '$ingredients', steps = '$steps', photo = '$photo' WHERE id = $id";
    } else {
        // Update the recipe without changing the photo
        $query = "UPDATE recipes SET name = '$name', ingredients = '$ingredients', steps = '$steps' WHERE id = $id";
    }

    if (mysqli_query($conn, $query)) {
        header("Location: admin_dashboard.php"); // Redirect to admin dashboard after update
        exit;
    } else {
        echo "Error updating recipe: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Recipe</title>
    <link rel="stylesheet" href="../css/admin.css"> <!-- Corrected path to CSS -->
</head>

<body>
    <header>
        <h1>Edit Recipe</h1>
    </header>
    <main>
        <?php if (isset($recipe)) { ?>
            <form action="" method="post" enctype="multipart/form-data">
                <label for="name">Recipe Name:</label>
                <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($recipe['name']); ?>" required>

                <label for="ingredients">Ingredients:</label>
                <textarea name="ingredients" id="ingredients" rows="5" required><?php echo htmlspecialchars($recipe['ingredients']); ?></textarea>

                <label for="steps">Steps:</label>
                <textarea name="steps" id="steps" rows="5" required><?php echo htmlspecialchars($recipe['steps']); ?></textarea>

                <label for="photo">Recipe Photo:</label>
                <input type="file" name="photo" id="photo">
                <p>Current photo: <img src="../uploads/<?php echo htmlspecialchars($recipe['photo']); ?>" alt="<?php echo htmlspecialchars($recipe['name']); ?>" width="100"></p>

                <input type="submit" value="Update Recipe">
            </form>
        <?php } else { ?>
            <p>Recipe not found.</p>
        <?php } ?>
    </main>
</body>

</html>
