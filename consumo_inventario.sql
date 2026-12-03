USE `sugar`;

ALTER TABLE `insumos`
    ADD COLUMN IF NOT EXISTS `inventario_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT UNIQUE FIRST;

CREATE TABLE IF NOT EXISTS `insumo_consumos` (
    `insumo_id` BIGINT UNSIGNED NOT NULL,
    `remanente` DECIMAL(14, 3) NOT NULL DEFAULT 0,
    PRIMARY KEY (`insumo_id`),
    CONSTRAINT `fk_insumo_consumos_insumo`
        FOREIGN KEY (`insumo_id`) REFERENCES `insumos` (`inventario_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
