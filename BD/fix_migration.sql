-- ============================================================
-- FIX MIGRATION — Ejecutar en phpMyAdmin sobre la BD de producción
-- Resuelve:
--   1) Duplicate entry '0' for PRIMARY en tabla pacientes
--   2) Columnas faltantes para aprobación en tabla usuarios
-- ============================================================

-- ── 1. Arreglar AUTO_INCREMENT en tabla pacientes ──────────────
-- Esto asegura que la columna `id` tenga AUTO_INCREMENT activo
-- y que el siguiente valor sea mayor al máximo ID existente.
ALTER TABLE `pacientes` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- ── 2. Asegurar que existan las columnas de aprobación en usuarios ──
-- Si ya existen, estos comandos no harán nada (silenciosamente ignorados)

-- Columna verificado
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'usuarios' AND COLUMN_NAME = 'verificado');
SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE `usuarios` ADD COLUMN `verificado` tinyint(1) DEFAULT 0', 
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Columna aprobado_por
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'usuarios' AND COLUMN_NAME = 'aprobado_por');
SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE `usuarios` ADD COLUMN `aprobado_por` int(11) DEFAULT NULL', 
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Columna aprobado_en
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'usuarios' AND COLUMN_NAME = 'aprobado_en');
SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE `usuarios` ADD COLUMN `aprobado_en` datetime DEFAULT NULL', 
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Columna eliminado en usuarios
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'usuarios' AND COLUMN_NAME = 'eliminado');
SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE `usuarios` ADD COLUMN `eliminado` tinyint(1) NOT NULL DEFAULT 0', 
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ── 3. Asegurar AUTO_INCREMENT en tabla usuarios ──────────────
ALTER TABLE `usuarios` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- ── 4. Verificación ──
-- Verificar que AUTO_INCREMENT está activo:
SHOW CREATE TABLE `pacientes`;
SHOW CREATE TABLE `usuarios`;
