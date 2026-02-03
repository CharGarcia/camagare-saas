	<!-- Modal -->
	<div class="modal fade" data-backdrop="static" id="nuevoCliente" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title" id="titleModalCliente"></h4>
				</div>
				<div class="modal-body">
					<form class="form-horizontal" method="post" id="guardar_cliente" name="guardar_cliente">
						<input type="hidden" id="id_cliente" name="id_cliente">

						<div role="tabcliente">
							<!-- Nav tabs -->
							<ul class="nav nav-tabs" role="tablist">
								<li role="cliente" class="active"><a href="#generalCliente" aria-controls="generalCliente" role="tab" data-toggle="tab">General</a></li>
								<li role="cliente"><a href="#adicionalesCliente" aria-controls="adicionalesCliente" role="tab" data-toggle="tab">Adicionales</a></li>
							</ul>
							<!-- Tab panes -->
							<div class="tab-content">
								<div role="tabcliente" class="tab-pane active" id="generalCliente">
									<div class="panel panel-default">
										<div class="modal-body">
											<div class="form-group">
												<div class="col-sm-6">
													<div class="input-group">
														<span class="input-group-addon"><b>Tipo id</b></span>
														<?php $conexion = conenta_login();
														$ruc_empresa = $_SESSION['ruc_empresa'];
														?>
														<select class="form-control" id="tipo_id" name="tipo_id" required>
															<?php
															$sql = "SELECT * FROM iden_comprador ;";
															$respuesta = mysqli_query($conexion, $sql);
															while ($datos_comprador = mysqli_fetch_assoc($respuesta)) {
															?>
																<option value="<?php echo $datos_comprador['codigo'] ?>"><?php echo $datos_comprador['nombre'] ?></option>
															<?php
															}
															?>
														</select>
													</div>
												</div>
												<div class="col-sm-6">
													<div class="input-group">
														<span class="input-group-addon"><b>Ruc/cedula</b></span>
														<input type="text" class="form-control" title="Número de documento" oninput="validarInputRUC(this)" onkeyup="info_contribuyente();" id="ruc" name="ruc" required>
													</div>
												</div>
											</div>
											<div class="form-group">
												<div class="col-sm-12">
													<div class="input-group">
														<span class="input-group-addon"><b>Nombre</b></span>
														<input type="text" class="form-control" title="Nombre del cliente" id="nombre_cliente" name="nombre_cliente" required>
													</div>
												</div>
											</div>
											<div class="form-group">
												<div class="col-sm-12">
													<div class="input-group">
														<span class="input-group-addon"><b>Email</b></span>
														<input type="text" class="form-control" title="Correo del cliente" id="email" name="email">
														<span class="input-group-addon"><a href="#" data-toggle="tooltip" data-placement="top" title="Puede agregar varios correos separados por coma y espacio"><span class="glyphicon glyphicon-question-sign"></span></a></span>
													</div>
												</div>
											</div>
											<div class="form-group">
												<div class="col-sm-12">
													<div class="input-group">
														<span class="input-group-addon"><b>Dirección</b></span>
														<input type="text" class="form-control" title="Dirección del cliente" id="direccion" name="direccion" maxlength="255" required>
													</div>
												</div>
											</div>
											<div class="form-group">
												<div class="col-sm-6">
													<div class="input-group">
														<span class="input-group-addon"><b>Teléfono</b></span>
														<input type="text" class="form-control" title="Teléfono del cliente" id="telefono" name="telefono">
													</div>
												</div>
												<div class="col-sm-6">
													<div class="input-group">
														<span class="input-group-addon"><b>Días crédito</b></span>
														<input type="number" class="form-control text-left" title="Días para ventas a crédito" id="plazo" name="plazo" value="1">
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div role="tabcliente" class="tab-pane" id="adicionalesCliente">
									<div class="panel panel-default">
										<div class="modal-body">
											<div class="form-group">
												<div class="col-sm-6">
													<div class="input-group">
														<span class="input-group-addon"><b>Provincia</b></span>
														<select class="form-control" id="provincia" name="provincia">
															<?php
															$sql_provincia = mysqli_query($conexion, "SELECT * FROM provincia order by nombre asc");
															?>
															<option value="">Seleccione</option>
															<?php
															while ($pro = mysqli_fetch_assoc($sql_provincia)) {
															?>
																<option value="<?php echo $pro['codigo']; ?>"><?php echo $pro['nombre']; ?> </option>
															<?php
															}
															?>
														</select>
													</div>
												</div>
												<div class="col-sm-6">
													<div class="input-group">
														<span class="input-group-addon"><b>Ciudad</b></span>
														<select class="form-control" id="ciudad" name="ciudad">
															<option value="">Seleccione</option>
														</select>
													</div>
												</div>
											</div>
											<div class="form-group">
												<div class="col-sm-7">
													<div class="input-group">
														<span class="input-group-addon"><b>Vendedor</b></span>
														<select class="form-control" id="id_vendedor" name="id_vendedor">
															<?php
															$sql = mysqli_query($conexion, "SELECT * FROM vendedores WHERE ruc_empresa ='" . $ruc_empresa . "' order by nombre asc");
															?>
															<option value="">Seleccione</option>
															<?php
															while ($p = mysqli_fetch_assoc($sql)) {
															?>
																<option value="<?php echo $p['id_vendedor']; ?>"><?php echo $p['nombre']; ?> </option>
															<?php
															}
															?>
														</select>
													</div>
												</div>
												<div class="col-sm-5">
													<div class="input-group">
														<span class="input-group-addon"><b>Status</b></span>
														<select class="form-control" title="Status" name="status" id="status">
															<option value="1" selected>Activo</option>
															<option value="2">Inactivo</option>
														</select>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
				</div>
				<div class="modal-footer">
					<span id="resultados_info_sri"></span>
					<span id="resultados_ajax_guarda_cliente"></span>
					<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
					<button type="button" class="btn btn-primary" onclick="guarda_cliente();" id="btnActionFormCliente"><span id="btnTextCliente"></span></button>
				</div>
				</form>
			</div>
		</div>
	</div>
	<script src="../js/jquery.maskedinput.js" type="text/javascript"></script>
	<script>
		//jQuery(function($) {
		//	$("#telefono").mask("9999999999");
		//});

		function validarInputRUC(input) {
			// Patrón que permite solo números y letras
			var patron = /^[0-9a-zA-Z]+$/;
			// Verificar si el valor del input coincide con el patrón
			if (!patron.test(input.value)) {
				$.notify('Por favor, ingrese solo números y letras.', 'error');
				input.value = ''; // Limpiar el valor del input si no cumple con el patrón
			}
		}

		function info_contribuyente() {
			var ruc = document.getElementById('ruc').value;
			var tipo_id = document.getElementById('tipo_id').value;
			if ((tipo_id == '05' && ruc.length == 10) || (tipo_id == '04' && ruc.length == 13)) {
				$.ajax({
					type: "POST",
					url: "../clases/info_ruc_sri.php?action=info_ruc",
					data: "numero=" + ruc,
					beforeSend: function(objeto) {
						$("#resultados_info_sri").html('Cargando...');
					},
					success: function(datos) {
						$.each(datos, function(i, item) {
							$("#nombre_cliente").val(item.nombre);
							$("#direccion").val(item.direccion);
							$("#provincia").val(item.codigo_provincia);
							$.post('../paginas/select_ciudad.php', {
								codigo_provincia: item.codigo_provincia
							}).done(function(respuesta) {
								$('#ciudad').html(respuesta);
								$("#ciudad").val(item.codigo_ciudad);
							});
							$("#email").val(item.email);
							$("#telefono").val(item.telefono);
						});
						$("#resultados_info_sri").html('');
					}
				});
			}
		}

		function guarda_cliente() {
			$('#btnTextCliente').attr("disabled", true);
			var id_cliente = $("#id_cliente").val();
			var tipo_id = $("#tipo_id").val();
			var email = $("#email").val();
			var direccion = $("#direccion").val();
			var telefono = $("#telefono").val();
			var plazo = $("#plazo").val();
			var provincia = $("#provincia").val();
			var ciudad = $("#ciudad").val();
			var ruc = $("#ruc").val();
			var nombre = $("#nombre_cliente").val();
			var status = $("#status").val();
			var id_vendedor = $("#id_vendedor").val();

			$.ajax({
				type: "POST",
				url: "../ajax/clientes.php?action=guardar_cliente",
				data: "id_cliente=" + id_cliente + "&tipo_id=" + tipo_id +
					"&email=" + email + "&direccion=" + encodeURIComponent(direccion) +
					"&telefono=" + telefono + "&plazo=" +
					plazo + "&provincia=" + provincia + "&ciudad=" +
					ciudad + "&ruc=" + ruc + "&nombre=" + encodeURIComponent(nombre) + "&status=" + status + "&id_vendedor=" + id_vendedor,
				beforeSend: function(objeto) {
					$("#resultados_ajax_guarda_cliente").html("Guardando...");
				},
				success: function(datos) {
					$("#resultados_ajax_guarda_cliente").html(datos);
					$('#btnTextCliente').attr("disabled", false);
				}
			});
			event.preventDefault();
		}


		//cada vez que cambie la provincia trae las ciudades
		$('#provincia').change(function() {
			var provincia = $("#provincia").val();
			$.post('../paginas/select_ciudad.php', {
				codigo_provincia: provincia
			}).done(function(respuesta) {
				$('#ciudad').html(respuesta);
				$("#ciudad").val(ciudad);
			});
		});
	</script>