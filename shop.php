<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "laraib";

// ================= DATABASE CONNECTION =================

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

$message = "";

// ================= FORM SUBMIT =================

if (isset($_POST['submit'])) {

    $product = mysqli_real_escape_string($conn, $_POST['product']);
    $color = mysqli_real_escape_string($conn, $_POST['color']);

    // Insert data into products table
    $query = "INSERT INTO products (product, color)
              VALUES ('$product', '$color')";

    $data = mysqli_query($conn, $query);

    if ($data) {

        $message = "
        <div class='alert alert-success'>
            Order submitted successfully!
        </div>";

    } else {

        $message = "
        <div class='alert alert-danger'>
            Order not submitted. Error: " . mysqli_error($conn) . "
        </div>";
    }
}

// ================= GET PRODUCT NAME =================

$selected_product = "";

if (isset($_GET['product'])) {
    $selected_product = $_GET['product'];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order Now - Lareb Store</title>

    <!-- Bootstrap CSS -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-light">

    <!-- ================= ORDER FORM ================= -->

    <div class="container mt-5">

        <div class="row justify-content-center">

            <div class="col-md-6">

                <div class="card shadow">

                    <!-- Header -->

                    <div class="card-header bg-danger text-white text-center">

                        <h2>ORDER NOW</h2>

                    </div>


                    <!-- Body -->

                    <div class="card-body">

                        <?php echo $message; ?>


                        <form action="shop.php" method="POST">

                            <!-- Product -->

                            <div class="mb-3">

                                <label class="form-label fw-bold">
                                    Product Name
                                </label>

                                <input
                                    type="text"
                                    name="product"
                                    class="form-control"
                                    value="<?php echo htmlspecialchars($selected_product); ?>"
                                    required
                                    placeholder="Enter Product Name">

                            </div>


                            <!-- Color -->

                            <div class="mb-3">

                                <label class="form-label fw-bold">
                                    Color
                                </label>

                                <input
                                    type="text"
                                    name="color"
                                    class="form-control"
                                    required
                                    placeholder="Enter Color (e.g. Red, Black)">

                            </div>


                            <!-- Buttons -->

                            <div class="d-grid gap-2">

                                <button
                                    type="submit"
                                    name="submit"
                                    class="btn btn-danger btn-lg">

                                    Submit Order

                                </button>


                                <a
                                    href="index.html"
                                    class="btn btn-outline-secondary">

                                    Back to Shopping

                                </a>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>

</html>