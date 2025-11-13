<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <meta name="descripcion" content="Descripcion del sitio web">
  <title>Document</title>
</head>
<body>
  <!-- formulario -->
   <br><br>
   <h1>Calcular el indice de masa corporal (IMC)</h1>
  
   <div class="contform ancho margen">

   <h2>Ingrese la siguiente informacion para poder calcular tu IMC</h2>

    <form action="enviar.php" method="post" enctype="multipart/form-data">
      <div>
        <input type="number" placeholder="Ingresa tu peso" name="peso">
        <label for="peso">kg</label>
      </div>

      <div>
        <input type="text" method="post" enctype="multipart/form-data" name="altura" placeholder="Introduce tu altura">
        <label for="altura">mts</label>
      </div>

      <button type="submit">Calcular</button>
    </form>
   </div>
</body>
</html>