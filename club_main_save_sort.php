<?php
require_once __DIR__ . '/header.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    exit;
}
\XoopsModules\Tadtools\Utility::xoops_security_check();
\XoopsModules\Club\Tools::chk_club_power(__FILE__, __LINE__, 'update');
if (!isset($_POST['tr']) || !is_array($_POST['tr'])) {
    http_response_code(400);
    exit;
}
echo _TAD_SORTED . " (" . date("Y-m-d H:i:s") . ")";
