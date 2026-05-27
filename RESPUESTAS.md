\# Respuestas del Segundo Parcial - Seguridad de Software (INF781)



\## Parte D: Justificación del Aislamiento de Tokens (Punto 13)

Un token emitido para un usuario con el rol `repartidor` en el guard `api` jamás podrá realizar acciones de la interfaz web (como crear o eliminar productos). 

Esto se debe a que en `spatie/laravel-permission` los permisos están estrictamente aislados por la columna `guard\_name`. El rol `repartidor` y sus permisos asociados pertenecen únicamente al ecosistema `api`. Cuando este usuario intenta consumir una ruta web protegida, el sistema deniega el acceso automáticamente (403 Forbidden) porque carece de permisos válidos para el guard `web`.



\## Parte F: Pregunta Teórica - Caché de Permisos

El paquete almacena en caché los roles y permisos para evitar hacer múltiples consultas SQL a la base de datos en cada recarga de página, optimizando el rendimiento del servidor.



Si se olvida limpiar la caché tras modificar permisos en producción, ocurrirán los siguientes problemas de seguridad:

1\. \*\*Privilegios residuales:\*\* Un usuario al que se le quitaron permisos o se le suspendió el rol podría seguir ejecutando acciones críticas porque el sistema sigue leyendo la configuración vieja guardada en la caché.

2\. \*\*Bloqueos incorrectos (Denegación de servicio interna):\*\* Usuarios nuevos o con nuevos permisos asignados verán un error 403 persistente, impidiéndoles trabajar hasta que la caché expire o se limpie manualmente.

