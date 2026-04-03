    <?php 

if(isset($_POST['insertar']))
{

    $idhab=$_POST['rxha'];
    $iddn=$_POST['rxdoc'];
    $feentra=$_POST['rxent'];
    $fesal=$_POST['rxsal'];
    $adel=$_POST['rxade'];
    $observac=$_POST['rxobs'];
    $nombre=$_POST['nom'];
   

    $sqlApellido = "SELECT apec FROM clientes WHERE iddn = '$iddn'";
    $resultApellido = $connect->query($sqlApellido);
    
    
        $row = $resultApellido->fetch(PDO::FETCH_ASSOC);
        $apellido = $row['apec']; // Obtenemos el apellido.

        $sqlNombre = "SELECT nomc FROM clientes WHERE iddn = '$iddn'";
        $resultNombre = $connect->query($sqlNombre);
        
        
            $row = $resultNombre->fetch(PDO::FETCH_ASSOC);;
            $nombre = $row['nomc']; // Obtenemos el apellido.

        $statement = $connect->prepare("INSERT INTO reservar (idhab,iddn,feentra,fesal,adel,state,observac,nombre,apellido) VALUES('$idhab', '$iddn','$feentra','$fesal','$adel','1', '$observac','$nombre','$apellido')");

        


         $statement2 = $connect->prepare("UPDATE habitaciones SET estadha='2' WHERE idhab= $idhab LIMIT 1;");

           //echo "$item";
                //Execute the statement and insert our values.
        $inserted = $statement->execute(); 
        $inserted = $statement2->execute(); 


        if($inserted>0){

    echo '<script type="text/javascript">
swal("¡Registrado!", "Agregado correctamente", "success").then(function() {
            window.location = "../recepcion/mostrarCliente.php";
        });
        </script>';
}
else{
    

 echo '<script type="text/javascript">
swal("Error!", "No se pueden agregar datos,  comuníquese con el administrador ", "error").then(function() {
            window.location = "../recepcion/mostrarCliente.php";
        });
        </script>';

print_r($sql->errorInfo()); 
}
  

    }




?>