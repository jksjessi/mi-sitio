<?php

function conectar($configuracion_bd) {
	try {
		$conexion = new PDO(
			'mysql:host=localhost;dbname=' . $configuracion_bd['basedatos'],
			$configuracion_bd['usuario'],
			$configuracion_bd['contrasena']
		);
		$conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		return $conexion;
	} catch (PDOException $e) {
		return false;
	}
}

function limpiar($dato) {
	return htmlspecialchars(stripslashes(trim($dato)));
}

function contar($conexion, $tabla) {
	$r = $conexion->query("SELECT COUNT(*) as total FROM $tabla");
	return $r->fetch()['total'];
}

function obtener_donaciones($conexion, $limite = 0, $id_centro = null, $id_donador = null) {
	$sql = "
		SELECT d.id_donacion, d.cantidad, d.descripcion, d.fecha, d.estado,
		       don.nombre AS donador,
		       cat.nombre_categoria,
		       cen.nombre AS centro
		FROM donacion d
		LEFT JOIN donador don ON d.id_donador = don.id_donador
		LEFT JOIN categoria_alimento cat ON d.id_categoria = cat.id_categoria
		LEFT JOIN centro_apoyo cen ON d.id_centro = cen.id_centro
		WHERE 1=1
	";
	if ($id_centro)  $sql .= " AND d.id_centro = "  . intval($id_centro);
	if ($id_donador) $sql .= " AND d.id_donador = " . intval($id_donador);
	$sql .= " ORDER BY d.fecha DESC";
	if ($limite > 0) $sql .= " LIMIT $limite";
	$stmt = $conexion->prepare($sql);
	$stmt->execute();
	return $stmt->fetchAll();
}

function obtener_centros($conexion) {
	$stmt = $conexion->query("SELECT * FROM centro_apoyo ORDER BY nombre");
	return $stmt->fetchAll();
}

function obtener_categorias($conexion) {
	$stmt = $conexion->query("SELECT * FROM categoria_alimento ORDER BY nombre_categoria");
	return $stmt->fetchAll();
}

function obtener_beneficiarios($conexion, $id_centro) {
	$stmt = $conexion->prepare("SELECT * FROM beneficiario WHERE id_centro = ? ORDER BY nombre");
	$stmt->execute([intval($id_centro)]);
	return $stmt->fetchAll();
}

function registrar_donador($conexion, $nombre, $correo, $telefono, $direccion) {
	$stmt = $conexion->prepare("INSERT INTO donador (nombre, correo, telefono, direccion) VALUES (?, ?, ?, ?)");
	$stmt->execute([$nombre, $correo, $telefono, $direccion]);
	return $conexion->lastInsertId();
}

function registrar_cuenta_donador($conexion, $correo, $contrasena, $nombre, $telefono, $direccion) {
	$stmt = $conexion->prepare("SELECT id_cuenta FROM cuenta_donador WHERE correo = ?");
	$stmt->execute([$correo]);
	if ($stmt->fetch()) return false;
	$id_donador = registrar_donador($conexion, $nombre, $correo, $telefono, $direccion);
	$stmt = $conexion->prepare("INSERT INTO cuenta_donador (correo, contrasena, id_donador) VALUES (?, MD5(?), ?)");
	$stmt->execute([$correo, $contrasena, $id_donador]);
	return $id_donador;
}

function login_donador($conexion, $correo, $contrasena) {
	$stmt = $conexion->prepare("
		SELECT cd.*, d.nombre, d.telefono, d.direccion
		FROM cuenta_donador cd
		JOIN donador d ON cd.id_donador = d.id_donador
		WHERE cd.correo = ? AND cd.contrasena = MD5(?)
	");
	$stmt->execute([trim($correo), $contrasena]);
	return $stmt->fetch();
}

function login_admin($conexion, $correo, $contrasena) {
	$stmt = $conexion->prepare("
		SELECT u.*, c.nombre AS nombre_centro
		FROM usuario u
		JOIN centro_apoyo c ON u.id_centro = c.id_centro
		WHERE u.correo = ? AND u.contrasena = MD5(?)
	");
	$stmt->execute([trim($correo), $contrasena]);
	return $stmt->fetch();
}

function registrar_donacion($conexion, $id_donador, $cantidad, $descripcion, $id_categoria, $id_centro) {
	$stmt = $conexion->prepare("INSERT INTO donacion (cantidad, descripcion, fecha, estado, id_donador, id_categoria, id_centro) VALUES (?, ?, NOW(), 'pendiente', ?, ?, ?)");
	$stmt->execute([$cantidad, $descripcion, $id_donador, $id_categoria, $id_centro]);
	return true;
}

function registrar_beneficiario($conexion, $nombre, $telefono, $direccion, $id_centro) {
	$stmt = $conexion->prepare("INSERT INTO beneficiario (nombre, telefono, direccion, id_centro) VALUES (?, ?, ?, ?)");
	$stmt->execute([$nombre, $telefono, $direccion, $id_centro]);
	return true;
}

function actualizar_estado_donacion($conexion, $id_donacion, $estado, $id_centro) {
	$stmt = $conexion->prepare("UPDATE donacion SET estado = ? WHERE id_donacion = ? AND id_centro = ?");
	$stmt->execute([$estado, intval($id_donacion), intval($id_centro)]);
	return true;
}

function eliminar_beneficiario($conexion, $id_beneficiario, $id_centro) {
	$stmt = $conexion->prepare("DELETE FROM beneficiario WHERE id_beneficiario = ? AND id_centro = ?");
	$stmt->execute([intval($id_beneficiario), intval($id_centro)]);
	return true;
}

function verificar_sesion_admin() {
	if (session_status() === PHP_SESSION_NONE) session_start();
	if (empty($_SESSION['id_usuario'])) {
		header('Location: ' . RUTA . '/acceder.php');
		exit;
	}
}

function verificar_sesion_donador() {
	if (session_status() === PHP_SESSION_NONE) session_start();
	if (empty($_SESSION['id_donador'])) {
		header('Location: ' . RUTA . '/acceder.php');
		exit;
	}
}

function formatear_fecha($fecha) {
	$timestamp = strtotime($fecha);
	$meses = ['Enero','Febrero','Marzo','Abril','Mayo','Junio',
	          'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
	return date('d', $timestamp) . ' de ' . $meses[date('m', $timestamp) - 1] . ' del ' . date('Y', $timestamp);
}
?>
