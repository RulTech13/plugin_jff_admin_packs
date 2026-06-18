<?php

if (!defined('ABSPATH')) {
    exit;
}

class JFF_Packs_Admin
{
    /**
     * Procesamiento PRG: se ejecuta en el hook init (antes de headers).
     * Valida, procesa, guarda mensajes en transient y redirige.
     */
    public static function maybe_handle_post()
    {
        if ('POST' !== $_SERVER['REQUEST_METHOD'] || empty($_POST['jff_packs_nonce'])) {
            return;
        }

        if (!is_user_logged_in() || !current_user_can('manage_options')) {
            return;
        }

        $messages = self::handle_post();

        $transient_key = 'jff_packs_msg_' . get_current_user_id();
        set_transient($transient_key, $messages, MINUTE_IN_SECONDS);

        // Usar la URL enviada por el formulario (fiable); fallback a referer y home.
        if (!empty($_POST['_jff_return_url'])) {
            $redirect = esc_url_raw(wp_unslash($_POST['_jff_return_url']));
        } else {
            $redirect = wp_get_referer();
        }
        if (!$redirect) {
            $redirect = home_url('/');
        }

        // Tras crear o bloquear/desbloquear, volver al listado sin edit_pack en la URL.
        $action = isset($_POST['jff_action']) ? sanitize_key(wp_unslash($_POST['jff_action'])) : '';
        if (in_array($action, array('create', 'toggle'), true)) {
            $redirect = remove_query_arg('edit_pack', $redirect);
        }

        wp_safe_redirect($redirect);
        exit;
    }

    public static function render_shortcode_page()
    {
        if (!current_user_can('manage_options')) {
            return '<p>No tienes permisos para gestionar packs.</p>';
        }

        return self::render_interface();
    }

    private static function render_interface()
    {
        $is_shortcode = true;
        // Leer mensajes guardados por maybe_handle_post() tras el redirect PRG.
        $messages        = array();
        $transient_key   = 'jff_packs_msg_' . get_current_user_id();
        $saved_messages  = get_transient($transient_key);
        if (false !== $saved_messages) {
            $messages = $saved_messages;
            delete_transient($transient_key);
        }

        $table_name = JFF_Packs_DB::get_table_name();
        global $wpdb;

        $safe_table = "`{$table_name}`";

        $max_people_filter = isset($_GET['max_personas']) ? absint($_GET['max_personas']) : 0;

        if ($max_people_filter > 0) {
            $packs = $wpdb->get_results(
                $wpdb->prepare(
                    "SELECT * FROM {$safe_table} WHERE max_personas = %d ORDER BY activo DESC, id DESC",
                    $max_people_filter
                )
            );
        } else {
            $packs = $wpdb->get_results("SELECT * FROM {$safe_table} ORDER BY activo DESC, max_personas ASC, id DESC");
        }

        $max_people_options = $wpdb->get_col("SELECT DISTINCT max_personas FROM {$safe_table} ORDER BY max_personas ASC");

        $edit_pack = null;
        if (isset($_GET['edit_pack'])) {
            $edit_id = absint($_GET['edit_pack']);
            if ($edit_id > 0) {
                $edit_pack = $wpdb->get_row(
                    $wpdb->prepare("SELECT * FROM {$safe_table} WHERE id = %d", $edit_id)
                );
            }
        }

        $base_list_url = remove_query_arg(array('edit_pack'));

        ob_start();
        require JFF_PACKS_PLUGIN_PATH . 'admin/views/packs-page.php';

        return ob_get_clean();
    }

    private static function handle_post()
    {
        global $wpdb;

        $messages = array();

        if (!isset($_POST['jff_packs_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['jff_packs_nonce'])), 'jff_packs_action')) {
            $messages[] = array(
                'type' => 'error',
                'text' => 'Nonce invalido. Recarga la pagina e intentalo de nuevo.',
            );
            return $messages;
        }

        $action     = isset($_POST['jff_action']) ? sanitize_key(wp_unslash($_POST['jff_action'])) : '';
        $table_name = JFF_Packs_DB::get_table_name();

        if ('create' === $action || 'update' === $action) {
            $name        = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
            $description = isset($_POST['description']) ? sanitize_textarea_field(wp_unslash($_POST['description'])) : '';
            $price       = self::parse_price(isset($_POST['price']) ? wp_unslash($_POST['price']) : '0');
            $max_people  = isset($_POST['max_personas']) ? absint($_POST['max_personas']) : 1;

            if ('' === $name) {
                $messages[] = array('type' => 'error', 'text' => 'El nombre del pack es obligatorio.');
                return $messages;
            }

            if ($price < 0) {
                $messages[] = array('type' => 'error', 'text' => 'El precio no puede ser negativo.');
                return $messages;
            }

            if ($max_people < 1) {
                $messages[] = array('type' => 'error', 'text' => 'El maximo de personas debe ser mayor o igual a 1.');
                return $messages;
            }

            $data = array(
                'nombre'       => $name,
                'descripcion'  => $description,
                'precio'       => number_format($price, 2, '.', ''),
                'max_personas' => $max_people,
            );

            if ('create' === $action) {
                $inserted = $wpdb->insert(
                    $table_name,
                    $data,
                    array('%s', '%s', '%f', '%d')
                );

                if (false === $inserted) {
                    $messages[] = array('type' => 'error', 'text' => 'No se pudo crear el pack.');
                    return $messages;
                }

                $messages[] = array('type' => 'success', 'text' => 'Pack creado correctamente.');
            } else {
                $pack_id = isset($_POST['pack_id']) ? absint($_POST['pack_id']) : 0;
                if ($pack_id <= 0) {
                    $messages[] = array('type' => 'error', 'text' => 'ID de pack invalido.');
                    return $messages;
                }

                $updated = $wpdb->update(
                    $table_name,
                    $data,
                    array('id' => $pack_id),
                    array('%s', '%s', '%f', '%d'),
                    array('%d')
                );

                if (false === $updated) {
                    $messages[] = array('type' => 'error', 'text' => 'No se pudo actualizar el pack.');
                    return $messages;
                }

                $messages[] = array('type' => 'success', 'text' => 'Pack actualizado correctamente.');
            }
        }

        if ('toggle' === $action) {
            $pack_id = isset($_POST['pack_id']) ? absint($_POST['pack_id']) : 0;
            if ($pack_id <= 0) {
                $messages[] = array('type' => 'error', 'text' => 'ID de pack invalido.');
                return $messages;
            }

            $current_pack = $wpdb->get_row(
                $wpdb->prepare("SELECT id, activo FROM `{$table_name}` WHERE id = %d", $pack_id)
            );

            if (!$current_pack) {
                $messages[] = array('type' => 'error', 'text' => 'El pack no existe.');
                return $messages;
            }

            $new_status = (int) $current_pack->activo === 1 ? 0 : 1;

            $updated = $wpdb->update(
                $table_name,
                array(
                    'activo' => $new_status,
                ),
                array('id' => $pack_id),
                array('%d'),
                array('%d')
            );

            if (false === $updated) {
                $messages[] = array('type' => 'error', 'text' => 'No se pudo cambiar el estado del pack.');
                return $messages;
            }

            $messages[] = array(
                'type' => 'success',
                'text' => 1 === $new_status ? 'Pack desbloqueado correctamente.' : 'Pack bloqueado correctamente.',
            );
        }

        // Mismo grupo de caché que usa el plugin de instalacion (JFF_FB_SLUG).
        $cache_group = defined('JFF_FB_SLUG') ? JFF_FB_SLUG : 'jff_fb';
        wp_cache_delete('packs_active', $cache_group);
        if (isset($pack_id) && $pack_id > 0) {
            wp_cache_delete('pack_' . $pack_id, $cache_group);
        }

        return $messages;
    }

    private static function parse_price($raw_price)
    {
        $normalized = str_replace(',', '.', sanitize_text_field($raw_price));
        $price      = (float) $normalized;

        return round($price, 2);
    }
}
