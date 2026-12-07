<?php
use Xmf\Request;
use XoopsModules\Club\Club_apply;
use XoopsModules\Club\Club_choice;
use XoopsModules\Club\Club_main;
use XoopsModules\Club\Tools;
use XoopsModules\Tadtools\Utility;

/**
 * Club module
 *
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * @copyright  The XOOPS Project http://sourceforge.net/projects/xoops/
 * @license    http://www.fsf.org/copyleft/gpl.html GNU public license
 * @package    Club
 * @since      2.5
 * @author     tad
 * @version    $Id $
 **/

/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';
$GLOBALS['xoopsOption']['template_main'] = 'club_index.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';

/*-----------功能函數區----------*/

/*-----------變數過濾----------*/
$op       = Request::getString('op');
$mode     = Request::getString('mode');
$club_id  = Request::getInt('club_id');
$stu_id   = Request::getInt('stu_id');
$apply_id = Request::getInt('apply_id');
$year     = Request::getInt('year', Tools::get_club_year());
$seme     = Request::getInt('seme', Tools::get_club_seme());
$to       = Request::getString('to');
$to       = preg_match('/^clubTab\d+$/', $to) ? $to : '';
$key      = Request::getString('key');

// 會異動資料的動作，一律僅接受 POST 並檢查 token
$post_only_ops = ['club_main_store', 'club_main_update'];
if (in_array($op, $post_only_ops, true) && ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
}
$token_ops = ['club_main_destroy', 'batch_apply', 'choice_result_ok', 'choice_result_del_ok', 'choice_result_all_random', 'choice_result_random', 'import_score'];
if (in_array($op, $token_ops, true)) {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }
    Utility::xoops_security_check(__FILE__, __LINE__, 'index.php');
}

/*-----------執行動作判斷區----------*/
switch ($op) {

    //新增資料
    case 'club_main_store':
        $club_id = Club_main::store();
        header("location: index.php?club_id=$club_id");
        exit;

    //更新資料
    case 'club_main_update':
        Club_main::update($club_id);
        header("location: index.php?club_id=$club_id");
        exit;

    //新增用表單
    case 'club_main_create':
        Club_main::create();
        break;

    //修改用表單
    case 'club_main_edit':
        Club_main::create($club_id);
        $op = 'club_main_create';
        break;

    //刪除資料
    case 'club_main_destroy':
        Club_main::destroy($club_id);
        header("location: index.php");
        exit;

    //列出所資料
    case 'club_main_index':
        Club_main::index($year, $seme);
        break;

    //顯示某筆資料
    case 'club_main_show':
        Club_main::show($club_id);
        break;

    case "not_chosen_yet":
        Club_choice::not_chosen_yet($year, $seme);
        break;

    case "batch_apply":
        Club_choice::batch_apply($year, $seme, $apply_id);
        if ($stu_id) {
            header("location: index.php?stu_id=$stu_id");
        } else {
            header("location: index.php");
        }
        exit;

    case "choice_result_ok":
        Club_choice::set_choice_result($apply_id, $club_id, '正取');
        header("location: index.php?club_id={$club_id}" . ($to ? "#{$to}" : ''));
        exit;

    case "choice_result_del_ok":
        Club_choice::set_choice_result($apply_id, $club_id, '');
        header("location: index.php?club_id={$club_id}" . ($to ? "#{$to}" : ''));
        exit;

    case "choice_result_all_random":
        Club_choice::choice_result_all_random($year, $seme);
        header("location: index.php");
        exit;

    case "choice_result_random":
        Club_choice::choice_result_random($club_id, 1);
        header("location: index.php?club_id=$club_id");
        exit;

    case "no_result_yet":
        Club_choice::no_result_yet($year, $seme);
        break;

    case "import_score":
        Tools::import_score($club_id);
        header("location: index.php?club_id=$club_id");
        exit;

    case "search_stu":
        Club_apply::search_stu($key, $year, $seme);
        break;

    //預設動作
    default:
        Tools::stu_edit_able();
        if (!empty($_SESSION['stu_id'])) {
            if (!empty($club_id)) {
                Club_main::show($club_id);
                $op = 'club_main_show';
            } else {
                Club_choice::index($year, $seme);
                $op = 'club_choice_index';
            }
        } else {
            if (!empty($stu_id) && $xoopsUser) {
                Club_choice::index($year, $seme, $stu_id, $mode);
                $op = 'club_choice_index';
            } elseif (!empty($club_id)) {
                Club_main::show($club_id);
                $op = 'club_main_show';
            } else {
                Club_main::index($year, $seme);
                $op = 'club_main_index';
            }
        }
        break;
}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu, false, $interface_icon));
$xoopsTpl->assign('now_op', $op);
// 供 GET 連結使用的 token
$xoopsTpl->assign('xoops_token', Tools::get_url_token());
Tools::assign_power_vars();
Tools::assign_tad_base_notice();
$xoopsTpl->assign('stu_can_see_result', $xoopsModuleConfig['stu_can_see_result'] ?? 1);
$xoTheme->addStylesheet(XOOPS_URL . '/modules/club/css/module.css');
require_once XOOPS_ROOT_PATH . '/footer.php';
