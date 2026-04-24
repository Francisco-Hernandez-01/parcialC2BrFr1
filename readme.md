1. ¿Cómo manejan la conexión a la BD y qué pasa si algunos de los datos son incorrectos? Justifiquen la manera de validación de la conexión.
La conexión se realiza mediante PDO (PHP Data Objects) en el archivo conexion.php. Se configuran tres atributos clave:

•	ERRMODE_EXCEPTION: hace que cualquier error SQL lance una excepción, la cual es capturada por un bloque try/catch.
•	FETCH_ASSOC: retorna los resultados como arrays asociativos, más legibles y seguros.
•	EMULATE_PREPARES = false: fuerza el uso real de prepared statements en el servidor MySQL, no simulados por PHP.

Si la conexión falla (servidor apagado, BD inexistente o credenciales incorrectas), el bloque catch (PDOException) detiene la ejecución con die() y muestra un mensaje genérico al usuario, sin exponer detalles técnicos como contraseñas o rutas del servidor.

Para los datos de los formularios, se aplica validación en el servidor antes de ejecutar cualquier consulta: campos obligatorios con empty(), precios con is_numeric(), y cantidades con comparaciones enteras. Todos los valores se insertan mediante prepared statements con parámetros (?), nunca interpolados directamente en el SQL.

Justificación: PDO con prepared statements es el estándar recomendado porque separa los datos del código SQL, eliminando la inyección SQL de raíz, independientemente del valor que ingrese el usuario.

2. ¿Cuál es la diferencia entre $_GET y $_POST en PHP? ¿Cuándo es más apropiado usar cada uno? Da un ejemplo real de tu proyecto.
$_GET envía los datos en la URL (query string), son visibles en la barra del navegador y quedan en el historial. Su uso apropiado es para consultas, filtros o navegación donde la URL puede compartirse o marcarse.

$_POST envía los datos en el cuerpo de la solicitud HTTP, sin que aparezcan en la URL. Es apropiado para formularios que envían datos sensibles o que modifican información en el servidor, ya que evita que los datos queden expuestos y que la acción se repita al recargar la página.

Ejemplo real del proyecto:
•	$_GET se usa para el logout: admin.php?logout=1. Es una acción de navegación simple que no envía datos sensibles y puede ejecutarse desde un enlace.
•	$_POST se usa en todos los formularios: login, agregar plato y registrar pedido. Si el login usara GET, la contraseña quedaría visible en la URL: login.php?username=admin&password=admin123, lo cual es un riesgo de seguridad grave.

3. Tu app va a usarse en una empresa de la zona oriental. ¿Qué riesgos de seguridad identificas en una app web con BD que maneja datos de los usuarios? ¿Cómo los mitigarían?
Se identificaron los siguientes riesgos con sus respectivas mitigaciones:

•	Inyección SQL: si los datos del usuario se concatenaran directamente en las consultas, un atacante podría manipular la base de datos. Mitigación: se usan prepared statements con PDO en todas las operaciones INSERT y SELECT, separando datos del código SQL.
•	Cross-Site Scripting (XSS): si se imprimiera contenido de la BD directamente en HTML, un atacante podría haber inyectado scripts que se ejecuten en el navegador de otros usuarios. Mitigación: se aplica htmlspecialchars() en todos los datos mostrados en pantalla.
•	Acceso no autorizado al panel de administración: alguien podría intentar acceder directamente a admin.php sin autenticarse. Mitigación: al inicio del archivo se verifica $_SESSION['usuario'] y el rol; si no existe o no es admin, se redirige inmediatamente a login.php.
•	Exposición de errores internos: los mensajes de error de PHP o MySQL pueden revelar rutas, versiones o estructura de la BD. Mitigación: el catch de PDO muestra un mensaje genérico al usuario; los detalles técnicos no se imprimen en pantalla.
•	Contraseñas débiles o en texto plano: almacenar contraseñas sin cifrar representa un riesgo si la BD es comprometida. En producción se recomienda usar password_hash() con bcrypt para almacenar y password_verify() para validar.


Diccionario de Datos
Tabla: menu
Columna	Tipo de dato	Límite de car.	¿Es nulo?	Descripción
id	INT AUTO_INCREMENT	—	NO	Identificador único del plato
nombre	VARCHAR	100	NO	Nombre del plato o bebida
categoria	VARCHAR	50	NO	Categoría: Desayuno, Plato fuerte, Bebida, Postre
precio	DECIMAL(6,2)	—	NO	Precio en dólares estadounidenses
disponible	TINYINT(1)	—	NO	1 = disponible, 0 = no disponible
descripcion	TEXT	—	SÍ	Descripción opcional del plato; acepta NULL

Tabla: pedidos
Columna	Tipo de dato	Límite de car.	¿Es nulo?	Descripción
id	INT AUTO_INCREMENT	—	NO	Identificador único del pedido
id_menu	INT	—	NO	Llave foránea hacia menu.id
nombre_cliente	VARCHAR	100	NO	Nombre completo del cliente
cantidad	INT	—	NO	Número de unidades pedidas
tipo_pedido	VARCHAR	20	NO	Modalidad: Local, Para llevar, Delivery
notas	VARCHAR	255	SÍ	Observaciones opcionales; acepta NULL
fecha	DATETIME	—	NO	Fecha y hora del registro del pedido
