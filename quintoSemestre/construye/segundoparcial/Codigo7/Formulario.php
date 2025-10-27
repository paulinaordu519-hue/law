<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Metodo POST</title>
</head>
<body>
    <form action="">
        <table>
            <tr>
                <td><label for="nombre">Nombre</label></td>
                <td><input type="text" name="nombre" id="nombre"></td>
            </tr>
            <tr>
                <td><label for="edad">Edad</label></td>
                <td><input type="number" name="edad" id="edad"></td>
            </tr>
            <tr>
                <td><label for="especialidad">Especialidad</label></td>
                <td>
                    <select name="especialidad" id=" ">
                        <option value="1">Programacion</option>
                        <option value="2">Soporte y Matenimiento</option>
                        <option value="3">Ofirmatica</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td><label for="email">Email</label></td>
                <td><input type="email" name="email" id="email"></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td><input type="submit" value="Enviar"></td>
            </tr>
        </table>
    </form>
</body>
</html>