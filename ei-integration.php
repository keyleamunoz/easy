<?php

/**
 * Plugin Name: Integração Easy IFRS BKP
 * Author: Digital 2B
 * Author URI: https://digital2b.com.br
 * Description: Plugin para integrar o WordPress com sistema da Easy IFRS
 * Text Domain: ei-integration
 */
class EI_Integration {
  private static $instance;
  
  public static function getInstance(){
    if( ! self::$instance ) {
      self::$instance = new EI_Integration();
      self::$instance->setup_constants();
      self::$instance->includes();
      self::$instance->hooks();
    }
    return self::$instance;
  }


  /**
   * Setup plugin constants
   *
   * @access      private
   * @since       1.0.0
   * @return      void
  */
  private function setup_constants() {
    // Plugin Folder Path
    define( 'EI_PATH', plugin_dir_path( __FILE__ ) );
  
    // Plugin Folder URL
    define( 'EI_URL', plugins_url( 'ei-integration', 'ei-integration.php' ) );
  
    // Plugin Root File
    define( 'EI_FILE', plugin_basename( __FILE__ )  );
    
    define( 'EI_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );
  }
  
  /**
   * Includes plugin files
   *
   * @access      private
   * @since       1.0.0
   * @return      void
  */
  private function includes() {
    // Includes
    require EI_PATH . 'includes/ei-api-logs.php';
    require EI_PATH . 'includes/admin.php';
    require EI_PATH . 'includes/api.php';
    require EI_PATH . 'includes/functions.php';
    require EI_PATH . 'includes/actions.php';
  }

  /**
   * Initiate plugin hooks
   *
   * @access      private
   * @since       1.0.0
   * @return      void
  */
  private function hooks() {
    add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
  }

  public function enqueue_scripts() {
    // 
  }
}

function ei_init() {
  EI_Integration::getInstance();
}
add_action( 'plugins_loaded', 'ei_init', 12 );

/**
 * The code that runs during plugin activation.
 */
function activate_ei_integration() {
    require_once plugin_dir_path( __FILE__ ) . 'includes/activator.php';
    $activator = new EI_Activator();
    $activator->activate();
}
register_activation_hook( __FILE__, 'activate_ei_integration' );