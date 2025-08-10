<?php
// We'll assume these files are correctly set up.
include 'dbConfig.php'; 
include 'includes/header.php';

$errmsg = '';
$successmsg = '';

// --- FORM SUBMISSION LOGIC ---
if (isset($_POST['btnsave'])) {
    // Sanitize user input
    $category_name = trim($_POST['category_name']);

    // 1. Validation
    if (empty($category_name)) {
        $errmsg = "The category name field is required.";
    } else {
        // 2. Proceed only if validation passes
        try {
            // Check if category already exists to provide a better error message
            $check_stmt = $DB_con->prepare("SELECT COUNT(*) FROM categories WHERE category_name = :cat_name");
            $check_stmt->bindParam(':cat_name', $category_name);
            $check_stmt->execute();
            if ($check_stmt->fetchColumn() > 0) {
                $errmsg = "This category already exists.";
            } else {
                // Insert new category
                $stmt = $DB_con->prepare("INSERT INTO categories (category_name) VALUES (:cat_name)");
                $stmt->bindParam(':cat_name', $category_name);

                if ($stmt->execute()) {
                    $successmsg = 'New category was added successfully! The page will refresh.';
                    // Refresh the page to show the new category and clear the form
                    header("Refresh:2"); 
                } else {
                    $errmsg = "An error occurred while inserting the category.";
                }
            }
        } catch (PDOException $e) {
            // General database error for security
            error_log($e->getMessage()); // Log the detailed error for the developer
            $errmsg = "A database error occurred. Please try again later.";
        }
    }
}

// --- DATA FETCHING LOGIC ---
try {
    $cat_stmt = $DB_con->prepare("SELECT * FROM categories ORDER BY category_name ASC");
    $cat_stmt->execute();
    $categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $errmsg = "Database Error: Could not fetch categories.";
    $categories = []; // Ensure $categories is an empty array on failure
}

?>

<div class="container mt-4">
    <h3>Manage Categories</h3>
    <hr>

    <?php if (!empty($errmsg)) echo "<div class='alert alert-danger'>$errmsg</div>"; ?>
    <?php if (!empty($successmsg)) echo "<div class='alert alert-success'>$successmsg</div>"; ?>

    <div class="card mb-4">
        <div class="card-header">Add a New Category</div>
        <div class="card-body">
            <form method="post">
                <div class="form-group">
                    <label for="category_name"><strong>Category Name:</strong></label>
                    <input type="text" id="category_name" name="category_name" class="form-control" placeholder="e.g., Electronics" required>
                </div>
                <br>
                <button type="submit" name="btnsave" class="btn btn-primary">Save Category</button>
            </form>
        </div>
    </div>

    
</div>