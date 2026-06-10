<?php

/**
 * Dashboard plugin for GLPI - install/uninstall hooks.
 * Tables are created directly in their final schema; best-effort ALTERs
 * handle databases left behind by plugin versions <= 1.0.3.
 */

function plugin_dashboard_install() {
   global $DB;

   $charset   = DBConnection::getDefaultCharset();
   $collation = DBConnection::getDefaultCollation();

   if (!$DB->tableExists('glpi_plugin_dashboard_count')) {
      $DB->doQuery(
         "CREATE TABLE `glpi_plugin_dashboard_count` (
            `type`  INT NOT NULL DEFAULT 0,
            `id`    INT NOT NULL DEFAULT 0,
            `quant` INT DEFAULT NULL,
            PRIMARY KEY (`type`, `id`)
         ) ENGINE=InnoDB DEFAULT CHARSET={$charset} COLLATE={$collation}"
      );
      $DB->doQuery("INSERT INTO `glpi_plugin_dashboard_count` (`type`, `id`, `quant`) VALUES (1, 0, 1)");
   } else {
      // Legacy upgrade (<= 1.0.3): PK used to be (`id`) only.
      try {
         $DB->doQuery("ALTER TABLE `glpi_plugin_dashboard_count` DROP PRIMARY KEY, ADD PRIMARY KEY (`type`, `id`)");
      } catch (\Throwable $e) {
         // already migrated
      }
   }

   if (!$DB->tableExists('glpi_plugin_dashboard_map')) {
      $DB->doQuery(
         "CREATE TABLE `glpi_plugin_dashboard_map` (
            `id`          INT NOT NULL AUTO_INCREMENT,
            `entities_id` INT NOT NULL,
            `location`    VARCHAR(50) DEFAULT NULL,
            `lat`         FLOAT NOT NULL,
            `lng`         FLOAT NOT NULL,
            PRIMARY KEY (`id`, `entities_id`),
            UNIQUE KEY `location` (`location`)
         ) ENGINE=InnoDB DEFAULT CHARSET={$charset} COLLATE={$collation}"
      );
   } else {
      try {
         $DB->doQuery("ALTER TABLE `glpi_plugin_dashboard_map` ADD UNIQUE (`location`)");
      } catch (\Throwable $e) {
         // already migrated
      }
   }

   // Referenced by front/inc/{notifica,update,del}.php but never created
   // by any released version of the plugin (<= 1.0.3 shipped without it).
   if (!$DB->tableExists('glpi_plugin_dashboard_notify')) {
      $DB->doQuery(
         "CREATE TABLE `glpi_plugin_dashboard_notify` (
            `id`       INT NOT NULL AUTO_INCREMENT,
            `users_id` INT NOT NULL,
            `quant`    INT NOT NULL DEFAULT 0,
            `type`     INT NOT NULL DEFAULT 0,
            PRIMARY KEY (`id`),
            UNIQUE KEY `users_type` (`users_id`, `type`)
         ) ENGINE=InnoDB DEFAULT CHARSET={$charset} COLLATE={$collation}"
      );
   }

   if (!$DB->tableExists('glpi_plugin_dashboard_config')) {
      $DB->doQuery(
         "CREATE TABLE `glpi_plugin_dashboard_config` (
            `id`       INT NOT NULL AUTO_INCREMENT,
            `name`     VARCHAR(50) NOT NULL,
            `value`    VARCHAR(125) NOT NULL,
            `users_id` VARCHAR(25) NOT NULL DEFAULT '',
            PRIMARY KEY (`id`, `name`, `value`, `users_id`),
            UNIQUE KEY `name` (`name`, `users_id`)
         ) ENGINE=InnoDB DEFAULT CHARSET={$charset} COLLATE={$collation}"
      );
   } else {
      try {
         $DB->doQuery("ALTER TABLE `glpi_plugin_dashboard_config` MODIFY `value` VARCHAR(125) NOT NULL");
      } catch (\Throwable $e) {
         // already migrated
      }
      // Legacy data fix: entity '-1' used to mean "all entities".
      $DB->doQuery("UPDATE `glpi_plugin_dashboard_config` SET `value` = '' WHERE `name` = 'entity' AND `value` = '-1'");
   }

   return true;
}

function plugin_dashboard_uninstall() {
   global $DB;

   foreach (['glpi_plugin_dashboard_count', 'glpi_plugin_dashboard_map', 'glpi_plugin_dashboard_config', 'glpi_plugin_dashboard_notify'] as $table) {
      $DB->doQuery("DROP TABLE IF EXISTS `" . $table . "`");
   }

   return true;
}
