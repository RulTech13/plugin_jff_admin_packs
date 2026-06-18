<?php
/**
 * Plugin Name: JFF Admin Packs
 * Description: Gestion de packs para JFF integrado por shortcode [jff_packs].
 * Version: 1.0.0
 * Author: JFF
 */

if (!defined('ABSPATH')) {
    exit;
}

define('JFF_PACKS_PLUGIN_FILE', __FILE__);
define('JFF_PACKS_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('JFF_PACKS_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once JFF_PACKS_PLUGIN_PATH . 'includes/class-jff-packs-db.php';
require_once JFF_PACKS_PLUGIN_PATH . 'includes/class-jff-packs-admin.php';
require_once JFF_PACKS_PLUGIN_PATH . 'includes/class-jff-packs-shortcode.php';

// El esquema de la tabla 'packs' lo crea/migra el plugin de instalacion JFF.
// Aqui no se registra activation hook: este plugin solo gestiona el CRUD.

function jff_packs_bootstrap()
{
    // Procesar formularios en init (antes de enviar headers) — patrón PRG.
    add_action('init', array('JFF_Packs_Admin', 'maybe_handle_post'), 1);

    JFF_Packs_Shortcode::init();
}
add_action('plugins_loaded', 'jff_packs_bootstrap');
