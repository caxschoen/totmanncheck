<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

 $options = get_option( 'totmanncheck_settings', array() );

// Prüfen, ob Daten erhalten bleiben sollen
if ( ! isset( $options['keep_data'] ) || $options['keep_data'] !== 1 ) {
    global $wpdb;
    
    // Optionen löschen
    delete_option( 'totmanncheck_settings' );
    
    // Logbuch Tabelle löschen
    $table_name = $wpdb->prefix . 'totmanncheck_log';
    $wpdb->query( "DROP TABLE IF EXISTS $table_name" );
}