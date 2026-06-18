<?php
if (!defined('ABSPATH')) {
    exit;
}

$is_editing = !empty($edit_pack);
?>
<style>
    .jff-packs-wrap {
        --jff-primary: #1A364A;
        --jff-primary-dark: #122638;
        --jff-secondary: #D9530D;
        --jff-secondary-dark: #b84509;
        --jff-bg: #f5f7f9;
        --jff-white: #ffffff;
        --jff-text: #1e2a35;
        --jff-text-muted: #6b7b8a;
        --jff-border: #d0d8e0;
        --jff-success: #1a7a3b;
        --jff-success-bg: #e6f9ee;
        --jff-danger: #c0392b;
        --jff-danger-bg: #fdecea;

        max-width: 1120px;
        margin: 16px auto;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
        color: var(--jff-text);
    }

    .jff-packs-wrap .jff-card {
        background: var(--jff-white);
        border: 1px solid var(--jff-border);
        border-radius: 10px;
        box-shadow: 0 2px 16px rgba(26, 54, 74, 0.12);
        padding: 18px;
        margin-bottom: 16px;
    }

    .jff-packs-wrap .jff-panel {
        background: var(--jff-white);
        border-radius: 10px;
        box-shadow: 0 2px 16px rgba(26, 54, 74, 0.12);
        overflow: hidden;
        border: 1px solid var(--jff-border);
        margin-bottom: 16px;
    }

    .jff-packs-wrap .jff-panel-header {
        display: flex;
        align-items: center;
        gap: 14px;
        background: var(--jff-primary);
        padding: 18px 24px;
        color: #fff;
    }

    .jff-packs-wrap .jff-panel-header-icon {
        font-size: 1.8rem;
        line-height: 1;
        flex-shrink: 0;
    }

    .jff-packs-wrap .jff-panel-title {
        margin: 0 0 2px;
        font-size: 1.15rem;
        font-weight: 700;
        color: #fff;
        line-height: 1.3;
    }

    .jff-packs-wrap .jff-panel-subtitle {
        margin: 0;
        font-size: 0.78rem;
        color: rgba(255, 255, 255, 0.72);
    }

    .jff-packs-wrap .jff-panel-body {
        padding: 18px;
    }

    .jff-packs-wrap h1 {
        margin: 0;
        font-size: 1.35rem;
        color: var(--jff-primary);
    }

    .jff-packs-wrap h2 {
        margin: 0 0 12px;
        font-size: 1.05rem;
        color: var(--jff-primary);
    }

    .jff-packs-wrap p {
        color: var(--jff-text-muted);
    }

    .jff-packs-wrap table.widefat {
        border-collapse: collapse;
        width: 100%;
        background: var(--jff-white);
        border: 1px solid var(--jff-border);
        border-radius: 8px;
        overflow: hidden;
    }

    .jff-packs-wrap table.widefat th,
    .jff-packs-wrap table.widefat td {
        border-bottom: 1px solid #e6ebf0;
        padding: 10px;
        text-align: left;
        vertical-align: top;
    }

    .jff-packs-wrap table.widefat th {
        background: #f1f5f8;
        color: var(--jff-primary);
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    /* Packs inactivos (bloqueados): texto en rojo para distinguirlos.
       Se fuerza con !important para ganar al CSS de tablas del tema en frontend.
       Los botones conservan su color (lo definen directamente, no lo heredan). */
    .jff-packs-wrap table.widefat tr.jff-pack-inactive > td {
        color: var(--jff-danger) !important;
    }

    .jff-packs-wrap .button,
    .jff-packs-wrap button.button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        border: 1px solid var(--jff-border);
        background: #f4f7fa;
        color: var(--jff-primary);
        border-radius: 6px;
        padding: 7px 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .jff-packs-wrap .button.button-primary,
    .jff-packs-wrap button.button-primary {
        background: var(--jff-secondary);
        border-color: var(--jff-secondary);
        color: #fff;
    }

    .jff-packs-wrap .button.button-primary:hover,
    .jff-packs-wrap button.button-primary:hover {
        background: var(--jff-secondary-dark);
        border-color: var(--jff-secondary-dark);
    }

    .jff-packs-wrap input[type="text"],
    .jff-packs-wrap input[type="number"],
    .jff-packs-wrap textarea,
    .jff-packs-wrap select {
        border: 1px solid var(--jff-border);
        border-radius: 6px;
        min-height: 38px;
        padding: 7px 10px;
    }

    .jff-packs-wrap .notice {
        border-left: 4px solid var(--jff-danger);
        background: var(--jff-danger-bg);
        padding: 8px 12px;
        margin: 10px 0;
    }

    .jff-packs-wrap .notice-success {
        border-left-color: var(--jff-success);
        background: var(--jff-success-bg);
    }

    .jff-packs-wrap .notice p {
        margin: 0;
        color: #18303d;
    }

    .jff-packs-wrap .jff-toolbar {
        margin: 12px 0 16px;
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
    }

    .jff-packs-wrap .jff-toolbar .button,
    .jff-packs-wrap .jff-toolbar button.button,
    .jff-packs-wrap .jff-toolbar select {
        height: 36px;
        min-width: 100px;
        padding: 0 14px;
        font-size: 0.875rem;
        box-sizing: border-box;
    }

    .jff-modal-overlay {
        position: fixed;
        inset: 0;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(18, 38, 56, 0.55);
        z-index: 100000;
    }

    .jff-modal-overlay.is-open {
        display: flex;
    }

    .jff-modal-overlay .jff-modal {
        background: var(--jff-white);
        border: 1px solid var(--jff-border);
        border-radius: 12px;
        box-shadow: 0 18px 48px rgba(18, 38, 56, 0.35);
        max-width: 420px;
        width: 100%;
        padding: 24px;
        text-align: center;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
        color: var(--jff-text);
        animation: jffModalIn 0.18s ease-out;
    }

    @keyframes jffModalIn {
        from { transform: translateY(8px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .jff-modal-overlay .jff-modal-icon {
        font-size: 2.2rem;
        line-height: 1;
        margin-bottom: 8px;
    }

    .jff-modal-overlay .jff-modal-title {
        margin: 0 0 8px;
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--jff-primary);
    }

    .jff-modal-overlay .jff-modal-text {
        margin: 0 0 20px;
        font-size: 0.92rem;
        line-height: 1.5;
        color: var(--jff-text-muted);
    }

    .jff-modal-overlay .jff-modal-text strong {
        color: var(--jff-text);
    }

    .jff-modal-overlay .jff-modal-actions {
        display: flex;
        gap: 10px;
        justify-content: center;
    }

    .jff-modal-overlay .jff-modal-actions .button {
        min-width: 120px;
        height: 40px;
    }

    @media (max-width: 860px) {
        .jff-packs-wrap {
            margin: 10px auto;
        }

        .jff-packs-wrap table.widefat,
        .jff-packs-wrap thead,
        .jff-packs-wrap tbody,
        .jff-packs-wrap th,
        .jff-packs-wrap td,
        .jff-packs-wrap tr {
            display: block;
        }

        .jff-packs-wrap table.widefat thead {
            display: none;
        }

        .jff-packs-wrap table.widefat tr {
            border-bottom: 1px solid var(--jff-border);
            padding: 8px 0;
        }
    }
</style>
<div class="wrap jff-packs-wrap">
    <div class="jff-panel">
    <div class="jff-panel-header">
        <span class="jff-panel-header-icon" aria-hidden="true">📦</span>
        <div>
            <h1 class="jff-panel-title">Gestion de Packs JFF</h1>
        </div>
    </div>
    </div>

    <?php if (!empty($messages)) : ?>
        <?php foreach ($messages as $message) : ?>
            <div class="notice notice-<?php echo esc_attr($message['type'] === 'success' ? 'success' : 'error'); ?> is-dismissible">
                <p><?php echo esc_html($message['text']); ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="jff-card">

    <h2>Listado de packs</h2>
    <p>Se listan primero los activos y despues los inactivos.</p>

    <form method="get" class="jff-toolbar">
        <?php if (empty($is_shortcode)) : ?>
            <input type="hidden" name="page" value="jff-packs-admin">
        <?php endif; ?>
        <label for="max_personas_filter"><strong>Filtrar por maximo de personas:</strong></label>
        <select name="max_personas" id="max_personas_filter">
            <option value="0">Todos</option>
            <?php foreach ($max_people_options as $max_people_option) : ?>
                <?php $value = (int) $max_people_option; ?>
                <option value="<?php echo esc_attr((string) $value); ?>" <?php selected($max_people_filter, $value); ?>>
                    <?php echo esc_html('Hasta ' . $value); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="button">Aplicar</button>
        <a class="button" href="<?php echo esc_url($base_list_url); ?>">Quitar filtro</a>
    </form>

    <table class="widefat striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripcion</th>
                <th>Precio</th>
                <th>Max personas</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($packs)) : ?>
                <tr>
                    <td colspan="7">No hay packs todavia.</td>
                </tr>
            <?php else : ?>
                <?php foreach ($packs as $pack) : ?>
                    <?php $will_block = ((int) $pack->activo === 1); ?>
                    <tr class="<?php echo $will_block ? '' : 'jff-pack-inactive'; ?>">
                        <td><?php echo esc_html((string) $pack->id); ?></td>
                        <td><?php echo esc_html($pack->nombre); ?></td>
                        <td><?php echo esc_html($pack->descripcion); ?></td>
                        <td><?php echo esc_html(number_format_i18n((float) $pack->precio, 2)); ?></td>
                        <td><?php echo esc_html((string) $pack->max_personas); ?></td>
                        <td>
                            <?php echo $will_block ? 'Activo' : 'Inactivo'; ?>
                        </td>
                        <td>
                            <a class="button button-small" href="<?php echo esc_url(add_query_arg(array('edit_pack' => (int) $pack->id), $base_list_url)); ?>">Editar</a>

                            <form method="post" class="<?php echo $will_block ? 'jff-block-form' : ''; ?>" data-pack-name="<?php echo esc_attr($pack->nombre); ?>" style="display:inline-block; margin-left:6px;">
                                <?php wp_nonce_field('jff_packs_action', 'jff_packs_nonce'); ?>
                                <input type="hidden" name="_jff_return_url" value="<?php echo esc_attr(remove_query_arg('edit_pack')); ?>">
                                <input type="hidden" name="jff_action" value="toggle">
                                <input type="hidden" name="pack_id" value="<?php echo esc_attr((string) $pack->id); ?>">
                                <button type="submit" class="button button-small">
                                    <?php echo $will_block ? 'Bloquear' : 'Desbloquear'; ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    </div>

    <hr>

    <div class="jff-card">

    <h2><?php echo $is_editing ? 'Editar pack' : 'Crear nuevo pack'; ?></h2>

    <form method="post">
        <?php wp_nonce_field('jff_packs_action', 'jff_packs_nonce'); ?>
        <input type="hidden" name="jff_action" value="<?php echo $is_editing ? 'update' : 'create'; ?>">
        <input type="hidden" name="_jff_return_url" value="<?php echo esc_attr(remove_query_arg('edit_pack')); ?>">

        <?php if ($is_editing) : ?>
            <input type="hidden" name="pack_id" value="<?php echo esc_attr((int) $edit_pack->id); ?>">
        <?php endif; ?>

        <table class="form-table" role="presentation">
            <tbody>
                <tr>
                    <th scope="row"><label for="name">Nombre</label></th>
                    <td>
                        <input name="name" type="text" id="name" class="regular-text" required value="<?php echo esc_attr($is_editing ? $edit_pack->nombre : ''); ?>">
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="description">Descripcion</label></th>
                    <td>
                        <textarea name="description" id="description" class="large-text" rows="3"><?php echo esc_textarea($is_editing ? $edit_pack->descripcion : ''); ?></textarea>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="price">Precio</label></th>
                    <td>
                        <input name="price" type="number" id="price" min="0" step="0.01" required value="<?php echo esc_attr($is_editing ? number_format((float) $edit_pack->precio, 2, '.', '') : '0.00'); ?>">
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="max_personas">Maximo personas</label></th>
                    <td>
                        <input name="max_personas" type="number" id="max_personas" min="1" step="1" required value="<?php echo esc_attr($is_editing ? (int) $edit_pack->max_personas : 1); ?>">
                    </td>
                </tr>
            </tbody>
        </table>

        <p class="submit">
            <button type="submit" class="button button-primary"><?php echo $is_editing ? 'Guardar cambios' : 'Crear pack'; ?></button>
            <?php if ($is_editing) : ?>
                <a class="button" href="<?php echo esc_url($base_list_url); ?>">Cancelar</a>
            <?php endif; ?>
        </p>
    </form>

    </div>

    <div class="jff-modal-overlay" id="jff-block-modal" role="dialog" aria-modal="true" aria-labelledby="jff-block-modal-title" hidden>
        <div class="jff-modal">
            <div class="jff-modal-icon" aria-hidden="true">🔒</div>
            <h3 class="jff-modal-title" id="jff-block-modal-title">Bloquear pack</h3>
            <p class="jff-modal-text">
                Vas a bloquear <strong data-jff-pack-name></strong>. Dejará de estar disponible para nuevas reservas, pero las reservas existentes se conservan. Podrás desbloquearlo cuando quieras.
            </p>
            <div class="jff-modal-actions">
                <button type="button" class="button" data-jff-modal-cancel>Cancelar</button>
                <button type="button" class="button button-primary" data-jff-modal-confirm>Bloquear</button>
            </div>
        </div>
    </div>

    <script>
    (function () {
        var wrap = document.currentScript.closest('.jff-packs-wrap');
        if (!wrap || wrap.dataset.jffModalReady) {
            return;
        }
        wrap.dataset.jffModalReady = '1';

        var modal      = wrap.querySelector('#jff-block-modal');
        var nameTarget = modal.querySelector('[data-jff-pack-name]');
        var confirmBtn = modal.querySelector('[data-jff-modal-confirm]');
        var pendingForm = null;

        function openModal(form) {
            pendingForm = form;
            nameTarget.textContent = form.getAttribute('data-pack-name') || 'este pack';
            modal.hidden = false;
            modal.classList.add('is-open');
            confirmBtn.focus();
        }

        function closeModal() {
            pendingForm = null;
            modal.classList.remove('is-open');
            modal.hidden = true;
        }

        // Intercepta el envío de los formularios que bloquean un pack
        // (al desbloquear no se muestra confirmación: es una acción restaurativa).
        wrap.addEventListener('submit', function (e) {
            var form = e.target;
            if (form && form.classList && form.classList.contains('jff-block-form')) {
                e.preventDefault();
                openModal(form);
            }
        });

        confirmBtn.addEventListener('click', function () {
            if (!pendingForm) {
                return;
            }
            var form = pendingForm;
            closeModal();
            // form.submit() no vuelve a disparar el evento submit: sin bucle.
            form.submit();
        });

        modal.addEventListener('click', function (e) {
            if (e.target === modal || (e.target.hasAttribute && e.target.hasAttribute('data-jff-modal-cancel'))) {
                closeModal();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal.classList.contains('is-open')) {
                closeModal();
            }
        });
    })();
    </script>
</div>
