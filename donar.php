<?php
require 'admin/config.php';
require 'funciones.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['id_donador'])) {
	header('Location: ' . RUTA . '/acceder.php?para=donar'); exit;
}
$conexion   = conectar($configuracion_bd);
$categorias = obtener_categorias($conexion);
$centros    = obtener_centros($conexion);
$exito      = false;
$errores    = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$cantidad     = limpiar($_POST['cantidad'] ?? '');
	$descripcion  = limpiar($_POST['descripcion'] ?? '');
	$id_categoria = limpiar($_POST['id_categoria'] ?? '');
	$id_centro    = limpiar($_POST['id_centro'] ?? '');
	if (empty($cantidad) || !is_numeric($cantidad) || $cantidad <= 0) $errores[] = 'Ingresa una cantidad válida.';
	if (empty($id_categoria)) $errores[] = 'Selecciona una categoría.';
	if (empty($id_centro))    $errores[] = 'Selecciona un centro de apoyo.';
	if (empty($errores)) {
		registrar_donacion($conexion, $_SESSION['id_donador'], $cantidad, $descripcion, $id_categoria, $id_centro);
		$exito = true;
	}
}
require 'encabezado.php';
?>
<div class="contenedor">
	<div class="seccion">
		<h2>Registrar Donación</h2>
		<?php if (!empty($_GET['bienvenido'])): ?>
		<div class="alerta-exito"><i class="fa fa-check-circle"></i> ¡Bienvenido, <?php echo $_SESSION['nombre_donador']; ?>! Tu cuenta fue creada. Ahora registra tu primera donación.</div>
		<?php endif; ?>
		<?php if ($exito): ?>
		<div class="alerta-exito"><i class="fa fa-check-circle"></i> ¡Gracias por tu donación! El centro de apoyo se pondrá en contacto contigo pronto.</div>
		<?php endif; ?>
		<?php if ($errores): ?>
		<div class="alerta-error"><ul><?php foreach($errores as $e): ?><li><i class="fa fa-exclamation-circle"></i> <?php echo $e; ?></li><?php endforeach; ?></ul></div>
		<?php endif; ?>
		<div class="formulario-donar">
			<div class="donando-como">
				<div class="donando-avatar"><i class="fa fa-user"></i></div>
				<div class="donando-info">
					<span class="donando-label">Donando como</span>
					<strong><?php echo $_SESSION['nombre_donador']; ?></strong>
					<span><?php echo $_SESSION['correo_donador']; ?></span>
				</div>
				<a href="<?php echo RUTA; ?>/salir_donador.php" class="btn btn-sm btn-gris"><i class="fa fa-sign-out"></i> Salir</a>
			</div>
			<form method="POST">
				<h3 class="form-subtitulo">Datos de la donación</h3>
				<div class="campos-grid">
					<div class="campo">
						<label>Cantidad (kg) *</label>
						<input type="number" name="cantidad" placeholder="Ej: 5.5" step="0.1" min="0.1" value="<?php echo $_POST['cantidad'] ?? ''; ?>">
					</div>
					<div class="campo">
						<label>Categoría de alimento *</label>
						<select name="id_categoria">
							<option value="">-- Selecciona --</option>
							<?php foreach($categorias as $cat): ?>
							<option value="<?php echo $cat['id_categoria']; ?>" <?php echo (isset($_POST['id_categoria']) && $_POST['id_categoria'] == $cat['id_categoria']) ? 'selected' : ''; ?>>
								<?php echo $cat['nombre_categoria']; ?>
							</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="campo">
						<label>Centro de apoyo *</label>
						<select name="id_centro">
							<option value="">-- Selecciona --</option>
							<?php foreach($centros as $cen): ?>
							<option value="<?php echo $cen['id_centro']; ?>" <?php echo (isset($_POST['id_centro']) && $_POST['id_centro'] == $cen['id_centro']) ? 'selected' : ''; ?>>
								<?php echo $cen['nombre']; ?>
							</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="campo campo-completo">
						<label>Descripción del alimento</label>
						<textarea name="descripcion" placeholder="Ej: Verduras frescas del día, tomate y chile..."><?php echo $_POST['descripcion'] ?? ''; ?></textarea>
					</div>
				</div>
				<button type="submit" class="btn">Registrar Donación <i class="fa fa-heart"></i></button>
			</form>
		</div>
	</div>
</div>
<?php require 'pie.php'; ?>
