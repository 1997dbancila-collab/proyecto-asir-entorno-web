# Webs 2 · App de gestión de profesores con Power Apps

Aplicación de **Microsoft Power Apps** para que el administrador gestione el alta de profesores, como alternativa sin código a los formularios PHP de Webs 1.

## Pantallas

1. **Inicio**: galería con la foto, el DNI, el nombre y los apellidos de cada profesor, con barra de búsqueda que filtra la lista y botón para dar de alta.
2. **Alta de profesor**: formulario conectado a la tabla de profesores; los campos con * son obligatorios. Botones *Crear* y *Volver*.
3. **Datos del profesor**: ficha en modo lectura, con opciones para editar o eliminar.

## Tabla de datos

| Columna | Obligatoria |
| --- | --- |
| DNI (identificador) | Sí |
| Nombre | Sí |
| Apellidos | Sí |
| TipoEstudios | Sí |
| Estudios | Sí |
| SegTipoEstudios | No |
| SegEstudios | No |
| Foto | Sí |

## Funciones de Power Fx utilizadas

- `Filter` para la barra de búsqueda de la galería.
- `ViewForm` + `Navigate` para abrir la ficha de un profesor en modo lectura.
- `ResetForm` + `Navigate` para empezar un alta nueva.
- `SubmitForm` para guardar un alta o una edición.
- `EditForm` para pasar la ficha a modo edición, y eliminación del registro seleccionado.
