<?php
require '../admin/config.php';
require '../funciones.php';
verificar_sesion_admin();
$conexion  = conectar($configuracion_bd);
$id_centro = $_SESSION['id_centro'];
$total_donaciones    = $conexion->query("SELECT COUNT(*) as t FROM donacion WHERE id_centro = $id_centro")->fetch()['t'];
$total_pendientes    = $conexion->query("SELECT COUNT(*) as t FROM donacion WHERE id_centro = $id_centro AND estado = 'pendiente'")->fetch()['t'];
$total_entregadas    = $conexion->query("SELECT COUNT(*) as t FROM donacion WHERE id_centro = $id_centro AND estado = 'entregada'")->fetch()['t'];
$total_beneficiarios = $conexion->query("SELECT COUNT(*) as t FROM beneficiario WHERE id_centro = $id_centro")->fetch()['t'];
$donaciones_recientes = obtener_donaciones($conexion, 5, $id_centro);
require 'encabezado_panel.php';
?>
<div class="contenedor">
	<div class="estadisticas" style="margin-top:30px;">
		<h2>Bienvenido, <?php echo $_SESSION['nombre_centro']; ?></h2>
		<div class="stats-grid">
			<div class="stat-card"><div class="icono">📦</div><div class="numero"><?php echo $total_donaciones; ?></div><div class="etiqueta">Total Donaciones</div></div>
			<div class="stat-card"><div class="icono">⏳</div><div class="numero naranja"><?php echo $total_pendientes; ?></div><div class="etiqueta">Pendientes</div></div>
			<div class="stat-card"><div class="icono">✅</div><div class="numero"><?php echo $total_entregadas; ?></div><div class="etiqueta">Entregadas</div></div>
			<div class="stat-card"><div class="icono">👨‍👩‍👧</div><div class="numero"><?php echo $total_beneficiarios; ?></div><div class="etiqueta">Beneficiarios</div></div>
		</div>
	</div>
	<div class="seccion">
		<h2>Donaciones Recientes</h2>
		<?php if ($donaciones_recientes): ?>
		<table class="tabla">
			<thead><tr><th>#</th><th>Donador</th><th>Categoría</th><th>Cantidad</th><th>Fecha</th><th>Estado</th></tr></thead>
			<tbody>
				<?php foreach($donaciones_recientes as $don): ?>
				<tr>
					<td><?php echo $don['id_donacion']; ?></td>
					<td><?php echo $don['donador'] ?: 'Anónimo'; ?></td>
					<td><?php echo $don['nombre_categoria']; ?></td>
					<td><?php echo $don['cantidad']; ?> kg</td>
					<td><?php echo formatear_fecha($don['fecha']); ?></td>
					<td><span class="badge <?php echo $don['estado']; ?>"><?php echo ucfirst($don['estado']); ?></span></td>
				</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<?php else: ?><p>No hay donaciones todavía.</p><?php endif; ?>
		<p style="margin-top:16px;"><a href="<?php echo RUTA; ?>/panel/donaciones.php" class="btn btn-sm">Ver todas</a></p>
	</div>
</div>
<?php require '../pie.php'; ?>
