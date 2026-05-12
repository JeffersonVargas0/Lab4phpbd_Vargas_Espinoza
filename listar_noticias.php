<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Listar Noticias</title>
    <link href="css/estilos.css" rel="stylesheet" type="text/css">
    <meta name="viewport" content="width=device-width">
</head>
<body>
    <div id="container">
        <?php
            // Incluimos la conexión, encabezado y lateral
            include("conexion.php");
            $link = conectarse();
            include("encabezado.php");
            include("lateral.php");

            // Seleccionamos los registros
            $instruccion = "SELECT * FROM noticias";
            // ORDER BY titulo ASC
            $rs = mysqli_query($link, $instruccion) or die("Fallo en la Consulta");
            $n = mysqli_num_rows($rs);
        ?>
        <section>
                <table>
                    <tr>
                        <th>Id</th>
                        <th>Titulo</th>
                        <th>Noticia</th>
                        <th>Autor</th>
                        <th>Categoria</th>
                        <th>Fecha</th>
                    </tr>
                    <?php
                        while ($campo = mysqli_fetch_array($rs)) {
                    ?>
                    <tr>
                        <td><?php echo $campo["id"]; ?></td>
                        <td><?php echo $campo["titulo"]; ?></td>
                        <td><?php echo $campo["articulo"]; ?></td>
                        <td><?php echo $campo["autor"]; ?></td>
                        <td><?php echo $campo["categoria"]; ?></td>
                        <td><?php echo $campo["fecha"]; ?></td>
                    </tr>
                    <?php
                        }
                        mysqli_close($link);
                    ?>
                </table>
        </section>
        <?php
            include("piepag.php");
        ?>
    </div>
</body>
</html>