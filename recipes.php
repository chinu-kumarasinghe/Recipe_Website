<?php
include 'db.php';

$result = mysqli_query($conn, "SELECT * FROM recipes");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Recipe List</title>
    <link rel="stylesheet" href="css/user.css">
</head>
<body>
    <header>
        <h1>Recipes</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="recipes.php">Recipes</a>
            <a href="about.php">About</a>
            <a href="admin/login.php">Admin Login</a>
        </nav>
    </header>
    <main>
        <h2>Explore Our Delicious Recipes</h2>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="recipe-card">
                <img src="uploads/<?php echo $row['photo']; ?>" alt="<?php echo $row['name']; ?>">
                <div class="recipe-card-content">
                    <h3><?php echo $row['name']; ?></h3>
                    <h4>Ingredients</h4>
                    <p><?php echo nl2br($row['ingredients']); ?></p>
                    <h4>Steps</h4>
                    <p><?php echo nl2br($row['steps']); ?></p>
                </div>
            </div>
        <?php } ?>
    </main>
    <footer>
        <pe>&copy; 2024 Food Recipe Website Developed By Chinu</p>
    </footer>
</body>
</html>
