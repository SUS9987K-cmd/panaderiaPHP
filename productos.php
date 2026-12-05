<?php
require_once("encabezado.php");
require_once("conexion.php");

function subirImagen($archivo) {
    if (!isset($archivo) || $archivo["error"] !== UPLOAD_ERR_OK) {
        return false;
    }

    $extensiones = ["jpg", "jpeg", "png"];
    $extension = strtolower(pathinfo($archivo["name"], PATHINFO_EXTENSION));

    if (!in_array($extension, $extensiones)) {
        return false;
    }

    $tipo = mime_content_type($archivo["tmp_name"]);
    $tiposPermitidos = ["image/jpeg", "image/png"];

    if (!in_array($tipo, $tiposPermitidos)) {
        return false;
    }

    $nombreImagen = uniqid("producto_") . "." . $extension;
    $destino = "img/" . $nombreImagen;

    if (move_uploaded_file($archivo["tmp_name"], $destino)) {
        return $nombreImagen;
    }

    return false;
}

$mensaje = "";
$error = "";
$productoEditar = null;

if (isset($_GET["editar"])) {
    $idEditar = intval($_GET["editar"]);
    $stmt = $conexion->prepare("select * from productos where id_producto = ?");
    $stmt->bind_param("i", $idEditar);
    $stmt->execute();
    $resEdit = $stmt->get_result();
    $productoEditar = $resEdit->fetch_assoc();
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion"]) && $_POST["accion"] === "agregar") {
    $nombre = trim($_POST["nombre"]);
    $descripcion = trim($_POST["descripcion"]);
    $precio = floatval($_POST["precio"]);
    $cantidad = intval($_POST["cantidad"]);

    $nombreImagen = subirImagen($_FILES["imagen"]);
    if ($nombreImagen === false) {
        $error = "Formato de imagen no permitido (solo JPG, JPEG o PNG).";
    } else {
        $stmt = $conexion->prepare("insert into productos (nombre, descripcion, precio, cantidad, imagen) values (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdis", $nombre, $descripcion, $precio, $cantidad, $nombreImagen);
        if ($stmt->execute()) {
            $mensaje = "Producto agregado correctamente.";
        }
        $stmt->close();
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion"]) && $_POST["accion"] === "actualizar") {
    $id_producto = intval($_POST["id_producto"]);
    $nombre = trim($_POST["nombre"]);
    $descripcion = trim($_POST["descripcion"]);
    $precio = floatval($_POST["precio"]);
    $cantidad = intval($_POST["cantidad"]);
    $nombreImagen = $_POST["imagen_actual"];
    $imagenValida = true;

    if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] !== UPLOAD_ERR_NO_FILE) {
        $nuevaImagen = subirImagen($_FILES["imagen"]);
        if ($nuevaImagen === false) {
            $error = "Formato de imagen no permitido (solo JPG, JPEG o PNG).";
            $imagenValida = false;
        } else {
            $nombreImagen = $nuevaImagen;
        }
    }

    if ($imagenValida) {
        $stmt = $conexion->prepare("update productos set nombre = ?, descripcion = ?, precio = ?, cantidad = ?, imagen = ? where id_producto = ?");
        $stmt->bind_param("ssdisi", $nombre, $descripcion, $precio, $cantidad, $nombreImagen, $id_producto);
        if ($stmt->execute()) {
            $mensaje = "Producto actualizado correctamente.";
        }
        $stmt->close();
    }
}

$resultado = $conexion->query("select * from productos order by id_producto desc");
?>

<h2>Gestión de Productos</h2>

<?php if ($mensaje !== ""): ?>
    <p style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; font-weight: bold;">
        <?php echo $mensaje; ?>
    </p>
<?php endif; ?>

<?php if ($error !== ""): ?>
    <p style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; font-weight: bold;">
        <?php echo $error; ?>
    </p>
<?php endif; ?>

<form action="productos.php" method="post" enctype="multipart/form-data">
    <h3><?php echo $productoEditar ? "Editar Producto" : "Nuevo Producto"; ?></h3>
    <input type="hidden" name="accion" value="<?php echo $productoEditar ? "actualizar" : "agregar"; ?>">
    
    <?php if ($productoEditar): ?>
        <input type="hidden" name="id_producto" value="<?php echo $productoEditar["id_producto"]; ?>">
        <input type="hidden" name="imagen_actual" value="<?php echo htmlspecialchars($productoEditar["imagen"]); ?>">
    <?php endif; ?>
    
    <label for="nombre">Nombre del pan:</label>
    <input type="text" id="nombre" name="nombre" value="<?php echo $productoEditar ? htmlspecialchars($productoEditar["nombre"]) : ""; ?>" required>
    
    <label for="descripcion">Descripción:</label>
    <textarea id="descripcion" name="descripcion" required><?php echo $productoEditar ? htmlspecialchars($productoEditar["descripcion"]) : ""; ?></textarea>
    
    <label for="precio">Precio ($):</label>
    <input type="number" id="precio" name="precio" step="0.01" min="0" value="<?php echo $productoEditar ? $productoEditar["precio"] : ""; ?>" required>
    
    <label for="cantidad">Existencias (cantidad):</label>
    <input type="number" id="cantidad" name="cantidad" min="0" value="<?php echo $productoEditar ? $productoEditar["cantidad"] : ""; ?>" required>
    
    <label for="imagen">Imagen del producto <?php echo $productoEditar ? "(opcional, deja vacío para mantener la actual):" : ":"; ?></label>
    <input type="file" id="imagen" name="imagen" accept="image/*" <?php echo $productoEditar ? "" : "required"; ?>>
    
    <button type="submit"><?php echo $productoEditar ? "Actualizar Producto" : "Guardar Producto"; ?></button>
    <?php if ($productoEditar): ?>
        <a href="productos.php" style="display: inline-block; margin-top: 10px; margin-left: 10px; color: #663300; text-decoration: none; font-weight: bold;">Cancelar</a>
    <?php endif; ?>
</form>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Imagen</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($fila = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?php echo $fila["id_producto"]; ?></td>
                <td>
                    <img src="img/<?php echo htmlspecialchars($fila["imagen"]); ?>" alt="<?php echo htmlspecialchars($fila["nombre"]); ?>" style="width: 60px; height: 45px; object-fit: cover; border-radius: 5px;">
                </td>
                <td><?php echo htmlspecialchars($fila["nombre"]); ?></td>
                <td><?php echo htmlspecialchars($fila["descripcion"]); ?></td>
                <td>$<?php echo number_format($fila["precio"], 2); ?></td>
                <td><?php echo $fila["cantidad"]; ?></td>
                <td style="white-space: nowrap;">
                    <a href="productos.php?editar=<?php echo $fila["id_producto"]; ?>" 
                       style="display: inline-block; background-color: #d35400; color: white; padding: 6px 10px; text-decoration: none; border-radius: 4px; font-size: 13px; margin: 2px;">
                        Editar
                    </a>
                    <a href="eliminar_producto.php?id=<?php echo $fila["id_producto"]; ?>" 
                       onclick="return confirm('¿Seguro que deseas eliminar este producto?');"
                       style="display: inline-block; background-color: #c0392b; color: white; padding: 6px 10px; text-decoration: none; border-radius: 4px; font-size: 13px; margin: 2px;">
                        Eliminar
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php
require_once("pie.php");
?>