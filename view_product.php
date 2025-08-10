<?php
include 'dbConfig.php'; 


if (!isset($_GET['id'])) {
    die('Invalid Request');
}


$decoded_id = base64_decode(urldecode($_GET['id']));


$stmt = $DB_con->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$decoded_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$product) {
    die("Product Not Found!");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Details <?php echo htmlspecialchars($product['product_name']); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        .product-card {
            margin-top: 50px;
            max-width: 500px; 
            margin-left: auto;
            margin-right: auto;
        }
        .product-image {
            max-width: 100%; 
            height: auto;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="panel panel-primary product-card">
            <div class="panel-heading">
                <h3 class="panel-title"><?php echo htmlspecialchars($product['product_name']); ?></h3>
            </div>
            <div class="panel-body text-center">
                <img src="uploads/<?php echo htmlspecialchars($product['product_image']); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>" class="img-responsive product-image">

                <h4>Description</h4>
                <p><?php echo htmlspecialchars($product['description']); ?></p>

                <a href="index.php?page=products" class="btn btn-default">Back to All Products</a>
            </div>
        </div>
    </div>
</body>
</html>