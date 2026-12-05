<?php
require_once("conexion.php");

$resultado = $conexion->query("select * from productos order by id_producto asc");
$productos = [];
if ($resultado) {
    while ($fila = $resultado->fetch_assoc()) {
        $productos[] = $fila;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dulce Tentación</title>
    <link rel="stylesheet" href="css/estiloPanaderia.css" />
    <script src="js/funciones.js" defer></script>
</head>
<body>
    <header id="inicio">
        <h1>Dulce Tentación</h1>
        <p>El sabor que alegra tu día</p>
        <button id="btnBienvenida" onclick="mensajeBienvenida()">Conócenos</button>
    </header>

    <nav>
        <a href="#inicio">Inicio</a>
        <a href="#productos">Productos</a>
        <a href="#nosotros">Nosotros</a>
        <a href="#contacto">Contacto</a>
        <a href="login.php">Login</a>
    </nav>

    <main>
        <section id="nosotros">
            <h2>Nosotros</h2>
            <p>Somos una panadería dedicada a elaborar pan y donas frescas todos los días.</p>
        </section>

        <section id="productos">
            <h2>Nuestros productos</h2>
            <div class="galeria">
                <?php foreach ($productos as $prod): ?>
                    <article class="producto">
                        <img src="img/<?php echo htmlspecialchars($prod["imagen"]); ?>"
                             alt="<?php echo htmlspecialchars($prod["nombre"]); ?>"
                             onclick="ampliarImagen(this)" />
                        <h3><?php echo htmlspecialchars($prod["nombre"]); ?></h3>
                        <p><?php echo htmlspecialchars($prod["descripcion"]); ?></p>
                        <button onclick="seleccionarProducto('<?php echo htmlspecialchars($prod["nombre"], ENT_QUOTES); ?>')">Seleccionar</button>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <div id="visor" onclick="cerrarImagen()">
            <span class="cerrar">×</span>
            <img id="imagen-ampliada" alt="Imagen ampliada" />
        </div>

        <section id="elaboracion">
            <h2>Proceso de elaboración</h2>
            <ol>
                <li>Preparar los ingredientes</li>
                <li>Mezclar y amasar</li>
                <li>Dejar reposar la masa</li>
                <li>Hornear el producto</li>
                <li>Empacar y exhibir</li>
            </ol>
        </section>

        <section id="inventario">
            <h2>Productos disponibles</h2>
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Existencias</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productos as $prod): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($prod["nombre"]); ?></td>
                            <td>$<?php echo number_format($prod["precio"], 2); ?></td>
                            <td><?php echo (int) $prod["cantidad"]; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <section id="pedido">
            <h2>Realiza tu pedido</h2>
            <form id="formPedido">
                <label for="nombre">Nombre del cliente:</label>
                <input type="text" id="nombre" required />
                <label for="correo">Correo electrónico:</label>
                <input type="email" id="correo" required />
                <label for="producto">Selecciona un producto:</label>
                <select id="producto">
                    <?php foreach ($productos as $prod): ?>
                        <option value="<?php echo htmlspecialchars($prod["nombre"]); ?>">
                            <?php echo htmlspecialchars($prod["nombre"]); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <label for="cantidad">Cantidad:</label>
                <input type="number" id="cantidad" min="1" required />
                <label for="comentarios">Comentarios:</label>
                <textarea id="comentarios"></textarea>
                <button type="submit">Enviar pedido</button>
            </form>
        </section>

        <section id="contacto">
            <h2>Contáctanos</h2>
            <p>Teléfono: 443 123 4567</p>
            <p>Horario: Lunes a sábado de 8:00 a 20:00 horas.</p>
        </section>
    </main>

    <footer>
        <p>2026 Dulce Tentación</p>
        <p>Contacto: dulcetentacion@gmail.com</p>
    </footer>
</body>
</html>