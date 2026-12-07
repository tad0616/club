<?php
use Xmf\Request;
use XoopsModules\Club\Club_apply;
use XoopsModules\Club\Club_choice;
use XoopsModules\Club\Club_main;
use XoopsModules\Club\Tools as ClubTools;
use XoopsModules\Scs\Tools as ScsTools;
use XoopsModules\Tadtools\TadDataCenter;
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
$GLOBALS['xoopsOption']['template_main'] = 'club_adm_main.tpl';
require_once __DIR__ . '/header.php';
require_once dirname(__DIR__) . '/function.php';
require_once XOOPS_ROOT_PATH . '/class/xoopsformloader.php';
$_SESSION['club_adm'] = true;
$token = new \XoopsFormHiddenToken();
$xoopsTpl->assign('token_form', $token->render());
$TadDataCenter = new TadDataCenter('club');

/*-----------功能函數區----------*/

function club_officer_setup($club_year = '', $club_seme = '')
{
    global $xoopsDB, $xoopsTpl, $TadDataCenter;
    if (empty($club_year)) {
        $club_year = ClubTools::get_club_year();
    }
    $myts = \MyTextSanitizer::getInstance();
    $xoopsTpl->assign('club_year', $club_year);
    $xoopsTpl->assign('club_seme', $club_seme);

    $teachers = ScsTools::get_school_teachers();
    $xoopsTpl->assign('teachers', $teachers);
    Utility::get_jquery(true);

    $TadDataCenter->set_col('club_setup', "{$club_year}-{$club_seme}");
    $data = $TadDataCenter->getData();
    $xoopsTpl->assign('setup', $data);

    $club_year_arr = ScsTools::get_general_data_arr('scs_general', 'school_year');
    $xoopsTpl->assign('club_year_arr', $club_year_arr);
    $next_year = !empty($club_year_arr) ? ((int) end($club_year_arr) + 1) : ((int) $club_year + 1);
    $xoopsTpl->assign('next_year', $next_year);

    $clubs = Club_main::get_all($club_year, $club_seme, '', true);
    $xoopsTpl->assign('clubs', $clubs);
    $xoopsTpl->assign('clubs_count', count($clubs));

    $club_ys_arr = Club_main::get_clubs_ys();
    $xoopsTpl->assign('club_ys_arr', $club_ys_arr);

}

// 儲存設定
function save_club_officer($club_year, $club_seme, $club, $copy_from_ys = '', $copy_students = 0)
{
    global $TadDataCenter;
    $TadDataCenter->set_col('club_setup', "{$club_year}-{$club_seme}");
    $data_arr = [];
    foreach ($club as $class => $val) {
        if (is_array($val)) {
            foreach ($val as $i => $v) {
                $data_arr[$class][$i] = $v;
            }
        } else {
            $data_arr[$class][0] = $val;
        }
    }
    $TadDataCenter->saveCustomData($data_arr);

    $TadDataCenter->set_col('teacher_name', $club_year);
    $data_arr = [];
    foreach ($club as $class => $val) {
        if (is_array($val)) {
            foreach ($val as $i => $v) {
                $uid_name = \XoopsUser::getUnameFromId($v, 1);
                if (empty($uid_name)) {
                    $uid_name = \XoopsUser::getUnameFromId($v, 0);
                }
                $data_arr[$class][$i] = $uid_name;
            }
        } else {
            if ($val and ctype_digit((string) $val)) {
                $uid_name = \XoopsUser::getUnameFromId((int) $val, 1);
                if (empty($uid_name)) {
                    $uid_name = \XoopsUser::getUnameFromId((int) $val, 0);
                }
                $data_arr[$class][0] = $uid_name;
            }
        }
    }
    $TadDataCenter->saveCustomData($data_arr);

    $clubs_id = [];
    if (!empty($copy_from_ys)) {
        list($year, $seme) = array_map('intval', explode('-', $copy_from_ys));
        $old_club = Club_main::get_all($year, $seme);
        foreach ($old_club as $club) {
            $club['club_year'] = $club_year;
            $club['club_seme'] = $club_seme;
            $clubs_id[$club['club_id']] = Club_main::store($club);
        }

        // 若需要複製學生
        if ($copy_students) {
            // 取得該年度的報名學生
            $studs = Club_apply::get_all($year, $seme);
            foreach ($studs as $stu) {
                // 重新報名已取得新的報名編號
                $apply_id = Club_apply::store($stu['stu_id'], $club_year, $club_seme, $stu['stu_name'], $stu['stu_grade'], $stu['stu_class'], $stu['stu_seat_no'], $stu['stu_no']);
                // 取得該生原先的報名志願序
                $choice_arr = Club_choice::get($stu['apply_id']);
                foreach ($choice_arr as $choice) {
                    if (isset($clubs_id[$choice['club_id']])) {
                        Club_choice::store($apply_id, $clubs_id[$choice['club_id']], $choice['choice_sort'], $choice['choice_result']);
                    }
                }
            }
        }
    }

    return "{$club_year}-{$club_seme}";
}
/*-----------變數過濾----------*/
$op = Request::getString('op');
$club_ys = Request::getString('club_ys', ClubTools::get_club_year() . '-' . ClubTools::get_club_seme());
list($club_year, $club_seme) = array_pad(explode('-', $club_ys), 2, 0);
$club_year = (int) $club_year;
$club_seme = (int) $club_seme;
$club = Request::getArray('club');
$copy_from_ys = Request::getString('copy_from_ys');
// 複製來源學年學期只接受「數字-數字」格式
$copy_from_ys = preg_match('/^\d+-\d+$/', $copy_from_ys) ? $copy_from_ys : '';
$copy_students = Request::getInt('copy_students');

/*-----------執行動作判斷區----------*/
switch ($op) {
    case 'save_club_officer':
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            redirect_header('main.php', 3, _TAD_PERMISSION_DENIED);
        }
        Utility::xoops_security_check();
        $club_ys = save_club_officer($club_year, $club_seme, $club, $copy_from_ys, $copy_students);
        redirect_header("main.php?club_ys={$club_ys}", 3, '儲存完成');
        break;

    default:
        $op = 'club_officer_setup';
        club_officer_setup($club_year, $club_seme);
        break;
}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('now_op', $op);
$xoTheme->addStylesheet(XOOPS_URL . '/modules/tadtools/css/font-awesome/css/font-awesome.css');
$xoTheme->addStylesheet(XOOPS_URL . '/modules/tadtools/css/xoops_adm5.css');
require_once __DIR__ . '/footer.php';
