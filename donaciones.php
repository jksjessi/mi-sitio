<?php
require 'admin/config.php';
require 'funciones.php';
$conexion   = conectar($configuracion_bd);
$donaciones = obtener_donaciones($conexion);
require 'encabezado.php';
?>
<div class="contenedor">
	<div class="seccion">
		<h2>Todas las Donaciones</h2>
		<div class="donaciones-grid">
			<?php if ($donaciones): foreach($donaciones as $don): ?>
			<div class="donacion-card">
				<?php if(!empty($don['nombre_categoria'])): ?>
				<span class="categoria"><?php echo $don['nombre_categoria']; ?></span>
				<?php endif; ?>
				<h3>Donación #<?php echo $don['id_donacion']; ?></h3>
				<p class="meta">Donador: <span><?php echo $don['donador'] ?: 'Anónimo'; ?></span></p>
				<?php if(!empty($don['centro'])): ?>
				<p class="meta">Centro: <span><?php echo $don['centro']; ?></span></p>
				<?php endif; ?>
				<div class="cantidad"><?php echo $don['cantidad']; ?> kg</div>
				<?php if(!empty($don['descripcion'])): ?>
				<p class="descripcion"><?php echo $don['descripcion']; ?></p>
				<?php endif; ?>
				<p class="fecha"><i class="fa fa-calendar"></i> <?php echo formatear_fecha($don['fecha']); ?></p>
			</div>
			<?php endforeach; else: ?>
				<p>No hay donaciones registradas todavía.</p>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php require 'pie.php'; ?>
