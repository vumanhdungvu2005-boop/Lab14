<?php
/**
 * Flash Message System
 * Lưu thông báo trong SESSION và tự động xóa sau khi đọc
 */

/**
 * Set flash message
 * @param string $type Type: 'success', 'error', 'warning', 'info'
 * @param string $message Message content
 */
function set_flash($type, $message) {
    if (!isset($_SESSION['flash'])) {
        $_SESSION['flash'] = [];
    }
    $_SESSION['flash'][$type] = $message;
}

/**
 * Get and clear flash message
 * @param string $type Type: 'success', 'error', 'warning', 'info'
 * @return string|null Message or null if not exists
 */
function get_flash($type) {
    if (isset($_SESSION['flash'][$type])) {
        $msg = $_SESSION['flash'][$type];
        unset($_SESSION['flash'][$type]);
        return $msg;
    }
    return null;
}

/**
 * Check if flash message exists
 * @param string $type Type: 'success', 'error', 'warning', 'info'
 * @return bool
 */
function has_flash($type) {
    return isset($_SESSION['flash'][$type]);
}

/**
 * Get all flash messages and clear them
 * @return array Flash messages
 */
function get_all_flash() {
    $flashes = $_SESSION['flash'] ?? [];
    $_SESSION['flash'] = [];
    return $flashes;
}
