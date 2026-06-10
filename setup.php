<?php

/**
 * Dashboard plugin for GLPI
 * Original author: Stevenes Donato (https://github.com/stdonato/glpi-dashboard)
 * Revived for GLPI 11 compatibility.
 */

define('PLUGIN_DASHBOARD_VERSION', '2.0.1-dev');
define('PLUGIN_DASHBOARD_MIN_GLPI', '11.0');
define('PLUGIN_DASHBOARD_MAX_GLPI', '12.0');

function plugin_init_dashboard() {
   global $PLUGIN_HOOKS;

   $PLUGIN_HOOKS['csrf_compliant']['dashboard'] = true;

   Plugin::registerClass('PluginDashboardConfig', [
      'addtabon' => ['Entity']
   ]);

   $PLUGIN_HOOKS['menu_toadd']['dashboard']  = ['plugins' => 'PluginDashboardConfig'];
   $PLUGIN_HOOKS['config_page']['dashboard'] = 'front/index.php';
}

function plugin_version_dashboard() {
   return [
      'name'         => __('Dashboard', 'dashboard'),
      'version'      => PLUGIN_DASHBOARD_VERSION,
      'author'       => 'Stevenes Donato (original), GLPI 11 revival',
      'license'      => 'GPLv2+',
      'homepage'     => 'https://github.com/stdonato/glpi-dashboard',
      'requirements' => [
         'glpi' => [
            'min' => PLUGIN_DASHBOARD_MIN_GLPI,
            'max' => PLUGIN_DASHBOARD_MAX_GLPI,
         ],
      ],
   ];
}

function plugin_dashboard_check_prerequisites() {
   if (version_compare(GLPI_VERSION, PLUGIN_DASHBOARD_MIN_GLPI, '<')) {
      echo sprintf('This plugin requires GLPI >= %s.', PLUGIN_DASHBOARD_MIN_GLPI);
      return false;
   }
   return true;
}

function plugin_dashboard_check_config($verbose = false) {
   if ($verbose) {
      echo __('Installed / not configured', 'dashboard');
   }
   return true;
}
