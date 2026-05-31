<?php
require 'admin/config.php';
require 'funciones.php';
$conexion = conectar($configuracion_bd);
$centros  = obtener_centros($conexion);
require 'encabezado.php';
?>
<div class="contenedor">
	<div class="seccion">
		<h2>Centros de Apoyo</h2>
		<div class="centros-lista">
			<?php if ($centros): foreach($centros as $centro): ?>
			<div class="centro-card">
				<h3>🏠 <?php echo $centro['nombre']; ?></h3>
				<?php if(!empty($centro['direccion'])): ?>
				<p><i class="fa fa-map-marker"></i> <?php echo $centro['direccion']; ?></p>
				<?php endif; ?>
				<?php if(!empty($centro['telefono'])): ?>
				<p><i class="fa fa-phone"></i> <?php echo $centro['telefono']; ?></p>
				<?php endif; ?>
			</div>
			<?php endforeach; else: ?>
				<p>No hay centros registrados.</p>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php require 'pie.php'; ?>
