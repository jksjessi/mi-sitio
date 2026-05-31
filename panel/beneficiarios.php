<?php
require '../admin/config.php';
require '../funciones.php';
verificar_sesion_admin();
$conexion  = conectar($configuracion_bd);
$id_centro = $_SESSION['id_centro'];
$exito = ''; $errores = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if ($_POST['accion'] === 'agregar') {
		$nombre    = limpiar($_POST['nombre'] ?? '');
		$telefono  = limpiar($_POST['telefono'] ?? '');
		$direccion = limpiar($_POST['direccion'] ?? '');
		if (empty($nombre)) { $errores[] = 'El nombre es obligatorio.'; }
		else { registrar_beneficiario($conexion, $nombre, $telefono, $direccion, $id_centro); $exito = 'Beneficiario registrado.'; }
	}
	if ($_POST['accion'] === 'eliminar') {
		eliminar_beneficiario($conexion, $_POST['id_beneficiario'], $id_centro);
		$exito = 'Beneficiario eliminado.';
	}
}
$beneficiarios = obtener_beneficiarios($conexion, $id_centro);
require 'encabezado_panel.php';
?>
<div class="contenedor">
	<div class="seccion" style="margin-top:30px;">
		<h2>Beneficiarios de mi Centro</h2>
		<?php if ($exito): ?><div class="alerta-exito"><i class="fa fa-check-circle"></i> <?php echo $exito; ?></div><?php endif; ?>
		<?php if ($errores): ?><div class="alerta-error"><ul><?php foreach($errores as $e): ?><li><?php echo $e; ?></li><?php endforeach; ?></ul></div><?php endif; ?>
		<div class="formulario-donar" style="margin-bottom:30px;">
			<h3 class="form-subtitulo">Agregar Beneficiario</h3>
			<form method="POST">
				<input type="hidden" name="accion" value="agregar">
				<div class="campos-grid">
					<div class="campo"><label>Nombre completo *</label><input type="text" name="nombre" placeholder="Familia Pérez"></div>
					<div class="campo"><label>Teléfono</label><input type="text" name="telefono" placeholder="644 000 0000"></div>
					<div class="campo campo-completo"><label>Dirección</label><input type="text" name="direccion" placeholder="Col. Centro, Obregón"></div>
				</div>
				<button type="submit" class="btn">Agregar <i class="fa fa-plus"></i></button>
			</form>
		</div>
		<?php if ($beneficiarios): ?>
		<table class="tabla">
			<thead><tr><th>#</th><th>Nombre</th><th>Teléfono</th><th>Dirección</th><th>Acción</th></tr></thead>
			<tbody>
				<?php foreach($beneficiarios as $ben): ?>
				<tr>
					<td><?php echo $ben['id_beneficiario']; ?></td>
					<td><?php echo $ben['nombre']; ?></td>
					<td><?php echo $ben['telefono'] ?: '—'; ?></td>
					<td><?php echo $ben['direccion'] ?: '—'; ?></td>
					<td>
						<form method="POST" onsubmit="return confirm('¿Eliminar este beneficiario?')">
							<input type="hidden" name="accion" value="eliminar">
							<input type="hidden" name="id_beneficiario" value="<?php echo $ben['id_beneficiario']; ?>">
							<button type="submit" class="btn btn-sm btn-rojo"><i class="fa fa-trash"></i> Eliminar</button>
						</form>
					</td>
				</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<?php else: ?><p>No hay beneficiarios registrados todavía.</p><?php endif; ?>
	</div>
</div>
<?php require '../pie.php'; ?>
