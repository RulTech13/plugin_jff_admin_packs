<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Acceso al nombre de la tabla de packs.
 *
 * IMPORTANTE: el esquema de la tabla (creacion y migraciones) es propiedad del
 * plugin de instalacion "JFF Fishing Bookings" (JFF_FB_Database::create_tables()).
 * Este plugin solo gestiona el CRUD sobre esa tabla; no crea ni altera columnas.
 */
class JFF_Packs_DB
{
    public static function get_table_name()
    {
        global $wpdb;

        // Mismo nombre que genera el plugin de instalacion: {prefix}jff-packs.
        if (defined('JFF_FB_TABLE_PREFIX')) {
            return $wpdb->prefix . JFF_FB_TABLE_PREFIX . 'packs';
        }

        return $wpdb->prefix . 'jff-packs';
    }
}
