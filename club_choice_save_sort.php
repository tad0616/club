<?php
require_once 'header.php';
$method = $_SERVER['REQUEST_METHOD'] ?? '';
if ($method !== 'POST') {
    http_response_code(405);
    exit;
}
\XoopsModules\Tadtools\Utility::xoops_security_check();
$apply_id = (int) ($_POST['apply_id'] ?? 0);
$apply = \XoopsModules\Club\Club_apply::get($apply_id);
if (empty($apply)) {
    http_response_code(404);
    exit;
}
\XoopsModules\Club\Tools::chk_apply_power(__FILE__, __LINE__, 'update', $apply['stu_id']);
if ($apply_id > 0 && isset($_POST['sort']) && is_array($_POST['sort'])) {
    $time = date("Y-m-d H:i:s");
    $sql = "update `" . $xoopsDB->prefix("club_choice") . "` set `choice_sort`=`choice_sort`+100 where `apply_id`='{$apply_id}'";
    $xoopsDB->queryF($sql) or die(_TAD_SORT_FAIL . " ({$time})");

    $sort = 1;
    foreach ($_POST['sort'] as $club_id) {
        $club_id = (int) $club_id;
        if ($club_id <= 0) continue;
        $sql = "update `" . $xoopsDB->prefix("club_choice") . "` set `choice_sort`='{$sort}' where `apply_id`='{$apply_id}' and `club_id`='{$club_id}'";
        $xoopsDB->queryF($sql) or die(_TAD_SORT_FAIL . " ({$time})");
        $sort++;
    }

    $sql = "update `" . $xoopsDB->prefix("club_apply") . "` set `apply_time`='{$time}' where `apply_id`='{$apply_id}'";
    $xoopsDB->queryF($sql);

    echo "<div class='alert alert-success'>社團志願序已於 {$time} 重新排序，您可以繼續調整排序，排序完成後即可直接離開</div>";
}
