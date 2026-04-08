<?php 
    include 'header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>SHOP</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">  

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">

</head>
<body>
<!-- Shop Start -->

<div class="container-fluid pt-5">
    <h2 class="text-center mb-4 fw-bold">CATEGORIES </h2>
    <div class="row px-xl-5 g-4">

    <?php
    include 'conn.php';

    $sql = "SELECT * FROM res_category_master";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
    ?>

    <div class="col-lg-3 col-md-4 col-6">
        <a href="product.php?id=<?php echo $row["cid"]; ?>" class="text-decoration-none text-dark">
            <div class="category-card p-2">
                <img src="admin/image/<?php echo $row["cimage"]; ?>" class="w-100 category-img">
                <div class="text-center mt-2">
                    <h6><?php echo $row["cname"]; ?></h6>
                </div>
            </div>
        </a>
    </div>
    <?php
        }
    } else {
        echo "<p class='text-center'>No categories found</p>";
    }
    $conn->close();
    ?>
    </div>
</div>
<!-- Shop End -->
</body>
</html>
<?php
    include 'footer.php';
?>