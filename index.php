<?php
session_start();

// ফিক্স: 'admin_logged_in' এর পরিবর্তে 'admin_id' দিয়ে চেক করা হচ্ছে
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// এই ফাইলগুলো index.php এর admin ফোল্ডারের ভেতরে 'includes' নামে একটি ফোল্ডারে আছে বলে ধরে নেওয়া হয়েছে
include "includes/header.php";
include "includes/sidebar.php";

$page = $_GET['page'] ?? 'dashboard';

// নিরাপত্তা নিশ্চিত করার জন্য basename() ব্যবহার করা হয়েছে
$page_path = "pages/" . basename($page) . ".php";

echo '<div class="content">';

if (file_exists($page_path)) {
    include $page_path;
} else {
    echo "<div class='alert alert-warning'><h4>404 - Page Not Found!</h4><p>The requested page was not found on this server.</p></div>";
}

echo '</div>';

include "includes/footer.php";
?>