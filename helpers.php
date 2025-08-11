<?php
// helpers.php — Output escaping & common helpers
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>
