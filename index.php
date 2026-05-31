<?php
require 'admin/config.php';
require 'funciones.php';
$conexion = conectar($configuracion_bd);
if (!$conexion) die('Error de conexión.');
$total_donadores  = contar($conexion, 'donador');
$total_donaciones = contar($conexion, 'donacion');
$total_centros    = contar($conexion, 'centro_apoyo');
$donaciones       = obtener_donaciones($conexion, 3);
$centros          = obtener_centros($conexion);
require 'encabezado.php';
?>
<div class="hero">
	<div class="contenedor">
		<h1>Plato <span>Compartido</span></h1>
		<p>Conectamos a donadores con centros de apoyo para reducir el desperdicio de alimentos y llevar comida a quienes más lo necesitan.</p>
		<a href="<?php echo RUTA; ?>/donar.php" class="btn-hero">Quiero Donar</a>
		<a href="<?php echo RUTA; ?>/centros.php" class="btn-hero-outline">Ver Centros de Apoyo</a>
	</div>
</div>
<div class="contenedor">
	<div class="estadisticas">
		<h2>Resumen General</h2>
		<div class="stats-grid">
			<div class="stat-card">
				<div class="icono">🤝</div>
				<div class="numero"><?php echo $total_donadores; ?></div>
				<div class="etiqueta">Donadores Registrados</div>
			</div>
			<div class="stat-card">
				<div class="icono">📦</div>
				<div class="numero naranja"><?php echo $total_donaciones; ?></div>
				<div class="etiqueta">Donaciones Realizadas</div>
			</div>
			<div class="stat-card">
				<div class="icono">🏠</div>
				<div class="numero"><?php echo $total_centros; ?></div>
				<div class="etiqueta">Centros de Apoyo</div>
			</div>
		</div>
	</div>
	<div class="seccion">
		<h2>Donaciones Recientes</h2>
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
				<p>No hay donaciones todavía.</p>
			<?php endif; ?>
		</div>
	</div>
	<?php if($centros): ?>
	<div class="seccion">
		<h2>Centros de Apoyo</h2>
		<div class="centros-lista">
			<?php foreach($centros as $centro): ?>
			<div class="centro-card">
				<h3>🏠 <?php echo $centro['nombre']; ?></h3>
				<?php if(!empty($centro['direccion'])): ?>
				<p><i class="fa fa-map-marker"></i> <?php echo $centro['direccion']; ?></p>
				<?php endif; ?>
				<?php if(!empty($centro['telefono'])): ?>
				<p><i class="fa fa-phone"></i> <?php echo $centro['telefono']; ?></p>
				<?php endif; ?>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php endif; ?>
</div>
<?php require 'pie.php'; ?>
