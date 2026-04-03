<?php
session_start();

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 2) {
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
    <link rel="stylesheet" href="../../backend/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../backend/fonts/style.css">
    <link rel="stylesheet" href="../../backend/css/main.css">
    <link rel="stylesheet" href="../../backend/vendor/datatables/dataTables.bs4.css" />
    <link rel="stylesheet" href="../../backend/vendor/datatables/dataTables.bs4-custom.css" />
    <link href="../../backend/vendor/datatables/buttons.bs.css" rel="stylesheet" />
</head>
<body>
    <div id="loading-wrapper">
        <div class="spinner-border" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>

    <div class="page-wrapper">
        <nav id="sidebar" class="sidebar-wrapper">
            <div class="sidebar-brand">
                <a href="../administrador/escritorio.php" class="logo">
                    <img src="../../backend/img/logo-costa.svg" alt="Hotel mi cielo" />
                </a>
            </div>
            <div class="sidebar-content">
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
            </div>
        </nav>

        <div class="page-content">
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
                                        <h5><?php echo $_SESSION['nombre']; ?></h5>
                                        <p>Cliente</p>
                                    </div>
                                    <a href="../perfil/mostrar.php"><i class="icon-user1"></i> Mi Perfil</a>
                                    <a href="../cuenta/mostrar.php"><i class="icon-settings1"></i> Configuración de la cuenta</a>
                                    <a href="../pages-logout.php"><i class="icon-log-out1"></i> Salir</a>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </header>

            <div class="page-header">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">Home</li>
                    <li class="breadcrumb-item active">Reservaciones</li>
                </ol>
            </div>

            <div class="main-container">
                <div class="row gutters">
                    <?php 


                    require '../../backend/config/Conexion.php';
                    $id = $_GET['id'];
                    $sentencia = $connect->prepare("SELECT habitaciones.idhab, habitaciones.numiha, habitaciones.detaha, habitaciones.precha, pisos.nompis, hcate.nomhc FROM habitaciones INNER JOIN pisos ON habitaciones.idps = pisos.idps INNER JOIN hcate ON habitaciones.idhc = hcate.idhc WHERE idhab = ?");
                    $sentencia->execute([$id]);

                    $data = $sentencia->fetchAll(PDO::FETCH_OBJ);
                    ?>

                    <?php if ($data): ?>
                        <?php foreach ($data as $d): ?>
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
                                <div class="card-body">
                                    <form method="POST" action="" enctype="multipart/form-data" autocomplete="off">
                                        <div class="row gutters">
                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                                <div class="form-group">
                                                    <label for="dni">DNI</label>
                                                    <select class="form-control" name="rxdoc" required>
                                                        <option>Seleccione</option>
                                                    </select>
                                                    <input type="hidden" name="rxha" value="<?php echo $d->idhab; ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label for="nombre">Nombre</label>
                                                    <select class="form-control" id="docname" disabled>
                                                        <option>Seleccione</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                                <div class="form-group">
                                                    <label for="fechaEntrada">Fecha entrada</label>
                                                    <input type="text" class="form-control" name="rxent" value="<?php echo date('Y-m-d'); ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label for="fechaSalida">Fecha salida</label>
                                                    <input type="date" class="form-control" name="rxsal" required>
                                                </div>
                                                <div class="form-group">
                                                    <label for="precio">Precio</label>
                                                    <input type="text" class="form-control" value="<?php echo $d->precha; ?>" readonly>
                                                </div>
                                            </div>
                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                                <div class="form-group">
                                                    <label for="observaciones">Observaciones</label>
                                                    <textarea class="form-control" name="rxobs" rows="3"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                                <div class="text-right">
                                                    <button type="submit" class="btn btn-secondary">Cancelar</button>
                                                    <button type="submit" name="insertar" class="btn btn-primary">Guardar</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="alert alert-warning">No hay datos disponibles</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="../../backend/js/jquery.min.js"></script>
    <script src="../../backend/js/bootstrap.bundle.min.js"></script>
    <script src="../../backend/js/moment.js"></script>
    <script src="../../backend/js/main.js"></script>
</body>
</html>
