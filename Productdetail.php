<?php 
    include 'header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>PRODUCT DETAILS</title>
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
    <!-- Shop Detail Start -->
    <div class="container-fluid pb-5">
        <div class="row px-xl-5">
            
            <?php

            // Create connection
            include 'conn.php';
            // Check connection
            
            $p1 = $_GET['id'];
            $pid = "";
            $cid = "";
            $pname = "";
            $pdesc  = "";
            $pprice1 = "";
            $pprice2 = "";
            $sql = "SELECT * FROM res_product_master WHERE res_product_master.pid=$p1";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) 
            {
                // output data of each row
                while($row = $result->fetch_assoc()) {
                //echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
                    $pid=$row["pid"];
                    $pname=$row["pname"];
                    $pdesc=$row["pdesc"];
                    $pprice1=$row["pprice1"];
                    $pprice2=$row["pprice2"];
                    $cid = $row["cid"];
            ?>
            <div class="col-lg-5 mb-30">
                <div id="product-carousel" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner bg-light">
                        <div class="carousel-item active">
                            <img class="w-100 h-100" src="admin/pimage/<?php echo $row["pimage"]; ?>" alt="Image">
                        </div>
                    </div>
                </div>
            </div>
            <?php
                }
            } else {
            echo "no data available";
            }
            $conn->close();
            ?>
            
            <div class="col-lg-7 h-auto mb-30">
                <div class="h-100 bg-light p-30">
                    <h3><?php echo $pname ?></h3>
                    <div class="d-flex mb-3">
                        <div class="text-primary mr-2">
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star-half-alt"></small>
                            <small class="far fa-star"></small>
                        </div>
                    </div>
                    <h3 class="font-weight-semi-bold mb-4">₹<?php echo $pprice1 ?></h3>
                    <p class="mb-4"><?php echo $pdesc ?></p>
                    <div class="d-flex mb-3">
                    <?php 
                    $cloth_categories = [1, 21, 22]; 
                    ?>

                    <?php if(in_array($cid, $cloth_categories)) { ?>

                    <strong class="text-dark mr-3">Sizes:</strong>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" class="custom-control-input" id="size-xs" name="size" value="XS" required>
                        <label class="custom-control-label" for="size-xs">XS</label>
                    </div>

                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" class="custom-control-input" id="size-s" name="size" value="S" required>
                        <label class="custom-control-label" for="size-s">S</label>
                    </div>

                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" class="custom-control-input" id="size-m" name="size" value="M">
                        <label class="custom-control-label" for="size-m">M</label>
                    </div>

                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" class="custom-control-input" id="size-l" name="size" value="L">
                        <label class="custom-control-label" for="size-l">L</label>
                    </div>

                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" class="custom-control-input" id="size-xl" name="size" value="XL">
                        <label class="custom-control-label" for="size-xl">XL</label>
                    </div>
                </div>
            <?php } ?>
                <form method="post" action="addtocart.php">
                    <div class="d-flex align-items-center mb-4 pt-2">
                        
                        <input type="hidden" name="pqty" class="form-control bg-secondary border-0 text-center" value="1">
                        <input type="hidden" name="price1" value="<?php echo $pprice1 ?>">
                        <input type="hidden" name="pid" value="<?php echo $pid ?>">

                        <input type="submit" class="btn btn-primary px-3" value="Add To Cart"></i></input>
                </form>
                </div> 
                </div>
            </div>
        </div>
    </div>
    <!-- Shop Detail End -->
</body>
</html>
<?php
    include 'footer.php';
?>