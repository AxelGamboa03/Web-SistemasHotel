<?php
// Aquí puedes agregar cualquier validación adicional si es necesario (por ejemplo, verificar si el pago fue exitoso).

// Mostrar mensaje de éxito.
echo "<script type='text/javascript'>
        alert('¡Pago exitoso!');
        setTimeout(function(){
            window.close(); // Cierra la ventana actual
        }, 100); // Espera 2 segundos antes de cerrar la ventana
      </script>";
?>