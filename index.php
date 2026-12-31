<?php
require 'connect.php';

$stmt = $pdo->query('SELECT * FROM exam_hotels ORDER BY hotelID');
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hotels</title>
    <link rel="stylesheet"  href="style.css">
</head>
<body>
    <h1>Hotels</h1>
    <p><a href="add.php">Add</a></p>
     <a href="edit.html">Edit</a>
     <br>
    <a href="delete.html">Delete</a>
     <hr>

    <form>
			<label class="Hotel">hotel_name</label>
			<br>
			<input type="text" name="">
			<br>
			<label class="Price">price</label>
			<br>
			<input type="number" name="">
			<br>
			<label class="City">city_id</label>
			<br>
			<input type="number" name="">
			<br>
		</form>
		
		<table>
			
  <tr>
    <th>Hotel_name</th>
    <th>Price</th>
    <th>City</th>
  </tr>
  <tr>
    <td>ABC hotel</td>
    <td>1600</td>
    <td>Pokhara</td>
  </tr>
  <br>
  <tr>
    <td>Night hotel</td>
    <td>2000</td>
    <td>Chitwan</td>
  </tr>
  <br>
  <tr>
    <td>Keema hotel</td>
    <td>18000</td>
    <td>kathmandu</td>
  </tr>
  <br>
  <tr>
    <td>Rara hotel</td>
    <td>1500</td>
    <td>Butwal</td>
  </tr>
  <br>
  <tr>
    <td>Maya hotel</td>
    <td>600</td>
    <td>Dharan</td>
  </tr>
</table>

        
		
    <?php foreach ($rows as $row): ?>
        <div class="card">
            <p>Name: <?= htmlspecialchars($row['hotelID']) ?></p>
            <p>Price: <?= htmlspecialchars($row['price']) ?></p>
            <p>ID: <?= htmlspecialchars($row['city_id']) ?></p>
            <a href="edit.php?id=<?= (int) $row['hotelID'] ?>">Edit</a>
            <a href="delete.php?id=<?= (int) $row['hotelID'] ?>">Delete</a>
        </div>
    <?php endforeach; ?>
</body>
</html>
