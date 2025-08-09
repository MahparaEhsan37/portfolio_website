<?php
include('connection.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .header {
            background-color: rgb(246, 221, 158);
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

    <div class="content mt-4">
        <h2>User Contacts</h2>
    </div>

    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-12">
                <table class="table table-bordered text-center">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th colspan="2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM `contact`";
                        $user_result = mysqli_query($DB, $query);
                        while ($user_fetch = mysqli_fetch_assoc($user_result)) {
                            $id = $user_fetch['id'];
                            echo "
                                <tr>
                                    <td>{$user_fetch['id']}</td>
                                    <td>{$user_fetch['Name']}</td>
                                    <td>{$user_fetch['Gmail']}</td>
                                    <td>{$user_fetch['Message']}</td>
                                    <td>
                                        <a href='update.php?updateid={$id}' class='btn btn-primary text-light'>Edit</a>
                                    </td>
                                    <td>
                                        <a href='delete.php?deleteid={$id}' class='btn btn-danger text-light' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                                    </td>
                                </tr>
                            ";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bootstrap Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
