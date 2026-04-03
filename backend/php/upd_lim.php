<?php 

if(isset($_POST['upd_lim']))
{

    $idhab=$_POST['lcha'];
  
        // Consulta para obtener el número de habitación correspondiente al id
        $statement1 = $connect->prepare("SELECT numiha FROM habitaciones WHERE idhab = :idhab LIMIT 1;");
        $statement1->bindParam(':idhab', $idhab, PDO::PARAM_INT); // Prevenir inyecciones SQL
        $statement1->execute();
        
        $habitacion = $statement1->fetch(PDO::FETCH_ASSOC); // Obtener los datos de la habitación
        if ($habitacion) {
            $numero_Habitacion = $habitacion['numiha']; // Asignar el número de habitación a la variable
        } else {
            // Si no se encuentra la habitación, puedes hacer algo (como un mensaje de error)
            $numero_Habitacion = null;
        }

        $statement2 = $connect->prepare("UPDATE habitaciones SET estadha='1' WHERE idhab= $idhab LIMIT 1;");
    
   
        $inserted = $statement2->execute(); 
       

        if($inserted>0){
            include 'mensajeWhatsapp.php';
            

    echo '<script type="text/javascript">
swal("Listo!", "Se limpio el cuarto correctamente", "success").then(function() {
            window.location = "../recepcion/mostrar.php";
        });
        </script>';
}
else{
    

 echo '<script type="text/javascript">
swal("Error!", "No se pueden agregar datos,  comuníquese con el administrador ", "error").then(function() {
            window.location = "../recepcion/mostrar.php";
        });
        </script>';

print_r($sql->errorInfo()); 
}
  

    }


?>



