<?php
require __DIR__ . '/config.php';
require __DIR__ . '/connect.php';
$sql = "SELECT snackID, snackName, price FROM exam_snacks";
$result = $pdo->query($sql);
  if ($result->rowCount() > 0) {
    echo "<table><tr><th>snackID</th><th>snackName</th><th>price</th></tr>";
    // Output data of each row
    while($row = $result->fetch()) {
      echo "<tr>";
      echo "<td>" . $row['snackID'] . "</td>";
      echo "<td>" . $row['snackName'] . "</td>";
      echo "<td>" . $row['price'] . "</td>";
      echo "</tr>";
    }
    echo "</table>";
    unset($result);
  } else {
    echo "No records found.";
  }
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Sugam</title>
</head>
<body>
	<link rel="stylesheet" type="text/css" href="style.css">
<h1>Snacks</h1>
<form>
	<label>snackName</label>
	<input type="text" name=""><br>
	<label>price</label>
	<input type="float" name=""><br>
	<button>Go</button>
</form>
</body>
</html>