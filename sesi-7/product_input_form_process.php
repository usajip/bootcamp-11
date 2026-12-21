<?php
    $productName = $_POST['productName'];
    $productDescription = $_POST['productDescription'];
    $productPrice = $_POST['productPrice'];
    $productCategory = $_POST['productCategory'];
    $productImage = $_FILES['productImage'];
    $productStock = $_POST['productStock'];
    // data validation
    if (empty($productName) || trim($productName) === '') {
        die('Product name is required.');
    }
    if (empty($productDescription) || trim($productDescription) === '') {
        die('Product description is required.');
    }
    if (empty($productPrice) || !is_numeric($productPrice) || $productPrice < 0) {
        die('Product price must be a non-negative number.');
    }
    if ((empty($productCategory) && trim($productCategory) === '') && !in_array($productCategory, ["Electronics", "Clothing", "Books", "Home & Kitchen"])) {
        die('Product category is required.');
    }
    if ($productImage['error'] !== UPLOAD_ERR_OK) {
        die('Product image is required.');
    }
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $fileExtension = pathinfo($productImage['name'], PATHINFO_EXTENSION);
    if (!in_array(strtolower($fileExtension), $allowedExtensions)) {
        die('Select a valid image file (jpg, jpeg, png, gif, webp).');
    }
    if (empty($productStock) || !is_numeric($productStock) || $productStock < 0 || intval($productStock) != $productStock) {
        die('Product stock must be a non-negative whole number.');
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Product Input Form Process</title>
    <!-- cdn bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Product Input Form Process</h1>
        <p>Product Name: <?php echo $productName; ?></p>
        <p>Product Description: <?php echo $productDescription; ?></p>
        <p>Product Price: <?php echo $productPrice; ?></p>
        <p>Product Category: <?php echo $productCategory; ?></p>
        <p>Product Stock: <?php echo $productStock; ?></p>
        <p>Product Image: <?php echo $productImage['name']; ?></p>
        <a href="product_input_form.php" class="btn btn-primary">Back</a>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>