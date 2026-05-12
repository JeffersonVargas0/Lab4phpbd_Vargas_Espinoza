<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Edicion de Noticias</title>
    <link href="css/estilos.css" rel="stylesheet">
    <link href="css/contenido.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width">
</head>
<body>
    <div id="container">
        <?php
            include("encabezado.php");
            include("lateral.php");
        ?>
        <section>
            <?php
                include("conexion.php");
                $link = conectarse();
                $id = $_GET['id'];
                $sql = "SELECT * FROM noticias WHERE id='$id'";
                $rs = mysqli_query($link, $sql);
                $campo = mysqli_fetch_array($rs);
            ?>
            <h3>EDITAR NOTICIA</h3>
            <form method="post" action="edita_noticia.php">
                <table>
                    <tr>
                        <td><label for="titulo">Titulo:</label></td>
                        <td><input type="text" name="titulo" id="titulo" value="<?php echo $campo["titulo"]; ?>" size="50" /></td>
                    </tr>
                    <tr>
                        <td><label for="autor">Autor: </label></td>
                        <td><input type="text" name="autor" id="autor" value="<?php echo $campo["autor"]; ?>" size="35" /></td>
                    </tr>
                    <tr>
                        <td><label for="categoria">Categoria:</label></td>
                        <td>
                            <select name="categoria" id="categoria">
                                <option value="">Seleccionar categoría</option>
                                <option value="politica" <?php if($campo["categoria"] == 'politica') echo 'selected'; ?>>Política</option>
                                <option value="policial" <?php if($campo["categoria"] == 'policial') echo 'selected'; ?>>Policial</option>
                                <option value="tecnologia" <?php if($campo["categoria"] == 'tecnologia') echo 'selected'; ?>>Tecnología</option>
                                <option value="social" <?php if($campo["categoria"] == 'social') echo 'selected'; ?>>Social</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="articulo">Articulo:</label></td>
                        <td><textarea name="articulo" id="articulo" cols="70" rows="10"><?php echo $campo["articulo"]; ?></textarea></td>
                    </tr>
                    <tr>
                        <td><label for="fecha">Fecha:</label></td>
                        <td><input type="date" name="fecha" id="fecha" value="<?php echo $campo["fecha"]; ?>" /></td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align: center;">
                            <input type="submit" name="enviar" value="Editar noticia"/>
                            <input type="hidden" value="<?php echo $id; ?>" name="id" />
                        </td>
                    </tr>
                </table>
            </form>
        </section>
        <?php include("piepag.php"); ?>
    </div>
</body>
</html>