<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .form-container {
            width: 350px;
            margin: 60px auto;
            padding: 25px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            display: center;
            margin-top: 10px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            margin-top: 20px;
            width: 100%;
            padding: 10px;
            background: #2ecc71;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #27ae60;
        }
    </style>
</head>

<body>
    <?php session_start();
    require_once 'Product.php';
    ?>

    <div class="form-container">
        <h2>Simple Inventory</h2>

        <form action="#" method="post">
            <label for="title">Product Name</label>
            <input type="text" id="product name" name="product name" required>
            <label for="title">Category</label>
            <input type="text" id="category" name="category" required>
            <label for="copies">Quantity</label>
            <input type="number" id="quantity" name="quantity" min="1" required>
            <label for="copies">Price</label>
            <input type="number" id="price" name="price" min="1" required>

            <button type="submit">Save Product</button>
        </form>

        <?php
        if (isset($_POST['product_name'])) {
            $product = new Product($_POST['product_name'], $_POST['category'], $_POST['quantity'], $_POST['price']);

            $_SESSION['product'][] = [
                'product name' => $product->getProductName(),
                'category' => $product->getCategory(),
                'quantity' => $product->getQuantity(),
                'price' => $product->getPrice(),

            ];

        }
        ?>
    </div>

    <div>
        <table>
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($_SESSION['product'])) { ?>
                    <tr>
                        <td>No data available!</td>
                    </tr>
                <?php } else {
                    foreach ($_SESSION['product'] as $data) { ?>
                        <tr>
                            <td><?php echo $data['product name']; ?></td>
                            <td><?php echo $data['category']; ?></td>
                            <td><?php echo $data['quantity']; ?></td>
                            <td><?php echo $data['price']; ?></td>
                        </tr>
                    <?php }
                } ?>
            </tbody>
        </table>
    </div>
</body>

</html>