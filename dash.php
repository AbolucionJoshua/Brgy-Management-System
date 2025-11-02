<?php
include 'connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Barangay Record System</title>
  <style>
    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      display: flex;
      height: 100vh;
      background-color: #f5f5f5;
      overflow: hidden;
    }

    .sidebar {
      position: fixed;
      height: 100vh;
      overflow-y: auto;
      width: 250px;
      background: #086585;
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 20px;
    }
    .logo {
      text-align: center;
      margin-bottom: 40px;
    }
    .logo-img {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 2px;
      border: 3px solid white;
    }
    .logo h2 {
      font-size: 20px;
      line-height: 1.3;
    }
    .nav a {
      
      display: block;
      color: white;
      text-decoration: none;
      padding: 15px 15px;
      border-radius: 8px;
      margin-bottom: 15px;
      transition: 0.3s;
      font-size: 15px;
    }
    .nav a:hover, .nav a.active {
      background: #035b74;
    }
    .logout {
      text-align: center;
      padding: 12px;
      background: #c0392b;
      border-radius: 8px;
      color: white;
      text-decoration: none;
      transition: 0.3s;
      margin-bottom: 20px;
    }
    .logout:hover {
      background: #e74c3c;
    }

    .main {
      margin-left: 270px;
      height: 100vh;
      overflow-y: auto;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
    }
    .header {
      flex-shrink: 0;
      background: #0a83a5;
      color: white;
      padding: 20px;
      font-size: 20px;
      font-weight: 600;
      text-align: right;
    }
    .content {
      overflow-y: auto;
      flex-grow: 1;
      padding: 30px;
      display: none;
      animation: fadeIn 0.3s ease-in-out;
    }
    .content.active {
      display: block;
    }
    h1 {
      color: #013243;
      margin-bottom: 20px;
    }

    .stats {
      display: flex;
      gap: 20px;
      margin-bottom: 30px;
    }
    .box {
      flex: 1;
      color: white;
      border-radius: 10px;
      padding: 50px;
      text-align: center;
      font-size: 22px;
      font-weight: 500;
    }
    .blue { background: #0a6bbd; }
    .green { background: #2ecc71; }
    .red { background: #e74c3c; }
    .yellow { background: #f1c40f; }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 6px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    th, td {
      border-bottom: 1px solid #ccc;
      padding: 12px;
      text-align: center;
    }
    th {
      background: #086585;
      color: white;
    }
    tr:hover {
      background: #f5f5f5;
    }

    .dashboard-lists {
    display: flex;
    flex-direction: column;
    gap: 30px;
    max-height: 65vh;
    overflow-y: auto;
    padding-right: 10px;
    }

    .list-section h2 {
    margin-bottom: 10px;
    color: #0a83a5;
    } 

    .scroll-table {
    background: white;
    border-radius: 6px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    overflow-y: auto;
    max-height: 200px;
    }

    .scroll-table table {
    width: 100%;
    border-collapse: collapse;
    }

    .scroll-table th, .scroll-table td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
    }

    .scroll-table th {
    background: #086585;
    color: white;
    font-weight: 500;
    position: sticky;
    top: 0;
    }

    .btn-add {
      background: #0a83a5;
      border: none;
      padding: 10px 15px;
      border-radius: 6px;
      color: white;
      font-size: 14px;
      cursor: pointer;
      margin-bottom: 15px;
    }
    .btn-add a {
      text-decoration: none;
      color: white;
    }

    .btn-edit, .btn-delete {
    text-decoration: none;
    padding: 6px 12px;
    border-radius: 6px;
    color: white;
    font-size: 13px;
    margin: 0 3px;
    } 
    .btn-edit {
    background: #2980b9;
    }

    .btn-delete {
    background: #c0392b;
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <div>
      <div class="logo">
        <img src="barangaylogo.jpg" alt="" class="logo-img">
        <h2>Barangay<br>Management System</h2>
      </div>
      <div class="nav">
        <a class="active" onclick="showPage('dashboard', this)">Dashboard</a>
        <a onclick="showPage('officials', this)">Barangay Officials</a>
        <a onclick="showPage('resident', this)">Resident</a>
        <a onclick="showPage('blotter', this)">Blotter Record</a>
        <a onclick="showPage('certificate', this)">Certificate</a>
      </div>
    </div>
    <a href="loginto.php" class="logout">Logout</a>
  </div>

  <div class="main">
    <div class="header"></div>

    <div class="content active" id="dashboard">
  <h1>Dashboard Overview</h1>

  <?php
  $officials = mysqli_num_rows(mysqli_query($con, "SELECT * FROM newofficial"));
  $residents = mysqli_num_rows(mysqli_query($con, "SELECT * FROM newresident"));
  $certificates = mysqli_num_rows(mysqli_query($con, "SELECT * FROM newcertificate"));
  $blotters = mysqli_num_rows(mysqli_query($con, "SELECT * FROM newblotter"));
  ?>

  <div class="stats">
    <div class="box blue">Barangay Officials <br><strong><?php echo $officials; ?></strong></div>
    <div class="box green">Residents<br><strong><?php echo $residents; ?></strong></div>
    <div class="box yellow">Certificates<br><strong><?php echo $certificates; ?></strong></div>
    <div class="box red">Blotters<br><strong><?php echo $blotters; ?></strong></div>
  </div>

  <div class="dashboard-lists">

    <div class="list-section">
      <h2>Barangay Officials</h2>
      <div class="scroll-table">
        <table>
          <thead>
            <tr><th>Name</th><th>Position</th><th>Term From</th><th>Term To</th><th>Status</th></tr>
          </thead>
          <tbody>
            <?php
            $result = mysqli_query($con, "SELECT * FROM newofficial LIMIT 5");
            while($row = mysqli_fetch_assoc($result)){
              echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['position']}</td>
                <td>{$row['termfrom']}</td>
                <td>{$row['termto']}</td>
                <td>{$row['status']}</td>
              </tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="list-section">
      <h2>Residents</h2>
      <div class="scroll-table">
        <table>
          <thead>
            <tr><th>Name</th><th>Age</th><th>Gender</th><th>Status</th><th>Zone</th></tr>
          </thead>
          <tbody>
            <?php
            $result = mysqli_query($con, "SELECT * FROM newresident LIMIT 5");
            while($row = mysqli_fetch_assoc($result)){
              echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['age']}</td>
                <td>{$row['gender']}</td>
                <td>{$row['status']}</td>
                <td>{$row['zone']}</td>
              </tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="list-section">
      <h2>Blotter Records</h2>
      <div class="scroll-table">
        <table>
          <thead>
            <tr><th>Complainant</th><th>Status</th><th>Incident</th><th>Date Reported</th></tr>
          </thead>
          <tbody>
            <?php
            $result = mysqli_query($con, "SELECT * FROM newblotter LIMIT 5");
            while($row = mysqli_fetch_assoc($result)){
              echo "<tr>
                <td>{$row['complainant']}</td>
                <td>{$row['status']}</td>
                <td>{$row['typeofincident']}</td>
                <td>{$row['datereported']}</td>
              </tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="list-section">
      <h2>Certificates</h2>
      <div class="scroll-table">
        <table>
          <thead>
            <tr><th>Name</th><th>Type</th><th>Date Issued</th><th>Expiration</th></tr>
          </thead>
          <tbody>
            <?php
            $result = mysqli_query($con, "SELECT * FROM newcertificate LIMIT 5");
            while($row = mysqli_fetch_assoc($result)){
              echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['transactiontype']}</td>
                <td>{$row['dateissue']}</td>
                <td>{$row['dateexpiration']}</td>
              </tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>

    <div class="content" id="officials">
      <h1>Barangay Officials</h1>
      <button class="btn-add"><a href="officialadd.php">Add Official</a></button>
      <table>
        <thead>
          <tr>
            <th>ID</th><th>Name</th><th>Position</th><th>Term From</th><th>Term To</th><th>Status</th><th>Option</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql ="SELECT * FROM newofficial";
          $result = mysqli_query($con, $sql);
          if($result){
              while($row = mysqli_fetch_assoc($result)){
                  echo "<tr>
                      <td>{$row['officialid']}</td>
                      <td>{$row['name']}</td>
                      <td>{$row['position']}</td>
                      <td>{$row['termfrom']}</td>
                      <td>{$row['termto']}</td>
                      <td>{$row['status']}</td>
                      <td>
                      <a href='officialupdate.php?officialid={$row['officialid']}' class='btn-edit'>Update</a>
                      <a href='officialdelete.php?officialid={$row['officialid']}'class='btn-delete'>Delete</a>
                      </td>
                    </tr>";
              }}?>
        </tbody></table>
    </div>

    <div class="content" id="resident">
      <h1>Resident</h1>
      <button class="btn-add"><a href="residentadd.php">Add Resident</a></button>
      <table>
        <thead>
          <tr>
            <th>ID</th><th>Name</th><th>Age</th><th>Gender</th><th>Status</th><th>Zone</th><th>Option</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql ="SELECT * FROM newresident";
          $result = mysqli_query($con, $sql);
          if($result){
              while($row = mysqli_fetch_assoc($result)){
                  echo "<tr>
                      <td>{$row['resid']}</td>
                      <td>{$row['name']}</td>
                      <td>{$row['age']}</td>
                      <td>{$row['gender']}</td>
                      <td>{$row['status']}</td>
                      <td>{$row['zone']}</td>
                      <td>
                      <a href='residentupdate.php?resid={$row['resid']}' class='btn-edit'>Update</a>
                      <a href='residentdelete.php?resid={$row['resid']}' class='btn-delete'>Delete</a>
                      </td>
                    </tr>";
             }}?>
        </tbody></table>
    </div>

    <div class="content" id="blotter">
      <h1>Blotter Record</h1>
      <button class="btn-add"><a href="blotteradd.php">Add Blotter</a></button>
      <table>
        <thead>
          <tr>
            <th>ID</th><th>Complainant</th><th>Status</th><th>Type of Incident</th><th>Date Incident</th><th>Date Reported</th><th>Date Recorded</th><th>Option</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql ="SELECT * FROM newblotter";
          $result = mysqli_query($con, $sql);
          if($result){
              while($row = mysqli_fetch_assoc($result)){
                  echo "<tr>
                      <td>{$row['blotterid']}</td>
                      <td>{$row['complainant']}</td>
                      <td>{$row['status']}</td>
                      <td>{$row['typeofincident']}</td>
                      <td>{$row['dateincident']}</td>
                      <td>{$row['datereported']}</td>
                      <td>{$row['daterecorded']}</td>
                      <td>
                      <a href='blotterupdate.php?blotterid={$row['blotterid']}' class='btn-edit'>Update</a>
                      <a href='blotterdelete.php?blotterid={$row['blotterid']}' class='btn-delete'>Delete</a>
                      </td>
                    </tr>";
              }}?>
        </tbody></table>
    </div>

    <div class="content" id="certificate">
      <h1>Certificate Issue</h1>
      <button class="btn-add"><a href="certificateadd.php">Add Certificate</a></button>
      <table>
        <thead>
          <tr>
            <th>ID</th><th>Name</th><th>Transaction Type</th><th>Date Issue</th><th>Date Expiration</th><th>Option</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql ="SELECT * FROM newcertificate";
          $result = mysqli_query($con, $sql);
          if($result){
              while($row = mysqli_fetch_assoc($result)){
                  echo "<tr>
                     <td>{$row['certificateid']}</td>
                      <td>{$row['name']}</td>
                      <td>{$row['transactiontype']}</td>
                      <td>{$row['dateissue']}</td>
                      <td>{$row['dateexpiration']}</td>
                      <td>
                      <a href='certificateupdate.php?certificateid={$row['certificateid']}' class='btn-edit'>Update</a>
                      <a href='certificatedelete.php?certificateid={$row['certificateid']}' class='btn-delete'>Delete</a>
                      </td>
                    </tr>";
              }}?>
        </tbody></table>
    </div>
  </div>

  <script>
  function showPage(pageId, element) {
    document.querySelectorAll('.content').forEach(c => c.classList.remove('active'));
    document.getElementById(pageId).classList.add('active');
    document.querySelectorAll('.nav a').forEach(a => a.classList.remove('active'));
    if (element) element.classList.add('active');
  }

  const urlParams = new URLSearchParams(window.location.search);
  const page = urlParams.get('page');
  if (page) {
    showPage(page);
    document.querySelectorAll('.nav a').forEach(a => {
      if (a.textContent.toLowerCase().includes(page)) a.classList.add('active');
    });
  }
  </script>
</body>
</html>
