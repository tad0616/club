<?php
defined('XOOPS_ROOT_PATH') || exit('Restricted access');
use XoopsModules\Club\Tools;

//判斷是否對該模組有管理權限
if (!isset($_SESSION['club_adm'])) {
    $_SESSION['club_adm'] = ($xoopsUser) ? $xoopsUser->isAdmin() : false;
}

// 若是學生（其值是編號）
if (!isset($_SESSION['stu_id']) or !isset($_SESSION['stu_seat_no'])) {
    if ($xoopsUser) {
        $stu_info = Tools::isStudent();
        if (is_array($stu_info)) {
            list($_SESSION['stu_id'], $_SESSION['stu_seat_no'], $_SESSION['stu_no']) = $stu_info;
        } else {
            $_SESSION['stu_id']      = false;
            $_SESSION['stu_seat_no'] = '';
            $_SESSION['stu_no']      = '';
        }
    } else {
        $_SESSION['stu_id']      = false;
        $_SESSION['stu_seat_no'] = '';
        $_SESSION['stu_no']      = '';
    }
}

// 若是承辦人（會傳回年度陣列）
if (!isset($_SESSION['officer'])) {
    $_SESSION['officer'] = ($xoopsUser) ? Tools::isOfficer() : false;
}

$interface_menu['社團一覽'] = "index.php";
$interface_icon['社團一覽'] = "fa-chevron-right";
