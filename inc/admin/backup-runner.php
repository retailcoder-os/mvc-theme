<?php
/**
 * MV College Standalone CLI Backup Runner (for Linux Crontab)
 *
 * Usage:
 *   php /home/retailcoder.com/demo/wp-content/themes/astra-child/inc/admin/backup-runner.php --tier=daily
 *   php /home/retailcoder.com/demo/wp-content/themes/astra-child/inc/admin/backup-runner.php --tier=weekly
 *   php /home/retailcoder.com/demo/wp-content/themes/astra-child/inc/admin/backup-runner.php --tier=monthly
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI access only.\n");
}

$opts  = getopt('', array('tier:', 'scope::'));
$tier  = isset($opts['tier']) ? strtolower(trim($opts['tier'])) : 'daily';
$scope = isset($opts['scope']) ? strtolower(trim($opts['scope'])) : 'full';

if (!in_array($tier, array('daily', 'weekly', 'monthly'), true)) {
    fwrite(STDERR, "Invalid --tier. Use daily, weekly, or monthly.\n");
    exit(1);
}

$wp_load = dirname(__FILE__, 6) . '/wp-load.php';
if (!file_exists($wp_load)) {
    fwrite(STDERR, "Could not locate wp-load.php at: {$wp_load}\n");
    exit(1);
}

define('DOING_CRON', true);
require_once $wp_load;

if (!function_exists('mvc_run_backup')) {
    fwrite(STDERR, "mvc_run_backup() is not loaded.\n");
    exit(1);
}

$result = mvc_run_backup($tier, $scope, 'cli_cron');
if (is_wp_error($result)) {
    fwrite(STDERR, "Backup FAILED [{$tier}]: " . $result->get_error_message() . "\n");
    exit(1);
}

echo sprintf(
    "[OK] %s backup created: %s (DB: %s, Files: %s, Total: %s, Time: %ss)\n",
    ucfirst($tier),
    $result['id'],
    size_format($result['db_size']),
    size_format($result['files_size']),
    size_format($result['total_size']),
    $result['duration_sec']
);
exit(0);
