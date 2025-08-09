<?php 
include('connection.php');

// Handle delete request
if (isset($_POST['delete_id'])) {
    $deleteId = (int)$_POST['delete_id']; // Ensure it's an integer
    $query = "DELETE FROM `contact` WHERE `ID` = ?";
    
    if ($stmt = mysqli_prepare($DB, $query)) {
        mysqli_stmt_bind_param($stmt, "i", $deleteId);
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Record deleted successfully.');</script>";
        } else {
            echo "<script>alert('Error deleting record: " . mysqli_error($DB) . "');</script>";
        }
        mysqli_stmt_close($stmt);
    }
}

// Handle update request
if (isset($_POST['update_id'])) {
    $updateId = (int)$_POST['update_id'];
    $updateName = $_POST['update_name'];
    $updateEmail = $_POST['update_email'];
    $updateMessage = $_POST['update_message'];

    $query = "UPDATE `contact` SET `Name` = ?, `Gmail` = ?, `Message` = ? WHERE `ID` = ?";
    
    if ($stmt = mysqli_prepare($DB, $query)) {
        mysqli_stmt_bind_param($stmt, "sssi", $updateName, $updateEmail, $updateMessage, $updateId);
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Record updated successfully.');</script>";
        } else {
            echo "<script>alert('Error updating record: " . mysqli_error($DB) . "');</script>";
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        .header {
            background-color: rgb(246, 221, 158);
            color: #fff;
            padding: 50px;
            text-align: center;
        }

        .content {
            text-align: center;
        }
        
        .container {
            width: 80%;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Welcome to the Admin Dashboard</h1>
    </div>

    <div class="row mt-3">
        <div class="mt-10 content">
            <h2 align="center">User Contacts</h2>
        </div>

        <div class="container mt-5">
            <div class="row">
                <div class="col-lg-12">
                    <table class="table text-center" border="2px">
                        <thead>
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Message</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT * FROM `contact`";
                            $user_result = mysqli_query($DB, $query);
                            
                            if (mysqli_num_rows($user_result) > 0) {
                                while ($user_fetch = mysqli_fetch_assoc($user_result)) {
                                    // Check if 'ID' exists in the fetched data
                                    $userId = isset($user_fetch['ID']) ? $user_fetch['ID'] : null;
                                    echo "
                                    <tr>
                                        <td>{$user_fetch['Name']}</td>
                                        <td>{$user_fetch['Gmail']}</td>
                                        <td>{$user_fetch['Message']}</td>
                                        <td>
                                            <form method='POST' style='display:inline;'>
                                                <input type='hidden' name='delete_id' value='{$userId}'>
                                                <button type='submit' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this item?\");'>Delete</button>
                                            </form>
                                            <button type='button' class='btn btn-primary btn-sm' data-bs-toggle='modal' data-bs-target='#updateModal{$userId}'>Update</button>

                                            <!-- Update Modal -->
                                            <div class='modal fade' id='updateModal{$userId}' tabindex='-1' aria-labelledby='updateModalLabel' aria-hidden='true'>
                                                <div class='modal-dialog'>
                                                    <div class='modal-content'>
                                                        <div class='modal-header'>
                                                            <h5 class='modal-title' id='updateModalLabel'>Update Contact</h5>
                                                            <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>
                                                        </div>
                                                        <div class='modal-body'>
                                                            <form method='POST' action=''>
                                                                <input type='hidden' name='update_id' value='{$userId}'>
                                                                <div class='mb-3'>
                                                                    <label for='update_name' class='form-label'>Name</label>
                                                                    <input type='text' class='form-control' name='update_name' value='{$user_fetch['Name']}' required>
                                                                </div>
                                                                <div class='mb-3'>
                                                                    <label for='update_email' class='form-label'>Email</label>
                                                                    <input type='email' class='form-control' name='update_email' value='{$user_fetch['Gmail']}' required>
                                                                </div>
                                                                <div class='mb-3'>
                                                                    <label for='update_message' class='form-label'>Message</label>
                                                                    <textarea class='form-control' name='update_message' required>{$user_fetch['Message']}</textarea>
                                                                </div>
                                                                <button type='submit' class='btn btn-primary'>Update</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    ";
                                }
                            } else {
                                echo "<tr><td colspan='4'>No records found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
</body>

</html>
