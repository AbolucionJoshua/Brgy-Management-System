<?php
include 'connection.php';
if (isset($_POST['submit'])){

    $name             = $_POST['name'];
    $transactiontype  = $_POST['transactiontype'];
    $dateissue        = $_POST['dateissue'];
    $dateexpiration   = $_POST['dateexpiration'];


      $sql = "INSERT INTO newcertificate (name, transactiontype, dateissue, dateexpiration)
            VALUES ('$name', '$transactiontype', '$dateissue', '$dateexpiration')";

     $result = mysqli_query($con, $sql);

    if($result){
       header('location:dash.php?page=certificate');
    } else {
        die(mysqli_error($con));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add Official</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      background-color: #f4f4f4;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .container {
      background-color: white;
      padding: 40px 50px;
      border-radius: 8px;
      width: 450px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    h1 {
      text-align: center;
      font-size: 28px;
      margin-bottom: 30px;
      color: #111;
    }

    form label {
      display: block;
      font-size: 15px;
      font-weight: 500;
      margin-bottom: 6px;
      color: #333;
    }

    form input, 
    form select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 4px;
      font-size: 14px;
      margin-bottom: 18px;
      outline: none;
      transition: border-color 0.3s;
    }

    form input:focus,
    form select:focus {
      border-color: #3575ff;
    }

    .buttons {
      display: flex;
      justify-content: center;
      gap: 10px;
      margin-top: 10px;
    }

    .btn {
      padding: 10px 30px;
      font-size: 16px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn-add {
      background-color: #3575ff;
      color: white;
    }

    .btn-add:hover {
      background-color: #1f4bcc;
    }

    .btn-cancel {
      background-color: #bfbfbf;
      color: white;
    }

    .btn-cancel:hover {
      background-color: #999;
    }

    @media (max-width: 500px) {
      .container {
        width: 90%;
        padding: 30px 25px;
      }

      h1 {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Certificate Issue</h1>
    <form method="POST">

      <label for="name">Name:</label>
      <input type="text" id="name" name="name" placeholder="Enter Name" required>

      <label for="transactiontype">Transaction Type:</label>
      <input type="text" id="transactiontype" name="transactiontype" placeholder="Enter Transaction Type" required>

      <label for="dateissue">Date Issue:</label>
      <input type="date" id="dateissue" name="dateissue" placeholder="Enter Date Issue" required>

      <label for="dateexpiration">Date Expiration:</label>
      <input type="date" id="dateexpiration" name="dateexpiration" placeholder="Enter Date Expiration" required>
    
      <div class="buttons">
        <button type="submit" class="btn btn-add" name="submit">Add</button>
        <button type="button" class="btn btn-cancel" onclick="history.back()">Cancel</button>
        
      </div>
    </form>
  </div>
</body>
</html>
