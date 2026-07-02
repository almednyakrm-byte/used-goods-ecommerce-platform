<?php
// Start session
session_start();

// Session validation
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../backend/db.php';

// Set module slug
$mod_slug = 'products';

// Set page title
$page_title = 'Create Product';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-5xl mx-auto p-4 sm:p-6 md:p-8 bg-white rounded shadow-md">
        <h2 class="text-lg font-medium text-gray-900">Create Product</h2>
        <form id="create-product-form">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label for="product_name" class="block text-sm font-medium text-gray-700">Product Name</label>
                    <input type="text" id="product_name" name="product_name" class="block w-full mt-1 rounded-md border-gray-200 shadow-sm focus:border-orange-500 focus:ring-orange-500">
                </div>
                <div>
                    <label for="product_description" class="block text-sm font-medium text-gray-700">Product Description</label>
                    <textarea id="product_description" name="product_description" class="block w-full mt-1 rounded-md border-gray-200 shadow-sm focus:border-orange-500 focus:ring-orange-500"></textarea>
                </div>
                <div>
                    <label for="product_price" class="block text-sm font-medium text-gray-700">Product Price</label>
                    <input type="number" id="product_price" name="product_price" class="block w-full mt-1 rounded-md border-gray-200 shadow-sm focus:border-orange-500 focus:ring-orange-500">
                </div>
                <div>
                    <label for="product_category" class="block text-sm font-medium text-gray-700">Product Category</label>
                    <select id="product_category" name="product_category" class="block w-full mt-1 rounded-md border-gray-200 shadow-sm focus:border-orange-500 focus:ring-orange-500">
                        <option value="">Select Category</option>
                        <option value="Electronics">Electronics</option>
                        <option value="Fashion">Fashion</option>
                        <option value="Home & Kitchen">Home & Kitchen</option>
                    </select>
                </div>
                <div>
                    <label for="product_image" class="block text-sm font-medium text-gray-700">Product Image</label>
                    <input type="file" id="product_image" name="product_image" class="block w-full mt-1 rounded-md border-gray-200 shadow-sm focus:border-orange-500 focus:ring-orange-500">
                </div>
            </div>
            <button type="submit" class="inline-flex justify-center py-2 px-4 mt-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-orange-500 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">Create Product</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#create-product-form').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                $.ajax({
                    type: 'POST',
                    url: '../backend/products.php',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response === 'success') {
                            window.location.href = 'list_<?php echo $mod_slug; ?>.php';
                        } else {
                            alert('Error creating product');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>