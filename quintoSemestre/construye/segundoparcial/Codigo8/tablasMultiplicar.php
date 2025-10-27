<?php
    /*
     Codigo: 8 2nd Parcial
     Objetivo: Manipular
     Fecha Creacion: 21-Octubre-2025
     Autora: Paulina
    */

    $n=$_POST['numero'];

    echo "<h1>Tabla de Multiplicar del: ".$n."</h1>";
    echo "<table>";

    for ($m=1; $m<=100; $m++) {
        echo "<tr>";
        echo "<td>".$n."</td>";
        echo "<td>x</td>";
        echo "<td>".$m."</td>";
        echo "<td>=</td>";
        echo "<td>".($n * $m)."</td>";
        echo "</tr>":
    }
    
    echo "</table>";
   
    ?>