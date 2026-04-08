<?php 
    include 'header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>PRODUCT</title>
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
    <link href="css/style.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">
    
</head>
<body>
<div class="container py-4">
    <div class="row g-4">
        <?php
        include 'conn.php';

        $p1 = $_GET['id'];
        $sql = "SELECT * FROM res_product_master INNER JOIN res_category_master 
            ON res_category_master.cid = res_product_master.cid WHERE res_category_master.cid = $p1";

        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
        ?>

        <div class="col-lg-3 col-md-4 col-6">
            <div class="product-card h-100">

                <!-- Product Image -->
                <a href="Productdetail.php?id=<?php echo $row["pid"]; ?>">
                    <img src="admin/pimage/<?php echo $row["pimage"]; ?>" 
                        class="w-100 product-img">
                </a>

                <!-- Product Info -->
                <div class="p-2">
                    <h6 class="text-truncate">
                        <?php echo $row["pname"]; ?>
                    </h6>
                    <div>
                        <span class="price">₹<?php echo $row["pprice1"]; ?></span>
                        <span class="old-price">₹<?php echo $row["pprice2"]; ?></span>
                    </div>  
                    <div class="d-flex justify-content-between mt-2">
                        <a href="addtocart.php?pid=<?php echo $row["pid"]; ?>&pqty=1&price1=<?php echo $row["pprice1"]; ?>" 
                        class="btn btn-cart btn-sm">
                        Add
                        </a>
                        <a href="like.php?id=<?php echo $row["pid"]; ?>">
                            <i class="fa fa-heart text-danger"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php
        }
    } else {
        echo "<p class='text-center'>No products found</p>";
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