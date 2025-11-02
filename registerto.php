<?php
 $conn = mysqli_connect("localhost", "root", "", "barangay");
 if (mysqli_connect_errno()) {
     die("Connection failed: " . mysqli_connect_error());
 }

 if($_SERVER['REQUEST_METHOD'] == "POST") {
     $firstname = $_POST['firstname'];
     $lastname = $_POST['lastname'];
     $email = $_POST['email'];
     $password = $_POST['password'];

     $sql = "INSERT INTO registerto (firstname, lastname, email, password) 
     VALUES ('$firstname', '$lastname', '$email', '$password')";

        if($conn->query($sql) === TRUE){
            header("Location:dash.php");
        } else {
            echo "Error: ". $sql . "<br>" . $conn->error;
        }
    $conn->close();
 }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .register {
            background-color: #ffffff;
            border: 2px solid #dcdcdc;
            padding: 40px 50px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            text-align: center;
            width: 400px;
        }

        h1 {
            font-size: 28px;
            margin-bottom: 30px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        label {
            text-align: left;
            font-size: 13px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            padding: 10px;
            border: 1px solid #aaa;
            border-radius: 4px;
            width: 100%;
            font-size: 14px;
        }

        button {
            background-color: #66b3ff;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        button:hover {
            background-color: #3399ff;
        }

        p {
            margin-top: 10px;
            font-size: 13px;
        }

        a {
            color: #007bff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="register">
        <h1>Register</h1>
        <form method="POST">
            <input type="text" id="firstname" name="firstname" placeholder="Firstname" required>
            <input type="text" id="lastname" name="lastname" placeholder="Lastname" required>
            <input type="email" id="email" name="email" placeholder="Email:" required>
            <input type="password" id="password" name="password" placeholder="password:" required>
            <button type="submit">Register</button>
            <p>Already have an account?<a href="loginto.php"> Login</a></p>
        </form>
    </div>
    
</body>
</html>