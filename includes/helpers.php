<?php
if (!function_exists('setMsg')) {
    function setMsg($msg, $type = 'success') {
        $_SESSION['flash_message'] = $msg;
        $_SESSION['flash_type'] = $type;
    }
}

if (!function_exists('showMsg')) {
    function showMsg() {
        if (isset($_SESSION['flash_message'])) {
            $type = $_SESSION['flash_type'] ?? 'success';
            echo "<div class='alert alert-$type mb-3'>";
            echo $_SESSION['flash_message'];
            echo "</div>";
            unset($_SESSION['flash_message']);
            unset($_SESSION['flash_type']);
        }
    }
}
