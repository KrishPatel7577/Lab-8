<?php
$title = "Delete Record";
require_once './includes/header.php';
require_once './db/conn.php';
?>

<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-8">
            <?php 
            if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['primaryKey'])){
                // Get the primary key from POST
                $primaryKey = $_POST['primaryKey'];
                $primaryKey = mysqli_real_escape_string($conn, $primaryKey);
                
                // Create SQL DELETE query
                $sql = "DELETE FROM client_info WHERE client_id = '$primaryKey'";
                
                if (mysqli_query($conn, $sql)) {
                    if (mysqli_affected_rows($conn) > 0) {
                        echo "<div class='alert alert-success'>Record with ID $primaryKey deleted successfully!</div>";
                    } else {
                        echo "<div class='alert alert-warning'>No record found with ID $primaryKey.</div>";
                    }
                } else {
                    echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
                }
            } else {
                echo "<div class='alert alert-danger'>Invalid request. Please provide a primary key.</div>";
            }
            
            // Close connection
            mysqli_close($conn);
            ?>
            
            <div class="mt-3">
                <a href="index.php" class="btn btn-primary">Back to Form</a>
                <a href="viewrecords.php" class="btn btn-info">View Records</a>
            </div>
        </div>
    </div>
</div>

<?php
require_once './includes/footer.php';
?>

