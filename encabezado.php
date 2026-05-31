<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Plato Compartido</title>
	<link rel="stylesheet" href="<?php echo RUTA; ?>/css/estilos.css">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;600&family=Open+Sans:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>
<header>
	<div class="contenedor">
		<div class="logo izquierda">
			<a href="<?php echo RUTA; ?>/index.php">🍽 Plato <span>Compartido</span></a>
		</div>
		<div class="derecha">
			<nav class="menu">
				<ul>
					<li><a href="<?php echo RUTA; ?>/index.php">Inicio</a></li>
					<li><a href="<?php echo RUTA; ?>/donaciones.php">Donaciones</a></li>
					<li><a href="<?php echo RUTA; ?>/centros.php">Centros de Apoyo</a></li>
					<li><a href="<?php echo RUTA; ?>/donar.php" class="nav-donar">Quiero Donar</a></li>
					<?php if (!empty($_SESSION['id_donador'])): ?>
						<li><a href="<?php echo RUTA; ?>/mi_cuenta.php"><i class="fa fa-user"></i> <?php echo $_SESSION['nombre_donador']; ?></a></li>
						<li><a href="<?php echo RUTA; ?>/salir_donador.php">Salir</a></li>
					<?php else: ?>
						<li><a href="<?php echo RUTA; ?>/registrarse.php">Registrarse</a></li>
						<li><a href="<?php echo RUTA; ?>/acceder.php">Acceder <i class="fa fa-user"></i></a></li>
					<?php endif; ?>
				</ul>
			</nav>
		</div>
	</div>
</header>
