<?php
include 'dbConfig.php';

//Handle Delete Operation
error_reporting(0);
if(isset($_GET['delete_id']))
{
	$delete_id = (int)base64_decode(urldecode($_GET['delete_id']));

	//Fetch Image

	$stmtImg = $DB_con->prepare("SELECT product_image FROM products WHERE id = ?");
	$stmtImg->execute([$delete_id]);
	$productImg = $stmtImg->fetchColumn();

	if($productImg && file_exists("uploads/$productImg"))
	{
		unlink("uploads/$productImg");
	}

} 

$stmtAttr = $DB_con->prepare("DELETE FROM attributes WHERE product_id = ?");
$stmtAttr->execute([$delete_id]);

$stmtDel = $DB_con->prepare("DELETE FROM products WHERE id = ?");
$stmtDel->execute([$delete_id]);

header('refresh: 5');

//Fetch all products

$stmt = $DB_con->prepare("SELECT * FROM products ORDER BY id DESC");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
	<title>All Products</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.4.1/css/bootstrap.min.css" integrity="sha512-Dop/vW3iOtayerlYAqCgkVr2aTr2ErwwTYOvRFUpzl2VhCMJyjQF0Q9TjUXIo6JhuM/3i0vVEt2e/7QQmnHQqw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

	<style type="text/css">
		.thumbnail-img
		{
			width: 80px;
			height: 80px;
			object-fit: cover;
		}

		.color-box
		{
			display: inline-block;
			width: 20px;
			height: 20px;
			border: 10px solid #000;
			margin-right: 4px;
		}
	</style>
</head>
<body>
	<div class="container mt-5">
		<h2 class="mb-4">All Products</h2>

		<a href="?page=addNew" class="btn btn-primary mb-2">Add New Products</a>
		<p></p>
		<table class="table table-bordered table-hover">
			<thead class="thead-dark">
				<tr>
					<th>Image</th>
					<th>Name</th>
					<th>Description</th>
					<th>Stock</th>
					<th>Unit Price</th>
					<th>Selling Price</th>
					<th>Category</th>
					<th>Size</th>
					<th>Colors</th>
					<th>Actions</th>
				</tr>
			</thead>
			<?php

				if($products):?>
					<?php foreach($products as $row):?>
						<?php

							$product_id = $row['id'];
							$encrypted_id = urlencode(base64_encode($product_id));
							$attrStmt = $DB_con->prepare("SELECT sizes, colors FROM attributes WHERE product_id = ?");
							$attrStmt->execute([$product_id]);

							$attrubute = $attrStmt->fetch(PDO::FETCH_ASSOC);
							$sizes = $attrubute['sizes'] ?? '';
							$colors = $attrubute['colors'] ?? '';

							$colorArray = explode(',', $colors);
						?>
				<tr>
					<td>
						<img src="uploads/<?php echo htmlspecialchars($row['product_image']); ?>" alt="No image found" class="thumbnail-img">
					</td>

					<td>
						<?php echo htmlspecialchars($row['product_name']);?>
					</td>

					<td>
						<?php echo htmlspecialchars($row['description']);?>
					</td>

					<td>
						<?php echo (int)$row['stock_amount'];?>
					</td>

					<td>
						<?php echo (int)$row['unit_price'];?>
					</td>

					<td>
						<?php echo (int)$row['selling_price'];?>
					</td>

					<td>
						<?php 

							if(!empty($row['category_id']))
							{
								$catStmt = $DB_con->prepare("SELECT category_name FROM categories WHERE id = ?");

								$catStmt->execute([$row['category_id']]);
								echo htmlspecialchars($catStmt->fetchColumn());
							}

							else
							{
								echo "N/A";
							}
						?>
					</td>

					<td>
						<?php echo $sizes ? htmlspecialchars($sizes) : 'N/A'; ?>

					</td>

					<td>
						<?php

							if($colors):
						?>

						<?php foreach ($colorArray as $color):?>
							<span class="color-box" style="background-color: <?php echo htmlspecialchars($color); ?>" title="<?php echo $color; ?>"></span>
						<?php endforeach; ?>

						<?php else: ?>
							---
						<?php endif; ?>						
					</td>

					<td>
						<a href="?page=edit_product&id=<?php echo $encrypted_id; ?>" class="btn btn-sm btn-warning">Edit</a>
					</td>

					<td>
						<a href="?page=products&delete_id=<?php echo $encrypted_id; ?>" class="btn btn-sm btn-danger">Delete</a>
					</td>
<!-- মডালের জন্য পরির্বতন-০১ -->
					<td>
    <button type="button" class="btn btn-sm btn-info" 
            data-toggle="modal" 
            data-target="#productDetailsModal"
            data-name="<?php echo htmlspecialchars($row['product_name']); ?>"
            data-image="uploads/<?php echo htmlspecialchars($row['product_image']); ?>"
            data-description="<?php echo htmlspecialchars($row['description']); ?>"
            data-price="<?php echo (int)$row['selling_price']; ?>"
            data-stock="<?php echo (int)$row['stock_amount']; ?>">
        View Details
    </button>
</td>
				</tr>

			<?php endforeach;?>
			<?php else: ?>
				<tr>
					<td colspan="8" class="text-center">No products found!
						
					</td>
				</tr>
			<?php endif; ?>
		</table>
	</div>
<!-- মডালের জন্য পরির্বতন-০২ -->
 <div class="modal fade" id="productDetailsModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="modalProductName"></h4>
      </div>
      <div class="modal-body">
        <div class="row">
            <div class="col-md-6 text-center">
                <img src="" id="modalProductImage" class="img-responsive" style="max-height: 300px; margin: 0 auto 15px;">
            </div>
            <div class="col-md-6">
                <h4><strong>Description:</strong></h4>
                <p id="modalProductDescription"></p>
                
                <h4><strong>Price:</strong></h4>
                <p id="modalProductPrice"></p>
                
                <h4><strong>Stock:</strong></h4>
                <p id="modalProductStock"></p>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- মডালের জন্য পরির্বতন-০৩ -->
 <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.4.1/js/bootstrap.min.js"></script>

<script type="text/javascript">
    $('#productDetailsModal').on('show.bs.modal', function (event) {
        // যে বাটনে ক্লিক করা হয়েছে, সেটি এখানে ধরা হলো
        var button = $(event.relatedTarget);
        
        // বাটন থেকে data-* অ্যাট্রিবিউটের মানগুলো নেওয়া হলো
        var name = button.data('name');
        var image = button.data('image');
        var description = button.data('description');
        var price = button.data('price');
        var stock = button.data('stock');
        
        // মডালের বিভিন্ন অংশে ডেটাগুলো বসানো হলো
        var modal = $(this);
        modal.find('.modal-title').text(name);
        modal.find('#modalProductImage').attr('src', image);
        modal.find('#modalProductDescription').text(description);
        modal.find('#modalProductPrice').text('BDT ' + price.toLocaleString());
        modal.find('#modalProductStock').text(stock + ' units available');
    });
</script>
</body>
</html>