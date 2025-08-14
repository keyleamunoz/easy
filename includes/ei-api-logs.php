<?php

class EiApiLogs
{
    protected static $table = 'api_logs';

    public static function store( $data )
    {
        global $wpdb;

        $table = $wpdb->prefix . self::$table;

        $format = ['%s', '%s', '%s', '%d', '%s'];

        $wpdb->insert( $table, $data, $format );
    }

    public static function list( $args )
    {
        global $wpdb;

        $table = $wpdb->prefix . self::$table;

        $query = "
            SELECT * 
            FROM  $table
        ";

        if( $args['filter-status'] ) {
            $query .= " WHERE status = '" . $args['filter-status'] . "' ";
        }

        if ( isset( $args['per_page'] ) && $args['per_page'] != -1 ) {
            $items_per_page = $args['per_page'];
            $offset = $args['per_page'] * ( $args['current_page'] - 1 );

            $query .= " LIMIT ${offset}, ${items_per_page}";
        }

        return $wpdb->get_results ( $query );
    }

    public static function find( $log_id )
    {
        global $wpdb;

        $table = $wpdb->prefix . self::$table;

        return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE id = %d", $log_id ) );
    }

    public static function updateStatus( $log_id, $status )
    {
        global $wpdb;

        $table = $wpdb->prefix . self::$table;

        $format = ['%s'];

        $data = ["status" => $status];

        $where_format = ['%d'];

        $where = ["id" => $log_id];

        $wpdb->update( $table, $data, $where, $format, $where_format );
    }

    public static function remove( $log_id ) {
        global $wpdb;

        $table = $wpdb->prefix . self::$table;

        $format = ["%d"];

        $where = ["id" => $log_id];

        return $wpdb->delete( $table, $where, $format );
    }
}