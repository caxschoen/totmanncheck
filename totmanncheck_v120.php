<?php
/**
 * Plugin Name: TotmannCheck
 * Plugin URI: https://blog.siotech.at
 * Description: Dead Man's Switch for WordPress. Monitors user activity and sends email notifications on inactivity.
 * Version: 1.2.0
 * Author: SIO Tech, CS
 * Text Domain: totmanncheck
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 8.1
 * License: GPLv2 or later
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

global $wpdb;
define( 'TOTMANNCHECK_VERSION', '1.2.0' );
define( 'TOTMANNCHECK_DB_TABLE', $wpdb->prefix . 'totmanncheck_log' );
define( 'TOTMANNCHECK_LANGUAGES_FILE', plugin_dir_path( __FILE__ ) . 'languages/totmanncheck.json' );

// --- Language Detection & Loading ---
function totmanncheck_get_language() {
    $lang = get_option( 'totmanncheck_language', 'de_DE' );
    if ( ! in_array( $lang, array( 'de_DE', 'en_US' ) ) ) {
        if ( function_exists( 'get_locale' ) ) {
            $site_locale = get_locale();
            if ( strpos( $site_locale, 'de_' ) === 0 ) {
                return 'de_DE';
            }
            if ( strpos( $site_locale, 'en_' ) === 0 ) {
                return 'en_US';
            }
        }
    }
    return $lang;
}

function totmanncheck_load_language() {
    $lang = totmanncheck_get_language();
    $translations = array();

    if ( file_exists( TOTMANNCHECK_LANGUAGES_FILE ) ) {
        $json = file_get_contents( TOTMANNCHECK_LANGUAGES_FILE );
        if ( $json !== false ) {
            $translations = json_decode( $json, true );
        }
    }

    $built_in = array(
        'de_DE' => array(
            'totmanncheck' => array(
                'plugin_name'       => 'TotmannCheck',
                'settings_link'     => 'Einstellungen',
                'tools_page_title'  => 'Totmannschalter',
                'tools_page_label'  => 'Totmannschalter',
                'version'           => 'v1.2.0',
                'automation'        => 'Automatisierung (WICHTIG für private Seiten)',
                'rest_api_url_label' => 'REST API URL (Für externe Dienste)',
                'rest_api_url_desc' => 'Richten Sie bei einem kostenlosen Dienst wie cron-job.org einen Job ein, der diese URL stündlich aufruft.',
                'wp_cli_command'    => 'WP-CLI Befehl',
                'wp_cli_desc'       => 'Wenn Sie SSH-Zugriff haben, richten Sie diesen Befehl als System-Cronjob ein.',
                'general_settings'  => 'Allgemeine Einstellungen',
                'keep_data'         => 'Daten bei Deinstallation behalten',
                'keep_data_desc'    => 'Einstellungen und Logbuch nicht löschen',
                'secret_key'        => 'Sicherheitsschlüssel (Secret Key)',
                'profiles'          => 'Meldeprofile',
                'profile'           => 'Profil %d',
                'profile_enabled'   => 'Profil aktivieren',
                'checkuser'         => 'Checkuser (Überwachter Benutzer)',
                'checkuser_desc'    => 'Wählen Sie den Benutzer, dessen Aktivität überwacht werden soll.',
                'warning_duration'  => 'Warndauer (Minuten)',
                'warning_duration_desc' => 'Zeit in Minuten, bevor eine Warn-E-Mail gesendet wird (1–100000).',
                'trigger_duration'  => 'Triggerdauer (Minuten)',
                'trigger_duration_desc' => 'Zeit in Minuten, bevor die finale Alarm-E-Mail gesendet wird (1–100000).',
                'reminder_count'    => 'Anzahl Erinnerungsmails',
                'reminder_count_desc' => '0 = keine Erinnerungsmails. Sonst wird die Triggermeldung nach dem Trigger zusätzlich x-mal identisch an die Triggerempfänger gesendet (Betreff mit "| N. Erinnerung").',
                'reminder_interval' => 'Abstand zwischen Erinnerungsmails (Minuten)',
                'reminder_interval_desc' => 'Zeit in Minuten zwischen zwei Erinnerungsmails (1–100000).',
                'trigger_subject'   => 'Triggerbetreff',
                'trigger_subject_desc' => 'Platzhalter: {Checked_User} (Benutzername), {Last_Activity} (Datum/Zeit letzte Aktivität, z.B. 03.05.2026 13:54).',
                'trigger_message'   => 'Triggermeldung',
                'trigger_message_desc' => 'Platzhalter: {Checked_User} (Benutzername), {Last_Activity} (Datum/Zeit letzte Aktivität, z.B. 03.05.2026 13:54).',
                'trigger_recipients' => 'Triggerempfänger (Getrennt mit ; oder ,)',
                'trigger_attachments' => 'Triggeranhang',
                'select_attachment' => 'Dateien aus Mediathek wählen',
                'attachment_desc'   => 'Mehrfachauswahl möglich. Ausgewählte Dateien werden allen bereits vorhandenen hinzugefügt.',
                'attachment_list'   => 'Ausgewählte Anhänge:',
                'remove'            => '×',
                'action'            => 'Aktion',
                'send_test'         => 'Test-Nachricht senden',
                'save_settings'     => 'Einstellungen speichern',
                'logbook'           => 'Logbuch',
                'no_logs'           => 'Noch keine Einträge vorhanden.',
                'log_time'          => 'Datum-Zeit',
                'log_user'          => 'Benutzer',
                'log_profile'       => 'Profil',
                'log_recipients'    => 'Empfänger',
                'log_result'        => 'Ergebnis',
                'sent'              => 'gesendet',
                'error_deleted_user' => 'Fehler: Benutzer gelöscht oder ungültig.',
                'error_no_recipients' => 'Fehler: Keine gültigen Empfänger vorhanden.',
                'success_warning'   => 'Warnung gesendet an Checkuser',
                'success_trigger'   => 'Trigger gesendet',
                'success_reminder'  => '%d. Erinnerung gesendet',
                'error_reminder'    => 'Fehler: %d. Erinnerung konnte nicht gesendet werden (%s)',
                'cron_secret'       => '',
                'warning'           => 'Warnung',
                'trigger'           => 'Alarm',
                'remind'            => 'Erinnerung',
                'last_activity'     => 'Letzte Aktivität',
                'test_mode'         => 'TEST',
                'success'           => 'Erfolg',
                'error'             => 'Fehler',
                'invalid_email'     => 'ungültige E-Mail-Adresse',
                'attachment_missing' => 'Anhang nicht gefunden',
                'mail_failed'       => 'Mailversand fehlgeschlagen',
                'no_users'          => 'Keine Benutzer gefunden',
                'select_user'       => '-- Bitte wählen --',
            ),
        ),
        'en_US' => array(
            'totmanncheck' => array(
                'plugin_name'       => 'TotmannCheck',
                'settings_link'     => 'Settings',
                'tools_page_title'  => 'Dead Man\'s Switch',
                'tools_page_label'  => 'Dead Man\'s Switch',
                'version'           => 'v1.2.0',
                'automation'        => 'Automation (IMPORTANT for private sites)',
                'rest_api_url_label' => 'REST API URL (For external services)',
                'rest_api_url_desc' => 'Set up a job on a free service like cron-job.org to call this URL every hour.',
                'wp_cli_command'    => 'WP-CLI Command',
                'wp_cli_desc'       => 'If you have SSH access, schedule this command as a system cronjob.',
                'general_settings'  => 'General Settings',
                'keep_data'         => 'Keep data on uninstall',
                'keep_data_desc'    => 'Do not delete settings and logbook after uninstallation.',
                'secret_key'        => 'Secret Key',
                'profiles'          => 'Alert Profiles',
                'profile'           => 'Profile %d',
                'profile_enabled'   => 'Enable Profile',
                'checkuser'         => 'Check User (Monitored User)',
                'checkuser_desc'    => 'Select the WordPress user whose activity will be monitored.',
                'warning_duration'  => 'Warning Duration (Minutes)',
                'warning_duration_desc' => 'Minutes before a warning email is sent (1–100000).',
                'trigger_duration'  => 'Trigger Duration (Minutes)',
                'trigger_duration_desc' => 'Minutes before the final alert email is sent (1–100000).',
                'reminder_count'    => 'Number of Reminder Emails',
                'reminder_count_desc' => '0 = no reminders. Otherwise, the trigger message is sent x additional times after the trigger fires (subject includes "| N. Reminder").',
                'reminder_interval' => 'Reminder Interval (Minutes)',
                'reminder_interval_desc' => 'Minutes between reminder emails (1–100000).',
                'trigger_subject'   => 'Trigger Subject',
                'trigger_subject_desc' => 'Placeholders: {Checked_User} (username), {Last_Activity} (last activity date/time, e.g., 03.05.2026 13:54).',
                'trigger_message'   => 'Trigger Message',
                'trigger_message_desc' => 'Placeholders: {Checked_User} (username), {Last_Activity} (last activity date/time, e.g., 03.05.2026 13:54).',
                'trigger_recipients' => 'Trigger Recipients (separated by ; or ,)',
                'trigger_attachments' => 'Trigger Attachment',
                'select_attachment' => 'Select files from Media Library',
                'attachment_desc'   => 'Multiple files can be selected. Selected files are added to all existing attachments.',
                'attachment_list'   => 'Selected Attachments:',
                'remove'            => '×',
                'action'            => 'Action',
                'send_test'         => 'Send Test Email',
                'save_settings'     => 'Save Settings',
                'logbook'           => 'Logbook',
                'no_logs'           => 'No entries yet.',
                'log_time'          => 'Date/Time',
                'log_user'          => 'User',
                'log_profile'       => 'Profile',
                'log_recipients'    => 'Recipients',
                'log_result'        => 'Result',
                'sent'              => 'sent',
                'error_deleted_user' => 'Error: User deleted or invalid.',
                'error_no_recipients' => 'Error: No valid recipients provided.',
                'success_warning'   => 'Warning sent to Check User',
                'success_trigger'   => 'Alert sent',
                'success_reminder'  => '%d. Reminder sent',
                'error_reminder'    => 'Error: %d. Reminder could not be sent (%s)',
                'cron_secret'       => '',
                'warning'           => 'Warning',
                'trigger'           => 'Alert',
                'remind'            => 'Reminder',
                'last_activity'     => 'Last Activity',
                'test_mode'         => 'TEST',
                'success'           => 'Success',
                'error'             => 'Error',
                'invalid_email'     => 'invalid email address',
                'attachment_missing' => 'Attachment not found',
                'mail_failed'       => 'Mail send failed',
                'no_users'          => 'No users found',
                'select_user'       => '-- Please select --',
            ),
        ),
    );

    $result = array_merge( $built_in[ $lang ], $translations[ $lang ] ?? array() );

    foreach ( $built_in['en_US']['totmanncheck'] as $key => $default ) {
        if ( ! isset( $result[ $key ] ) ) {
            $result[ $key ] = $default;
        }
    }

    return $result;
}

// --- Main Plugin Class ---
class TotmannCheck {

    private $options;
    private $default_settings;
    private $translations;

    public function __construct() {
        $this->default_settings = array(
            'keep_data'         => 0,
            'cron_secret'       => '',
            'profiles'          => array()
        );

        for ( $i = 1; $i <= 10; $i++ ) {
            $this->default_settings['profiles'][ $i ] = array(
                'enabled'           => 0,
                'checkuser'         => '',
                'warning_duration'  => 2880,
                'trigger_duration'  => 4320,
                'trigger_subject'   => '',
                'trigger_message'   => '',
                'trigger_recipients' => '',
                'trigger_attachments' => array(),
                'reminder_count'    => 0,
                'reminder_interval' => 60,
                'warning_last_sent' => 0,
                'trigger_last_sent' => 0,
                'reminder_count'    => 0,
                'reminder_last_sent' => 0
            );
        }

        register_activation_hook( __FILE__, array( $this, 'activate' ) );
        register_deactivation_hook( __FILE__, array( $this, 'deactivate' ) );
        add_action( 'plugins_loaded', array( $this, 'init' ) );
        add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), array( $this, 'add_settings_link' ) );
    }

    public function add_settings_link( $links ) {
        $settings_link = '<a href="' . esc_url( admin_url( 'tools.php?page=totmanncheck' ) ) . '">' . __( 'Settings', 'totmanncheck' ) . '</a>';
        array_unshift( $links, $settings_link );
        return $links;
    }

    public function init() {
        $this->options = wp_parse_args( get_option( 'totmanncheck_settings', array() ), $this->default_settings );

        if ( empty( $this->options['cron_secret'] ) ) {
            $this->options['cron_secret'] = wp_generate_password( 32, false );
            update_option( 'totmanncheck_settings', $this->options );
        }

        if ( is_admin() ) {
            add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
            add_action( 'admin_init', array( $this, 'register_settings' ) );
            add_action( 'admin_post_totmanncheck_trigger_test', array( $this, 'handle_trigger_test' ) );
            add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_scripts' ) );
        }

        add_filter( 'cron_schedules', array( $this, 'add_cron_interval' ) );
        add_action( 'totmanncheck_cron_hook', array( $this, 'run_check' ) );
        add_action( 'rest_api_init', array( $this, 'register_rest_endpoint' ) );

        if ( defined( 'WP_CLI' ) && WP_CLI && class_exists( 'WP_CLI' ) ) {
            WP_CLI::add_command( 'totmanncheck run', array( $this, 'run_check' ) );
        }
    }

    public function activate() {
        global $wpdb;
        $table_name = TOTMANNCHECK_DB_TABLE;
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table_name (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            log_time DATETIME NOT NULL,
            user_checked VARCHAR(255) NOT NULL,
            profile_id INT NOT NULL,
            recipients TEXT NOT NULL,
            result TEXT NOT NULL,
            PRIMARY KEY  (id)
        ) $charset_collate;";

        require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
        dbDelta( $sql );

        if ( ! wp_next_scheduled( 'totmanncheck_cron_hook' ) ) {
            wp_schedule_event( time(), 'hourly', 'totmanncheck_cron_hook' );
        }
    }

    public function deactivate() {
        wp_clear_scheduled_hook( 'totmanncheck_cron_hook' );
    }

    public function add_cron_interval( $schedules ) {
        $schedules['totmanncheck_custom'] = array(
            'interval' => 3600,
            'display'  => 'TotmannCheck Standard'
        );
        return $schedules;
    }

    public function register_rest_endpoint() {
        register_rest_route( 'totmanncheck/v1', '/run', array(
            'methods'  => 'GET',
            'callback' => array( $this, 'rest_run_check' ),
            'permission_callback' => array( $this, 'rest_permission_check' )
        ) );
    }

    public function rest_permission_check( $request ) {
        $secret = $request->get_param( 'key' );
        if ( ! empty( $secret ) && hash_equals( $this->options['cron_secret'], $secret ) ) {
            return true;
        }
        return new WP_Error( 'rest_forbidden', __( 'Invalid or missing security key.', 'totmanncheck' ), array( 'status' => 403 ) );
    }

    public function rest_run_check( $request ) {
        $this->run_check();
        return rest_ensure_response( array( 'status' => 'success', 'message' => __( 'TotmannCheck check executed successfully.', 'totmanncheck' ) ) );
    }

    public function add_admin_menu() {
        add_management_page(
            __( 'Dead Man\'s Switch', 'totmanncheck' ),
            __( 'Dead Man\'s Switch', 'totmanncheck' ),
            'manage_options',
            'totmanncheck',
            array( $this, 'admin_page_html' )
        );
    }

    public function enqueue_admin_scripts( $hook ) {
        if ( 'tools_page_totmanncheck' !== $hook ) return;
        wp_enqueue_media();
        echo '<style>';
        echo '.totmann-tabs { display: flex; border-bottom: 1px solid #ccc; margin-bottom: 15px; flex-wrap: wrap; }';
        echo '.totmann-tab { padding: 8px 15px; cursor: pointer; border: 1px solid #ccc; border-bottom: none; background: #f1f1f1; margin-right: 5px; margin-bottom: -1px; }';
        echo '.totmann-tab.active { background: #fff; border-bottom: 1px solid #fff; }';
        echo '.totmann-tab-content { display: none; }';
        echo '.totmann-tab-content.active { display: block; }';
        echo '.totmann-log-table { width: 100%; border-collapse: collapse; margin-top: 15px; }';
        echo '.totmann-log-table th, .totmann-log-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }';
        echo '.totmann-cron-url { background: #f1f1f1; padding: 10px; border-left: 4px solid #2271b1; word-break: break-all; }';
        echo '.totmann-anhang-preview { margin-left: 8px; font-style: italic; }';
        echo '.totmann-page-title { display: flex; align-items: baseline; justify-content: space-between; }';
        echo '.totmann-version { font-size: 11px; font-weight: normal; color: #888; margin-left: 15px; }';
        echo '.totmann-anhang-liste { margin-top: 8px; }';
        echo '.totmann-anhang-chip { display: inline-block; background: #f1f1f1; border: 1px solid #ccc; border-radius: 3px; padding: 2px 6px; margin: 2px 4px 2px 0; font-size: 12px; }';
        echo '.totmann-anhang-chip-remove { color: #a00; text-decoration: none; margin-left: 6px; font-weight: bold; }';
        echo '</style>';
        echo '<script>';
        echo 'document.addEventListener("DOMContentLoaded", function() {';
        echo '    const storageKey = "totmanncheck_active_tab";';
        echo '    const tabs = document.querySelectorAll(".totmann-tab");';
        echo '';
        echo '    function activateTab( target ) {';
        echo '        const tabEl = document.querySelector(\'.totmann-tab[data-target="\'' + target + '\'\']\');';
        echo '        const contentEl = document.getElementById( target );';
        echo '        if ( ! tabEl || ! contentEl ) return;';
        echo '        document.querySelectorAll(".totmann-tab").forEach(t => t.classList.remove("active"));';
        echo '        document.querySelectorAll(".totmann-tab-content").forEach(c => c.classList.remove("active"));';
        echo '        tabEl.classList.add("active");';
        echo '        contentEl.classList.add("active");';
        echo '        window.localStorage.setItem( storageKey, target );';
        echo '    }';
        echo '';
        echo '    tabs.forEach(tab => {';
        echo '        tab.addEventListener("click", function() {';
        echo '            activateTab( this.getAttribute("data-target") );';
        echo '        });';
        echo '    });';
        echo '';
        echo '    const savedTab = window.localStorage.getItem( storageKey );';
        echo '    if ( savedTab ) {';
        echo '        activateTab( savedTab );';
        echo '    }';
        echo '';
        echo '    document.querySelectorAll(".totmann-anhang-auswaehlen").forEach(function( btn ) {';
        echo '        btn.addEventListener("click", function( e ) {';
        echo '            e.preventDefault();';
        echo '            const targetId = this.getAttribute("data-target");';
        echo '            const inputField = document.getElementById( targetId );';
        echo '            const listField = document.getElementById( targetId + "_liste" );';
        echo '';
        echo '            const frame = wp.media({';
        echo '                title: "' . esc_js( __( 'Select attachments', 'totmanncheck' ) ) . '",';
        echo '                button: { text: "' . esc_js( __( 'Select', 'totmanncheck' ) ) . '" },';
        echo '                multiple: true';
        echo '            });';
        echo '';
        echo '            frame.on("select", function() {';
        echo '                const selection = frame.state().get("selection").toJSON();';
        echo '                let currentIds = inputField.value ? inputField.value.split(",").filter(Boolean) : [];';
        echo '';
        echo '                selection.forEach(function( att ) {';
        echo '                    const idStr = String( att.id );';
        echo '                    if ( currentIds.indexOf( idStr ) === -1 ) {';
        echo '                        currentIds.push( idStr );';
        echo '                        const chip = document.createElement("span");';
        echo '                        chip.className = "totmann-anhang-chip";';
        echo '                        chip.setAttribute("data-id", idStr);';
        echo '                        chip.textContent = att.filename || att.title || ("ID " + idStr);';
        echo '                        const remove = document.createElement("a");';
        echo '                        remove.href = "#";';
        echo '                        remove.className = "totmann-anhang-chip-remove";';
        echo '                        remove.innerHTML = "×";';
        echo '                        chip.appendChild( remove );';
        echo '                        listField.appendChild( chip );';
        echo '                    }';
        echo '                });';
        echo '                inputField.value = currentIds.join(",");';
        echo '            });';
        echo '';
        echo '            frame.open();';
        echo '        });';
        echo '    });';
        echo '';
        echo '    document.addEventListener("click", function( e ) {';
        echo '        if ( e.target.classList.contains("totmann-anhang-chip-remove") ) {';
        echo '            e.preventDefault();';
        echo '            const chip = e.target.closest(".totmann-anhang-chip");';
        echo '            const listField = chip.parentElement;';
        echo '            const inputField = document.getElementById( listField.id.replace("_liste", "") );';
        echo '            const id = chip.getAttribute("data-id");';
        echo '            let ids = inputField.value ? inputField.value.split(",").filter(Boolean) : [];';
        echo '            ids = ids.filter(function( x ) { return x !== id; });';
        echo '            inputField.value = ids.join(",");';
        echo '            chip.remove();';
        echo '        }';
        echo '    });';
        echo '});';
        echo '</script>';
    }

    public function register_settings() {
        register_setting( 'totmanncheck_options_group', 'totmanncheck_settings', array( $this, 'sanitize_settings' ) );
    }

    public function sanitize_settings( $input ) {
        $old_options = get_option( 'totmanncheck_settings', array() );

        $input['keep_data'] = isset( $input['keep_data'] ) ? 1 : 0;
        if ( ! isset( $input['cron_secret'] ) || empty( $input['cron_secret'] ) ) {
            $input['cron_secret'] = wp_generate_password( 32, false );
        } else {
            $input['cron_secret'] = sanitize_text_field( $input['cron_secret'] );
        }

        if ( isset( $input['profiles'] ) ) {
            foreach ( $input['profiles'] as $id => &$profile ) {
                $profile['enabled']           = isset( $profile['enabled'] ) ? 1 : 0;
                $profile['checkuser']         = sanitize_text_field( $profile['checkuser'] );
                $profile['warning_duration']  = absint( $profile['warning_duration'] );
                $profile['trigger_duration']  = absint( $profile['trigger_duration'] );
                $profile['trigger_subject']   = sanitize_text_field( $profile['trigger_subject'] );
                $profile['trigger_message']   = sanitize_textarea_field( $profile['trigger_message'] );
                $profile['trigger_recipients'] = sanitize_text_field( $profile['trigger_recipients'] );
                $raw_anhang_ids = isset( $profile['trigger_attachments'] ) ? $profile['trigger_attachments'] : '';
                $anhang_ids     = array_filter( array_map( 'absint', explode( ',', (string) $raw_anhang_ids ) ) );
                $profile['trigger_attachments'] = array_values( array_unique( $anhang_ids ) );
                $profile['reminder_count']    = absint( $profile['reminder_count'] );
                $profile['reminder_interval'] = max( 1, absint( $profile['reminder_interval'] ) );

                $old_profile = isset( $old_options['profiles'][ $id ] ) ? $old_options['profiles'][ $id ] : array();
                $profile['warning_last_sent']  = isset( $old_profile['warning_last_sent'] ) ? $old_profile['warning_last_sent'] : 0;
                $profile['trigger_last_sent']  = isset( $old_profile['trigger_last_sent'] ) ? $old_profile['trigger_last_sent'] : 0;
                $profile['reminder_count']    = isset( $old_profile['reminder_count'] ) ? $old_profile['reminder_count'] : 0;
                $profile['reminder_last_sent'] = isset( $old_profile['reminder_last_sent'] ) ? $old_profile['reminder_last_sent'] : 0;
            }
        }
        return $input;
    }

    public function admin_page_html() {
        if ( ! current_user_can( 'manage_options' ) ) return;

        $users = get_users( array( 'fields' => array( 'ID', 'display_name', 'user_login' ) ) );
        $logs = $this->get_logs();
        $cron_url = rest_url( 'totmanncheck/v1/run' ) . '?key=' . $this->options['cron_secret'];

        $translations = totmanncheck_get_language();

        ?>
        <div class="wrap">
            <h1 class="totmann-page-title">
                <?php echo esc_html( $translations['totmanncheck']['plugin_name'] ); ?>
                <span class="totmann-version">v<?php echo esc_html( TOTMANNCHECK_VERSION ); ?></span>
            </h1>

            <h2 class="title"><?php echo esc_html( $translations['totmanncheck']['automation'] ); ?></h2>
            <p><?php echo esc_html( $translations['totmanncheck']['rest_api_url_desc'] ); ?></p>
            <table class="form-table">
                <tr>
                    <th><?php echo esc_html( $translations['totmanncheck']['rest_api_url_label'] ); ?></th>
                    <td>
                        <div class="totmann-cron-url"><?php echo esc_url( $cron_url ); ?></div>
                    </td>
                </tr>
                <tr>
                    <th><?php echo esc_html( $translations['totmanncheck']['wp_cli_command'] ); ?></th>
                    <td>
                        <code>wp totmanncheck run --allow-root</code>
                        <p class="description"><?php echo esc_html( $translations['totmanncheck']['wp_cli_desc'] ); ?></p>
                    </td>
                </tr>
            </table>

            <form method="post" action="options.php">
                <?php settings_fields( 'totmanncheck_options_group' ); ?>

                <h2 class="title"><?php echo esc_html( $translations['totmanncheck']['general_settings'] ); ?></h2>
                <table class="form-table">
                    <tr>
                        <th><?php echo esc_html( $translations['totmanncheck']['keep_data'] ); ?></th>
                        <td>
                            <label>
                                <input type="checkbox" name="totmanncheck_settings[keep_data]" value="1" <?php checked( $this->options['keep_data'], 1 ); ?> />
                                <?php echo esc_html( $translations['totmanncheck']['keep_data_desc'] ); ?>
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="cron_secret"><?php echo esc_html( $translations['totmanncheck']['secret_key'] ); ?></label></th>
                        <td>
                            <input type="text" id="cron_secret" name="totmanncheck_settings[cron_secret]" value="<?php echo esc_attr( $this->options['cron_secret'] ); ?>" class="regular-text" />
                        </td>
                    </tr>
                </table>

                <h2 class="title"><?php echo esc_html( $translations['totmanncheck']['profiles'] ); ?></h2>

                <div class="totmann-tabs">
                    <?php for ( $i = 1; $i <= 10; $i++ ) : ?>
                        <div class="totmann-tab <?php echo $i === 1 ? 'active' : ''; ?>" data-target="tab-<?php echo $i; ?>">
                            <?php printf( $translations['totmanncheck']['profile'], $i ); ?>
                        </div>
                    <?php endfor; ?>
                </div>

                <?php for ( $i = 1; $i <= 10; $i++ ) :
                    $p = $this->options['profiles'][ $i ];
                ?>
                    <div id="tab-<?php echo $i; ?>" class="totmann-tab-content <?php echo $i === 1 ? 'active' : ''; ?>">
                        <table class="form-table">
                            <tr>
                                <th><?php echo esc_html( $translations['totmanncheck']['profile_enabled'] ); ?></th>
                                <td>
                                    <input type="checkbox" name="totmanncheck_settings[profiles][<?php echo $i; ?>][enabled]" value="1" <?php checked( $p['enabled'], 1 ); ?> />
                                </td>
                            </tr>
                            <tr>
                                <th><label for="checkuser_<?php echo $i; ?>"><?php echo esc_html( $translations['totmanncheck']['checkuser'] ); ?></label></th>
                                <td>
                                    <select id="checkuser_<?php echo $i; ?>" name="totmanncheck_settings[profiles][<?php echo $i; ?>][checkuser]">
                                        <?php if ( empty( $users ) ) : ?>
                                            <option value=""><?php echo esc_html( $translations['totmanncheck']['no_users'] ); ?></option>
                                        <?php else : ?>
                                            <?php foreach ( $users as $user ) : ?>
                                                <option value="<?php echo esc_attr( $user->ID ); ?>" <?php selected( $p['checkuser'], $user->ID ); ?>>
                                                    <?php echo esc_html( $user->display_name . ' (' . $user->user_login . ')' ); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                        <option value=""><?php echo esc_html( $translations['totmanncheck']['select_user'] ); ?></option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="warning_duration_<?php echo $i; ?>"><?php echo esc_html( $translations['totmanncheck']['warning_duration'] ); ?></label></th>
                                <td>
                                    <input type="number" min="1" max="100000" id="warning_duration_<?php echo $i; ?>" name="totmanncheck_settings[profiles][<?php echo $i; ?>][warning_duration]" value="<?php echo esc_attr( $p['warning_duration'] ); ?>" class="regular-text" />
                                    <p class="description"><?php echo esc_html( $translations['totmanncheck']['warning_duration_desc'] ); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="trigger_duration_<?php echo $i; ?>"><?php echo esc_html( $translations['totmanncheck']['trigger_duration'] ); ?></label></th>
                                <td>
                                    <input type="number" min="1" max="100000" id="trigger_duration_<?php echo $i; ?>" name="totmanncheck_settings[profiles][<?php echo $i; ?>][trigger_duration]" value="<?php echo esc_attr( $p['trigger_duration'] ); ?>" class="regular-text" />
                                    <p class="description"><?php echo esc_html( $translations['totmanncheck']['trigger_duration_desc'] ); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="reminder_count_<?php echo $i; ?>"><?php echo esc_html( $translations['totmanncheck']['reminder_count'] ); ?></label></th>
                                <td>
                                    <input type="number" min="0" max="100" id="reminder_count_<?php echo $i; ?>" name="totmanncheck_settings[profiles][<?php echo $i; ?>][reminder_count]" value="<?php echo esc_attr( $p['reminder_count'] ); ?>" class="small-text" />
                                    <p class="description"><?php echo esc_html( $translations['totmanncheck']['reminder_count_desc'] ); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="reminder_interval_<?php echo $i; ?>"><?php echo esc_html( $translations['totmanncheck']['reminder_interval'] ); ?></label></th>
                                <td>
                                    <input type="number" min="1" max="100000" id="reminder_interval_<?php echo $i; ?>" name="totmanncheck_settings[profiles][<?php echo $i; ?>][reminder_interval]" value="<?php echo esc_attr( $p['reminder_interval'] ); ?>" class="regular-text" />
                                    <p class="description"><?php echo esc_html( $translations['totmanncheck']['reminder_interval_desc'] ); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="trigger_subject_<?php echo $i; ?>"><?php echo esc_html( $translations['totmanncheck']['trigger_subject'] ); ?></label></th>
                                <td>
                                    <input type="text" id="trigger_subject_<?php echo $i; ?>" name="totmanncheck_settings[profiles][<?php echo $i; ?>][trigger_subject]" value="<?php echo esc_attr( $p['trigger_subject'] ); ?>" class="regular-text" />
                                    <p class="description"><?php echo esc_html( $translations['totmanncheck']['trigger_subject_desc'] ); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="trigger_message_<?php echo $i; ?>"><?php echo esc_html( $translations['totmanncheck']['trigger_message'] ); ?></label></th>
                                <td>
                                    <textarea id="trigger_message_<?php echo $i; ?>" name="totmanncheck_settings[profiles][<?php echo $i; ?>][trigger_message]" rows="5" class="large-text"><?php echo esc_textarea( $p['trigger_message'] ); ?></textarea>
                                    <p class="description"><?php echo esc_html( $translations['totmanncheck']['trigger_message_desc'] ); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="trigger_recipients_<?php echo $i; ?>"><?php echo esc_html( $translations['totmanncheck']['trigger_recipients'] ); ?></label></th>
                                <td>
                                    <input type="text" id="trigger_recipients_<?php echo $i; ?>" name="totmanncheck_settings[profiles][<?php echo $i; ?>][trigger_recipients]" value="<?php echo esc_attr( $p['trigger_recipients'] ); ?>" class="large-text" />
                                </td>
                            </tr>
                            <tr>
                                <th><label for="trigger_attachments_<?php echo $i; ?>"><?php echo esc_html( $translations['totmanncheck']['trigger_attachments'] ); ?></label></th>
                                <td>
                                    <input type="hidden" id="trigger_attachments_<?php echo $i; ?>" name="totmanncheck_settings[profiles][<?php echo $i; ?>][trigger_attachments]" value="<?php echo esc_attr( implode( ',', array_filter( (array) $p['trigger_attachments'] ) ) ); ?>" />
                                    <button type="button" class="button totmann-anhang-auswaehlen" data-target="trigger_attachments_<?php echo $i; ?>"><?php echo esc_html( $translations['totmanncheck']['select_attachment'] ); ?></button>
                                    <p class="description"><?php echo esc_html( $translations['totmanncheck']['attachment_desc'] ); ?></p>
                                    <div class="totmann-anhang-liste" id="trigger_attachments_<?php echo $i; ?>_liste">
                                        <?php
                                        foreach ( array_filter( (array) $p['trigger_attachments'] ) as $att_id ) :
                                            $att_title = get_the_title( $att_id );
                                            $label = $att_title ? $att_title : sprintf( __( 'File-ID %d', 'totmanncheck' ), $att_id );
                                            ?>
                                            <span class="totmann-anhang-chip" data-id="<?php echo esc_attr( $att_id ); ?>">
                                                <?php echo esc_html( $label ); ?>
                                                <a href="#" class="totmann-anhang-chip-remove"><?php echo esc_html( $translations['totmanncheck']['remove'] ); ?></a>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th><?php echo esc_html( $translations['totmanncheck']['action'] ); ?></th>
                                <td>
                                    <a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=totmanncheck_trigger_test&profile=' . $i ), 'totmanncheck_trigger_test_' . $i ) ); ?>" class="button button-secondary">
                                        <?php echo esc_html( $translations['totmanncheck']['send_test'] ); ?>
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </div>
                <?php endfor; ?>

                <?php submit_button( __( 'Save Settings', 'totmanncheck' ) ); ?>
            </form>

            <h2 class="title"><?php echo esc_html( $translations['totmanncheck']['logbook'] ); ?></h2>
            <table class="totmann-log-table widefat striped">
                <thead>
                    <tr>
                        <th><?php echo esc_html( $translations['totmanncheck']['log_time'] ); ?></th>
                        <th><?php echo esc_html( $translations['totmanncheck']['log_user'] ); ?></th>
                        <th><?php echo esc_html( $translations['totmanncheck']['log_profile'] ); ?></th>
                        <th><?php echo esc_html( $translations['totmanncheck']['log_recipients'] ); ?></th>
                        <th><?php echo esc_html( $translations['totmanncheck']['log_result'] ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( empty( $logs ) ) : ?>
                        <tr><td colspan="5"><?php echo esc_html( $translations['totmanncheck']['no_logs'] ); ?></td></tr>
                    <?php else : foreach ( $logs as $log ) : ?>
                        <tr>
                            <td><?php echo esc_html( $log->log_time ); ?></td>
                            <td><?php echo esc_html( $log->user_checked ); ?></td>
                            <td><?php echo esc_html( $log->profile_id ); ?></td>
                            <td><?php echo esc_html( $log->recipients ); ?></td>
                            <td><?php echo esc_html( $log->result ); ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    public function handle_trigger_test() {
        if ( ! isset( $_GET['profile'] ) || ! current_user_can( 'manage_options' ) ) wp_die( __( 'Permission denied.', 'totmanncheck' ) );
        $profile_id = absint( $_GET['profile'] );
        check_admin_referer( 'totmanncheck_trigger_test_' . $profile_id );

        $profile = $this->options['profiles'][ $profile_id ];
        $user = ! empty( $profile['checkuser'] ) ? get_userdata( $profile['checkuser'] ) : false;
        $last_activity_gmt = $user ? $this->get_last_activity( $user ) : null;

        $result = $this->send_email( $profile, true, $user ?: null, $last_activity_gmt );
        $this->add_log( $profile['checkuser'], $profile_id, $profile['trigger_recipients'], $result );

        wp_redirect( admin_url( 'tools.php?page=totmanncheck&test=1' ) );
        exit;
    }

    public function run_check() {
        global $wpdb;
        $current_time_gmt = current_time( 'timestamp', 1 );

        foreach ( $this->options['profiles'] as $id => $p ) {
            if ( ! $p['enabled'] || empty( $p['checkuser'] ) ) continue;

            $user = get_userdata( $p['checkuser'] );
            if ( ! $user ) {
                $this->add_log( 'Unknown (ID: ' . $p['checkuser'] . ')', $id, '-', __( 'Error: User deleted or invalid.', 'totmanncheck' ) );
                continue;
            }

            $last_activity_gmt = $this->get_last_activity( $user );

            $diff_minutes = ( $current_time_gmt - $last_activity_gmt ) / 60;

            if ( $p['warning_last_sent'] > 0 && $last_activity_gmt > $p['warning_last_sent'] ) {
                $this->options['profiles'][ $id ]['warning_last_sent'] = 0;
            }
            if ( $p['trigger_last_sent'] > 0 && $last_activity_gmt > $p['trigger_last_sent'] ) {
                $this->options['profiles'][ $id ]['trigger_last_sent']         = 0;
                $this->options['profiles'][ $id ]['reminder_count']            = 0;
                $this->options['profiles'][ $id ]['reminder_last_sent']       = 0;
            }

            $p['warning_last_sent']  = $this->options['profiles'][ $id ]['warning_last_sent'];
            $p['trigger_last_sent']  = $this->options['profiles'][ $id ]['trigger_last_sent'];
            $p['reminder_count']     = $this->options['profiles'][ $id ]['reminder_count'];
            $p['reminder_last_sent'] = $this->options['profiles'][ $id ]['reminder_last_sent'];

            if ( $p['warning_last_sent'] == 0 && $diff_minutes > $p['warning_duration'] && $diff_minutes < $p['trigger_duration'] ) {
                $subject = '[Warning] ' . $p['trigger_subject'];
                $message = $p['trigger_message'];

                $subject = $this->replace_placeholders( $subject, $user, $last_activity_gmt );
                $message = $this->replace_placeholders( $message, $user, $last_activity_gmt );

                $sent = wp_mail( $user->user_email, $subject, $message );
                $result = $sent ? __( 'Warning sent to Check User', 'totmanncheck' ) : __( 'Error: Warning could not be sent', 'totmanncheck' );
                $this->add_log( $user->user_login, $id, $user->user_email, $result );
                if ( $sent ) {
                    $this->options['profiles'][ $id ]['warning_last_sent'] = $current_time_gmt;
                    $p['warning_last_sent'] = $current_time_gmt;
                }
            }

            if ( $p['trigger_last_sent'] == 0 && $diff_minutes > $p['trigger_duration'] ) {
                $result = $this->send_email( $p, false, $user, $last_activity_gmt );
                $this->add_log( $user->user_login, $id, $p['trigger_recipients'], $result );
                if ( strpos( $result, 'sent' ) !== false ) {
                    $this->options['profiles'][ $id ]['trigger_last_sent'] = $current_time_gmt;
                    $p['trigger_last_sent'] = $current_time_gmt;
                }
            }

            if ( $p['trigger_last_sent'] > 0 && $p['reminder_count'] > 0 && $p['reminder_count'] < $p['reminder_count'] ) {
                $reference_time = $p['reminder_last_sent'] > 0 ? $p['reminder_last_sent'] : $p['trigger_last_sent'];
                $next_due = $reference_time + ( $p['reminder_interval'] * 60 );

                if ( $current_time_gmt >= $next_due ) {
                    $reminder_num = $p['reminder_count'] + 1;
                    $result = $this->send_email( $p, false, $user, $last_activity_gmt, $reminder_num );
                    $success = ( strpos( $result, 'sent' ) !== false );

                    $log_message = $success
                        ? sprintf( __( '%d. Reminder sent', 'totmanncheck' ), $reminder_num )
                        : sprintf( __( 'Error: %d. Reminder could not be sent (%s)', 'totmanncheck' ), $reminder_num, $result );
                    $this->add_log( $user->user_login, $id, $p['trigger_recipients'], $log_message );

                    if ( $success ) {
                        $this->options['profiles'][ $id ]['reminder_count']     = $reminder_num;
                        $this->options['profiles'][ $id ]['reminder_last_sent'] = $current_time_gmt;
                        $p['reminder_count']     = $reminder_num;
                        $p['reminder_last_sent'] = $current_time_gmt;
                    }
                }
            }
        }
        update_option( 'totmanncheck_settings', $this->options );
    }

    private function get_last_activity( $user ) {
        global $wpdb;
        $last_post = $wpdb->get_var( $wpdb->prepare(
            "SELECT post_modified_gmt FROM $wpdb->posts WHERE post_author = %d AND post_type IN ('post', 'page') ORDER BY post_modified_gmt DESC LIMIT 1",
            $user->ID
        ) );
        $last_activity_gmt = $last_post ? strtotime( $last_post . ' UTC' ) : 0;
        if ( $last_activity_gmt == 0 ) $last_activity_gmt = strtotime( $user->user_registered . ' UTC' );
        return $last_activity_gmt;
    }

    private function replace_placeholders( $text, $user, $last_activity_gmt ) {
        if ( empty( $text ) ) return $text;
        $checked_user            = $user ? $user->user_login : '';
        $last_activity_formatted = $last_activity_gmt ? wp_date( 'd.m.Y H:i', $last_activity_gmt ) : '';
        return str_ireplace(
            array( '{Checked_User}', '{Last_Activity}' ),
            array( $checked_user, $last_activity_formatted ),
            $text
        );
    }

    private function send_email( $profile, $is_test = false, $user = null, $last_activity_gmt = null, $reminder_num = null ) {
        $raw_emails = preg_split( '/[;,]/', $profile['trigger_recipients'] );
        $valid_emails = array();
        $invalid_emails = array();

        foreach ( $raw_emails as $email ) {
            $email = trim( $email );
            if ( empty( $email ) ) continue;
            if ( is_email( $email ) ) $valid_emails[] = $email;
            else $invalid_emails[] = $email;
        }

        if ( empty( $valid_emails ) ) return __( 'Error: No valid recipients provided.', 'totmanncheck' );

        $headers = array( 'Content-Type: text/plain; charset=UTF-8' );
        $attachments = array();

        if ( ! empty( $profile['trigger_attachments'] ) ) {
            foreach ( array_filter( (array) $profile['trigger_attachments'] ) as $att_id ) {
                $att_path = get_attached_file( $att_id );
                if ( $att_path && file_exists( $att_path ) ) {
                    $attachments[] = $att_path;
                } else {
                    $this->add_log( 'System', 0, implode( ',', $valid_emails ), sprintf( __( 'Error: Attachment (ID %d) not found.', 'totmanncheck' ), $att_id ) );
                }
            }
        }

        $subject = $is_test ? '[TEST] ' . $profile['trigger_subject'] : $profile['trigger_subject'];
        if ( $reminder_num ) {
            $subject .= ' | ' . sprintf( __( '%d. Reminder', 'totmanncheck' ), $reminder_num );
        }
        $message = $profile['trigger_message'];

        $subject = $this->replace_placeholders( $subject, $user, $last_activity_gmt );
        $message = $this->replace_placeholders( $message, $user, $last_activity_gmt );

        $sent = wp_mail( $valid_emails, $subject, $message, $headers, $attachments );

        if ( $sent ) {
            $result = __( 'Alert sent', 'totmanncheck' );
            if ( ! empty( $invalid_emails ) ) $result .= sprintf( __( ' (Warning: %d invalid addresses ignored)', 'totmanncheck' ), count( $invalid_emails ) );
            return $result;
        } else {
            return __( 'Error: Mail send failed (SMTP error or plugin conflict).', 'totmanncheck' );
        }
    }

    private function add_log( $user, $profile_id, $recipients, $result ) {
        global $wpdb;
        $table_name = TOTMANNCHECK_DB_TABLE;

        $wpdb->insert( $table_name, array(
            'log_time'     => current_time( 'mysql' ),
            'user_checked' => $user,
            'profile_id'   => $profile_id,
            'recipients'   => $recipients,
            'result'       => $result
        ), array( '%s', '%s', '%d', '%s', '%s' ) );

        $count = $wpdb->get_var( "SELECT COUNT(*) FROM $table_name" );
        if ( $count > 1000 ) {
            $to_delete = $count - 1000;
            $wpdb->query( $wpdb->prepare( "DELETE FROM $table_name ORDER BY id ASC LIMIT %d", $to_delete ) );
        }
    }

    private function get_logs() {
        global $wpdb;
        return $wpdb->get_results( "SELECT * FROM " . TOTMANNCHECK_DB_TABLE . " ORDER BY id DESC LIMIT 100" );
    }
}

new TotmannCheck();
