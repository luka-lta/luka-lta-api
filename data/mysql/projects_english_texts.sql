-- Englische Fassung der Projekttexte, die das Portfolio anzeigt. NULL bedeutet:
-- unter /en erscheint der deutsche Text. Name, Tags und Kategorie bleiben einsprachig.
-- Sortiert nach projects.sql, das die Tabelle anlegt.
ALTER TABLE `projects`
    ADD COLUMN `short_description_en` varchar(255) NULL DEFAULT NULL AFTER `description`,
    ADD COLUMN `description_en`       text         NULL AFTER `short_description_en`,
    ADD COLUMN `role_en`              varchar(100) NULL DEFAULT NULL AFTER `role`,
    ADD COLUMN `live_label_en`        varchar(100) NULL DEFAULT NULL AFTER `live_label`;
