<!-- <?php
// require("connection.php");
?> -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f0f0f0;
        }
        .content {
            display: flex;
            width: 50%;
            max-width: 900px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .image {
            flex: 1;
            overflow: hidden;
        }
        .image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .myform {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-color: #fff;
        }
        .myform h2 {
            margin-bottom: 20px;
            color: #333;
        }
        .myform input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .myform button {
            width: 100%;
            padding: 10px;
            background-color: #007BFF;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .myform button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>



















    <div class="content">
        <div class="myform">
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                <h2>
                    Admin LOGIN
                </h2>
                <input type="text" placeholder="Admin Name" name="AdminName" required>
                <input type="password" placeholder="password" name="AdminPass" required>
                <button type="submit" name="login">Login</button>
            </form>
        </div>
        <div class="image">
            <img src="https://i.pinimg.com/originals/81/43/ff/8143ff287dcb412e3645cb04317cf2f0.jpg" alt="">
        </div>
    </div>

    <?php


$DB=mysqli_connect("localhost","root","","portfolioweb");

    function input_filter($data){
        $data=trim($data);   //trim remove the extra white spaces
        $data=stripslashes($data);  //remove backward slashes
        $data=htmlspecialchars($data);
        return $data;
    }
    if(isset($_POST['login'])){

        //filtering user input to prevent cross site scripting
        $AdminName=input_filter($_POST['AdminName']);
        $AdminPass=input_filter($_POST['AdminPass']);

        mysqli_real_escape_string($DB,$AdminName);  //ignored special symbols in SQL statement
        mysqli_real_escape_string($DB,$AdminPass);  //ignored special symbols in SQL statement

        //query template
        $query="SELECT * FROM `adminnew` WHERE `AdminPassword`=? AND `AdminName`=?";
        // $query = "SELECT * FROM `admin_login_table` WHERE `Admin_Name` = ? AND `Admin_Passwird` = ?";

        // $query="SELECT * FROM `admin_login_table` WHERE 'Admin_Name'=? AND 'Admin_passwird'=?";

        //prepared statements are more secure
        if($stmt=mysqli_prepare($DB,$query)){
            mysqli_stmt_bind_param($stmt,"ss",$AdminName,$AdminPass); //binding values to query templates

            mysqli_stmt_execute($stmt); //executes prepared statements

            mysqli_stmt_store_result($stmt); //store the result of execution in $stmt
            
            if(mysqli_stmt_num_rows($stmt)==1){
                    // echo "details matched";
                    session_start();
                    $_SESSION['AdminLoginIds']=$AdminName;
                    header("location: admindash.php");
                    
                }
            else{
                echo "<script>alert('invalid admin name or password')</script>";
            }
        }
        else{
           echo "Not prepared";
        }
        

    }
    ?>



























</body>
</html> 