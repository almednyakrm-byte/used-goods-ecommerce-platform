<?php
// edit_orders.php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: list_orders.php');
    exit;
}

$id = $_GET['id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Order</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-md mx-auto mt-10 p-4 bg-gray-200 rounded">
        <h2 class="text-orange-500 text-2xl font-bold mb-4">Edit Order</h2>
        <form id="edit-order-form">
            <div class="mb-4">
                <label for="order_name" class="block text-gray-700 text-sm font-bold mb-2">Order Name:</label>
                <input type="text" id="order_name" name="order_name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <div class="mb-4">
                <label for="order_date" class="block text-gray-700 text-sm font-bold mb-2">Order Date:</label>
                <input type="date" id="order_date" name="order_date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <div class="mb-4">
                <label for="order_total" class="block text-gray-700 text-sm font-bold mb-2">Order Total:</label>
                <input type="number" id="order_total" name="order_total" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <button type="submit" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Update Order</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            const orderId = <?= $id ?>;
            $.ajax({
                type: 'GET',
                url: '../backend/orders.php?id=' + orderId,
                dataType: 'json',
                success: function(data) {
                    $('#order_name').val(data.order_name);
                    $('#order_date').val(data.order_date);
                    $('#order_total').val(data.order_total);
                }
            });

            $('#edit-order-form').submit(function(e) {
                e.preventDefault();
                const formData = {
                    id: orderId,
                    order_name: $('#order_name').val(),
                    order_date: $('#order_date').val(),
                    order_total: $('#order_total').val()
                };

                $.ajax({
                    type: 'PUT',
                    url: '../backend/orders.php',
                    data: JSON.stringify(formData),
                    contentType: 'application/json',
                    success: function() {
                        window.location.href = 'list_orders.php';
                    }
                });
            });
        });
    </script>
</body>
</html>