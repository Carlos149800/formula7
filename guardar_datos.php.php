<?php
// 1. Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "formula medica");

if ($conexion->connect_error) {
    die("❌ Error de conexión: " . $conexion->connect_error);
}

// 2. Capturar los datos del formulario
$plan = $_POST['plan_contratado'];
$nombre = $_POST['nombre'];
$apellido_paterno = $_POST['apellido_paterno'];
$apellido_materno = $_POST['apellido_materno'];
$especialidad = $_POST['especialidad'];
$especialidad_otro = $_POST['especialidad_otro'] ?? null;
$correo = $_POST['nombre_usuario'] . $_POST['dominio'];
$telefono = $_POST['telefono_mensajes'];
$estado = $_POST['estado'];
$municipio = $_POST['municipio'];
$cp = $_POST['cp'];
$fraccionamiento = $_POST['fraccionamiento'];
$fraccionamiento_otro = $_POST['fraccionamiento_otro'] ?? null;
$calle = $_POST['calle'];
$numero_exterior = $_POST['numero_exterior'];
$numero_interior = $_POST['numero_interior'] ?? null;
$cedula = $_POST['cedula_profesional'];
$tipo_personas = $_POST['tipo_personas'];
$servicios = $_POST['servicios_principales'];
$imagen_perfil = null;

// 3. Subir imagen (si hay)
if (isset($_FILES['imagen_perfil_gratuito']) && $_FILES['imagen_perfil_gratuito']['error'] == 0) {
    $ruta_destino = "uploads/";
    if (!is_dir($ruta_destino)) mkdir($ruta_destino, 0777, true);
    $nombre_archivo = uniqid() . "_" . basename($_FILES["imagen_perfil_gratuito"]["name"]);
    $ruta_archivo = $ruta_destino . $nombre_archivo;
    if (move_uploaded_file($_FILES["imagen_perfil_gratuito"]["tmp_name"], $ruta_archivo)) {
        $imagen_perfil = $ruta_archivo;
    }
}

// 4. Datos específicos del plan mejorado
$fecha_consulta = $_POST['fecha_consulta'] ?? null;
$hora_inicio = $_POST['hora_inicio'] ?? null;
$hora_fin = $_POST['hora_fin'] ?? null;
$plan_detalle = $_POST['plan_detalle'] ?? null;
$descuento = $_POST['descuento_asesor'] ?? null;
$pago = $_POST['pago'] ?? [];
$pago_tarjeta = in_array("tarjeta", $pago) ? 1 : 0;
$pago_transferencia = in_array("transferencia", $pago) ? 1 : 0;
$pago_cheque = in_array("cheque", $pago) ? 1 : 0;
$pago_efectivo = in_array("efectivo", $pago) ? 1 : 0;
$facebook = $_POST['facebook'] ?? null;
$web = $_POST['web'] ?? null;
$google_business = isset($_POST['google_business']) ? 1 : 0;
$url_perfil = isset($_POST['url_perfil']) ? 1 : 0;
$firma = $_POST['firma_mejorado_data'] ?? null;

// 5. Insertar en la base de datos
$sql = $conexion->prepare("INSERT INTO usuarios (
    plan_contratado, nombre, apellido_paterno, apellido_materno, especialidad, especialidad_otro,
    correo, telefono_mensajes, estado, municipio, cp, fraccionamiento, fraccionamiento_otro,
    calle, numero_exterior, numero_interior, cedula_profesional, tipo_personas,
    servicios_principales, imagen_perfil, fecha_consulta, hora_inicio, hora_fin,
    plan_detalle, descuento_asesor, pago_tarjeta, pago_transferencia, pago_cheque, pago_efectivo,
    facebook, web, google_business, url_perfil, firma_mejorado_data
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$sql->bind_param("sssssssssssssssssssssssiiiiisssii", 
    $plan, $nombre, $apellido_paterno, $apellido_materno, $especialidad, $especialidad_otro,
    $correo, $telefono, $estado, $municipio, $cp, $fraccionamiento, $fraccionamiento_otro,
    $calle, $numero_exterior, $numero_interior, $cedula, $tipo_personas, $servicios,
    $imagen_perfil, $fecha_consulta, $hora_inicio, $hora_fin, $plan_detalle, $descuento,
    $pago_tarjeta, $pago_transferencia, $pago_cheque, $pago_efectivo,
    $facebook, $web, $google_business, $url_perfil, $firma
);

// 6. Ejecutar
if ($sql->execute()) {
    echo "✅ ¡Datos guardados correctamente!";
} else {
    echo "❌ Error al guardar: " . $sql->error;
}

$sql->close();
$conexion->close();
?>
