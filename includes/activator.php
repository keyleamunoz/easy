<?php

/**
 * Fired during plugin activation
 *
 * @link       digital2b.com.br
 * @since      1.0.0
 *
 * @package    EI Integration
 * @subpackage ei-integration/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    foodway-integration
 * @subpackage ei-integration/includes
 * @author     Cesar Damascena <cesar.damascena@digital2b.com.br>
 */
class EI_Activator {

    private $wpdb = null;

    private $logsTable = 'api_logs';
    private $logsTableVer = '1.0.0'; // table version
    private $logsTableOptName = 'api_logs_db_ver'; // name for option for db version

    /**
     * Short Description. (use period)
     *
     * Long Description.
     *
     * @since    1.0.0
     */
    public function activate() {
        global $wpdb;

        $this->wpdb = $wpdb;

        //set logs table
        $this->wpdb->logs_table = $this->wpdb->prefix . $this->logsTable;

        // every time check if db need to be created or not
        $this->checkLogsTable();
    }

    private function createLogSQL() {
        // create db sql for table
        $charset = $this->wpdb->get_charset_collate();
        $sql = "
		CREATE TABLE {$this->wpdb->logs_table} (
			id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
			post_data LONGTEXT NULL,
            description LONGTEXT NULL,
			response LONGTEXT NULL,
			response_code INT(11),
			status VARCHAR(100) NOT NULL,
			created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY (id)
		) $charset;
		";

        return $sql;
    }

    private function checkLogsTable() {
        $version = $this->logsTableVer;

        //handle DB versions
        $db_version = get_option( $this->logsTableOptName , '0.0.0');

        //Without we will face error on dbDelta and maybe_create_table
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        $dbCreateSql = $this->createLogSQL();

        // check if maybe DB need upgrade
        if (version_compare($version, $db_version, '>')) {

            // if it contain old dev/legacy versions
            if (version_compare($db_version, '1.0.0', '<')) {
                $this->wpdb->query("DROP TABLE IF EXISTS {$this->wpdb->logs_table};");
            }

            dbDelta($dbCreateSql);

            update_option( $this->logsTableOptName , $version);

        } else {
            //https://developer.wordpress.org/reference/functions/maybe_create_table/
            // just check DB if exist in case it was deleted because of reasons ... :)
            $recreate = maybe_create_table( $this->wpdb->logs_table, $dbCreateSql );
            if(!$recreate){
                update_option( $this->logsTableOptName , $version);
            }
        }

    }
}
