<?php
include 'connection.php';

if (isset($_GET['deleteid'])) {
    $id = (int)$_GET['deleteid'];
    
    $sql = "DELETE FROM contact WHERE id = $id";
    $result = mysqli_query($DB, $sql);

    if ($result) {
        header("Location: admindash.php?deleted=1");
        exit();
    } else {
        echo "Delete failed: " . mysqli_error($DB);
    }
} else {
    echo "No delete ID provided.";
}
?>
