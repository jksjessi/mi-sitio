<?php
require 'admin/config.php';
require 'funciones.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['id_donador'])) { header('Location: ' . RUTA . '/mi_cuenta.php'); exit; }
if (!empty($_SESSION['id_usuario'])) { header('Location: ' . RUTA . '/panel/inicio.php'); exit; }
$conexion = conectar($configuracion_bd);
$error = '';
$para_donar = isset($_GET['para']) && $_GET['para'] === 'donar';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$correo     = limpiar($_POST['correo'] ?? '');
	$contrasena = $_POST['contrasena'] ?? '';
	if (empty($correo) || empty($contrasena)) {
		$error = 'Por favor llena todos los campos.';
	} else {
		$donador = login_donador($conexion, $correo, $contrasena);
		if ($donador) {
			$_SESSION['id_donador']     = $donador['id_donador'];
			$_SESSION['nombre_donador'] = $donador['nombre'];
			$_SESSION['correo_donador'] = $donador['correo'];
			header('Location: ' . RUTA . '/donar.php'); exit;
		}
		$admin = login_admin($conexion, $correo, $contrasena);
		if ($admin) {
			$_SESSION['id_usuario']    = $admin['id_usuario'];
			$_SESSION['id_centro']     = $admin['id_centro'];
			$_SESSION['nombre_centro'] = $admin['nombre_centro'];
			header('Location: ' . RUTA . '/panel/inicio.php'); exit;
		}
		$error = 'Correo o contraseña incorrectos.';
	}
}
require 'encabezado.php';
?>
<div class="contenedor">
	<div class="seccion">
		<h2>Acceder</h2>
		<div class="formulario-login">

			<?php if ($para_donar): ?>
			<div class="alerta-exito" style="background:#fff8e1;border-color:#D4761A;color:#7a4a00;">
				<i class="fa fa-lock"></i> <strong>Necesitas una cuenta para donar.</strong><br>
				Accede con tu cuenta o <a href="<?php echo RUTA; ?>/registrarse.php"><strong>regístrate gratis</strong></a> en un momento.
			</div>
			<?php endif; ?>

			<?php if ($error): ?>
			<div class="alerta-error"><i class="fa fa-exclamation-circle"></i> <?php echo $error; ?></div>
			<?php endif; ?>

			<form method="POST">
				<div class="campo">
					<label>Correo electrónico</label>
					<input type="email" name="correo" placeholder="correo@ejemplo.com" value="<?php echo isset($_POST['correo']) ? limpiar($_POST['correo']) : ''; ?>" required>
				</div>
				<div class="campo">
					<label>Contraseña</label>
					<input type="password" name="contrasena" placeholder="••••••••" required>
				</div>
				<button type="submit" class="btn" style="width:100%;text-align:center;">Entrar <i class="fa fa-sign-in"></i></button>
			</form>
			<p style="margin-top:16px;font-size:13px;color:#888;">¿No tienes cuenta? <a href="<?php echo RUTA; ?>/registrarse.php">Regístrate como donador</a></p>
		</div>
	</div>
</div>
<?php require 'pie.php'; ?>
