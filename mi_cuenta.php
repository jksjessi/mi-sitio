<?php
require 'admin/config.php';
require 'funciones.php';
verificar_sesion_donador();
$conexion   = conectar($configuracion_bd);
$id_donador = $_SESSION['id_donador'];
$donaciones = obtener_donaciones($conexion, 0, null, $id_donador);
$entregadas = count(array_filter($donaciones, fn($d) => $d['estado'] === 'entregada'));
$pendientes = count(array_filter($donaciones, fn($d) => $d['estado'] === 'pendiente'));
require 'encabezado.php';
?>
<div class="contenedor">
	<div class="estadisticas" style="margin-top:30px;">
		<h2>Hola, <?php echo $_SESSION['nombre_donador']; ?> 👋</h2>
		<div class="stats-grid">
			<div class="stat-card">
				<div class="icono">📦</div>
				<div class="numero naranja"><?php echo count($donaciones); ?></div>
				<div class="etiqueta">Mis Donaciones</div>
			</div>
			<div class="stat-card">
				<div class="icono">✅</div>
				<div class="numero"><?php echo $entregadas; ?></div>
				<div class="etiqueta">Entregadas</div>
			</div>
			<div class="stat-card">
				<div class="icono">⏳</div>
				<div class="numero"><?php echo $pendientes; ?></div>
				<div class="etiqueta">Pendientes</div>
			</div>
		</div>
	</div>
	<div class="seccion">
		<h2>Mis Donaciones</h2>
		<p style="margin-bottom:20px;"><a href="<?php echo RUTA; ?>/donar.php" class="btn"><i class="fa fa-plus"></i> Nueva donación</a></p>
		<?php if ($donaciones): ?>
		<table class="tabla">
			<thead><tr><th>#</th><th>Categoría</th><th>Cantidad</th><th>Centro</th><th>Descripción</th><th>Fecha</th><th>Estado</th></tr></thead>
			<tbody>
				<?php foreach($donaciones as $don): ?>
				<tr>
					<td><?php echo $don['id_donacion']; ?></td>
					<td><?php echo $don['nombre_categoria']; ?></td>
					<td><?php echo $don['cantidad']; ?> kg</td>
					<td><?php echo $don['centro']; ?></td>
					<td class="desc-corta"><?php echo $don['descripcion'] ?: '—'; ?></td>
					<td><?php echo formatear_fecha($don['fecha']); ?></td>
					<td><span class="badge <?php echo $don['estado']; ?>"><?php echo ucfirst($don['estado']); ?></span></td>
				</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<?php else: ?>
			<p>Todavía no has registrado ninguna donación. <a href="<?php echo RUTA; ?>/donar.php">¡Dona ahora!</a></p>
		<?php endif; ?>
	</div>
</div>
<?php require 'pie.php'; ?>
