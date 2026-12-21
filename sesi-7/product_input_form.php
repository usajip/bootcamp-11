<?php
    $product_categories = ["Electronics", "Clothing", "Books", "Home & Kitchen"];
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Product Input Form</title>
        <!-- cdn bootstrap 5 -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <div class="container mt-5">
            <h1>Product Input Form</h1>
            <form method="post" action="product_input_form_process.php" enctype="multipart/form-data" novalidate>
                <div class="mb-3">
                    <label for="productName" class="form-label">Product Name</label>
                    <input type="text" class="form-control" id="productName" name="productName" placeholder="Enter product name" required>
                    <div class="invalid-feedback">Enter a product name.</div>
                </div>
                <div class="mb-3">
                    <label for="productPrice" class="form-label">Product Price</label>
                    <input type="number" class="form-control" id="productPrice" name="productPrice" placeholder="Enter product price" min="0" step="1" required>
                    <div class="invalid-feedback">Enter a non-negative price with at most two decimal places.</div>
                </div>
                <div class="mb-3">
                    <label for="productDescription" class="form-label">Product Description</label>
                    <textarea class="form-control" id="productDescription" name="productDescription" placeholder="Enter product description" required></textarea>
                    <div class="invalid-feedback">Enter a product description.</div>
                </div>
                <div class="mb-3">
                    <label for="productCategory" class="form-label">Product Category</label>
                    <select class="form-select" id="productCategory" name="productCategory" required>
                        <option value="" disabled selected>Select a category</option>
                        <?php foreach ($product_categories as $category): ?>
                            <option value="<?php echo $category; ?>"><?php echo $category; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Select a product category.</div>
                </div>
                <div class="mb-3">
                    <label for="productImage" class="form-label">Product Image</label>
                    <input type="file" class="form-control" id="productImage" name="productImage" accept=".jpg,.jpeg,.png,.gif,.webp" required>
                    <div class="invalid-feedback">Select a product image.</div>
                </div>
                <div class="mb-3">
                    <label for="productStock" class="form-label">Product Stock</label>
                    <input type="number" class="form-control" id="productStock" name="productStock" placeholder="Enter product stock" min="0" step="1" required>
                    <div class="invalid-feedback">Enter a non-negative whole number.</div>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            const form = document.querySelector('form');
            const productName = document.getElementById('productName');
            const productDescription = document.getElementById('productDescription');
            const productCategory = document.getElementById('productCategory');
            const productImage = document.getElementById('productImage');
            const productStock = document.getElementById('productStock');

            function validateName() {
                productName.setCustomValidity(productName.value.trim() ? '' : 'Enter a product name.');
            }

            function validateDescription() {
                productDescription.setCustomValidity(productDescription.value.trim() ? '' : 'Enter a product description.');
            }

            function validateCategory() {
                productCategory.setCustomValidity(productCategory.value ? '' : 'Select a product category.');
            }
            
            function validateImage() {
                const allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                const fileExtension = productImage.value.split('.').pop().toLowerCase();
                if (!allowedExtensions.includes(fileExtension)) {
                    productImage.setCustomValidity('Select a valid image file (jpg, jpeg, png, gif, webp).');
                    return;
                }
                
                productImage.setCustomValidity('');
            }

            function validateStock() {
                productStock.setCustomValidity(productStock.value && productStock.value >= 0 && Number.isInteger(Number(productStock.value)) ? '' : 'Enter a non-negative whole number.');
            }

            productName.addEventListener('input', validateName);
            productDescription.addEventListener('input', validateDescription);
            productCategory.addEventListener('input', validateCategory);
            productImage.addEventListener('input', validateImage);
            productStock.addEventListener('input', validateStock);
            form.addEventListener('submit', function(event) {
                validateName();
                validateDescription();
                validateCategory();
                validateImage();
                validateStock();
                if (!form.checkValidity()) {
                    event.preventDefault();
                    form.querySelector(':invalid').focus();
                }
                form.classList.add('was-validated');
            });
        </script>
    </body>
</html>