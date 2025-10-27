<?php
/*
   Codigo:         4 2nd Parcial
   Objetivo:       Mnipular PHP y HTML
   Fecha Creacion: 13-Octubre-2025
   Autora:         Paulina
*/

echo "Mi primera pagina en PHP by Paulina";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Css/css.css">
    <title>Primera pagina en PHP</title>
</head>
<body>
    <h1>Titulo HTML </h1>
    <img src="Img/R.png" alt="Logo" width="200px">
    <?php
         echo "<h1>Titulo PHP</h1>";
         echo "<img src='Img/R.png' alt='Logo' width='200px'>"
    ?>
    <a href="../../../../index.HTML">
        <img src="../../../../img/Home.png" alt="back"></a>
</body>
</html>