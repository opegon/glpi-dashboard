<?php

class PluginDashboardConfig extends CommonGLPI {

   /**
    * @see CommonGLPI::getMenuName()
   **/
   static function getMenuName() {
      return __('Dashboard');
   }

   /**
    *  @see CommonGLPI::getMenuContent()
   **/
   static function getMenuContent() {
      $menu = [];

      $menu['title'] = __('Dashboard', 'dashboard');
      $menu['page']  = '/plugins/dashboard/front/index.php';
      return $menu;
   }

}
