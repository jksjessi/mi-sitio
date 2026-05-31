<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Panel — Plato Compartido</title>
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
					<li><a href="<?php echo RUTA; ?>/panel/index.php"><i class="fa fa-home"></i> Panel</a></li>
					<li><a href="<?php echo RUTA; ?>/panel/donaciones.php"><i class="fa fa-box"></i> Donaciones</a></li>
					<li><a href="<?php echo RUTA; ?>/panel/beneficiarios.php"><i class="fa fa-users"></i> Beneficiarios</a></li>
					<li class="sep">| <?php echo $_SESSION['nombre_centro']; ?></li>
					<li><a href="<?php echo RUTA; ?>/panel/salir.php" class="nav-donar"><i class="fa fa-sign-out"></i> Salir</a></li>
				</ul>
			</nav>
		</div>
	</div>
</header>
