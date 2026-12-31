<?php

require "connect.php";


// Fetch records
$sql = "SELECT * FROM exam_players"


?>

<!DOCTYPE HTML>  
<html>
<head>
<style>
 <link rel="stylesheet" href="styles.css">
</style>
</head>
<body>  

<form>
  <label for="fname">Enter Player name</label><br>
  <input type="text" id="fname" name="fname"><br>

  <label for="lname">Age:</label><br>
  <input type="number" id="lname" name="lname">

  <label for="lname">Enter City ID</label><br>
  <input type="number" id="lname" name="lname">

</form>

<button class="mytestbtn">Submit</button>



<?php
// define variables and set to empty values
$player_nameErr = $ageErr = $city_idErr ="";
$player_name = $age = $city_id = $comment ="";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (empty(trim($_POST["player_name"]))) {
    $player_nameErr = "Name is required";
  } else {
    $player_name = trim($_POST["player_name"]);
    if (!preg_match("/^[a-zA-Z-' ]*$/",$name)) {
      $nameErr = "Only letters and white space allowed";
    }
  }
  
  if (empty(trim($_POST["age"]))) {
    $ageErr = "Age is required";
  } else {
    $age = trim($_POST["age"]);
    // check if e-mail address is well-formed
    if (!number_format(number)($number, filter_input(type, variable_name))) {
      $emailErr = "Invalid number_format";
    }
  }
    


<h2>PHP Form Validation Example</h2>
<p><span class="error">* required field</span></p>
<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">  
  Name: <input type="text" name="name" value="<?php echo htmlspecialchars($name);?>">
  <span class="error">* <?php echo $nameErr;?></span>
  <br><br>
  E-mail: <input type="text" name="email" value="<?php echo htmlspecialchars($email);?>">
  <span class="error">* <?php echo $emailErr;?></span>
  <br><br>
  Website: <input type="text" name="website" value="<?php echo htmlspecialchars($website);?>">
  <span class="error"><?php echo $websiteErr;?></span>
  <br><br>
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST" && $player_nameErr == "" && $ageErr == "" && $city_idErr == "" ) {
  echo "<h2>Your Input:</h2>";
  echo htmlspecialchars($player_name);
  echo "<br>";
  echo htmlspecialchars($age);
  echo "<br>";
  echo htmlspecialchars($city_name);
  echo "<br>";
  }
?>

</body>
</html>