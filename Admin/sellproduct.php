<?php 
define('TITLE', 'Sell Product');
define('PAGE', 'assets');
include('includes/header.php');
include('../dbConnection.php');
session_start();

if(isset($_SESSION['is_adminlogin'])){
    $aEmail = $_SESSION['aEmail'];
} else{
    echo "<script> location.href='login.php'; </script>";
}

$msg = '';

if(isset($_REQUEST['psubmit'])){
    if(empty($_REQUEST['c_name']) || empty($_REQUEST['c_add']) || empty($_REQUEST['p_name']) ||
       empty($_REQUEST['p_quantity']) || empty($_REQUEST['p_sellingcost']) || empty($_REQUEST['selldate'])){
        $msg = '<div class="alert alert-warning col-sm-6 mt-2" role="alert">Fill All The Fields..</div>';
    } else {
        $p_id = $_REQUEST['p_id'];
        $p_available = $_REQUEST['p_available'] - $_REQUEST['p_quantity'];   // Calculate new availability
        $c_name = $_REQUEST['c_name'];
        $c_add = $_REQUEST['c_add'];
        $p_name = $_REQUEST['p_name'];
        $p_quantity = $_REQUEST['p_quantity'];
        $p_sellingcost = $_REQUEST['p_sellingcost'];
        $totalprice = $p_quantity * $p_sellingcost;    // Calculate total price
        $selldate = $_REQUEST['selldate'];

        // Insert into customer_tb
        $sql = "INSERT INTO customer_tb(c_name, c_add, p_name, p_quantity, p_sellingcost, totalprice, selldate)
        VALUES ('$c_name', '$c_add', '$p_name', '$p_quantity', '$p_sellingcost', '$totalprice', '$selldate')";
    
        if($conn->query($sql) === TRUE){
            $genid = mysqli_insert_id($conn);
            $_SESSION['myid'] = $genid;
            // Update p_available in assets_tb
            $sqlup = "UPDATE assets_tb SET p_available = '$p_available' WHERE p_id = '$p_id'";
            if($conn->query($sqlup) === TRUE){
                echo "<script> location.href='productsellsuccess.php'; </script>";
                exit;   // Ensure script stops executing after redirect
            } else {
                echo "Error updating record: " . $conn->error;
            }
        } else {
            echo "Error inserting record: " . $conn->error;
        }
    }
}
?>

<!-- start 2nd col  -->
<div class="col-sm-6 mt-5 mx-5 jumbotron">
    <h3 class="text-center">Customer Bill</h3>
    <?php 
    if(isset($_REQUEST['sell'])){
        $sql = "SELECT * FROM assets_tb WHERE p_id = {$_REQUEST['id']}";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
    }
    ?>
    <form action="" method="POST">
        <div class="form-group">
            <label for="p_id">Product ID</label>
            <input type="text" class="form-control" name="p_id" id="p_id" value="<?php if(isset($row['p_id'])) echo $row['p_id']; ?>" readonly>
        </div>

        <div class="form-group">
            <label for="c_name">Customer Name</label>
            <input type="text" class="form-control" name="c_name" id="c_name">
        </div>

        <div class="form-group">
            <label for="c_add">Customer Address</label>
            <input type="text" class="form-control" name="c_add" id="c_add">
        </div>

        <div class="form-group">
            <label for="p_name">Product Name</label>
            <input type="text" class="form-control" name="p_name" id="p_name" value="<?php if(isset($row['p_name'])) echo $row['p_name']; ?>">
        </div>

        <div class="form-group">
            <label for="p_available">Available</label>
            <input type="text" class="form-control" name="p_available" id="p_available" value="<?php if(isset($row['p_available'])) echo $row['p_available']; ?>" readonly>
        </div>

        <div class="form-group">
            <label for="p_quantity">Quantity</label>
            <input type="text" class="form-control" name="p_quantity" id="p_quantity" oninput="calculateTotalPrice()" onkeypress="isInputNumber(event)">
        </div>

        <div class="form-group">
            <label for="p_sellingcost">Price Each</label>
            <input type="text" class="form-control" name="p_sellingcost" id="p_sellingcost" value="<?php if(isset($row['p_sellingcost'])) echo $row['p_sellingcost']; ?>" oninput="calculateTotalPrice()" onkeypress="isInputNumber(event)">
        </div>

        <div class="form-group">
            <label for="totalprice">Total Price</label>
            <input type="text" class="form-control" name="totalprice" id="totalprice" readonly>
        </div>

        <div class="form-group">
            <label for="selldate">Date</label>
            <input type="date" class="form-control" name="selldate" id="selldate">
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-danger" id="psubmit" name="psubmit">Submit</button>
            <a href="assets.php" class="btn btn-secondary">Close</a>
        </div>
        <?php if(!empty($msg)) echo $msg; ?>
    </form>
</div>       <!-- end 2nd col -->

<script>
    function isInputNumber(evt){
        var ch = String.fromCharCode(evt.which);
        if(!(/[0-9]/.test(ch))){
            evt.preventDefault();
        }
    }

    function calculateTotalPrice(){
        var quantity = parseFloat(document.getElementById('p_quantity').value);
        var priceEach = parseFloat(document.getElementById('p_sellingcost').value);
        if(!isNaN(quantity) && !isNaN(priceEach)){
            var totalPrice = quantity * priceEach;
            document.getElementById('totalprice').value = totalPrice.toFixed(2);
        }
    }
</script>

<?php 
include('includes/footer.php');
?>
