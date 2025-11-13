<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Document</title>
</head>
<body>
  <?php 

$peso = $_POST["peso"];
$altura = $_POST["altura"];

$ims = $peso / ($altura * $altura);

echo "Este es mi peso actual:" . $peso . " kg<br>";
echo "Esa es mi altura en mts:" . $altura."<br><br>";

echo "El valor de mi IMS es: <span class='nuevo'>" . $ims . "</span>";

if ($ims > 40) {
  echo "<h3 class='diag'>Problema de OBESIDAD III</h3>";
} elseif ($ims > 34.99) {
  echo "<h3 class='diag'>Problema de OBESIDAD II</h3>";
} elseif ($ims > 29.99) {
  echo "<h3 class='diag'>Problema de OBESIDAD I</h3>";
} elseif ($ims > 24.99) {
  echo "<h3 class='diag'>Problema de SOBREPESO</h3>";
} elseif ($ims > 18.49) {
  echo "<h3 class='diag'>Peso SALUDABLE</h3>";
} else {
  echo "<h3 class='diag'>Debajo de los parametros </h3>";
} 
?>

<br><br>
</body>
</html>