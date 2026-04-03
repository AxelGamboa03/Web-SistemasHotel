<?php
   session_start();
  
  if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 2){
    header('location: ../login.php');
  }
?>
<!doctype html>
<html lang="es">
	<head> 
		<!-- Required meta tags -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

		<!-- Meta -->
		<meta name="description" content="Hotel Costa del Sol Wyndham">
		<meta name="author" content="Hotel">
		<link rel="shortcut icon" href="../../backend/img/ico.png" />

		<!-- Title -->
		<title>Reservaciones | Hotel "Costa del Sol Wyndham"</title>


		<!-- *************
			************ Common Css Files *************
		************ -->
		<!-- Bootstrap css -->
		<link rel="stylesheet" href="../../backend/css/bootstrap.min.css">
		<!-- Icomoon Font Icons css -->
		<link rel="stylesheet" href="../../backend/fonts/style.css">
		<!-- Main css -->
		<link rel="stylesheet" href="../../backend/css/main.css">

		<!-- Data Tables -->
		<link rel="stylesheet" href="../../backend/vendor/datatables/dataTables.bs4.css" />
		<link rel="stylesheet" href="../../backend/vendor/datatables/dataTables.bs4-custom.css" />
		<link href="../../backend/vendor/datatables/buttons.bs.css" rel="stylesheet" />

	</head>

	<body>

		<!-- Loading starts -->
		<div id="loading-wrapper">
			<div class="spinner-border" role="status">
				<span class="sr-only">Loading...</span>
			</div>
		</div>
		<!-- Loading ends -->


		<!-- Page wrapper start -->
		<div class="page-wrapper">
			
			<!-- Sidebar wrapper start -->
			<nav id="sidebar" class="sidebar-wrapper">
				
				<!-- Sidebar brand start  -->
				<div class="sidebar-brand">
					<a href="../administrador/escritorio.php" class="logo">
						<img src="../../backend/img/logo-costa.svg" alt="Hotel mi cielo" />
					</a>
				</div>
				<!-- Sidebar brand end  -->

				<!-- Sidebar content start -->
				<div class="sidebar-content">

					<!-- sidebar menu start -->
					<div class="sidebar-menu">
						<ul>
						<li class="sidebar-dropdown active">
								<a href="#">
									<i class="icon-calendar"></i>
									<span class="menu-text">Reservas</span>
								</a>
								<div class="sidebar-submenu">
									<ul>
										<li>
											<a href="../recepcion/mostrarCliente.php" class="current-page">Habitaciones</a>
										</li>
									
							
									</ul>
								</div>
							</li>
				



							
						</ul>
					</div>
					<!-- sidebar menu end -->

				</div>
				<!-- Sidebar content end -->
				
			</nav>
			<!-- Sidebar wrapper end -->

			<!-- Page content start  -->
			<div class="page-content">

				<!-- Header start -->
				<header class="header">
					<div class="toggle-btns">
						<a id="toggle-sidebar" href="#">
							<i class="icon-list"></i>
						</a>
						<a id="pin-sidebar" href="#">
							<i class="icon-list"></i>
						</a>
					</div>
					<div class="header-items">
						<!-- Custom search start -->
						<div class="custom-search">
							<input type="text" class="search-query" placeholder="Search here ...">
							<i class="icon-search1"></i>
						</div>
						<!-- Custom search end -->

						<!-- Header actions start -->
						<ul class="header-actions">
							
							<li class="dropdown">
								<a href="#" id="userSettings" class="user-settings" data-toggle="dropdown" aria-haspopup="true">
									<span class="user-name"><?php echo $_SESSION['nombre']; ?></span>
									<span class="avatar">
										<img src="../../backend/img/user24.png" alt="avatar">
										<span class="status busy"></span>
									</span>
								</a>
								<div class="dropdown-menu dropdown-menu-right" aria-labelledby="userSettings">
									<div class="header-profile-actions">
										<div class="header-user-profile">
											<div class="header-user">
												<img src="../../backend/img/user24.png" alt="Admin Template">
											</div>
											<h5>David</h5>
											<p>Cliente</p>
										</div>
										<a href="../perfil/mostrar.php"><i class="icon-user1"></i> Mi Perfil</a>
										<a href="../cuenta/mostrar.php"><i class="icon-settings1"></i> Configuración de la cuenta</a>
										<a href="../pages-logout.php"><i class="icon-log-out1"></i> Salir</a>
									</div>
								</div>
							</li>
						</ul>						
						<!-- Header actions end -->
					</div>
				</header>
				<!-- Header end -->

				
				<!-- Page header start -->
				<div class="page-header">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Home</li>
						<li class="breadcrumb-item active">Reservaciones</li>
					</ol>
				</div>
				<!-- Page header end -->
				<!-- Main container start -->

<div class="main-container">

					<!-- Row start -->
					<div class="row gutters">
						<?php 
require '../../backend/config/Conexion.php';
 $id = $_GET['id'];
 $sentencia = $connect->prepare("SELECT habitaciones.idhab, habitaciones.numiha, habitaciones.detaha, habitaciones.precha, pisos.idps, pisos.nompis, hcate.idhc, hcate.nomhc, habitaciones.estadha FROM habitaciones INNER JOIN pisos ON habitaciones.idps =pisos.idps INNER JOIN hcate ON habitaciones.idhc =hcate.idhc  WHERE idhab= '$id';");
 $sentencia->execute();

$data =  array();
if($sentencia){
  while($r = $sentencia->fetchObject()){
    $data[] = $r;
  }
}
   ?>
   <?php if(count($data)>0):?>
        <?php foreach($data as $d):?>
						<div class="col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12">
							<div class="card h-100">
								<div class="card-body">
									<div class="account-settings">
										<div class="user-profile">
											<div class="user-avatar">
												<img src="../../backend/img/room.svg" alt="Room" />
											</div>
											<h5 class="user-name"><?php echo $d->numiha; ?></h5>
											<h6 class="user-email"><?php echo $d->detaha; ?></h6>
										</div>
										<div class="list-group">
											<a href="#" class="list-group-item"><?php echo $d->nompis; ?></a>
											<a href="#" class="list-group-item"><?php echo $d->nomhc; ?></a>
										</div>
									</div>
								</div>
							</div>
						</div>

						

						<div class="col-xl-9 col-lg-9 col-md-12 col-sm-12 col-12">
							<div class="card h-100">
								<div class="card-header">
									<div class="card-title">Detalle de la reserva</div>
								</div>
								<?php include_once '../../backend/php/add_mdin.php' ?>
								<div class="card-body">
							<form method="POST" action="" enctype="multipart/form-data" autocomplete="off">
									<div class="row gutters">
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="fullName">DNI</label><button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addNewDocument"><i class="icon-plus"></i></button>
												

								<select class="form-control" name="rxdoc" id="doc" required>
									<option>Seleccione</option>
									
								</select>
												<input type="hidden" name="rxha" value="<?php echo $d->idhab; ?>">
											</div>
											<div class="form-group">
												<label for="eMail">Nombre</label>
												
								<select class="form-control"  id="docname" name="nom">
									<option>Seleccione</option>
									
								</select>
											</div>
											<div class="form-group">
												<label for="phone">Apellido</label>
												

								<select class="form-control"  id="doclas" name="ape">
									<option>Seleccione</option>
									
								</select>
									
											
										</div>
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="addRess">Fecha entrada</label>
												<input type="text" class="form-control" name="rxent" value="<?php $fechaActual = date('Y-m-d'); echo $fechaActual;?>">
											</div>
											<div class="form-group">
												<label for="ciTy">Fecha salida</label>
												<input type="date" class="form-control" required name="rxsal">
											</div>
											<div class="form-group">
												<label for="sTate">Precio</label>
												<input type="text" class="form-control" value="<?php echo $d->precha; ?>" readonly>
											</div>


											<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
												<div class="form-group">
													<label for="sTate">Observaciones</label>
													<textarea class="form-control" name="rxobs"  rows="3"></textarea>
													                  
												</div>
											</div>
											
										</div>
										
											<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
												<div class="text-right">
													<!-- Botón que habilitará el botón Guardar -->
													<button type="submit" name="hola" id="enableButton" class="btn btn-secondary">Procesar pago</button>
													
													
													<button type="submit" name="insertar" id="saveButton" class="btn btn-primary" disabled>Guardar</button>
												</div>
											</div>
										

						<script>
							// Seleccionar los botones
							const enableButton = document.getElementById('enableButton');
							const saveButton = document.getElementById('saveButton');

							// Agregar evento de clic para habilitar el botón Guardar
							enableButton.addEventListener('click', () => {
								saveButton.disabled = false; // Habilitar el botón Guardar
								enableButton.disabled = true; // Deshabilitar el botón Habilitar
								window.open('checkout.php', '_blank');
							});
						</script>

										
									</div>
							</form>
								</div>
							</div>
						</div>
						<?php endforeach; ?>
  
    <?php else:?>
      <p class="alert alert-warning">No hay datos</p>
    <?php endif; ?>
					</div>
					<!-- Row end -->

				</div>
			<!-- Page content end -->

		</div>
		<!-- Page wrapper end -->

<!-- MODAL-ELIMINAR -->

		
		<!-- Required jQuery first, then Bootstrap Bundle JS -->
		<script src="../../backend/js/jquery.min.js"></script>
		<script src="../../backend/js/bootstrap.bundle.min.js"></script>
		<script src="../../backend/js/moment.js"></script>


		<!-- Main JS -->
		<script src="../../backend/js/main.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

		<?php include_once 'checkout.php' ?>
		<?php include_once '../../backend/php/add_rcli1.php'?>
		<?php include_once '../../backend/modal/mp.php' ?>
	

		<script src="../../backend/js/documento.js"></script>
		

	</body>
</html>
				