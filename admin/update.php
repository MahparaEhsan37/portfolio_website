<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'connection.php';

// Initialize variables
$id = '';
$name = '';
$gmail = '';
$message = '';

// Check if updateid is set in the URL
if (isset($_GET['updateid'])) {
    $id = (int)$_GET['updateid'];

    // Fetch data for that ID
    $sql = "SELECT * FROM contact WHERE id = $id";
    $result = mysqli_query($DB, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $name = $row['Name'];
        $gmail = $row['Gmail'];
        $message = $row['Message'];
    } else {
        echo "<h3 style='color:red;text-align:center;'>Record not found for ID: $id</h3>";
        exit();
    }
} else {
    echo "<h3 style='color:red;text-align:center;'>No update ID provided in the URL.</h3>";
    exit();
}

// If the form is submitted, update the record
if (isset($_POST['submit'])) {
    $id = (int)$_POST['id'];
    $name = $_POST['name'];
    $gmail = $_POST['gmail'];
    $message = $_POST['message'];

    $sql = "UPDATE contact SET Name='$name', Gmail='$gmail', Message='$message' WHERE id=$id";
    $result = mysqli_query($DB, $sql);

    if ($result) {
        header('Location: admindash.php?updated=1');
        exit();
    } else {
        die("Update failed: " . mysqli_error($DB));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Contact</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Update Contact</h2>
        <form method="POST">
            <!-- Hidden field to pass the ID -->
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Gmail</label>
                <input type="email" class="form-control" name="gmail" value="<?php echo htmlspecialchars($gmail); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Message</label>
                <textarea class="form-control" name="message" rows="3" required><?php echo htmlspecialchars($message); ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary" name="submit">Update</button>
        </form>
    </div>
</body>
</html>
