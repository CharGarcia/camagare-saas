<html lang="es">

<head>
	<title>Menú || CaMaGaRe</title>
	<link rel="shortcut icon" type="image/png" href="../image/logofinal.png" />
	<!--<script src="../js/menu_responsive.js"></script>-->
	<?php include_once("../head.php"); ?>
</head>
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include("../conexiones/conectalogin.php");
$conexion = conenta_login(); //para que helpers ya no pida conexion de nuevo
include_once("../helpers/helpers.php");
ini_set('date.timezone', 'America/Guayaquil');

if (isset($_POST['id_usuario']) && isset($_POST['id_empresa']) && isset($_POST['ruc_empresa'])) {
	@session_start();
	$_SESSION['id_usuario'] = $_POST['id_usuario'];
	$_SESSION['id_empresa'] = $_POST['id_empresa'];
	$_SESSION['ruc_empresa'] = $_POST['ruc_empresa'];
	$id_usuario = $_SESSION['id_usuario'];
	$id_empresa = $_SESSION['id_empresa'];
	$ruc_empresa = $_SESSION['ruc_empresa'];
}

if (isset($id_usuario) && isset($id_empresa) && isset($ruc_empresa)) {
	//para nombre de empresa
	$sql_nombre_empresa = mysqli_query($conexion, "SELECT * FROM empresas WHERE id = '" . $id_empresa . "' ;");
	$nombre_empresa = mysqli_fetch_array($sql_nombre_empresa);
	$nombre_compania = $nombre_empresa['nombre_comercial'];
	//para nombre de usuario
	$sql_usuario = mysqli_query($conexion, "SELECT * FROM usuarios WHERE id = '" . $id_usuario . "' ;");
	$nombre_usuario = mysqli_fetch_array($sql_usuario);
	$nombre_usuario = $nombre_usuario['nombre'];

	//para limpiar los temporales de ese usuario
	$delete_factura_tmp = mysqli_query($conexion, "DELETE FROM factura_tmp WHERE id_usuario = '" . $id_usuario . "' and ruc_empresa = '" . $ruc_empresa . "'");
	$delete_adicional_tmp = mysqli_query($conexion, "DELETE FROM adicional_tmp WHERE id_usuario = '" . $id_usuario . "'");
	//$delete_propina_tasa_tmp = mysqli_query($conexion, "DELETE FROM propina_tasa_tmp WHERE id_usuario = '" . $id_usuario . "'");
	//$delete_forma_pago_tmp = mysqli_query($conexion, "DELETE FROM forma_pago_tmp WHERE id_usuario = '" . $id_usuario . "'");
	$delete_ingresos_egresos_tmp = mysqli_query($conexion, "DELETE FROM ingresos_egresos_tmp WHERE id_usuario = '" . $id_usuario . "'");
	$delete_asientos_automaticos_tmp = mysqli_query($conexion, "DELETE FROM asientos_automaticos_tmp WHERE ruc_empresa = '" . $ruc_empresa . "'");
	$delete_balances_tmp = mysqli_query($conexion, "DELETE FROM balances_tmp WHERE id_usuario = '" . $id_usuario . "'");
	$delete_compra_tmp = mysqli_query($conexion, "DELETE FROM compra_tmp WHERE id_usuario = '" . $id_usuario . "'");
	//$delete_contabilizar_tmp = mysqli_query($conexion, "DELETE FROM contabilizar_documentos_tmp WHERE ruc_empresa = '" . $ruc_empresa . "'");
	$delete_diario_tmp = mysqli_query($conexion, "DELETE FROM detalle_diario_tmp WHERE id_usuario = '" . $id_usuario . "'");
	$delete_existencias_inventario_tmp = mysqli_query($conexion, "DELETE FROM existencias_inventario_tmp WHERE id_usuario = '" . $id_usuario . "'");
	//$delete_propina_tasa_tmp = mysqli_query($conexion, "DELETE FROM propina_tasa_tmp WHERE id_usuario = '" . $id_usuario . "'");
	$delete_retencion_tmp = mysqli_query($conexion, "DELETE FROM retencion_tmp WHERE id_usuario = '" . $id_usuario . "'");
	$aviso_a_mostrar = array();
	//avisos a todas las empresas
	$sql_avisos_camagare_todos = "SELECT * FROM avisos_camagare WHERE ruc_empresa='9999999999999'";
	$result_avisos_camagare_todos = $conexion->query($sql_avisos_camagare_todos);
	while ($row_avisos_camagare_todos = mysqli_fetch_array($result_avisos_camagare_todos)) {
		$aviso_todas_empresas = $row_avisos_camagare_todos['detalle_aviso'];
		$aviso_a_mostrar[] = "<b><FONT COLOR='yellow'>Aviso:</FONT></b> " . $aviso_todas_empresas . ". ";
	}

	//para mostrar la caducidad de la firma electronica 
	$sql_vencimiento_firma = "SELECT * FROM config_electronicos as con INNER JOIN empresas as emp ON emp.ruc=con.ruc_empresa WHERE mid(con.ruc_empresa,1,10)='" . substr($ruc_empresa, 0, 10) . "' and emp.estado='1' and fecha_fin_firma > 0";
	$vencimiento = $conexion->query($sql_vencimiento_firma);
	$mensaje_vencimiento = mysqli_fetch_array($vencimiento);
	$fecha_vencimiento_firma = isset($mensaje_vencimiento['fecha_fin_firma']) ? $mensaje_vencimiento['fecha_fin_firma'] : "";

	$fecha_hoy = date_create(date("Y-m-d H:i:s"));
	$fecha_vencimiento = date_create($fecha_vencimiento_firma);
	$diferencia_dias = date_diff($fecha_hoy, $fecha_vencimiento);
	$dias_restantes = $diferencia_dias->format('%a');

	if (!empty($fecha_vencimiento_firma && $dias_restantes < 15 && $fecha_vencimiento > $fecha_hoy)) {
		$aviso_a_mostrar[] = "<b><FONT COLOR='yellow'>Atención:</FONT></b> La firma electrónica se caduca en " . $diferencia_dias->format('%a días');
	}
	if (!empty($fecha_vencimiento_firma &&  $fecha_hoy > $fecha_vencimiento)) {
		$aviso_a_mostrar[] = "<FONT COLOR='yellow'>Urgente:</FONT> La firma electrónica se caducó hace " . $diferencia_dias->format('%a días');
	}

	//para mostrar las tareas pendientes por hacer 
	$sql_tarea_vencidas = mysqli_query($conexion, "SELECT count(id_obligacion) as obligaciones FROM tareas_por_hacer as tar INNER JOIN obligaciones_empresas as obli ON obli.id=tar.id_obligacion 
    INNER JOIN empresas as emp ON emp.id=tar.id_empresa INNER JOIN usuarios_tareas as usu_tar ON usu_tar.id_tarea=tar.id 
	WHERE usu_tar.id_usuario='" . $id_usuario . "' and tar.status = '1' 
	 and tar.id_empresa='" . $id_empresa . "' and tar.fecha_a_realizar <= CURDATE() ");
	$query_tarea =  mysqli_fetch_array($sql_tarea_vencidas);
	$total_tareas = $query_tarea['obligaciones'];
	if ($total_tareas > 0) {
		$aviso_a_mostrar[] = "<FONT COLOR='yellow'> Urgente:</FONT> Tiene " . $total_tareas . " tarea(s) vencida(s) por realizar, " . '<a href="../paginas/tareas_por_hacer.php"><FONT COLOR="orange">  Click aqui para ver </FONT></a>';
	}

	$sql_tarea_por_hacer = mysqli_query($conexion, "SELECT count(id_obligacion) as obligaciones FROM tareas_por_hacer as tar INNER JOIN obligaciones_empresas as obli ON obli.id=tar.id_obligacion 
    INNER JOIN empresas as emp ON emp.id=tar.id_empresa INNER JOIN usuarios_tareas as usu_tar ON usu_tar.id_tarea=tar.id 
	WHERE usu_tar.id_usuario='" . $id_usuario . "' and tar.status = '1' 
	 and tar.id_empresa='" . $id_empresa . "' AND tar.fecha_a_realizar BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 10 DAY) ");
	$query_tarea =  mysqli_fetch_array($sql_tarea_por_hacer); //and tar.fecha_a_realizar <= CURDATE()
	$total_tareas = $query_tarea['obligaciones'];
	if ($total_tareas > 0) {
		$aviso_a_mostrar[] = "<FONT COLOR='yellow'> Importante:</FONT> Tiene " . $total_tareas . " tarea(s) por realizar, " . '<a href="../paginas/tareas_por_hacer.php"><FONT COLOR="orange">  Click aqui para ver </FONT></a>';
	}

?>

	<body style="background: url('../image/logo.jpg'); background-size: 200px 200px; background-repeat: no-repeat ; background-position: center; background-color: hsla(146, 38%, 33%, 0.67);  background-attachment: fixed; padding: 2px;">
		<!-- class="navbar navbar-default sidebar" -->
		<nav id="barra_menu" class="navbar navbar-default navbar-fixed-top" role="navigation">
			<li class="list-group-item active" style="font-family:Arial; font-size:12px; padding:0px; opacity:0.8; ">
				<div class="row">
					<div class="col-xs-3 text-left">
						<span class="glyphicon glyphicon-briefcase"></span> <?php echo ucwords(strtolower($nombre_compania)) ?>
					</div>
					<div class="col-xs-4 text-center">
						<span>
							<marquee><?php foreach ($aviso_a_mostrar as $aviso) {
											echo $aviso;
										} ?></marquee>
						</span>
					</div>
					<div class="col-xs-2 text-right" style="height: 10px;">
						<marquee>
							<span id="pedidos_pendientes"></span><span id="documentos_pendientes"></span><span id="documentos_enviando"></span>
						</marquee>
					</div>
					<div class="col-xs-3 text-right">
						<span class="glyphicon glyphicon-user"></span> <?php echo ucwords(strtolower($nombre_usuario)) ?>
					</div>
				</div>
			</li>
			<div class="container-fluid">
				<div class="navbar-header">
					<Button type="button" class="navbar-toggle btn btn-default btn-lg btn-block" data-toggle="collapse" data-target="#bs-sidebar-navbar-collapse-1"><span class="glyphicon glyphicon-list-alt"></span><b> Menú</b></button>
				</div>
				<div class="collapse navbar-collapse" id="bs-sidebar-navbar-collapse-1" style="font-family: sans-serif; font-size:13px; padding: 0px; overflow-x: hidden;">
					<ul class="nav navbar-nav" style="margin-bottom: -6px; margin-top: -6px; margin-left: 5px;">
						<li><a href="/sistema/index.php?menu" title="Menú inicial" style="color: green;" onmouseover="this.style.color='blue';" onmouseout="this.style.color='green';"><span class="glyphicon glyphicon-home"></span> Inicio</a></li>
						<?php
						// para cargar los modulos and mod_menu.id_modulo !='132'
						$sql_modulos = mysqli_query($conexion, "SELECT * FROM modulos_asignados as mod_asi INNER JOIN modulos_menu as mod_menu 
					ON mod_menu.id_modulo = mod_asi.id_modulo LEFT JOIN iconos_bootstrap as ico_boo ON ico_boo.id_icono=mod_menu.id_icono 
					WHERE mod_asi.id_usuario = '" . $id_usuario . "' and mod_asi.id_empresa = '" . $id_empresa . "'  
					group by mod_asi.id_modulo order by mod_menu.nombre_modulo asc;");
						while ($datos_modulos = mysqli_fetch_array($sql_modulos)) {
							$nombre_modulo = $datos_modulos['nombre_modulo'];
							$icono_modulo = $datos_modulos['nombre_icono'];
							$id_modulo = $datos_modulos['id_modulo'];
						?>
							<li class="dropdown">
								<a href="#" class="dropdown-toggle" id="menu_principal" style="border-radius: 2px;" data-toggle="dropdown" onmouseover="this.style.color='blue';" onmouseout="this.style.color='';"><span class="<?php echo  $icono_modulo ?>"></span> <?php echo  $nombre_modulo; ?> <span class="caret"></span></a>
								<ul role="menu" class="dropdown-menu scrollable-menu" style="width: 250px; padding: 0px; border-radius: 2px; margin-top: -6px; text-align:left; height: auto; max-height: 300px; overflow-x: hidden;">
									<?php
									//para los submodulos				
									$submodulos = mysqli_query($conexion, "SELECT * FROM submodulos_menu as sub 
									INNER JOIN modulos_asignados as mod_asi ON mod_asi.id_submodulo=sub.id_submodulo
									LEFT JOIN iconos_bootstrap as ico ON ico.id_icono=sub.id_icono
									WHERE mod_asi.id_usuario = '" . $id_usuario . "' 
									and mod_asi.id_empresa = '" . $id_empresa . "' 
									and mod_asi.id_modulo = '" . $id_modulo . "' and sub.status='1'  order by sub.nombre_submodulo asc ");
									while ($row_submodulos = mysqli_fetch_assoc($submodulos)) {
										$nombre_sudmodulo = $row_submodulos['nombre_submodulo'];
										$ruta_sudmodulo = $row_submodulos['ruta'];
										$icono_sudmodulo = $row_submodulos['nombre_icono'];
									?>
										<li><a href="<?php echo $ruta_sudmodulo ?>" onmouseover="this.style.color='blue';" onmouseout="this.style.color='';" id="sub_menu_principal" class="dropdown-item" style="border-radius: 1px; opacity:0.9; padding: 5px;"><span class="<?php echo $icono_sudmodulo ?>"></span> <?php echo $nombre_sudmodulo ?></a></li>
									<?php
									}
									?>
								</ul>
							</li>
						<?php
						}
						?>
						<li><a href="../includes/logout.php" title="Cerrar sesión" style="color: red;" onmouseover="this.style.color='blue';" onmouseout="this.style.color='red';"><span class="glyphicon glyphicon-off"></span> Salir </a></li>
					</ul>
				</div>
			</div>
		</nav>
		<div id="pantalla"></div>
		<link rel="stylesheet" href="../css/jquery-ui.css">
		<script src="../js/jquery-ui.js"></script>
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.0/jquery-confirm.min.css">
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.0/jquery-confirm.min.js"></script>
		<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
		<script src="../js/notify.js"></script>
	</body>
<?php
} else {
	header('Location: ../includes/login.php');
	exit;
}
?>

</html>
<style>
	.fixedHeight {
		padding: 1px;
		max-height: 200px;
		overflow: auto;
	}
</style>
<script type="text/javascript">
	$(document).ready(function() {
		actualizarAvisosPedidos();
		mostrarAvisoMora();
		actualizarDocumentosPendientes();
		actualizarDocumentosEnviando();
	});

	//para mostrar los avisos de pedidos
	function actualizarAvisosPedidos() {
		$.ajax({
			url: '../ajax/pedidos.php?action=muestra_pedidos_pendientes',
			success: function(response) {
				$('#pedidos_pendientes').html(response);
			}
		});
	}

	//para mostrar los avisos de facturas enviando
	function actualizarDocumentosPendientes() {
		$.ajax({
			url: '../ajax/facturas.php?action=muestra_facturas_pendientes',
			success: function(response) {
				$('#documentos_pendientes').html(response);
			}
		});
	}

	function actualizarDocumentosEnviando() {
		$.ajax({
			url: '../ajax/facturas.php?action=muestra_facturas_enviando',
			success: function(response) {
				$('#documentos_enviando').html(response);
			}
		});
	}

	function mostrarAvisoMora() {
		$.ajax({
			url: '../ajax/mora_empresa.php?action=muestra_mora_empresa',
			success: function(response) {
				if (response) {
					$.notify(response, {
						className: "warn", // Clase CSS para la notificación
						position: "botton right" // Posición de la notificación
					});
				}
			}
		});
	}

	//para ver que tipo de pantalla es y dependiendo de eso se hace el espacio entre el menu y los modulos
	var alto_barra_menu = $("#barra_menu").height();
	$('#pantalla').html('<li class="list-group-item active" style="height:' + alto_barra_menu + 'px; opacity:0"></li>');
	$(document).ready(function() {
		// Muestra y oculta los menús al pasar el mouse por arriba
		$('ul li:has(ul)').hover(
			function(e) {
				$(this).find('ul').css({
					display: "block"
				});

			},
			function(e) {
				$(this).find('ul').css({
					display: "none"
				});
			}
		);
	});


	function renewSession() {
		$.ajax({
			url: '../paginas/renew_sesion.php', // Archivo PHP que renovará la sesión
			method: 'GET',
			success: function(response) {
				// Manejar la respuesta del servidor (puede no ser necesaria)
				console.log(response);
			},
			error: function(error) {
				console.error('Error al renovar la sesión:', error);
			}
		});
	}

	setInterval(actualizarAvisosPedidos, 60000); //60000 para mostrar los pedidos cada minuto
	setInterval(actualizarDocumentosPendientes, 6000); //60000 para mostrar las facturas pendientes de enviar al sri
	setInterval(actualizarDocumentosEnviando, 6000); //60000 para mostrar las facturas pendientes de enviar al sri
	setInterval(mostrarAvisoMora, 30000); //3000 para mostrar los avisos de mora cada medio minuto
	setInterval(renewSession, 300000); // 300000 para reactivar la sesion cada 5 minutos
</script>