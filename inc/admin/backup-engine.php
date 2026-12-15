<?php
/**
 * MV College Complete Website & Database Backup Engine
 *
 * Automated Daily, Weekly & Monthly full-site + MySQL backups with retention pruning,
 * protected private storage, pure-PHP fallback, WP-Cron + CLI runner support,
 * and authenticated admin download/restore-ready archives.
 *
 * @package MVC_College
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Default backup configuration.
 */
function mvc_get_backup_settings() {
    $defaults = array(
        'daily_enabled'       => true,
        'daily_retention'     => 7,
        'weekly_enabled'      => true,
        'weekly_retention'    => 4,
        'monthly_enabled'     => true,
        'monthly_retention'   => 12,
        'notify_on_failure'   => true,
        'notify_on_success'   => false,
        'notify_email'        => '',
        'exclude_cache'       => true,
    );

    $saved = get_option('mvc_backup_settings', array());
    if (!is_array($saved)) {
        $saved = array();
    }

    return wp_parse_args($saved, $defaults);
}

/**
 * Save backup settings and re-sync WP-Cron schedules.
 */
function mvc_save_backup_settings($input) {
    $current = mvc_get_backup_settings();

    $updated = array(
        'daily_enabled'     => isset($input['daily_enabled']) ? (bool) $input['daily_enabled'] : $current['daily_enabled'],
        'daily_retention'   => isset($input['daily_retention']) ? max(1, min(60, (int) $input['daily_retention'])) : (int) $current['daily_retention'],
        'weekly_enabled'    => isset($input['weekly_enabled']) ? (bool) $input['weekly_enabled'] : $current['weekly_enabled'],
        'weekly_retention'  => isset($input['weekly_retention']) ? max(1, min(52, (int) $input['weekly_retention'])) : (int) $current['weekly_retention'],
        'monthly_enabled'   => isset($input['monthly_enabled']) ? (bool) $input['monthly_enabled'] : $current['monthly_enabled'],
        'monthly_retention' => isset($input['monthly_retention']) ? max(1, min(36, (int) $input['monthly_retention'])) : (int) $current['monthly_retention'],
        'notify_on_failure' => isset($input['notify_on_failure']) ? (bool) $input['notify_on_failure'] : $current['notify_on_failure'],
        'notify_on_success' => isset($input['notify_on_success']) ? (bool) $input['notify_on_success'] : $current['notify_on_success'],
        'notify_email'      => isset($input['notify_email']) ? sanitize_email(trim($input['notify_email'])) : $current['notify_email'],
        'exclude_cache'     => isset($input['exclude_cache']) ? (bool) $input['exclude_cache'] : $current['exclude_cache'],
    );

    update_option('mvc_backup_settings', $updated, false);
    mvc_sync_backup_cron_schedules($updated);

    foreach (array('daily', 'weekly', 'monthly') as $tier) {
        $prune_result = mvc_prune_tier_backups($tier, $updated[$tier . '_retention']);
        if (is_wp_error($prune_result)) {
            error_log('[MVC Backup Retention] ' . $prune_result->get_error_message());
        }
    }

    if (function_exists('mvc_audit')) {
        mvc_audit('backup_settings_updated', 'settings', 0, array(
            'daily'   => ($updated['daily_enabled'] ? 'on(' . $updated['daily_retention'] . ')' : 'off'),
            'weekly'  => ($updated['weekly_enabled'] ? 'on(' . $updated['weekly_retention'] . ')' : 'off'),
            'monthly' => ($updated['monthly_enabled'] ? 'on(' . $updated['monthly_retention'] . ')' : 'off'),
        ));
    }

    return $updated;
}

/**
 * Resolve & harden protected backup root directory inside wp-content/mvc-private/backups.
 */
function mvc_get_backup_base_dir() {
    $base = trailingslashit(WP_CONTENT_DIR) . 'mvc-private/backups';
    $tiers = array('daily', 'weekly', 'monthly');

    if (!is_dir($base)) {
        wp_mkdir_p($base);
    }

    // Write deny-all protections in base dir
    $htaccess = $base . '/.htaccess';
    if (!file_exists($htaccess)) {
        @file_put_contents($htaccess, "<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n    Order deny,allow\n    Deny from all\n</IfModule>\n");
    }
    $index_php = $base . '/index.php';
    if (!file_exists($index_php)) {
        @file_put_contents($index_php, "<?php\n// Silence is golden.\n");
    }
    $web_config = $base . '/web.config';
    if (!file_exists($web_config)) {
        @file_put_contents($web_config, "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<configuration><system.webServer><authorization><deny users=\"*\" /></authorization></system.webServer></configuration>\n");
    }

    foreach ($tiers as $tier) {
        $dir = $base . '/' . $tier;
        if (!is_dir($dir)) {
            wp_mkdir_p($dir);
        }
        if (!file_exists($dir . '/index.php')) {
            @file_put_contents($dir . '/index.php', "<?php\n// Silence is golden.\n");
        }
    }

    return $base;
}

/**
 * Register custom weekly & monthly WP-Cron intervals.
 */
add_filter('cron_schedules', 'mvc_register_backup_cron_schedules');
function mvc_register_backup_cron_schedules($schedules) {
    if (!isset($schedules['weekly'])) {
        $schedules['weekly'] = array(
            'interval' => 7 * DAY_IN_SECONDS,
            'display'  => __('Once Weekly', 'mvc-college'),
        );
    }
    if (!isset($schedules['mvc_monthly'])) {
        $schedules['mvc_monthly'] = array(
            'interval' => 30 * DAY_IN_SECONDS,
            'display'  => __('Once Monthly (30 Days)', 'mvc-college'),
        );
    }
    return $schedules;
}

/**
 * Ensure Daily, Weekly, and Monthly WP-Cron hooks stay synchronized.
 */
function mvc_sync_backup_cron_schedules($settings = null) {
    if ($settings === null) {
        $settings = mvc_get_backup_settings();
    }

    $map = array(
        'daily'   => array('hook' => 'mvc_backup_daily_event',   'recurrence' => 'daily',       'enabled' => !empty($settings['daily_enabled']),   'offset' => '02:00:00'),
        'weekly'  => array('hook' => 'mvc_backup_weekly_event',  'recurrence' => 'weekly',      'enabled' => !empty($settings['weekly_enabled']),  'offset' => '03:00:00'),
        'monthly' => array('hook' => 'mvc_backup_monthly_event', 'recurrence' => 'mvc_monthly', 'enabled' => !empty($settings['monthly_enabled']), 'offset' => '04:00:00'),
    );

    foreach ($map as $tier => $cfg) {
        $next = wp_next_scheduled($cfg['hook']);
        if ($cfg['enabled']) {
            if (!$next) {
                $first_ts = strtotime('tomorrow ' . $cfg['offset']);
                if (!$first_ts || $first_ts <= time()) {
                    $first_ts = time() + HOUR_IN_SECONDS;
                }
                wp_schedule_event($first_ts, $cfg['recurrence'], $cfg['hook']);
            }
        } else {
            if ($next) {
                wp_clear_scheduled_hook($cfg['hook']);
            }
        }
    }
}
add_action('init', function() {
    if (!get_option('mvc_backup_cron_init_v1')) {
        mvc_sync_backup_cron_schedules();
        update_option('mvc_backup_cron_init_v1', 1, false);
    }
}, 20);

add_action('mvc_backup_daily_event', function() {
    mvc_run_backup('daily', 'full', 'wp_cron');
});
add_action('mvc_backup_weekly_event', function() {
    mvc_run_backup('weekly', 'full', 'wp_cron');
});
add_action('mvc_backup_monthly_event', function() {
    mvc_run_backup('monthly', 'full', 'wp_cron');
});

/**
 * Check whether proc_open / shell tools are available.
 */
function mvc_backup_can_proc_open() {
    if (!function_exists('proc_open')) {
        return false;
    }
    $disabled = array_map('trim', explode(',', (string) ini_get('disable_functions')));
    return !in_array('proc_open', $disabled, true);
}

/**
 * Find an executable binary on standard PATH.
 */
function mvc_backup_find_binary($name) {
    $candidates = array('/usr/bin/' . $name, '/bin/' . $name, '/usr/local/bin/' . $name);
    foreach ($candidates as $path) {
        if (@is_executable($path)) {
            return $path;
        }
    }
    return '';
}

/**
 * Dump complete MySQL database to a gzipped SQL file (.sql.gz).
 */
function mvc_backup_dump_database($target_gz_path) {
    $mysqldump = mvc_backup_find_binary('mysqldump');
    $gzip      = mvc_backup_find_binary('gzip');

    if (mvc_backup_can_proc_open() && $mysqldump && $gzip && defined('DB_NAME') && defined('DB_USER')) {
        $host_raw = defined('DB_HOST') ? DB_HOST : 'localhost';
        $host     = $host_raw;
        $port_arg = '';
        $sock_arg = '';

        if (strpos($host_raw, ':') !== false) {
            list($h, $extra) = explode(':', $host_raw, 2);
            $host = $h ?: 'localhost';
            if (is_numeric($extra)) {
                $port_arg = ' --port=' . (int) $extra;
            } elseif (strpos($extra, '/') !== false) {
                $sock_arg = ' --socket=' . escapeshellarg($extra);
            }
        }

        $cmd = sprintf(
            '%s --host=%s%s%s --user=%s --single-transaction --quick --routines --triggers --default-character-set=utf8mb4 %s | %s -c > %s',
            escapeshellcmd($mysqldump),
            escapeshellarg($host),
            $port_arg,
            $sock_arg,
            escapeshellarg(DB_USER),
            escapeshellarg(DB_NAME),
            escapeshellcmd($gzip),
            escapeshellarg($target_gz_path)
        );

        $env = array(
            'PATH'      => getenv('PATH') ?: '/usr/local/bin:/usr/bin:/bin',
            'MYSQL_PWD' => defined('DB_PASSWORD') ? DB_PASSWORD : '',
        );

        $descriptors = array(
            0 => array('pipe', 'r'),
            1 => array('pipe', 'w'),
            2 => array('pipe', 'w'),
        );

        $proc = @proc_open($cmd, $descriptors, $pipes, ABSPATH, $env);
        if (is_resource($proc)) {
            fclose($pipes[0]);
            stream_get_contents($pipes[1]);
            $stderr = stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            $exit = proc_close($proc);

            if ($exit === 0 && file_exists($target_gz_path) && filesize($target_gz_path) > 100) {
                return array('success' => true, 'method' => 'mysqldump');
            }
            @unlink($target_gz_path);
            error_log('[MVC Backup] mysqldump failed (exit ' . $exit . '): ' . $stderr);
        }
    }

    // Pure-PHP wpdb Fallback
    global $wpdb;
    if (!($wpdb instanceof wpdb) || !function_exists('gzopen')) {
        return new WP_Error('mvc_db_dump_failed', __('Neither mysqldump nor PHP zlib database fallback is available.', 'mvc-college'));
    }

    $gz = @gzopen($target_gz_path, 'wb6');
    if (!$gz) {
        return new WP_Error('mvc_db_open_failed', __('Could not open database backup file for writing.', 'mvc-college'));
    }

    gzwrite($gz, "-- MV College Database Backup\n-- Generated: " . gmdate('Y-m-d H:i:s') . " UTC\nSET FOREIGN_KEY_CHECKS=0;\nSET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\n\n");

    $tables = $wpdb->get_col('SHOW TABLES');
    foreach ($tables as $table) {
        $safe_table = '`' . str_replace('`', '``', $table) . '`';
        $create_row = $wpdb->get_row("SHOW CREATE TABLE {$safe_table}", ARRAY_N);
        if (empty($create_row[1])) {
            continue;
        }
        gzwrite($gz, "DROP TABLE IF EXISTS {$safe_table};\n" . $create_row[1] . ";\n\n");

        $offset = 0;
        $batch  = 250;
        while (true) {
            $rows = $wpdb->get_results("SELECT * FROM {$safe_table} LIMIT {$batch} OFFSET {$offset}", ARRAY_A);
            if (empty($rows)) {
                break;
            }
            $values_sql = array();
            foreach ($rows as $row) {
                $cols = array();
                foreach ($row as $val) {
                    if ($val === null) {
                        $cols[] = 'NULL';
                    } else {
                        $cols[] = "'" . esc_sql($val) . "'";
                    }
                }
                $values_sql[] = '(' . implode(',', $cols) . ')';
            }
            gzwrite($gz, "INSERT INTO {$safe_table} VALUES\n" . implode(",\n", $values_sql) . ";\n");
            $offset += $batch;
            if (count($rows) < $batch) {
                break;
            }
        }
        gzwrite($gz, "\n");
    }

    gzwrite($gz, "SET FOREIGN_KEY_CHECKS=1;\n");
    gzclose($gz);

    if (!file_exists($target_gz_path) || filesize($target_gz_path) < 50) {
        return new WP_Error('mvc_db_empty', __('Database backup produced an empty archive.', 'mvc-college'));
    }

    return array('success' => true, 'method' => 'php_wpdb');
}

/**
 * Archive complete WordPress website files (excluding backup stores and volatile cache).
 */
function mvc_backup_archive_files($target_base_no_ext, $exclude_cache = true) {
    $tar = mvc_backup_find_binary('tar');

    $excludes = array(
        './wp-content/mvc-private/backups',
        './wp-content/updraft',
        './wp-content/ai1wm-backups',
        './wp-content/upgrade',
        './wp-content/wflogs',
    );
    if ($exclude_cache) {
        $excludes[] = './wp-content/cache';
    }

    if (mvc_backup_can_proc_open() && $tar) {
        $tar_gz_path = $target_base_no_ext . '.tar.gz';
        $exclude_args = '';
        foreach ($excludes as $ex) {
            $exclude_args .= ' --exclude=' . escapeshellarg($ex);
        }

        $cmd = sprintf(
            '%s%s -czf %s -C %s .',
            escapeshellcmd($tar),
            $exclude_args,
            escapeshellarg($tar_gz_path),
            escapeshellarg(rtrim(ABSPATH, '/'))
        );

        $env = array('PATH' => getenv('PATH') ?: '/usr/local/bin:/usr/bin:/bin');
        $descriptors = array(
            0 => array('pipe', 'r'),
            1 => array('pipe', 'w'),
            2 => array('pipe', 'w'),
        );

        $proc = @proc_open($cmd, $descriptors, $pipes, ABSPATH, $env);
        if (is_resource($proc)) {
            fclose($pipes[0]);
            stream_get_contents($pipes[1]);
            $stderr = stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            $exit = proc_close($proc);

            // Exit 0 or 1 (GNU tar returns 1 when a file changed while reading, archive still valid)
            if (($exit === 0 || $exit === 1) && file_exists($tar_gz_path) && filesize($tar_gz_path) > 1024) {
                return array('success' => true, 'path' => $tar_gz_path, 'filename' => basename($tar_gz_path), 'method' => 'tar');
            }
            @unlink($tar_gz_path);
            error_log('[MVC Backup] tar failed (exit ' . $exit . '): ' . $stderr);
        }
    }

    // Pure-PHP ZipArchive fallback
    if (!class_exists('ZipArchive')) {
        return new WP_Error('mvc_files_archive_failed', __('Neither tar nor PHP ZipArchive is available to archive website files.', 'mvc-college'));
    }

    $zip_path = $target_base_no_ext . '.zip';
    $zip = new ZipArchive();
    if ($zip->open($zip_path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
        return new WP_Error('mvc_zip_open_failed', __('Could not create website zip archive.', 'mvc-college'));
    }

    $root_real = realpath(ABSPATH);
    $skip_prefixes = array(
        'wp-content/mvc-private/backups',
        'wp-content/updraft',
        'wp-content/ai1wm-backups',
        'wp-content/upgrade',
        'wp-content/wflogs',
    );
    if ($exclude_cache) {
        $skip_prefixes[] = 'wp-content/cache';
    }

    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($root_real, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );

    foreach ($it as $file) {
        $full = $file->getRealPath();
        if (!$full) {
            continue;
        }
        $rel = ltrim(str_replace('\\', '/', substr($full, strlen($root_real))), '/');
        foreach ($skip_prefixes as $prefix) {
            if ($rel === $prefix || strpos($rel, $prefix . '/') === 0) {
                continue 2;
            }
        }
        if ($file->isDir()) {
            $zip->addEmptyDir($rel);
        } elseif ($file->isFile() && is_readable($full)) {
            $zip->addFile($full, $rel);
        }
    }

    $zip->close();
    if (!file_exists($zip_path) || filesize($zip_path) < 100) {
        return new WP_Error('mvc_zip_empty', __('Website archive produced an empty zip file.', 'mvc-college'));
    }

    return array('success' => true, 'path' => $zip_path, 'filename' => basename($zip_path), 'method' => 'ziparchive');
}

/**
 * Run a backup for a given tier ('daily', 'weekly', 'monthly') and scope ('full', 'db_only').
 */
function mvc_run_backup($tier = 'daily', $scope = 'full', $trigger = 'manual') {
    if (!in_array($tier, array('daily', 'weekly', 'monthly'), true)) {
        return new WP_Error('mvc_invalid_tier', __('Invalid backup tier.', 'mvc-college'));
    }
    if (!in_array($scope, array('full', 'db_only'), true)) {
        $scope = 'full';
    }

    $base_dir = mvc_get_backup_base_dir();
    $lock_file = $base_dir . '/.backup.lock';
    $lock_fp   = @fopen($lock_file, 'c+');
    if ($lock_fp && !@flock($lock_fp, LOCK_EX | LOCK_NB)) {
        @fclose($lock_fp);
        return new WP_Error('mvc_backup_locked', __('Another backup job is currently running. Please try again in a few moments.', 'mvc-college'));
    }

    @set_time_limit(0);
    $start_time = microtime(true);
    $settings   = mvc_get_backup_settings();
    $timestamp  = current_time('Ymd_His');
    $backup_id  = $tier . '_' . $timestamp;
    $bundle_dir = $base_dir . '/' . $tier . '/' . $backup_id;

    if (!wp_mkdir_p($bundle_dir)) {
        if ($lock_fp) { @flock($lock_fp, LOCK_UN); @fclose($lock_fp); }
        return new WP_Error('mvc_mkdir_failed', __('Failed to create backup bundle directory.', 'mvc-college'));
    }

    $db_filename = 'database_' . $timestamp . '.sql.gz';
    $db_path     = $bundle_dir . '/' . $db_filename;
    $db_res      = mvc_backup_dump_database($db_path);

    if (is_wp_error($db_res)) {
        mvc_backup_delete_dir($bundle_dir);
        if ($lock_fp) { @flock($lock_fp, LOCK_UN); @fclose($lock_fp); }
        mvc_backup_send_alert($tier, false, $db_res->get_error_message(), array('id' => $backup_id));
        return $db_res;
    }

    $files_filename = '';
    $files_size     = 0;
    $files_sha256   = '';
    $files_method   = 'skipped';

    if ($scope === 'full') {
        $files_res = mvc_backup_archive_files($bundle_dir . '/website_' . $timestamp, !empty($settings['exclude_cache']));
        if (is_wp_error($files_res)) {
            mvc_backup_delete_dir($bundle_dir);
            if ($lock_fp) { @flock($lock_fp, LOCK_UN); @fclose($lock_fp); }
            mvc_backup_send_alert($tier, false, $files_res->get_error_message(), array('id' => $backup_id));
            return $files_res;
        }
        $files_filename = $files_res['filename'];
        $files_size     = (int) @filesize($files_res['path']);
        $files_sha256   = @hash_file('sha256', $files_res['path']) ?: '';
        $files_method   = $files_res['method'];
    }

    $db_size   = (int) @filesize($db_path);
    $db_sha256 = @hash_file('sha256', $db_path) ?: '';
    $duration  = round(microtime(true) - $start_time, 2);

    $manifest = array(
        'id'             => $backup_id,
        'tier'           => $tier,
        'scope'          => $scope,
        'trigger'        => $trigger,
        'created_at'     => current_time('mysql'),
        'created_ts'     => time(),
        'site_url'       => home_url(),
        'wp_version'     => get_bloginfo('version'),
        'php_version'    => PHP_VERSION,
        'db_file'        => $db_filename,
        'db_size'        => $db_size,
        'db_sha256'      => $db_sha256,
        'db_method'      => $db_res['method'],
        'files_file'     => $files_filename,
        'files_size'     => $files_size,
        'files_sha256'   => $files_sha256,
        'files_method'   => $files_method,
        'total_size'     => $db_size + $files_size,
        'duration_sec'   => $duration,
        'remote_status'  => 'local_only',
        'remote_target'  => '',
        'remote_error'   => '',
    );

    @file_put_contents($bundle_dir . '/manifest.json', wp_json_encode($manifest, JSON_PRETTY_PRINT));

    // Offload to Remote Server / Off-Site Storage if enabled for this tier
    $remote_cfg = mvc_get_remote_backup_settings();
    if (!empty($remote_cfg['remote_enabled']) && $remote_cfg['remote_type'] !== 'none' && in_array($tier, (array) ($remote_cfg['remote_tiers'] ?? array('daily', 'weekly', 'monthly')), true)) {
        $offload_res = mvc_backup_offload_bundle($bundle_dir, $manifest, $remote_cfg);
        if (is_wp_error($offload_res)) {
            $manifest['remote_status'] = 'failed';
            $manifest['remote_target'] = $remote_cfg['remote_type'];
            $manifest['remote_error']  = $offload_res->get_error_message();
            mvc_backup_send_alert($tier, false, 'Local backup succeeded, but Off-Site Remote Sync failed: ' . $offload_res->get_error_message(), $manifest);
        } else {
            $manifest['remote_status']    = 'synced';
            $manifest['remote_target']    = $offload_res['target'] ?? $remote_cfg['remote_type'];
            $manifest['remote_synced_at'] = current_time('mysql');
        }
        @file_put_contents($bundle_dir . '/manifest.json', wp_json_encode($manifest, JSON_PRETTY_PRINT));
        update_option('mvc_last_remote_backup_status', array(
            'id'     => $backup_id,
            'tier'   => $tier,
            'status' => $manifest['remote_status'],
            'target' => $manifest['remote_target'],
            'error'  => $manifest['remote_error'],
            'at'     => current_time('mysql'),
        ), false);
    }

    // Retention pruning
    $retention_key = $tier . '_retention';
    $keep_count    = isset($settings[$retention_key]) ? max(1, (int) $settings[$retention_key]) : 7;
    $prune_result = mvc_prune_tier_backups($tier, $keep_count);
    if (is_wp_error($prune_result)) {
        error_log('[MVC Backup Retention] ' . $prune_result->get_error_message());
        $manifest['retention_warning'] = $prune_result->get_error_message();
        @file_put_contents($bundle_dir . '/manifest.json', wp_json_encode($manifest, JSON_PRETTY_PRINT));
    }

    update_option('mvc_last_backup_' . $tier, $manifest, false);

    if (function_exists('mvc_audit')) {
        mvc_audit('backup_completed', 'system', 0, array(
            'id'         => $backup_id,
            'tier'       => $tier,
            'scope'      => $scope,
            'trigger'    => $trigger,
            'total_size' => size_format($manifest['total_size']),
            'duration'   => $duration . 's',
        ));
    }

    mvc_backup_send_alert($tier, true, '', $manifest);

    if ($lock_fp) {
        @flock($lock_fp, LOCK_UN);
        @fclose($lock_fp);
    }

    return $manifest;
}

/**
 * Prune old backup bundles in a tier beyond retention limit.
 */
function mvc_prune_tier_backups($tier, $keep_count) {
    $retention_limits = array('daily' => 60, 'weekly' => 52, 'monthly' => 36);
    if (!isset($retention_limits[$tier])) {
        return new WP_Error('mvc_invalid_backup_tier', __('Invalid backup tier for retention pruning.', 'mvc-college'));
    }

    $keep_count = max(1, min($retention_limits[$tier], (int) $keep_count));
    $bundles = mvc_list_backups($tier);
    if (count($bundles) <= $keep_count) {
        return array('deleted' => 0, 'remaining' => count($bundles), 'limit' => $keep_count);
    }

    $to_delete = array_slice($bundles, $keep_count);
    $base_dir  = mvc_get_backup_base_dir();
    $deleted   = 0;
    $failed    = array();

    foreach ($to_delete as $b) {
        $dir = $base_dir . '/' . $tier . '/' . basename($b['id']);
        if (!is_dir($dir) || mvc_backup_delete_dir($dir)) {
            $deleted++;
        } else {
            $failed[] = $b['id'];
        }
    }

    if ($failed) {
        return new WP_Error(
            'mvc_backup_retention_failed',
            sprintf(
                __('Could not remove %d old %s backup(s): %s', 'mvc-college'),
                count($failed),
                $tier,
                implode(', ', $failed)
            ),
            array('failed' => $failed, 'remaining' => count(mvc_list_backups($tier)), 'limit' => $keep_count)
        );
    }

    return array('deleted' => $deleted, 'remaining' => count(mvc_list_backups($tier)), 'limit' => $keep_count);
}

/**
 * Recursively remove a backup bundle directory safely.
 */
function mvc_backup_delete_dir($dir) {
    if (!is_dir($dir)) {
        return false;
    }
    $items = @scandir($dir);
    if (!is_array($items)) {
        return false;
    }
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $path = $dir . '/' . $item;
        if (is_dir($path)) {
            mvc_backup_delete_dir($path);
        } else {
            @unlink($path);
        }
    }
    return @rmdir($dir);
}

/**
 * List backup bundles across one or all tiers, sorted newest first.
 */
function mvc_list_backups($only_tier = '') {
    $base_dir = mvc_get_backup_base_dir();
    $tiers    = $only_tier ? array($only_tier) : array('daily', 'weekly', 'monthly');
    $list     = array();

    foreach ($tiers as $tier) {
        $tier_dir = $base_dir . '/' . $tier;
        if (!is_dir($tier_dir)) {
            continue;
        }
        $entries = @scandir($tier_dir);
        if (!is_array($entries)) {
            continue;
        }
        foreach ($entries as $entry) {
            if ($entry === '.' || $entry === '..' || $entry === 'index.php') {
                continue;
            }
            $bundle_dir = $tier_dir . '/' . $entry;
            $manifest_f = $bundle_dir . '/manifest.json';
            if (!is_dir($bundle_dir) || !file_exists($manifest_f)) {
                continue;
            }
            $data = json_decode((string) @file_get_contents($manifest_f), true);
            if (is_array($data) && !empty($data['id'])) {
                $data['db_size_human']    = size_format((int) ($data['db_size'] ?? 0));
                $data['files_size_human'] = size_format((int) ($data['files_size'] ?? 0));
                $data['total_size_human'] = size_format((int) ($data['total_size'] ?? 0));
                $list[] = $data;
            }
        }
    }

    usort($list, function($a, $b) {
        return ((int) ($b['created_ts'] ?? 0)) <=> ((int) ($a['created_ts'] ?? 0));
    });

    return $list;
}

/**
 * Delete a specific backup bundle by tier + id.
 */
function mvc_delete_backup($tier, $id) {
    if (!in_array($tier, array('daily', 'weekly', 'monthly'), true)) {
        return false;
    }
    $clean_id = basename((string) $id);
    if (!preg_match('/^[a-z]+_\d{8}_\d{6}$/', $clean_id)) {
        return false;
    }
    $target = mvc_get_backup_base_dir() . '/' . $tier . '/' . $clean_id;
    return mvc_backup_delete_dir($target);
}

/**
 * Send email alert on backup failure (or completion if enabled) via Centralized Zoho SMTP.
 */
function mvc_backup_send_alert($tier, $success, $error_msg = '', $manifest = array()) {
    $settings = mvc_get_backup_settings();
    if ($success && empty($settings['notify_on_success'])) {
        return;
    }
    if (!$success && empty($settings['notify_on_failure'])) {
        return;
    }

    $to = !empty($settings['notify_email']) && is_email($settings['notify_email'])
        ? $settings['notify_email']
        : (get_option('admin_email') ?: (function_exists('mvc_get_principal_email') ? mvc_get_principal_email() : ''));

    if (empty($to) || !is_email($to)) {
        mvc_backup_record_email_status($to, false, 'backup', __('No valid backup alert recipient is configured.', 'mvc-college'), $manifest['id'] ?? '');
        return false;
    }

    if (!function_exists('mvc_dispatch_smtp_email')) {
        mvc_backup_record_email_status($to, false, 'backup', __('The centralized SMTP dispatcher is unavailable.', 'mvc-college'), $manifest['id'] ?? '');
        return false;
    }

    $tier_label = ucfirst($tier);
    if ($success) {
        $subject = sprintf('[M.V. College Backup] %s Complete Backup Succeeded (%s)', $tier_label, $manifest['total_size'] ? size_format($manifest['total_size']) : 'OK');
        $body = sprintf(
            '<p><strong>%s Backup Completed Successfully</strong></p><ul><li><strong>Bundle ID:</strong> %s</li><li><strong>Scope:</strong> %s</li><li><strong>Database:</strong> %s</li><li><strong>Website Files:</strong> %s</li><li><strong>Duration:</strong> %ss</li><li><strong>Timestamp:</strong> %s</li></ul>',
            esc_html($tier_label),
            esc_html($manifest['id'] ?? ''),
            esc_html($manifest['scope'] ?? 'full'),
            esc_html(size_format((int) ($manifest['db_size'] ?? 0))),
            esc_html(size_format((int) ($manifest['files_size'] ?? 0))),
            esc_html((string) ($manifest['duration_sec'] ?? '0')),
            esc_html($manifest['created_at'] ?? current_time('mysql'))
        );
    } else {
        $subject = sprintf('[ALERT] M.V. College %s Backup Failed', $tier_label);
        $body = sprintf(
            '<p style="color:#b91c1c;"><strong>%s Scheduled Backup Failed</strong></p><p><strong>Error:</strong> %s</p><p>Please inspect the Command Center Backups &amp; Recovery panel.</p>',
            esc_html($tier_label),
            esc_html($error_msg)
        );
    }

    $sent = mvc_dispatch_smtp_email($to, $subject, $body);
    $smtp_error = $sent ? '' : (string) get_option('mvc_last_smtp_error', __('SMTP delivery failed without a reported reason.', 'mvc-college'));
    mvc_backup_record_email_status($to, $sent, 'backup', $smtp_error, $manifest['id'] ?? '');
    return $sent;
}

function mvc_backup_record_email_status($to, $sent, $context, $error = '', $backup_id = '') {
    $status = array(
        'status'    => $sent ? 'sent' : 'failed',
        'recipient' => sanitize_email((string) $to),
        'context'   => sanitize_key($context),
        'backup_id' => sanitize_text_field((string) $backup_id),
        'at'        => current_time('mysql'),
        'error'     => $sent ? '' : sanitize_text_field((string) $error),
    );
    update_option('mvc_last_backup_email_status', $status, false);
    return $status;
}

function mvc_send_backup_test_email($recipient) {
    $recipient = is_string($recipient) ? sanitize_email($recipient) : '';
    if ($recipient === '') {
        $recipient = sanitize_email((string) get_option('admin_email'));
    }
    if (empty($recipient) || !is_email($recipient)) {
        return new WP_Error('mvc_invalid_backup_email', __('Enter a valid email address for the test message.', 'mvc-college'), array('status' => 400));
    }

    if (!function_exists('mvc_dispatch_smtp_email')) {
        $error = __('The centralized SMTP dispatcher is unavailable.', 'mvc-college');
        mvc_backup_record_email_status($recipient, false, 'test', $error);
        return new WP_Error('mvc_backup_email_unavailable', $error, array('status' => 500));
    }

    $subject = __('Backup email delivery test', 'mvc-college');
    $body = sprintf(
        '<p>%s</p><p><strong>%s:</strong> %s</p>',
        esc_html__('This test confirms the SMTP route used by backup notifications.', 'mvc-college'),
        esc_html__('Sent', 'mvc-college'),
        esc_html(current_time('mysql'))
    );
    $sent = mvc_dispatch_smtp_email($recipient, $subject, $body);
    $smtp_error = $sent ? '' : (string) get_option('mvc_last_smtp_error', __('SMTP delivery failed without a reported reason.', 'mvc-college'));
    mvc_backup_record_email_status($recipient, $sent, 'test', $smtp_error);

    if (!$sent) {
        return new WP_Error(
            'mvc_backup_test_email_failed',
            sprintf(__('Test email could not be sent: %s', 'mvc-college'), $smtp_error),
            array('status' => 502)
        );
    }

    return true;
}

/**
 * Authenticated admin download handler for backup archives.
 * URL: admin-post.php?action=mvc_download_backup&tier=daily&id=...&part=db|files&_wpnonce=...
 */
add_action('admin_post_mvc_download_backup', 'mvc_handle_backup_download');
function mvc_handle_backup_download() {
    if (!current_user_can('mvc_manage_settings') && !current_user_can('manage_options')) {
        wp_die(__('Unauthorized backup download request.', 'mvc-college'), 403);
    }

    $tier = isset($_GET['tier']) ? sanitize_key($_GET['tier']) : '';
    $id   = isset($_GET['id']) ? basename(sanitize_text_field(wp_unslash($_GET['id']))) : '';
    $part = isset($_GET['part']) ? sanitize_key($_GET['part']) : 'db';

    check_admin_referer('mvc_download_backup_' . $tier . '_' . $id);

    if (!in_array($tier, array('daily', 'weekly', 'monthly'), true) || !preg_match('/^[a-z]+_\d{8}_\d{6}$/', $id)) {
        wp_die(__('Invalid backup identifier.', 'mvc-college'), 400);
    }

    $bundle_dir = mvc_get_backup_base_dir() . '/' . $tier . '/' . $id;
    $manifest_f = $bundle_dir . '/manifest.json';
    if (!file_exists($manifest_f)) {
        wp_die(__('Backup manifest not found.', 'mvc-college'), 404);
    }

    $manifest = json_decode((string) file_get_contents($manifest_f), true);
    $filename = ($part === 'files') ? ($manifest['files_file'] ?? '') : ($manifest['db_file'] ?? '');
    $filename = basename((string) $filename);
    $filepath = $bundle_dir . '/' . $filename;

    if (empty($filename) || !file_exists($filepath)) {
        wp_die(__('Requested archive file not found.', 'mvc-college'), 404);
    }

    @set_time_limit(0);
    if (ob_get_level()) {
        @ob_end_clean();
    }

    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . filesize($filepath));
    header('Cache-Control: no-store, no-cache, must-revalidate');

    $fp = fopen($filepath, 'rb');
    if ($fp) {
        while (!feof($fp)) {
            echo fread($fp, 8192);
            flush();
        }
        fclose($fp);
    }
    exit;
}

/**
 * Backup schedule status summary for Admin UI & REST API.
 */
function mvc_get_backup_status_summary() {
    $settings = mvc_get_backup_settings();
    $base_dir = mvc_get_backup_base_dir();
    $tiers    = array('daily', 'weekly', 'monthly');
    $status   = array();

    foreach ($tiers as $t) {
        $hook = 'mvc_backup_' . $t . '_event';
        $next_ts = wp_next_scheduled($hook);
        $last = get_option('mvc_last_backup_' . $t, null);
        $items = mvc_list_backups($t);
        $tier_bytes = 0;
        foreach ($items as $it) {
            $tier_bytes += (int) ($it['total_size'] ?? 0);
        }

        $status[$t] = array(
            'enabled'        => !empty($settings[$t . '_enabled']),
            'retention'      => (int) $settings[$t . '_retention'],
            'next_run'       => $next_ts ? get_date_from_gmt(gmdate('Y-m-d H:i:s', $next_ts), 'M d, Y h:i A') : 'Not scheduled',
            'count'          => count($items),
            'disk_usage'     => size_format($tier_bytes),
            'last_backup_at' => is_array($last) && !empty($last['created_at']) ? $last['created_at'] : 'Never',
            'last_size'      => is_array($last) && !empty($last['total_size']) ? size_format((int) $last['total_size']) : '—',
        );
    }

    return array(
        'settings'     => $settings,
        'tiers'        => $status,
        'last_email_status' => get_option('mvc_last_backup_email_status', array()),
        'remote'       => mvc_get_remote_backup_settings(true),
        'last_remote'  => get_option('mvc_last_remote_backup_status', null),
        'storage_path' => $base_dir,
        'runner_path'  => dirname(__FILE__) . '/backup-runner.php',
        'can_exec'     => mvc_backup_can_proc_open(),
        'has_mysqldump'=> (bool) mvc_backup_find_binary('mysqldump'),
        'has_tar'      => (bool) mvc_backup_find_binary('tar'),
    );
}

/* ============================================================================
   OFF-SITE / REMOTE SERVER BACKUP ENGINE (SSH/Rsync, SFTP, FTP/FTPS, S3/R2)
   ============================================================================ */

/**
 * Retrieve remote server backup configuration (optionally masked for UI).
 */
function mvc_get_remote_backup_settings($masked = false) {
    $defaults = array(
        'remote_enabled'   => false,
        'remote_type'      => 'none', // none | ssh_rsync | sftp | ftp | s3
        'remote_tiers'     => array('daily', 'weekly', 'monthly'),
        // SSH / Rsync / SFTP
        'ssh_host'         => '',
        'ssh_port'         => 22,
        'ssh_user'         => '',
        'ssh_auth_type'    => 'key', // key | password (sftp)
        'ssh_key_path'     => '',
        'ssh_private_key'  => '',
        'ssh_password'     => '',
        'ssh_remote_path'  => '/backups/mvcollege',
        // FTP / FTPS
        'ftp_host'         => '',
        'ftp_port'         => 21,
        'ftp_user'         => '',
        'ftp_password'     => '',
        'ftp_remote_path'  => '/mvcollege-backups',
        'ftp_ssl'          => true,
        'ftp_passive'      => true,
        // S3-Compatible (AWS S3, Cloudflare R2, DigitalOcean Spaces, Backblaze B2, MinIO)
        's3_endpoint'      => 'https://s3.ap-south-1.amazonaws.com',
        's3_region'        => 'ap-south-1',
        's3_bucket'        => '',
        's3_prefix'        => 'mvcollege-backups',
        's3_access_key'    => '',
        's3_secret_key'    => '',
        's3_path_style'    => false,
    );

    $saved = get_option('mvc_backup_remote_settings', array());
    if (!is_array($saved)) {
        $saved = array();
    }
    $cfg = wp_parse_args($saved, $defaults);

    if ($masked) {
        $cfg['has_ssh_key']      = !empty($cfg['ssh_private_key']) || (!empty($cfg['ssh_key_path']) && file_exists($cfg['ssh_key_path']));
        $cfg['has_ssh_password'] = !empty($cfg['ssh_password']);
        $cfg['has_ftp_password'] = !empty($cfg['ftp_password']);
        $cfg['has_s3_secret']    = !empty($cfg['s3_secret_key']);
        $cfg['ssh_private_key']  = '';
        $cfg['ssh_password']     = '';
        $cfg['ftp_password']     = '';
        $cfg['s3_secret_key']    = '';
    }

    return $cfg;
}

/**
 * Save remote server backup settings (preserves secrets if left blank).
 */
function mvc_save_remote_backup_settings($input) {
    $current = mvc_get_remote_backup_settings(false);

    $allowed_types = array('none', 'ssh_rsync', 'sftp', 'ftp', 's3');
    $type = isset($input['remote_type']) ? sanitize_key($input['remote_type']) : $current['remote_type'];
    if (!in_array($type, $allowed_types, true)) {
        $type = 'none';
    }

    $tiers_in = isset($input['remote_tiers']) && is_array($input['remote_tiers']) ? $input['remote_tiers'] : $current['remote_tiers'];
    $tiers    = array_values(array_intersect(array('daily', 'weekly', 'monthly'), array_map('sanitize_key', $tiers_in)));
    if (empty($tiers)) {
        $tiers = array('daily', 'weekly', 'monthly');
    }

    $updated = array(
        'remote_enabled'  => isset($input['remote_enabled']) ? (bool) $input['remote_enabled'] : $current['remote_enabled'],
        'remote_type'     => $type,
        'remote_tiers'    => $tiers,
        'ssh_host'        => isset($input['ssh_host']) ? sanitize_text_field(trim($input['ssh_host'])) : $current['ssh_host'],
        'ssh_port'        => isset($input['ssh_port']) ? max(1, min(65535, (int) $input['ssh_port'])) : (int) $current['ssh_port'],
        'ssh_user'        => isset($input['ssh_user']) ? sanitize_text_field(trim($input['ssh_user'])) : $current['ssh_user'],
        'ssh_auth_type'   => (isset($input['ssh_auth_type']) && $input['ssh_auth_type'] === 'password') ? 'password' : 'key',
        'ssh_key_path'    => isset($input['ssh_key_path']) ? sanitize_text_field(trim($input['ssh_key_path'])) : $current['ssh_key_path'],
        'ssh_private_key' => $current['ssh_private_key'],
        'ssh_password'    => $current['ssh_password'],
        'ssh_remote_path' => isset($input['ssh_remote_path']) ? rtrim(sanitize_text_field(trim($input['ssh_remote_path'])), '/') : $current['ssh_remote_path'],
        'ftp_host'        => isset($input['ftp_host']) ? sanitize_text_field(trim($input['ftp_host'])) : $current['ftp_host'],
        'ftp_port'        => isset($input['ftp_port']) ? max(1, min(65535, (int) $input['ftp_port'])) : (int) $current['ftp_port'],
        'ftp_user'        => isset($input['ftp_user']) ? sanitize_text_field(trim($input['ftp_user'])) : $current['ftp_user'],
        'ftp_password'    => $current['ftp_password'],
        'ftp_remote_path' => isset($input['ftp_remote_path']) ? '/' . trim(sanitize_text_field(trim($input['ftp_remote_path'])), '/') : $current['ftp_remote_path'],
        'ftp_ssl'         => isset($input['ftp_ssl']) ? (bool) $input['ftp_ssl'] : $current['ftp_ssl'],
        'ftp_passive'     => isset($input['ftp_passive']) ? (bool) $input['ftp_passive'] : $current['ftp_passive'],
        's3_endpoint'     => isset($input['s3_endpoint']) ? rtrim(esc_url_raw(trim($input['s3_endpoint'])), '/') : $current['s3_endpoint'],
        's3_region'       => isset($input['s3_region']) ? sanitize_text_field(trim($input['s3_region'])) : $current['s3_region'],
        's3_bucket'       => isset($input['s3_bucket']) ? sanitize_text_field(trim($input['s3_bucket'])) : $current['s3_bucket'],
        's3_prefix'       => isset($input['s3_prefix']) ? trim(sanitize_text_field(trim($input['s3_prefix'])), '/') : $current['s3_prefix'],
        's3_access_key'   => isset($input['s3_access_key']) ? sanitize_text_field(trim($input['s3_access_key'])) : $current['s3_access_key'],
        's3_secret_key'   => $current['s3_secret_key'],
        's3_path_style'   => isset($input['s3_path_style']) ? (bool) $input['s3_path_style'] : $current['s3_path_style'],
    );

    if (!empty($input['ssh_private_key']) && trim((string) $input['ssh_private_key']) !== '') {
        $key_pem = str_replace("\r\n", "\n", trim((string) wp_unslash($input['ssh_private_key']))) . "\n";
        $updated['ssh_private_key'] = $key_pem;
        $key_file = mvc_get_backup_base_dir() . '/.ssh_remote_key';
        @file_put_contents($key_file, $key_pem);
        @chmod($key_file, 0600);
        if (empty($updated['ssh_key_path'])) {
            $updated['ssh_key_path'] = $key_file;
        }
    }
    if (isset($input['ssh_password']) && trim((string) $input['ssh_password']) !== '') {
        $updated['ssh_password'] = (string) wp_unslash($input['ssh_password']);
    }
    if (isset($input['ftp_password']) && trim((string) $input['ftp_password']) !== '') {
        $updated['ftp_password'] = (string) wp_unslash($input['ftp_password']);
    }
    if (isset($input['s3_secret_key']) && trim((string) $input['s3_secret_key']) !== '') {
        $updated['s3_secret_key'] = trim((string) wp_unslash($input['s3_secret_key']));
    }

    update_option('mvc_backup_remote_settings', $updated, false);

    if (function_exists('mvc_audit')) {
        mvc_audit('remote_backup_settings_updated', 'settings', 0, array(
            'enabled' => $updated['remote_enabled'],
            'type'    => $updated['remote_type'],
            'tiers'   => implode(',', $updated['remote_tiers']),
        ));
    }

    return mvc_get_remote_backup_settings(true);
}

/**
 * Resolve usable SSH key path (writes stored PEM to protected 0600 file if needed).
 */
function mvc_backup_resolve_ssh_key_file($cfg) {
    if (!empty($cfg['ssh_key_path']) && file_exists($cfg['ssh_key_path'])) {
        @chmod($cfg['ssh_key_path'], 0600);
        return $cfg['ssh_key_path'];
    }
    if (!empty($cfg['ssh_private_key'])) {
        $key_file = mvc_get_backup_base_dir() . '/.ssh_remote_key';
        @file_put_contents($key_file, $cfg['ssh_private_key']);
        @chmod($key_file, 0600);
        return $key_file;
    }
    return '';
}

/**
 * Offload a local backup bundle directory to the configured remote server/storage.
 */
function mvc_backup_offload_bundle($bundle_dir, $manifest, $cfg = null) {
    if ($cfg === null) {
        $cfg = mvc_get_remote_backup_settings(false);
    }
    $type = $cfg['remote_type'] ?? 'none';
    if ($type === 'none') {
        return new WP_Error('mvc_remote_disabled', __('Remote backup target is disabled.', 'mvc-college'));
    }

    $files = array();
    foreach (array($manifest['db_file'] ?? '', $manifest['files_file'] ?? '', 'manifest.json') as $fname) {
        if (!empty($fname) && file_exists($bundle_dir . '/' . $fname)) {
            $files[] = $bundle_dir . '/' . $fname;
        }
    }
    if (empty($files)) {
        return new WP_Error('mvc_no_bundle_files', __('No files found in bundle to upload.', 'mvc-college'));
    }

    if ($type === 'ssh_rsync') {
        return mvc_backup_remote_ssh_rsync($bundle_dir, $manifest, $cfg);
    } elseif ($type === 'sftp') {
        return mvc_backup_remote_sftp_curl($files, $manifest, $cfg);
    } elseif ($type === 'ftp') {
        return mvc_backup_remote_ftp($files, $manifest, $cfg);
    } elseif ($type === 's3') {
        return mvc_backup_remote_s3_curl($files, $manifest, $cfg);
    }

    return new WP_Error('mvc_invalid_remote_type', __('Unsupported remote backup protocol.', 'mvc-college'));
}

/**
 * 1. Remote Linux Server via SSH + Rsync.
 */
function mvc_backup_remote_ssh_rsync($bundle_dir, $manifest, $cfg) {
    $rsync = mvc_backup_find_binary('rsync');
    $ssh   = mvc_backup_find_binary('ssh');
    if (!mvc_backup_can_proc_open() || !$rsync || !$ssh) {
        return new WP_Error('mvc_rsync_unavailable', __('rsync/ssh binaries or proc_open are not available on this host. Use SFTP, FTP, or S3 instead.', 'mvc-college'));
    }

    $host = trim($cfg['ssh_host']);
    $user = trim($cfg['ssh_user']);
    $port = (int) ($cfg['ssh_port'] ?: 22);
    $key  = mvc_backup_resolve_ssh_key_file($cfg);
    if (empty($host) || empty($user) || empty($key)) {
        return new WP_Error('mvc_ssh_config_incomplete', __('SSH/Rsync requires host, username, and SSH private key.', 'mvc-college'));
    }

    $remote_base = rtrim($cfg['ssh_remote_path'] ?: '/backups/mvcollege', '/');
    $remote_dir  = $remote_base . '/' . $manifest['tier'] . '/' . $manifest['id'];
    $ssh_cmd     = sprintf(
        '%s -p %d -i %s -o BatchMode=yes -o StrictHostKeyChecking=accept-new -o ConnectTimeout=15',
        escapeshellcmd($ssh),
        $port,
        escapeshellarg($key)
    );

    // Ensure remote tier/bundle directory exists first
    $mkdir_cmd = sprintf('%s %s %s', $ssh_cmd, escapeshellarg($user . '@' . $host), escapeshellarg('mkdir -p ' . $remote_dir));
    $proc1 = @proc_open($mkdir_cmd, array(0 => array('pipe', 'r'), 1 => array('pipe', 'w'), 2 => array('pipe', 'w')), $p1, ABSPATH);
    if (!is_resource($proc1)) {
        return new WP_Error('mvc_ssh_exec_failed', __('Failed to launch SSH process.', 'mvc-college'));
    }
    fclose($p1[0]); stream_get_contents($p1[1]); $err1 = stream_get_contents($p1[2]);
    fclose($p1[1]); fclose($p1[2]);
    if (proc_close($proc1) !== 0) {
        return new WP_Error('mvc_ssh_mkdir_failed', __('SSH connection/mkdir failed: ', 'mvc-college') . trim($err1));
    }

    $rsync_cmd = sprintf(
        '%s -az -e %s %s %s',
        escapeshellcmd($rsync),
        escapeshellarg($ssh_cmd),
        escapeshellarg(rtrim($bundle_dir, '/') . '/'),
        escapeshellarg($user . '@' . $host . ':' . $remote_dir . '/')
    );

    $proc2 = @proc_open($rsync_cmd, array(0 => array('pipe', 'r'), 1 => array('pipe', 'w'), 2 => array('pipe', 'w')), $p2, ABSPATH);
    if (!is_resource($proc2)) {
        return new WP_Error('mvc_rsync_exec_failed', __('Failed to launch rsync process.', 'mvc-college'));
    }
    fclose($p2[0]); stream_get_contents($p2[1]); $err2 = stream_get_contents($p2[2]);
    fclose($p2[1]); fclose($p2[2]);
    if (proc_close($proc2) !== 0) {
        return new WP_Error('mvc_rsync_failed', __('Rsync transfer failed: ', 'mvc-college') . trim($err2));
    }

    return array('success' => true, 'target' => 'ssh://' . $host . ':' . $port . $remote_dir);
}

/**
 * 2. Remote Server via SFTP (libcurl — supports password or SSH key).
 */
function mvc_backup_remote_sftp_curl($files, $manifest, $cfg) {
    if (!function_exists('curl_init')) {
        return new WP_Error('mvc_curl_missing', __('PHP cURL extension is required for SFTP upload.', 'mvc-college'));
    }

    $host = trim($cfg['ssh_host']);
    $user = trim($cfg['ssh_user']);
    $port = (int) ($cfg['ssh_port'] ?: 22);
    if (empty($host) || empty($user)) {
        return new WP_Error('mvc_sftp_config_incomplete', __('SFTP host and username are required.', 'mvc-college'));
    }

    $remote_base = '/' . trim($cfg['ssh_remote_path'] ?: '/backups/mvcollege', '/');
    $remote_dir  = $remote_base . '/' . $manifest['tier'] . '/' . $manifest['id'];
    $key_file    = ($cfg['ssh_auth_type'] === 'key') ? mvc_backup_resolve_ssh_key_file($cfg) : '';

    foreach ($files as $fpath) {
        $fname = basename($fpath);
        $url   = 'sftp://' . $host . ':' . $port . $remote_dir . '/' . rawurlencode($fname);
        $fp    = @fopen($fpath, 'rb');
        if (!$fp) {
            return new WP_Error('mvc_file_read_failed', __('Could not open local backup file for SFTP upload.', 'mvc-college'));
        }

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_UPLOAD, true);
        curl_setopt($ch, CURLOPT_INFILE, $fp);
        curl_setopt($ch, CURLOPT_INFILESIZE, filesize($fpath));
        curl_setopt($ch, CURLOPT_FTP_CREATE_MISSING_DIRS, CURLFTP_CREATE_MISSING_DIRS);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 20);
        curl_setopt($ch, CURLOPT_TIMEOUT, 0);

        if (!empty($key_file)) {
            curl_setopt($ch, CURLOPT_USERNAME, $user);
            curl_setopt($ch, CURLOPT_SSH_PRIVATE_KEYFILE, $key_file);
            curl_setopt($ch, CURLOPT_SSH_AUTH_TYPES, CURLSSH_AUTH_PUBLICKEY);
        } else {
            curl_setopt($ch, CURLOPT_USERPWD, $user . ':' . $cfg['ssh_password']);
            curl_setopt($ch, CURLOPT_SSH_AUTH_TYPES, CURLSSH_AUTH_PASSWORD | CURLSSH_AUTH_KEYBOARD);
        }

        $ok  = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);
        fclose($fp);

        if (!$ok) {
            return new WP_Error('mvc_sftp_upload_failed', sprintf(__('SFTP upload failed for %s: %s', 'mvc-college'), $fname, $err));
        }
    }

    return array('success' => true, 'target' => 'sftp://' . $host . ':' . $port . $remote_dir);
}

/**
 * 3. Remote Storage via FTP / FTPS.
 */
function mvc_backup_remote_ftp($files, $manifest, $cfg) {
    $host = trim($cfg['ftp_host']);
    $user = trim($cfg['ftp_user']);
    $pass = (string) $cfg['ftp_password'];
    $port = (int) ($cfg['ftp_port'] ?: 21);

    if (empty($host) || empty($user) || empty($pass)) {
        return new WP_Error('mvc_ftp_incomplete', __('FTP host, username, and password are required.', 'mvc-college'));
    }

    $conn = !empty($cfg['ftp_ssl']) && function_exists('ftp_ssl_connect')
        ? @ftp_ssl_connect($host, $port, 20)
        : (function_exists('ftp_connect') ? @ftp_connect($host, $port, 20) : false);

    if (!$conn) {
        return new WP_Error('mvc_ftp_connect_failed', __('Could not connect to remote FTP/FTPS server.', 'mvc-college'));
    }

    if (!@ftp_login($conn, $user, $pass)) {
        @ftp_close($conn);
        return new WP_Error('mvc_ftp_auth_failed', __('FTP authentication failed.', 'mvc-college'));
    }

    if (!empty($cfg['ftp_passive'])) {
        @ftp_pasv($conn, true);
    }

    $remote_dir = '/' . trim($cfg['ftp_remote_path'] ?: '/mvcollege-backups', '/') . '/' . $manifest['tier'] . '/' . $manifest['id'];
    $parts      = array_filter(explode('/', $remote_dir));
    $cur        = '';
    foreach ($parts as $part) {
        $cur .= '/' . $part;
        if (!@ftp_chdir($conn, $cur)) {
            @ftp_mkdir($conn, $cur);
            @ftp_chdir($conn, $cur);
        }
    }

    foreach ($files as $fpath) {
        $fname = basename($fpath);
        if (!@ftp_put($conn, $cur . '/' . $fname, $fpath, FTP_BINARY)) {
            @ftp_close($conn);
            return new WP_Error('mvc_ftp_put_failed', sprintf(__('FTP upload failed for %s.', 'mvc-college'), $fname));
        }
    }

    @ftp_close($conn);
    return array('success' => true, 'target' => (!empty($cfg['ftp_ssl']) ? 'ftps://' : 'ftp://') . $host . ':' . $port . $remote_dir);
}

/**
 * 4. Remote Object Storage via S3-Compatible Streaming PUT (AWS SigV4).
 */
function mvc_backup_s3_request($method, $endpoint, $region, $bucket, $object_key, $access_key, $secret_key, $path_style = false, $file_path = null) {
    if (!function_exists('curl_init')) {
        return new WP_Error('mvc_curl_missing', __('PHP cURL extension is required for S3-compatible backups.', 'mvc-college'));
    }

    $parsed = wp_parse_url($endpoint);
    if (empty($parsed['host'])) {
        return new WP_Error('mvc_s3_bad_endpoint', __('Invalid S3 endpoint URL.', 'mvc-college'));
    }

    $scheme = !empty($parsed['scheme']) ? $parsed['scheme'] : 'https';
    $base_host = $parsed['host'] . (!empty($parsed['port']) ? ':' . $parsed['port'] : '');
    $clean_key = ltrim($object_key, '/');
    $encoded_key = implode('/', array_map('rawurlencode', explode('/', $clean_key)));

    if ($path_style) {
        $host_hdr = $base_host;
        $uri_path = '/' . rawurlencode($bucket) . ($encoded_key !== '' ? '/' . $encoded_key : '');
    } else {
        $host_hdr = $bucket . '.' . $base_host;
        $uri_path = '/' . $encoded_key;
    }

    $url          = $scheme . '://' . $host_hdr . $uri_path;
    $amz_date     = gmdate('Ymd\THis\Z');
    $date_stamp   = gmdate('Ymd');
    $payload_hash = 'UNSIGNED-PAYLOAD';

    $canonical_headers = "host:{$host_hdr}\nx-amz-content-sha256:{$payload_hash}\nx-amz-date:{$amz_date}\n";
    $signed_headers    = 'host;x-amz-content-sha256;x-amz-date';
    $canonical_request = "{$method}\n{$uri_path}\n\n{$canonical_headers}\n{$signed_headers}\n{$payload_hash}";

    $algorithm        = 'AWS4-HMAC-SHA256';
    $credential_scope = "{$date_stamp}/{$region}/s3/aws4_request";
    $string_to_sign   = "{$algorithm}\n{$amz_date}\n{$credential_scope}\n" . hash('sha256', $canonical_request);

    $k_date    = hash_hmac('sha256', $date_stamp, 'AWS4' . $secret_key, true);
    $k_region  = hash_hmac('sha256', $region, $k_date, true);
    $k_service = hash_hmac('sha256', 's3', $k_region, true);
    $k_signing = hash_hmac('sha256', 'aws4_request', $k_service, true);
    $signature = hash_hmac('sha256', $string_to_sign, $k_signing);

    $auth_header = "{$algorithm} Credential={$access_key}/{$credential_scope}, SignedHeaders={$signed_headers}, Signature={$signature}";

    $headers = array(
        "Host: {$host_hdr}",
        "x-amz-date: {$amz_date}",
        "x-amz-content-sha256: {$payload_hash}",
        "Authorization: {$auth_header}",
    );

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 20);
    curl_setopt($ch, CURLOPT_TIMEOUT, 0);

    $fp = null;
    if ($method === 'PUT' && $file_path !== null) {
        $fp = @fopen($file_path, 'rb');
        if (!$fp) {
            return new WP_Error('mvc_s3_file_err', __('Failed to read local file for S3 upload.', 'mvc-college'));
        }
        $fsize = filesize($file_path);
        $headers[] = 'Content-Length: ' . $fsize;
        curl_setopt($ch, CURLOPT_PUT, true);
        curl_setopt($ch, CURLOPT_INFILE, $fp);
        curl_setopt($ch, CURLOPT_INFILESIZE, $fsize);
    } elseif ($method === 'HEAD') {
        curl_setopt($ch, CURLOPT_NOBODY, true);
    } elseif ($method === 'DELETE') {
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
    }

    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $body = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err  = curl_error($ch);
    curl_close($ch);
    if ($fp) {
        fclose($fp);
    }

    if ($err) {
        return new WP_Error('mvc_s3_curl_err', __('S3 request error: ', 'mvc-college') . $err);
    }
    if ($code < 200 || $code >= 300) {
        return new WP_Error('mvc_s3_http_err', sprintf(__('S3 responded with HTTP %d: %s', 'mvc-college'), $code, wp_strip_all_tags(substr((string) $body, 0, 220))));
    }

    return array('code' => $code, 'url' => $url);
}

function mvc_backup_remote_s3_curl($files, $manifest, $cfg) {
    $endpoint   = trim($cfg['s3_endpoint']);
    $region     = trim($cfg['s3_region'] ?: 'us-east-1');
    $bucket     = trim($cfg['s3_bucket']);
    $access_key = trim($cfg['s3_access_key']);
    $secret_key = (string) $cfg['s3_secret_key'];
    $prefix     = trim($cfg['s3_prefix'] ?: 'mvcollege-backups', '/');
    $path_style = !empty($cfg['s3_path_style']);

    if (empty($endpoint) || empty($bucket) || empty($access_key) || empty($secret_key)) {
        return new WP_Error('mvc_s3_incomplete', __('S3 Endpoint, Bucket, Access Key, and Secret Key are required.', 'mvc-college'));
    }

    foreach ($files as $fpath) {
        $obj_key = $prefix . '/' . $manifest['tier'] . '/' . $manifest['id'] . '/' . basename($fpath);
        $res = mvc_backup_s3_request('PUT', $endpoint, $region, $bucket, $obj_key, $access_key, $secret_key, $path_style, $fpath);
        if (is_wp_error($res)) {
            return $res;
        }
    }

    return array('success' => true, 'target' => 's3://' . $bucket . '/' . $prefix . '/' . $manifest['tier'] . '/' . $manifest['id']);
}

/**
 * Retry uploading an existing local backup bundle to the configured remote target.
 */
function mvc_retry_remote_backup($tier, $id) {
    if (!in_array($tier, array('daily', 'weekly', 'monthly'), true)) {
        return new WP_Error('mvc_invalid_tier', __('Invalid tier.', 'mvc-college'));
    }
    $clean_id = basename((string) $id);
    if (!preg_match('/^[a-z]+_\d{8}_\d{6}$/', $clean_id)) {
        return new WP_Error('mvc_invalid_id', __('Invalid backup ID.', 'mvc-college'));
    }

    $bundle_dir = mvc_get_backup_base_dir() . '/' . $tier . '/' . $clean_id;
    $manifest_f = $bundle_dir . '/manifest.json';
    if (!file_exists($manifest_f)) {
        return new WP_Error('mvc_missing_manifest', __('Backup bundle not found.', 'mvc-college'));
    }

    $manifest = json_decode((string) file_get_contents($manifest_f), true);
    $cfg      = mvc_get_remote_backup_settings(false);
    $res      = mvc_backup_offload_bundle($bundle_dir, $manifest, $cfg);

    if (is_wp_error($res)) {
        $manifest['remote_status'] = 'failed';
        $manifest['remote_error']  = $res->get_error_message();
        @file_put_contents($manifest_f, wp_json_encode($manifest, JSON_PRETTY_PRINT));
        return $res;
    }

    $manifest['remote_status']    = 'synced';
    $manifest['remote_target']    = $res['target'];
    $manifest['remote_error']     = '';
    $manifest['remote_synced_at'] = current_time('mysql');
    @file_put_contents($manifest_f, wp_json_encode($manifest, JSON_PRETTY_PRINT));

    return $manifest;
}

/**
 * Live connection test for configured remote backup target.
 */
function mvc_test_remote_backup_connection($override = null) {
    $cfg = mvc_get_remote_backup_settings(false);
    if (is_array($override)) {
        foreach ($override as $k => $v) {
            if ($v !== '' && $v !== null) {
                $cfg[$k] = $v;
            }
        }
    }

    $type = $cfg['remote_type'] ?? 'none';
    if ($type === 'none') {
        return new WP_Error('mvc_remote_none', __('Select a remote server protocol first.', 'mvc-college'));
    }

    if ($type === 'ssh_rsync') {
        $ssh = mvc_backup_find_binary('ssh');
        $key = mvc_backup_resolve_ssh_key_file($cfg);
        if (!mvc_backup_can_proc_open() || !$ssh || empty($cfg['ssh_host']) || empty($cfg['ssh_user']) || empty($key)) {
            return new WP_Error('mvc_ssh_test_err', __('SSH test requires proc_open, host, user, and private key.', 'mvc-college'));
        }
        $remote_base = rtrim($cfg['ssh_remote_path'] ?: '/backups/mvcollege', '/');
        $cmd = sprintf(
            '%s -p %d -i %s -o BatchMode=yes -o StrictHostKeyChecking=accept-new -o ConnectTimeout=10 %s %s',
            escapeshellcmd($ssh),
            (int) ($cfg['ssh_port'] ?: 22),
            escapeshellarg($key),
            escapeshellarg($cfg['ssh_user'] . '@' . $cfg['ssh_host']),
            escapeshellarg('mkdir -p ' . $remote_base . ' && echo MVC_SSH_OK')
        );
        $proc = @proc_open($cmd, array(0 => array('pipe', 'r'), 1 => array('pipe', 'w'), 2 => array('pipe', 'w')), $p, ABSPATH);
        if (!is_resource($proc)) {
            return new WP_Error('mvc_ssh_proc_err', __('Could not launch SSH process.', 'mvc-college'));
        }
        fclose($p[0]); $out = stream_get_contents($p[1]); $err = stream_get_contents($p[2]);
        fclose($p[1]); fclose($p[2]);
        if (proc_close($proc) !== 0 || strpos($out, 'MVC_SSH_OK') === false) {
            return new WP_Error('mvc_ssh_conn_err', __('SSH connection failed: ', 'mvc-college') . trim($err ?: $out));
        }
        return array('success' => true, 'message' => sprintf('✓ SSH/Rsync connected to %s@%s:%d (%s)', $cfg['ssh_user'], $cfg['ssh_host'], (int) ($cfg['ssh_port'] ?: 22), $remote_base));
    }

    if ($type === 'sftp') {
        if (empty($cfg['ssh_host']) || empty($cfg['ssh_user'])) {
            return new WP_Error('mvc_sftp_incomplete', __('SFTP host and username are required.', 'mvc-college'));
        }
        $probe = tempnam(sys_get_temp_dir(), 'mvc_sftp_');
        @file_put_contents($probe, "mvcollege-sftp-check\n");
        $res = mvc_backup_remote_sftp_curl(array($probe), array('tier' => 'probe', 'id' => 'check'), $cfg);
        @unlink($probe);
        if (is_wp_error($res)) {
            return $res;
        }
        return array('success' => true, 'message' => sprintf('✓ SFTP connection & write verified on %s:%d', $cfg['ssh_host'], (int) ($cfg['ssh_port'] ?: 22)));
    }

    if ($type === 'ftp') {
        if (empty($cfg['ftp_host']) || empty($cfg['ftp_user'])) {
            return new WP_Error('mvc_ftp_incomplete', __('FTP host and username are required.', 'mvc-college'));
        }
        $conn = !empty($cfg['ftp_ssl']) && function_exists('ftp_ssl_connect')
            ? @ftp_ssl_connect($cfg['ftp_host'], (int) ($cfg['ftp_port'] ?: 21), 15)
            : @ftp_connect($cfg['ftp_host'], (int) ($cfg['ftp_port'] ?: 21), 15);
        if (!$conn) {
            return new WP_Error('mvc_ftp_conn', __('Could not connect to FTP/FTPS host.', 'mvc-college'));
        }
        if (!@ftp_login($conn, $cfg['ftp_user'], $cfg['ftp_password'])) {
            @ftp_close($conn);
            return new WP_Error('mvc_ftp_login', __('FTP login credentials rejected.', 'mvc-college'));
        }
        @ftp_close($conn);
        return array('success' => true, 'message' => sprintf('✓ %s login verified on %s:%d', !empty($cfg['ftp_ssl']) ? 'FTPS' : 'FTP', $cfg['ftp_host'], (int) ($cfg['ftp_port'] ?: 21)));
    }

    if ($type === 's3') {
        if (empty($cfg['s3_endpoint']) || empty($cfg['s3_bucket']) || empty($cfg['s3_access_key']) || empty($cfg['s3_secret_key'])) {
            return new WP_Error('mvc_s3_incomplete', __('S3 endpoint URL, bucket name, access key, and secret key are required.', 'mvc-college'));
        }
        $probe = tempnam(sys_get_temp_dir(), 'mvc_s3_');
        @file_put_contents($probe, 'mvcollege-s3-check-' . time());
        $obj_key = trim($cfg['s3_prefix'] ?: 'mvcollege-backups', '/') . '/.mvc_connection_probe.txt';
        $put = mvc_backup_s3_request('PUT', $cfg['s3_endpoint'], $cfg['s3_region'] ?: 'us-east-1', $cfg['s3_bucket'], $obj_key, $cfg['s3_access_key'], $cfg['s3_secret_key'], !empty($cfg['s3_path_style']), $probe);
        @unlink($probe);
        if (is_wp_error($put)) {
            return $put;
        }
        mvc_backup_s3_request('DELETE', $cfg['s3_endpoint'], $cfg['s3_region'] ?: 'us-east-1', $cfg['s3_bucket'], $obj_key, $cfg['s3_access_key'], $cfg['s3_secret_key'], !empty($cfg['s3_path_style']));
        return array('success' => true, 'message' => sprintf('✓ S3-compatible bucket "%s" verified (write & cleanup succeeded).', $cfg['s3_bucket']));
    }

    return new WP_Error('mvc_unknown_proto', __('Unknown remote protocol.', 'mvc-college'));
}
