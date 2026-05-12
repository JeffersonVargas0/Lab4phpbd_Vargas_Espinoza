<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Ingreso de Noticias</title>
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
            <br>
            <form action="agregar.php" method="post">
                <h2>Ingreso de Noticias</h2>
                <table>
                    <tr>
                        <td><label for="titulo">Titulo: </label></td>
                        <td><input type="text" name="titulo" id="titulo" placeholder="Ingresa titulo de la noticia" required size="50" /></td>
                    </tr>
                    <tr>
                        <td><label for="autor">Autor: </label></td>
                        <td><input type="text" name="autor" id="autor" placeholder="Ingrese el autor" required size="35" /></td>
                    </tr>
                    <tr>
                        <td><label for="categoria">Categoria: </label></td>
                        <td>
                            <select name="categoria" id="categoria" required>
                                <option value="">Seleccionar categoría</option>
                                <option value="politica">Política</option>
                                <option value="policial">Policial</option>
                                <option value="tecnologia">Tecnología</option>
                                <option value="social">Social</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="articulo">Articulo:</label></td>
                        <td><textarea name="articulo" id="articulo" cols="70" rows="15" required>Ingrese el contenido de la noticia</textarea></td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align: center;">
                            <input type="submit" name="enviar" value="Enviar noticia"/>
                        </td>
                    </tr>
                </table>
            </form>
        </section>
        <?php include("piepag.php"); ?>
    </div>
</body>
</html>