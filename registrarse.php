<?php
require 'admin/config.php';
require 'funciones.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['id_donador'])) { header('Location: ' . RUTA . '/mi_cuenta.php'); exit; }
$conexion = conectar($configuracion_bd);
$errores  = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$nombre     = limpiar($_POST['nombre'] ?? '');
	$correo     = limpiar($_POST['correo'] ?? '');
	$telefono   = limpiar($_POST['telefono'] ?? '');
	$direccion  = limpiar($_POST['direccion'] ?? '');
	$contrasena = $_POST['contrasena'] ?? '';
	$confirmar  = $_POST['confirmar'] ?? '';
	if (empty($nombre))                        $errores[] = 'El nombre es obligatorio.';
	if (empty($correo))                        $errores[] = 'El correo es obligatorio.';
	if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) $errores[] = 'El correo no es válido.';
	if (strlen($contrasena) < 6)               $errores[] = 'La contraseña debe tener al menos 6 caracteres.';
	if ($contrasena !== $confirmar)            $errores[] = 'Las contraseñas no coinciden.';
	if (empty($errores)) {
		$resultado = registrar_cuenta_donador($conexion, $correo, $contrasena, $nombre, $telefono, $direccion);
		if ($resultado === false) {
			$errores[] = 'Ese correo ya está registrado. <a href="' . RUTA . '/acceder.php">Accede aquí</a>.';
		} else {
			$_SESSION['id_donador']     = $resultado;
			$_SESSION['nombre_donador'] = $nombre;
			$_SESSION['correo_donador'] = $correo;
			header('Location: ' . RUTA . '/donar.php?bienvenido=1'); exit;
		}
	}
}
require 'encabezado.php';
?>
<div class="contenedor">
	<div class="seccion">
		<h2>Crear Cuenta de Donador</h2>
		<div class="formulario-donar" style="max-width:600px;">
			<?php if ($errores): ?>
			<div class="alerta-error"><ul><?php foreach($errores as $e): ?><li><i class="fa fa-exclamation-circle"></i> <?php echo $e; ?></li><?php endforeach; ?></ul></div>
			<?php endif; ?>
			<form method="POST">
				<h3 class="form-subtitulo">Tus datos</h3>
				<div class="campos-grid">
					<div class="campo">
						<label>Nombre completo *</label>
						<input type="text" name="nombre" placeholder="Juan Pérez" value="<?php echo $_POST['nombre'] ?? ''; ?>">
					</div>
					<div class="campo">
						<label>Correo electrónico *</label>
						<input type="email" name="correo" placeholder="correo@ejemplo.com" value="<?php echo $_POST['correo'] ?? ''; ?>">
					</div>
					<div class="campo">
						<label>Teléfono</label>
						<input type="text" name="telefono" placeholder="644 000 0000" value="<?php echo $_POST['telefono'] ?? ''; ?>">
					</div>
					<div class="campo">
						<label>Dirección</label>
						<input type="text" name="direccion" placeholder="Tu colonia o calle" value="<?php echo $_POST['direccion'] ?? ''; ?>">
					</div>
				</div>
				<h3 class="form-subtitulo">Contraseña</h3>
				<div class="campos-grid">
					<div class="campo">
						<label>Contraseña *</label>
						<input type="password" name="contrasena" placeholder="Mínimo 6 caracteres">
					</div>
					<div class="campo">
						<label>Confirmar contraseña *</label>
						<input type="password" name="confirmar" placeholder="Repite tu contraseña">
					</div>
				</div>
				<button type="submit" class="btn">Crear cuenta <i class="fa fa-check"></i></button>
				<p style="margin-top:16px;font-size:13px;color:#888;">¿Ya tienes cuenta? <a href="<?php echo RUTA; ?>/acceder.php">Accede aquí</a></p>
			</form>
		</div>
	</div>
</div>
<?php require 'pie.php'; ?>
