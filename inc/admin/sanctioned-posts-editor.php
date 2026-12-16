<?php
/**
 * Admin editor for the teaching and non-teaching sanctioned-post rosters.
 *
 * @package Astra_Child
 */

if (!defined('ABSPATH')) {
    exit;
}

function mvc_sanctioned_roster_editor_config($post_id) {
    $configs = array(
        258 => array(
            'meta_key' => 'mvc_sanctioned_teachers_custom_data',
            'title'    => __('Sanctioned Teaching Posts Roster', 'mvc-child'),
            'type'     => 'teachers',
            'data_fn'  => 'mvc_get_sanctioned_teachers_data',
            'fields'   => array(
                'dept'         => array('label' => __('Department', 'mvc-child'), 'type' => 'text'),
                'hindi'        => array('label' => __('Hindi name', 'mvc-child'), 'type' => 'text'),
                'faculty_group' => array('label' => __('Department group', 'mvc-child'), 'type' => 'text'),
                'faculty_slug' => array('label' => __('Faculty filter slug', 'mvc-child'), 'type' => 'slug'),
                'dept_slug'    => array('label' => __('Department URL slug', 'mvc-child'), 'type' => 'slug'),
                'sanctioned'   => array('label' => __('Sanctioned', 'mvc-child'), 'type' => 'number'),
                'working'      => array('label' => __('Working', 'mvc-child'), 'type' => 'number'),
                'guest'        => array('label' => __('Guest faculty', 'mvc-child'), 'type' => 'number'),
                'note'         => array('label' => __('Note', 'mvc-child'), 'type' => 'text'),
            ),
        ),
        259 => array(
            'meta_key' => 'mvc_sanctioned_non_teachers_custom_data',
            'title'    => __('Sanctioned Non-Teaching Posts Roster', 'mvc-child'),
            'type'     => 'non_teachers',
            'data_fn'  => 'mvc_get_sanctioned_non_teachers_data',
            'fields'   => array(
                'designation' => array('label' => __('Designation', 'mvc-child'), 'type' => 'text'),
                'hindi'       => array('label' => __('Hindi name', 'mvc-child'), 'type' => 'text'),
                'cadre'       => array('label' => __('Cadre', 'mvc-child'), 'type' => 'text'),
                'cadre_slug'  => array('label' => __('Cadre filter slug', 'mvc-child'), 'type' => 'slug'),
                'pay_level'   => array('label' => __('Pay level', 'mvc-child'), 'type' => 'text'),
                'sanctioned'  => array('label' => __('Sanctioned', 'mvc-child'), 'type' => 'number'),
                'working'     => array('label' => __('Working', 'mvc-child'), 'type' => 'number'),
                'contractual' => array('label' => __('Contractual', 'mvc-child'), 'type' => 'number'),
                'note'        => array('label' => __('Note', 'mvc-child'), 'type' => 'text'),
            ),
        ),
    );

    return isset($configs[$post_id]) ? $configs[$post_id] : null;
}

function mvc_register_sanctioned_roster_meta_box($post) {
    $config = mvc_sanctioned_roster_editor_config($post->ID);
    if (!$config) {
        return;
    }

    add_meta_box(
        'mvc_sanctioned_roster_editor',
        $config['title'],
        'mvc_render_sanctioned_roster_meta_box',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes_page', 'mvc_register_sanctioned_roster_meta_box');

function mvc_render_sanctioned_roster_meta_box($post) {
    $config = mvc_sanctioned_roster_editor_config($post->ID);
    if (!$config || !function_exists($config['data_fn'])) {
        return;
    }

    $rows = call_user_func($config['data_fn']);
    if (!is_array($rows)) {
        $rows = array();
    }
    $rows = array_values($rows);
    $display_rows = $rows ? $rows : array(array());
    $table_id = 'mvc-roster-table-' . $config['type'];
    $template_id = 'mvc-roster-template-' . $config['type'];

    wp_nonce_field('mvc_sanctioned_roster_' . $post->ID, 'mvc_sanctioned_roster_nonce');
    ?>
    <input type="hidden" name="mvc_sanctioned_roster_submitted" value="1">
    <p><?php esc_html_e('Edit the roster rows below, then click Update or Publish. Slugs control the public page filters and department links.', 'mvc-child'); ?></p>
    <style>
        .mvc-roster-table-wrap { max-width: 100%; overflow-x: auto; margin: 14px 0; }
        .mvc-roster-editor-table { min-width: 1180px; border-collapse: collapse; }
        .mvc-roster-editor-table th { white-space: nowrap; }
        .mvc-roster-editor-table td { vertical-align: middle; }
        .mvc-roster-editor-table input { width: 100%; min-width: 110px; }
        .mvc-roster-editor-table input[type="number"] { min-width: 76px; }
        .mvc-roster-remove-row { color: #b32d2e !important; }
        .mvc-roster-row-actions { display: inline-flex; align-items: center; gap: 4px; white-space: nowrap; }
        .mvc-roster-editor-actions { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
    </style>
    <div class="mvc-roster-editor" id="<?php echo esc_attr($table_id); ?>" data-next-index="<?php echo esc_attr(count($rows)); ?>">
        <div class="mvc-roster-table-wrap">
            <table class="widefat striped mvc-roster-editor-table">
                <thead>
                    <tr>
                        <th scope="col"><?php esc_html_e('Order', 'mvc-child'); ?></th>
                        <?php foreach ($config['fields'] as $field): ?>
                            <th scope="col"><?php echo esc_html($field['label']); ?></th>
                        <?php endforeach; ?>
                        <th scope="col"><?php esc_html_e('Actions', 'mvc-child'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($display_rows as $index => $row):
                        $order_val = isset($row['display_order']) && is_numeric($row['display_order']) && (int) $row['display_order'] > 0
                            ? (string) absint($row['display_order'])
                            : '';
                    ?>
                        <tr>
                            <td>
                                <input
                                    type="number"
                                    name="mvc_sanctioned_roster_rows[<?php echo esc_attr($index); ?>][display_order]"
                                    value="<?php echo esc_attr($order_val); ?>"
                                    placeholder="<?php echo esc_attr((string) ($index + 1)); ?>"
                                    aria-label="<?php esc_attr_e('Display Order', 'mvc-child'); ?>"
                                    min="1"
                                    step="1"
                                >
                            </td>
                            <?php foreach ($config['fields'] as $key => $field):
                                $value = isset($row[$key]) && is_scalar($row[$key]) ? $row[$key] : '';
                                $input_type = $field['type'] === 'number' ? 'number' : 'text';
                            ?>
                                <td>
                                    <input
                                        type="<?php echo esc_attr($input_type); ?>"
                                        name="mvc_sanctioned_roster_rows[<?php echo esc_attr($index); ?>][<?php echo esc_attr($key); ?>]"
                                        value="<?php echo esc_attr($value); ?>"
                                        aria-label="<?php echo esc_attr($field['label']); ?>"
                                        <?php if ($input_type === 'number'): ?>min="0" step="1"<?php endif; ?>
                                    >
                                </td>
                            <?php endforeach; ?>
                            <td>
                                <div class="mvc-roster-row-actions">
                                    <button type="button" class="button mvc-roster-move-up" title="<?php esc_attr_e('Move up', 'mvc-child'); ?>">&uarr;</button>
                                    <button type="button" class="button mvc-roster-move-down" title="<?php esc_attr_e('Move down', 'mvc-child'); ?>">&darr;</button>
                                    <button type="button" class="button mvc-roster-remove-row"><?php esc_html_e('Remove', 'mvc-child'); ?></button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="mvc-roster-editor-actions">
            <button type="button" class="button button-secondary mvc-roster-add-row" data-table="<?php echo esc_attr($table_id); ?>" data-template="<?php echo esc_attr($template_id); ?>">
                <?php esc_html_e('Add row', 'mvc-child'); ?>
            </button>
            <label>
                <input type="checkbox" name="mvc_sanctioned_roster_reset" value="1">
                <?php esc_html_e('Restore the built-in default roster instead of saving these edits', 'mvc-child'); ?>
            </label>
        </div>
        <template id="<?php echo esc_attr($template_id); ?>">
            <tr>
                <td>
                    <input
                        type="number"
                        name="mvc_sanctioned_roster_rows[__INDEX__][display_order]"
                        value=""
                        aria-label="<?php esc_attr_e('Display Order', 'mvc-child'); ?>"
                        min="1"
                        step="1"
                    >
                </td>
                <?php foreach ($config['fields'] as $key => $field):
                    $input_type = $field['type'] === 'number' ? 'number' : 'text';
                ?>
                    <td>
                        <input
                            type="<?php echo esc_attr($input_type); ?>"
                            name="mvc_sanctioned_roster_rows[__INDEX__][<?php echo esc_attr($key); ?>]"
                            value=""
                            aria-label="<?php echo esc_attr($field['label']); ?>"
                            <?php if ($input_type === 'number'): ?>min="0" step="1"<?php endif; ?>
                        >
                    </td>
                <?php endforeach; ?>
                <td>
                    <div class="mvc-roster-row-actions">
                        <button type="button" class="button mvc-roster-move-up" title="<?php esc_attr_e('Move up', 'mvc-child'); ?>">&uarr;</button>
                        <button type="button" class="button mvc-roster-move-down" title="<?php esc_attr_e('Move down', 'mvc-child'); ?>">&darr;</button>
                        <button type="button" class="button mvc-roster-remove-row"><?php esc_html_e('Remove', 'mvc-child'); ?></button>
                    </div>
                </td>
            </tr>
        </template>
    </div>
    <script>
        (function() {
            document.addEventListener('click', function(event) {
                var addButton = event.target.closest('.mvc-roster-add-row');
                if (addButton) {
                    var editor = document.getElementById(addButton.getAttribute('data-table'));
                    var template = document.getElementById(addButton.getAttribute('data-template'));
                    if (!editor || !template) {
                        return;
                    }
                    var index = parseInt(editor.getAttribute('data-next-index'), 10) || 0;
                    editor.querySelector('tbody').insertAdjacentHTML(
                        'beforeend',
                        template.innerHTML.replace(/__INDEX__/g, String(index))
                    );
                    editor.setAttribute('data-next-index', String(index + 1));
                    return;
                }

                var moveUpButton = event.target.closest('.mvc-roster-move-up');
                if (moveUpButton) {
                    var row = moveUpButton.closest('tr');
                    if (row && row.previousElementSibling) {
                        row.parentNode.insertBefore(row, row.previousElementSibling);
                    }
                    return;
                }

                var moveDownButton = event.target.closest('.mvc-roster-move-down');
                if (moveDownButton) {
                    var downRow = moveDownButton.closest('tr');
                    if (downRow && downRow.nextElementSibling) {
                        downRow.parentNode.insertBefore(downRow.nextElementSibling, downRow);
                    }
                    return;
                }

                var removeButton = event.target.closest('.mvc-roster-remove-row');
                if (removeButton) {
                    removeButton.closest('tr').remove();
                }
            });
        })();
    </script>
    <?php
}

function mvc_save_sanctioned_roster_meta_box($post_id) {
    $config = mvc_sanctioned_roster_editor_config($post_id);
    if (!$config || empty($_POST['mvc_sanctioned_roster_submitted'])) {
        return;
    }

    $nonce = isset($_POST['mvc_sanctioned_roster_nonce']) && is_string($_POST['mvc_sanctioned_roster_nonce'])
        ? sanitize_text_field(wp_unslash($_POST['mvc_sanctioned_roster_nonce']))
        : '';

    if (
        (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)
        || wp_is_post_revision($post_id)
        || wp_is_post_autosave($post_id)
        || !wp_verify_nonce($nonce, 'mvc_sanctioned_roster_' . $post_id)
        || !current_user_can('edit_post', $post_id)
    ) {
        return;
    }

    if (!empty($_POST['mvc_sanctioned_roster_reset'])) {
        delete_post_meta($post_id, $config['meta_key']);
        return;
    }

    $submitted_rows = isset($_POST['mvc_sanctioned_roster_rows']) && is_array($_POST['mvc_sanctioned_roster_rows'])
        ? wp_unslash($_POST['mvc_sanctioned_roster_rows'])
        : array();
    $clean_rows = array();

    foreach ($submitted_rows as $submitted_row) {
        if (!is_array($submitted_row)) {
            continue;
        }

        $primary_field = $config['type'] === 'teachers' ? 'dept' : 'designation';
        $primary_value = isset($submitted_row[$primary_field]) && is_scalar($submitted_row[$primary_field])
            ? sanitize_text_field($submitted_row[$primary_field])
            : '';
        if ($primary_value === '') {
            continue;
        }

        $clean_row = array('sr' => (string) (count($clean_rows) + 1));
        $raw_order = isset($submitted_row['display_order']) && is_scalar($submitted_row['display_order'])
            ? (string) $submitted_row['display_order']
            : '';
        $clean_row['display_order'] = (is_numeric($raw_order) && (int) $raw_order > 0) ? absint($raw_order) : '';
        foreach ($config['fields'] as $key => $field) {
            $raw_value = isset($submitted_row[$key]) && is_scalar($submitted_row[$key])
                ? (string) $submitted_row[$key]
                : '';

            if ($field['type'] === 'number') {
                $clean_row[$key] = absint($raw_value);
            } elseif ($field['type'] === 'slug') {
                $clean_row[$key] = sanitize_title($raw_value);
            } else {
                $clean_row[$key] = sanitize_text_field($raw_value);
            }
        }

        $clean_rows[] = $clean_row;
    }

    if (count($clean_rows) > 1) {
        $indexed_rows = array();
        foreach ($clean_rows as $pos => $row) {
            $indexed_rows[] = array(
                'pos'   => $pos,
                'order' => (!empty($row['display_order']) && (int) $row['display_order'] > 0) ? (int) $row['display_order'] : PHP_INT_MAX,
                'row'   => $row,
            );
        }
        usort($indexed_rows, function($a, $b) {
            if ($a['order'] !== $b['order']) {
                return $a['order'] <=> $b['order'];
            }
            return $a['pos'] <=> $b['pos'];
        });
        $clean_rows = array();
        foreach ($indexed_rows as $idx => $entry) {
            $entry['row']['sr'] = (string) ($idx + 1);
            $clean_rows[] = $entry['row'];
        }
    }

    update_post_meta($post_id, $config['meta_key'], $clean_rows);
}
add_action('save_post_page', 'mvc_save_sanctioned_roster_meta_box', 10, 2);
