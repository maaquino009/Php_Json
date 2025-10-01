<?php

$playas = file_get_contents("playas.json");

$playas = json_decode($playas, true);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Listado de Playas</title>
  <link rel="stylesheet" href="estilo.css">
</head>
<body>
  <header>
    <h1>Listado de Playas en Guatemala</h1>
  </header>

  <main>
    <div class="contenedor">
      <?php foreach ($playas as $playa): ?>
        <div class="tarjeta">
          <h2><?php echo $playa["nombre"]; ?></h2>
          <p><strong>Departamento:</strong> <?php echo $playa["departamento"]; ?></p>
          <p><?php echo $playa["descripcion"]; ?></p>
          <p><strong>Precio:</strong> Q<?php echo $playa["precio"]; ?></p>
          <img src="<?php echo $playa["imagen"]; ?>" alt="<?php echo $playa["nombre"]; ?>" class="img-playa">
        </div>
      <?php endforeach; ?>
    </div>
  </main>
</body>
</html>
