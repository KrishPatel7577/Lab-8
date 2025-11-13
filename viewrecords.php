<?php 
    $title = "View Records";
    require_once './includes/header.php';
    require_once './db/conn.php';     	
?><?php 
    $title = "View Records";
    require_once './includes/header.php';
    require_once './db/conn.php';     	
?>
<div class="container">
    <h1 class="my-4">View Records</h1>
    
    <?php
    // Query to fetch all records from client_info table
    $sql = "SELECT * FROM client_info ORDER BY client_id ";
    $result = mysqli_query($conn, $sql);
    
    if($result){
        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
                echo $row["client_id"] . " ";
                echo $row["email"] . " ";
                echo $row["address"] . " ";
                echo $row["city"] . " ";
                echo $row["province"] . " ";
                echo $row["postalcode"] . "<br>";
            }
        }
        else{
            echo "No records found";
        }
    }
    else{                           
        echo "Error executing query: " . mysqli_error($conn);
    } 

    // Close connection
    mysqli_close($conn);
    ?>
    
<?php 
    require_once './includes/footer.php';
 ?>
<?php 
    require_once './includes/footer.php';
 ?>
