<?php
//error_reporting(E_ALL);
//ini_set('display_errors', 1);
include("../conexiones/conectalogin.php");
require_once("../helpers/helpers.php");
require_once("../config/config.php");
$con = conenta_login();
$action = (isset($_REQUEST['action']) && $_REQUEST['action'] != NULL) ? $_REQUEST['action'] : '';

if ($action == 'recuperar_password') {
    $correo_receptor = strtolower($_POST['correo']);
    // comprobar si el usuario existe y si esta activo.
    $sql = mysqli_query($con, "SELECT * FROM usuarios WHERE mail = '" . $correo_receptor . "' and estado = '1'");
    $row_sql = mysqli_fetch_array($sql);
    $id_user = isset($row_sql['id']) ? $row_sql['id'] : 0;
    $nombre = $row_sql['nombre'];
    //actualizar el usuario y agergar un token
    if ($id_user > 0) {
        echo json_encode(['status' => 'success', 'id_user' => $id_user, 'nombre' => $nombre, 'message' => "Se ha enviado un correo a $correo_receptor para restablecer su cuenta."]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'El usuario no esta registrado en el sistema.']);
    }
}


if ($action == 'enviar_correo_recuperar_clave') {
    $correo_receptor = $_GET['correo'];
    $nombre = $_GET['nombre'];
    $id_user = $_GET['id_user'];
    $token = token();

    $sql_update = mysqli_query($con, "UPDATE usuarios SET token ='" . $token . "' WHERE id='" . $id_user . "'");
    $url_recovery = 'https://admin.camagare.com/login/confirmUser/' . $correo_receptor . '/' . $token;
    $data = array(
        'nombre' => $nombre,
        'template' => 'email_cambioPassword',
        'empresa' => "CaMaGaRe",
        'asunto' => "Recuperar cuenta CaMaGaRe",
        'pass' => CORREO_PAST_INFO,
        'emisor' => CORREO_REMITENTE_INFO,
        'port' => CORREO_PORT_INFO,
        'receptor' => $correo_receptor,
        'host' => CORREO_HOST_INFO,
        'url_recovery' => $url_recovery
    );
    if (sendEmail($data)) {
        $query_insert  = mysqli_query($con, "INSERT INTO recuperaciones_clave_usuario(id_user, 
                                                                                nombre, 
                                                                                mail) 
            VALUES('" . $id_user . "','" . $nombre . "', '" . $correo_receptor . "')");
    }
}
