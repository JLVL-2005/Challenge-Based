-- ============================================================
-- Usuario dedicado para la aplicación Biblioteca Académica
-- ============================================================
-- Ejecutar como root (phpMyAdmin o consola) DESPUÉS de importar
-- database/schema.sql.
--
-- Cambia 'CAMBIA_ESTA_CLAVE' por una contraseña segura y usa la
-- misma en config/config.local.php.
--
-- El usuario solo puede SELECT, INSERT, UPDATE y DELETE sobre
-- la base biblioteca_crud. No tiene privilegios de administrador.
--
-- Se usa mysql_native_password porque el PHP 7.3 de AppServ
-- (mysqlnd de 2019) todavía no soporta caching_sha2_password.
-- Si actualizas a PHP 8+, puedes cambiar el plugin por
-- caching_sha2_password.
-- ============================================================

CREATE USER IF NOT EXISTS 'biblioteca_app'@'localhost'
    IDENTIFIED WITH mysql_native_password BY 'CAMBIA_ESTA_CLAVE';

ALTER USER 'biblioteca_app'@'localhost'
    IDENTIFIED WITH mysql_native_password BY 'CAMBIA_ESTA_CLAVE';

GRANT SELECT, INSERT, UPDATE, DELETE
    ON biblioteca_crud.*
    TO 'biblioteca_app'@'localhost';

FLUSH PRIVILEGES;

-- Verificación (opcional)
-- SHOW GRANTS FOR 'biblioteca_app'@'localhost';
