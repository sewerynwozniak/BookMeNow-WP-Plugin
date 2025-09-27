<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class BMN_Admin {

    private $option_name = 'bmn_calendars';

    public function __construct() {
        add_action( 'admin_menu', [ $this, 'register_menu' ] );
    }

    public function register_menu() {
        add_menu_page(
            __( 'BookMeNow', 'bookmenow' ),
            __( 'BookMeNow', 'bookmenow' ),
            'manage_options',
            'bookmenow',
            [ $this, 'render_page' ],
            'dashicons-calendar-alt',
            26
        );
    }

    public function render_page() {
        // Handle actions
        $this->handle_actions();

        // Get calendars
        $calendars = get_option( $this->option_name, [] );

        echo '<div class="wrap">';
        echo '<h1>' . __( 'BookMeNow – Calendars', 'bookmenow' ) . '</h1>';

        // === Add form ===
        echo '<h2>' . __( 'Add New Calendar', 'bookmenow' ) . '</h2>';
        echo '<form method="post">';
        wp_nonce_field( 'bmn_add_calendar' );
        echo '<input type="text" name="bmn_calendar_name" placeholder="' . esc_attr__( 'Calendar name', 'bookmenow' ) . '" required />';
        echo ' <input type="submit" name="bmn_add_calendar" class="button button-primary" value="' . esc_attr__( 'Add', 'bookmenow' ) . '">';
        echo '</form>';

        // === List ===
        echo '<h2>' . __( 'Calendars List', 'bookmenow' ) . '</h2>';

        if ( empty( $calendars ) ) {
            echo '<p>' . __( 'No calendars yet.', 'bookmenow' ) . '</p>';
        } else {
            echo '<table class="widefat fixed striped" style="max-width:800px;">';
            echo '<thead><tr>';
            echo '<th>ID</th>';
            echo '<th>' . __( 'Name', 'bookmenow' ) . '</th>';
            echo '<th>' . __( 'Actions', 'bookmenow' ) . '</th>';
            echo '</tr></thead><tbody>';

            foreach ( $calendars as $id => $calendar ) {
                echo '<tr>';
                echo '<td>' . intval( $id ) . '</td>';
                echo '<td>' . esc_html( $calendar['name'] ) . '</td>';
                echo '<td>';
                echo '<a href="' . esc_url( add_query_arg( [ 'page' => 'bookmenow', 'action' => 'edit', 'id' => $id ], admin_url( 'admin.php' ) ) ) . '">' . __( 'Edit', 'bookmenow' ) . '</a> | ';
                echo '<a href="' . esc_url( wp_nonce_url( add_query_arg( [ 'page' => 'bookmenow', 'action' => 'delete', 'id' => $id ], admin_url( 'admin.php' ) ), 'bmn_delete_calendar_' . $id ) ) . '" style="color:red;">' . __( 'Delete', 'bookmenow' ) . '</a>';
                echo '</td>';
                echo '</tr>';
            }

            echo '</tbody></table>';
        }

        echo '</div>';
    }

    private function handle_actions() {
        // Add
        if ( isset( $_POST['bmn_add_calendar'] ) && check_admin_referer( 'bmn_add_calendar' ) ) {
            $name = sanitize_text_field( $_POST['bmn_calendar_name'] );
            if ( ! empty( $name ) ) {
                $calendars = get_option( $this->option_name, [] );
                $id = time(); // Simple unique ID
                $calendars[$id] = [ 'name' => $name ];
                update_option( $this->option_name, $calendars );
                echo '<div class="updated notice"><p>' . __( 'Calendar added.', 'bookmenow' ) . '</p></div>';
            }
        }

        // Delete
        if ( isset( $_GET['action'], $_GET['id'] ) && $_GET['action'] === 'delete' ) {
            $id = intval( $_GET['id'] );
            if ( wp_verify_nonce( $_GET['_wpnonce'], 'bmn_delete_calendar_' . $id ) ) {
                $calendars = get_option( $this->option_name, [] );
                if ( isset( $calendars[$id] ) ) {
                    unset( $calendars[$id] );
                    update_option( $this->option_name, $calendars );
                    echo '<div class="updated notice"><p>' . __( 'Calendar deleted.', 'bookmenow' ) . '</p></div>';
                }
            }
        }
    }
}
