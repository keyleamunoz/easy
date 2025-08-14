<?php

/**
 * Register the pages and the style and script loader callbacks.
 *
 * @wp-hook admin_menu
 * @return  void
 */
function ei_admin_menu()
{
  // built with get_plugin_page_hookname( $menu_slug, '' )
  $main = add_menu_page(
    'Integração API',                         // page title
    'Integração API',                         // menu title
    // Change the capability to make the pages visible for other users.
    // See http://codex.wordpress.org/Roles_and_Capabilities
    'manage_options',                  // capability
    'ei-config',                         // menu slug
    'ei_render_config' // callback function
  );
}
add_action( 'admin_menu', 'ei_admin_menu' );

function ei_render_config()
{
  $fields = [
    'ei_api_key',
    'ei_endpoint',
  ];

  var_dump($_POST);
  // die;

  if( isset( $_POST['action'] ) && $_POST['action'] == 'ei-save-settings' ) {
    foreach( $fields as $field ) {
      if( isset( $_POST[$field] ) ) {
        update_option( $field, $_POST[$field] );
      }
    }
  }

  $ei_api_key = get_option('ei_api_key');
  $ei_endpoint = get_option('ei_endpoint');

  require EI_PATH . 'templates/admin/settings-form.php';
}