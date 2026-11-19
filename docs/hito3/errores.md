Errores corregidos

Durante el desarrollo se encontraron algunos problemas en las rutas y archivos del proyecto.

Error al abrir la edicion de un producto

Al ingresar a una direccion incorrecta aparecia un error 404. Se corrigio usando la ruta correspondiente para mostrar el formulario de edicion.

Error de metodo no permitido

Algunas rutas no aceptaban el metodo HTTP utilizado. Se separaron las rutas para mostrar el formulario, actualizar y eliminar productos.

Problemas en las rutas del perfil

Algunas pruebas del perfil devolvian error 404 porque faltaban rutas. Se agregaron las rutas necesarias y se vincularon con el controlador correspondiente.

Problema con la etiqueta PHP

Se encontro un problema relacionado con el inicio de un archivo PHP. Se corrigio colocando la etiqueta de apertura al comienzo del archivo.

Despues de los cambios se ejecuto nuevamente la suite automatizada y se registraron 25 pruebas aprobadas.
