<?php
$servername = "localhost";
$username = "np03cs4s260085";
$password = "3QDyNFJQLQNkjw";
$dbname = "np03cs4s260085";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Buses</title>
  <h1>Buses</h1>
</head>
<body>
<form>
  <label for="fname">bus_name</label><br>
  <input type="text" id="fname" name="fname"><br>
  <label for="lname">seats</label><br>
  <input type="number" id="lname" name="lname">
  <label for="Mname">city_id</label><br>
  <input type="number" id="lname" name="lname">
</form>

<table>
  <tr>
    <th>bus_name</th>
    <th>seats</th>
    <th>city_name</th>
  </tr>
  <tr>
    <td>ktm</td>
    <td>30</td>
    <td>Kathmandu</td>
  </tr>
  <tr>
    <td>pkh</td>
    <td>34</td>
    <td>Pokhara</td>
  </tr>

  <tr>
    <td>chn</td>
    <td>38</td>
    <td>Chitwan</td>
  </tr>

  <tr>
    <td>dha</td>
    <td>35</td>
    <td>Dharan</td>
  </tr>

  <tr>
    <td>btw</td>
    <td>40</td>
    <td>Butwal</td>
  </tr>
</table>

</body>
</html>