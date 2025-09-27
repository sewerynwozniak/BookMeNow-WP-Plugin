<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class BMN_Activator {

    public static function activate() {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        $tables = [];

        // 1. Calendars
        $tables[] = "CREATE TABLE {$wpdb->prefix}bmn_calendars (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(255) NOT NULL,
            description TEXT NULL,
            settings LONGTEXT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id)
        ) $charset_collate;";

        // 2. Fields
        $tables[] = "CREATE TABLE {$wpdb->prefix}bmn_fields (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            calendar_id BIGINT(20) UNSIGNED NOT NULL,
            label VARCHAR(255) NOT NULL,
            name VARCHAR(255) NOT NULL,
            type VARCHAR(50) NOT NULL DEFAULT 'text',
            required TINYINT(1) NOT NULL DEFAULT 0,
            options LONGTEXT NULL,
            sort_order INT(11) NOT NULL DEFAULT 0,
            PRIMARY KEY (id),
            KEY calendar_id (calendar_id)
        ) $charset_collate;";

        // 3. Bookings
        $tables[] = "CREATE TABLE {$wpdb->prefix}bmn_bookings (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            calendar_id BIGINT(20) UNSIGNED NOT NULL,
            date DATE NOT NULL,
            time TIME NOT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'pending',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            KEY calendar_id (calendar_id)
        ) $charset_collate;";

        // 4. Booking meta
        $tables[] = "CREATE TABLE {$wpdb->prefix}bmn_booking_meta (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            booking_id BIGINT(20) UNSIGNED NOT NULL,
            field_id BIGINT(20) UNSIGNED NOT NULL,
            value LONGTEXT NULL,
            PRIMARY KEY  (id),
            KEY booking_id (booking_id),
            KEY field_id (field_id)
        ) $charset_collate;";

        require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );

        foreach ( $tables as $sql ) {
            dbDelta( $sql );
        }
    }
}
