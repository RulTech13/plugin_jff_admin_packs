<?php

if (!defined('ABSPATH')) {
    exit;
}

class JFF_Packs_Shortcode
{
    public static function init()
    {
        add_shortcode('jff_packs', array(__CLASS__, 'render_shortcode'));
    }

    public static function render_shortcode($atts)
    {
        if (current_user_can('manage_options')) {
            return JFF_Packs_Admin::render_shortcode_page();
        }

        global $wpdb;

        $table_name = JFF_Packs_DB::get_table_name();
        $packs      = $wpdb->get_results("SELECT id, nombre, descripcion, precio FROM `{$table_name}` WHERE activo = 1 ORDER BY id DESC");

        if (empty($packs)) {
            return '<p>No hay packs disponibles en este momento.</p>';
        }

        ob_start();
        ?>
        <style>
            .jff-packs-shortcode ul { margin: 0; padding: 0; list-style: none; }
            .jff-packs-shortcode li { border: 1px solid #d9dde3; border-radius: 10px; padding: 14px; margin-bottom: 10px; background: #fff; }
            .jff-packs-shortcode strong { display: block; margin-bottom: 6px; color: #1f2937; }
        </style>
        <div class="jff-packs-shortcode">
            <ul>
                <?php foreach ($packs as $pack) : ?>
                    <li>
                        <strong><?php echo esc_html($pack->nombre); ?></strong>
                        <div><?php echo esc_html($pack->descripcion); ?></div>
                        <div><?php echo esc_html(number_format_i18n((float) $pack->precio, 2)); ?> EUR</div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php
        return ob_get_clean();
    }
}
