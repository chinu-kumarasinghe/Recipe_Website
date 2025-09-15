<?php
include '../db.php';

// Check if ID is set in the URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Delete the recipe from the database
    $query = "DELETE FROM recipes WHERE id = $id";
    if (mysqli_query($conn, $query)) {
        header("Location: admin_dashboard.php"); // Redirect to admin dashboard after deletion
    } else {
        echo "Error deleting recipe: " . mysqli_error($conn);
    }
} else {
    echo "No recipe ID provided.";
}
?>
