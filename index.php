<?php
require connect.php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $bus_name = trim($_POST["bus_name"]);
  $seats = trim($_POST["seats"]);
  $city_id = trim($_POST["city_id"]);



  try {
  $sql = "INSERT INTO exam_buses (bus_name, seats, city_id ) VALUES (:bus_name, :seats, :city_id)";
  // Prepare the SQL query template
  $stmt = $conn->prepare($sql);
  // Bind parameters
  $stmt->bindParam(':bus_name', $bus_name, PDO::PARAM_STR);
  $stmt->bindParam(':seats', $seats, PDO::PARAM_STR);
  $stmt->bindParam(':city_id', $city_id, PDO::PARAM_STR);
  catch(PDOException $e) {
  echo "Error: " $e->getMessage();
 }

 header("Location:index.php");
exit();

try{
	$sql="SELECT bus_name, seats,city_name
	FROM 
	INNER JOIN exam_cities
	ON exam_cities.city_id=exam_buses.bus_id
	WHERE exam_buses= ?";
	$stmt=$pdo->prepare($sql);
	$stmt->execute([$id]);
	$movies=$stmt->fetch();
}catch(PDOException $e){
	exit($e->getMessage());
}





?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<h1>Buses</h1>


	<form action="" method="post">
		
		bus_name:<input type="text" id="fname" name="fname"><br>
		bus_Name: <input type="text" name="name" value="<?php echo htmlspecialchars($name);?>">
		seats:<input type="number" id="fname" name="seats" value="<?php echo htmlspecialchars($name);?>">
		city_id:<input type="number" id="fname" name="city_id" value="<?php echo htmlspecialchars($name);?>">
		<button>submit</button>
	</form>

</body>
</html>