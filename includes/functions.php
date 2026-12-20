<?php
/**
 * Global Helper Functions
 */

/**
 * Check if a server/port is online
 */
function checkStatus($host, $port = 80) {
    $connection = @fsockopen($host, $port, $errno, $errstr, 0.2);
    if ($connection) {
        fclose($connection);
        return true;
    }
    return false;
}

/**
 * Get Security Logs (Mocking real logs)
 */
function getSecurityLogs() {
    return [
        ['type' => 'success', 'title' => 'Login Success', 'desc' => 'Admin accessed from ' . $_SERVER['REMOTE_ADDR'], 'time' => '2 mins ago'],
        ['type' => 'warning', 'title' => 'Firewall Block', 'desc' => 'Multiple failed SSH attempts from 45.2.x.x', 'time' => '1 hour ago'],
        ['type' => 'info', 'title' => 'System Update', 'desc' => 'Kernel security patch applied successfully', 'time' => '5 hours ago']
    ];
}
