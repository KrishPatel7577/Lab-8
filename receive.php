<?php
$title = "Received";
require_once './includes/header.php';
require_once './db/conn.php';
?>
<h1>Testing!!</h1>

<?php 
 if($_SERVER["REQUEST_METHOD"] == "POST"){
	//Create variables for user inputs

$email = $_POST['email'];
$address = $_POST['address'];
$city = $_POST['city'];
$province = $_POST['province'];
$postalcode = $_POST['postalcode'];

$email = mysqli_real_escape_string($conn, $email);
$address = mysqli_real_escape_string($conn, $address);
$city = mysqli_real_escape_string($conn, $city);
$province = mysqli_real_escape_string($conn, $province);
$postalcode = mysqli_real_escape_string($conn, $postalcode);

	//Create an SQL INSERT query
 
    $sql = "INSERT INTO client_info (email, address, city, province, postalcode) VALUES ('$email', '$address', '$city', '$province', '$postalcode')";
       
       
       if (mysqli_query($conn, $sql)) {
            echo "Record added successfully!";
        } else {
            echo "Error: " . mysqli_error($conn);
        }

}
?>

<?php echo $_POST['email']; ?>
<?php echo $_POST['address']; ?>
<?php echo $_POST['city']; ?>
<?php echo $_POST['province']; ?>
<?php echo $_POST['postalcode']; ?>

<?php
require_once './includes/footer.php';
?>