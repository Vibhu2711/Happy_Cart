<?php 
    include 'header.php';

    if (!isset($_SESSION['custname'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['HTTP_REFERER'];
    header("Location: signin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Add to cart</title>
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
<!-- Cart Start -->
<div class="container-fluid">
    <div class="row px-xl-5">
        <table class="table table-light table-borderless table-hover text-center mb-0">
            <thead class="thead-dark">
                <tr>
                    <th>Products</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Remove</th>
                </tr>
            </thead>
            <tbody class="align-middle">

                <?php
                // Create connection
                include 'conn.php';
                
                $cookie_name = "sessionid";
                $cookie_value = rand(1000,100000);

                if(!isset($_COOKIE[$cookie_name])) 
                {
                    //echo "Cookie named '" . $cookie_name . "' is not set!";
                    setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");
                }
                else 
                {
                    $cookie_value =  $_COOKIE[$cookie_name];
                }
                $p1 =  $cookie_value;
                $pid = "";
                $pquantity = "";
                $pprice1  = "";
                $pamout = "";
                $actid="";
                $counter = 0;

                $sql = "SELECT * FROM res_addtocart_master, res_product_master WHERE res_product_master.pid=res_addtocart_master.pid and sessionid=$p1";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) 
                {
                    // output data of each row

                    while($row = $result->fetch_assoc()) {
                    //echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
                        $pid=$row["pid"];
                        $pquantity=$row["pquantity"];
                        $pprice1=$row["pprice1"];
                        $pamout=$row["pamout"];
                        $atcid=$row["atcid"];

                ?> 
                <tr>
                    <!-- <td class="align-middle"><?php echo $row["atcid"] ?></td> -->
                    <td class="align-middle"><img src="admin/pimage/<?php echo $row["pimage"]; ?>" alt="" style="width: 50px;"></td>
                    <td class="align-middle"><?php echo $row["pprice1"] ?></td>
                    <td class="align-middle">
                        <div class="input-group quantity mx-auto" style="width: 100px;">
                            <div class="input-group-btn">
                                <button class="btn btn-sm btn-primary btn-minus " >
                                    <a href="qtyminus.php?actid=<?php echo $row["atcid"]; ?>"> <i class="fa fa-minus"></i></a>     
                                </button>
                            </div>
                            <input type="text" class="form-control form-control-sm bg-secondary border-0 text-center" value="<?php echo $row["pquantity"] ?>">
                            <div class="input-group-btn">
                                <button class="btn btn-sm btn-primary btn-plus">  
                                    <a href="qtyplus.php?actid=<?php echo $row["atcid"]; ?>"> <i class="fa fa-plus"></i></a>     
                                </button>
                            </div>
                        </div>
                    </td>
                    <td class="align-middle"><?php echo $row["pamout"] ?></td>
                    <td class="align-middle">
                        <a href="cart_del.php?id=<?php echo $row["pid"]; ?>"><button class="btn-sm btn-danger">Delete</button></a>
                    </td>
                </tr>
                <?php
                }
                } else {
                echo "no data available";
                }
                ?>
                <?php
                    $p1 =  $cookie_value;
                    $pid = "";
                    $pquantity = "";
                    $pprice1  = "";
                    $pamout = "";
                    $mytotal=0;
                    
                    $sql = "SELECT * FROM res_addtocart_master where sessionid=$cookie_value";
                    $result = $conn->query($sql);
                    
                    if ($result->num_rows > 0) 
                    {
                        while($row = $result->fetch_assoc()) {
                            $pid=$row["pid"];
                            $pquantity=$row["pquantity"];
                            $pprice1=$row["pprice1"];
                            $pamout=$row["pamout"];
                            $mytotal= $mytotal + $pamout;
                        }
                    } 
                    else {
                        echo "no data available";
                    }
                ?>
            </tbody>
        </table>
            <a class="btn btn-block btn-primary font-weight-bold my-3 py-3" href="checkout.php">Proceed To Checkout</a>
    </div>
</div>
<!-- Cart End -->
</body>
</html>
<?php
    include 'footer.php';
?>