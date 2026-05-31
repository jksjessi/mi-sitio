<?php
require '../admin/config.php';
require '../funciones.php';
verificar_sesion_admin();
$conexion  = conectar($configuracion_bd);
$id_centro = $_SESSION['id_centro'];
$exito = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_donacion'], $_POST['estado'])) {
	if (in_array($_POST['estado'], ['pendiente', 'entregada'])) {
		actualizar_estado_donacion($conexion, $_POST['id_donacion'], $_POST['estado'], $id_centro);
		$exito = 'Estado actualizado correctamente.';
	}
}
$donaciones = obtener_donaciones($conexion, 0, $id_centro);
require 'encabezado_panel.php';
?>
<div class="contenedor">
	<div class="seccion" style="margin-top:30px;">
		<h2>Donaciones de mi Centro</h2>
		<?php if ($exito): ?><div class="alerta-exito"><i class="fa fa-check-circle"></i> <?php echo $exito; ?></div><?php endif; ?>
		<?php if ($donaciones): ?>
		<table class="tabla">
			<thead><tr><th>#</th><th>Donador</th><th>Categoría</th><th>Cantidad</th><th>Descripción</th><th>Fecha</th><th>Estado</th><th>Acción</th></tr></thead>
			<tbody>
				<?php foreach($donaciones as $don): ?>
				<tr>
					<td><?php echo $don['id_donacion']; ?></td>
					<td><?php echo $don['donador'] ?: 'Anónimo'; ?></td>
					<td><?php echo $don['nombre_categoria']; ?></td>
					<td><?php echo $don['cantidad']; ?> kg</td>
					<td class="desc-corta"><?php echo $don['descripcion'] ?: '—'; ?></td>
					<td><?php echo formatear_fecha($don['fecha']); ?></td>
					<td><span class="badge <?php echo $don['estado']; ?>"><?php echo ucfirst($don['estado']); ?></span></td>
					<td>
						<form method="POST">
							<input type="hidden" name="id_donacion" value="<?php echo $don['id_donacion']; ?>">
							<?php if ($don['estado'] === 'pendiente'): ?>
								<input type="hidden" name="estado" value="entregada">
								<button type="submit" class="btn btn-sm">Marcar entregada</button>
							<?php else: ?>
								<input type="hidden" name="estado" value="pendiente">
								<button type="submit" class="btn btn-sm btn-gris">Marcar pendiente</button>
							<?php endif; ?>
						</form>
					</td>
				</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<?php else: ?><p>No hay donaciones para tu centro todavía.</p><?php endif; ?>
	</div>
</div>
<?php require '../pie.php'; ?>
