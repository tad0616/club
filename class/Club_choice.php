<?php
namespace XoopsModules\Club;

use XoopsModules\Club\Club_apply;
use XoopsModules\Club\Club_main;
use XoopsModules\Club\Tools;
use XoopsModules\Tadtools\SweetAlert;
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

class Club_choice
{
    //列出所有 club_choice 資料
    public static function index($year, $seme, $stu_id = '', $mode = '')
    {
        global $xoopsTpl, $xoopsModuleConfig;

        // 可選填年級
        $stu_can_apply_grade     = explode(';', str_replace([' ', '；'], ['', ';'], $xoopsModuleConfig['stu_can_apply_grade']));
        $stu_can_apply_grade_txt = implode('、', (array) $stu_can_apply_grade);

        $stu_id = (empty($stu_id) or !empty($_SESSION['stu_id'])) ? $_SESSION['stu_id'] : $stu_id;
        $stu    = Tools::get_stu($stu_id, $year);

        if (!\in_array($stu['stu_grade'], $stu_can_apply_grade)) {
            redirect_header('index.php', 3, "僅開放 $stu_can_apply_grade_txt 選填志願");
        }

        $apply = Club_apply::get('', $stu_id, $year, $seme);

        $all_clubs = Club_main::get_all($year, $seme, null, true);
        $clubs     = Club_main::get_all($year, $seme, $stu['stu_grade'], true);

        // 社團數
        $club_count = sizeof($clubs);

        $xoopsTpl->assign('year', $year);
        $xoopsTpl->assign('seme', $seme);
        $xoopsTpl->assign('mode', $mode);
        $xoopsTpl->assign('clubs', $clubs);

        $apply_id = $apply['apply_id'];

        if (empty($apply_id)) {
            if (!empty($_SESSION['stu_id'])) {
                $apply_id = Club_apply::store($stu_id, $year, $seme);
            } else {
                $apply_id = Club_apply::store($stu_id, $year, $seme, $stu['stu_name'], $stu['stu_grade'], $stu['stu_class'], $stu['stu_seat_no'], $stu['stu_no']);
            }
            $apply    = Club_apply::get('', $stu_id, $year, $seme);
            $apply_id = $apply['apply_id'];
        }
        $xoopsTpl->assign('apply', $apply);
        $xoopsTpl->assign('apply_id', $apply_id);

        include_once XOOPS_ROOT_PATH . '/class/xoopsformloader.php';
        $token = new \XoopsFormHiddenToken();
        $xoopsTpl->assign('token_form', $token->render());

        $myts = \MyTextSanitizer::getInstance();

        $choice_arr = self::get($apply_id);

        // 已填志願數
        $choice_count = is_array($choice_arr) ? sizeof($choice_arr) : 0;
        if ($choice_count != $club_count) {
            foreach ($clubs as $club_id => $club) {
                if (!isset($choice_arr[$club_id])) {
                    self::store($apply_id, $club_id);
                }
            }

            $choice_arr = self::get($apply_id);
        }
        $club_choice = [];
        foreach ($choice_arr as $all) {
            //過濾讀出的變數值
            $all['apply_id'] = (int) $all['apply_id'];
            $all['club_id']  = $club_id  = (int) $all['club_id'];
            if (isset($clubs[$club_id]['club_title'])) {
                $all['choice_sort']   = (int) $all['choice_sort'];
                $all['club_title']    = $myts->htmlSpecialChars($clubs[$club_id]['club_title']);
                $all['choice_result'] = $myts->htmlSpecialChars($all['choice_result']);
                $all['club_score']    = $myts->htmlSpecialChars($all['club_score']);
                $all['score_date']    = $myts->htmlSpecialChars($all['score_date']);
            } else {
                $all['choice_sort']   = '錯誤';
                $all['club_title']    = $myts->htmlSpecialChars($all_clubs[$club_id]['club_title']) . "（僅限" . implode('、', (array) $all_clubs[$club_id]['club_grade']) . "年級報名）";
                $all['choice_result'] = 'X';
                $all['club_score']    = 'X';
                $all['score_date']    = $myts->htmlSpecialChars($all['score_date']);

            }

            $club_choice[$club_id] = $all;
        }
        Utility::test($club_choice, 'club_choice', 'dd');
        $xoopsTpl->assign('club_choice', $club_choice);

        $choice1 = self::get_sort_count($year, $seme, $stu['stu_grade'], 1);
        Utility::test($choice1, 'choice1', 'dd');
        $xoopsTpl->assign('choice1', $choice1);

        //刪除確認的JS
        $SweetAlert = new SweetAlert();
        $SweetAlert->render('club_choice_destroy_func',
            "{$_SERVER['PHP_SELF']}?op=club_choice_destroy&apply_id=", "apply_id");

        $xoopsTpl->assign('action', $_SERVER['PHP_SELF']);
        Utility::get_jquery(true);
    }

    //club_choice編輯表單
    public static function create($apply_id = '')
    {
        global $xoopsDB, $xoopsTpl, $xoopsUser;
    }

    //新增資料到club_choice中
    public static function store($apply_id, $club_id, $choice_sort = 0, $choice_result = '')
    {
        global $xoopsDB, $xoopsUser;
        Tools::chk_apply_power(__FILE__, __LINE__, 'store', $_SESSION['stu_id']);

        $myts = \MyTextSanitizer::getInstance();

        $apply_id      = (int) $apply_id;
        $club_id       = (int) $club_id;
        $choice_sort   = (int) $choice_sort;
        $choice_result = addslashes($choice_result);

        $sql = "insert into `" . $xoopsDB->prefix("club_choice") . "` (
            `apply_id`,
            `club_id`,
            `choice_sort`,
            `choice_result`
        ) values(
            '{$apply_id}',
            '{$club_id}',
            '{$choice_sort}',
            '{$choice_result}'
        )";
        $xoopsDB->queryF($sql) or Utility::web_error($sql, __FILE__, __LINE__);
    }

    //以流水號秀出某筆club_choice資料內容
    public static function show($apply_id = '')
    {
        global $xoopsDB, $xoopsTpl;

    }

    //更新club_choice某一筆資料
    public static function update($apply_id = '')
    {
        global $xoopsDB, $xoopsUser;
    }

    //刪除club_choice某筆資料資料
    public static function destroy($apply_id = '')
    {
        global $xoopsDB;
        Utility::xoops_security_check();
        $apply_id = (int) $apply_id;
        $stu = Club_apply::get($apply_id);
        Tools::chk_apply_power(__FILE__, __LINE__, 'destroy', $stu['stu_id']);

        if (empty($apply_id)) {
            return;
        }

        $sql = "delete from `" . $xoopsDB->prefix("club_choice") . "`
        where `apply_id` = '{$apply_id}'";
        $xoopsDB->queryF($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    }

    //以流水號取得某筆club_choice資料
    public static function get($apply_id = '')
    {
        global $xoopsDB;

        if (empty($apply_id)) {
            return;
        }

        $sql = "select * from `" . $xoopsDB->prefix("club_choice") . "`
        where `apply_id` = '{$apply_id}' order by choice_sort, rand()";
        $result = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);
        while ($all = $xoopsDB->fetchArray($result)) {
            $club_id        = $all['club_id'];
            $data[$club_id] = $all;
        }
        return $data;
    }

    //取得club_choice所有資料陣列
    public static function get_all($apply_id)
    {
        global $xoopsDB;
        $sql      = "select * from `" . $xoopsDB->prefix("club_choice") . "` where apply_id='$apply_id' order by choice_sort";
        $result   = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);
        $data_arr = [];
        while ($data = $xoopsDB->fetchArray($result)) {
            $data_arr[] = $data;
        }
        return $data_arr;
    }

    //取得各社團被當作第一志願的數量
    public static function get_sort_count($year, $seme, $grade = '', $sort = 1)
    {
        global $xoopsDB;
        $and_grade = $grade ? "and FIND_IN_SET('{$grade}', c.club_grade)" : '';
        $sql       = "select b.club_id, count(*) as n from `" . $xoopsDB->prefix("club_apply") . "` as a
        join `" . $xoopsDB->prefix("club_choice") . "` as b on a.apply_id = b.apply_id
        join `" . $xoopsDB->prefix("club_main") . "` as c on b.club_id = c.club_id
        where a.apply_year='$year' and a.apply_seme='$seme' and b.choice_sort='$sort' $and_grade
        group by b.club_id";
        Utility::test($sql, 'sql2', 'die');
        $result   = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);
        $data_arr = [];
        while (list($club_id, $count) = $xoopsDB->fetchRow($result)) {
            $data_arr[$club_id] = (int) $count;
        }
        return $data_arr;
    }

    //取得各社團已正取的數量
    public static function get_ok_num($year, $seme)
    {
        global $xoopsDB;
        $sql = "select club_id, count(*) from `" . $xoopsDB->prefix("club_choice") . "`
        where choice_result='正取' and club_id in(select club_id from `" . $xoopsDB->prefix("club_main") . "` where club_year='$year' and club_seme='$seme') group by club_id";
        $result = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);
        while (list($club_id, $count) = $xoopsDB->fetchRow($result)) {
            $data_arr[$club_id] = (int) $count;
        }
        return $data_arr;
    }

    //取得各社團被當作第一志願的學生
    public static function get_sort_stu($club_id, $sort = 1)
    {
        global $xoopsDB;
        $sql = "select a.*, b.choice_result, b.choice_sort from `" . $xoopsDB->prefix("club_apply") . "` as a
        join `" . $xoopsDB->prefix("club_choice") . "` as b on a.apply_id = b.apply_id
        where b.club_id='$club_id' and b.choice_sort='$sort' order by rand()";
        $result  = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);
        $stu_arr = [];
        while ($all = $xoopsDB->fetchArray($result)) {
            $stu_grade     = sprintf("%'.02d", $all['stu_grade']);
            $stu_class     = sprintf("%'.02d", $all['stu_class']);
            $stu_seat_no   = sprintf("%'.02d", $all['stu_seat_no']);
            $key           = "{$stu_grade}{$stu_class}{$stu_seat_no}";
            $stu_arr[$key] = $all;
        }
        ksort($stu_arr);
        return $stu_arr;
    }

    //取得個指定學年學期已填的數量
    public static function get_chosen_stu($year, $seme)
    {
        global $xoopsDB;
        $sql = "select a.stu_id from `" . $xoopsDB->prefix("club_apply") . "` as a
        join `" . $xoopsDB->prefix("club_choice") . "` as b on a.apply_id = b.apply_id
        where a.apply_year='$year' and a.apply_seme='$seme' and b.choice_sort!=0
        group by b.apply_id";
        $result   = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);
        $data_arr = [];
        while (list($stu_id) = $xoopsDB->fetchRow($result)) {
            $data_arr[$stu_id] = $stu_id;
        }
        return $data_arr;
    }

    // 找出未選填者
    public static function not_chosen_yet($year, $seme, $only_stu_id = false)
    {
        global $xoopsTpl, $xoopsModuleConfig;
        $xoopsTpl->assign('year', $year);
        $xoopsTpl->assign('seme', $seme);
        // 可選填年級
        $stu_can_apply_grade    = explode(';', str_replace([' ', '；'], ['', ';'], $xoopsModuleConfig['stu_can_apply_grade']));
        $stu_id_arr             = Tools::get_school_year_stus_id($year, $stu_can_apply_grade);
        $chosen_stu             = self::get_chosen_stu($year, $seme);
        $stu_arr                = array_diff($stu_id_arr, $chosen_stu);
        $not_chosen_yet_stu_arr = [];

        if ($only_stu_id) {
            return $stu_arr;
        }
        $not_chosen_yet_count = 0;
        foreach ($stu_arr as $stu_id) {

            $stu         = Tools::get_stu($stu_id, $year);
            $stu_grade   = sprintf("%'.02d", $stu['stu_grade']);
            $stu_class   = sprintf("%'.02d", $stu['stu_class']);
            $stu_seat_no = (int) $stu['stu_seat_no'];
            $key         = "{$stu_grade}-{$stu_class}";
            if (!empty($stu)) {
                $not_chosen_yet_stu_arr[$key][$stu_seat_no] = $stu;
                $not_chosen_yet_count++;
            } else {
                $not_data[] = $stu_id;
            }
        }

        ksort($not_chosen_yet_stu_arr);
        $xoopsTpl->assign('not_data', $not_data);
        $xoopsTpl->assign('not_chosen_yet_stu_arr', $not_chosen_yet_stu_arr);
        $xoopsTpl->assign('not_chosen_yet_count', $not_chosen_yet_count);
    }

    // 批次亂數選
    public static function batch_apply($year, $seme, $apply_id = '')
    {
        global $xoopsTpl, $xoopsDB;

        if ($apply_id) {
            $apply = club_apply::get($apply_id);

            // 找出所有社團
            $club_arr = Club_main::get_clubs($year, $seme, $apply['stu_grade']);

            self::rand_apply($club_arr, $year, $seme, $apply_id);
        } else {
            //取得尚未填志願學生
            $stu_arr = self::not_chosen_yet($year, $seme, true);

            foreach ($stu_arr as $stu_id) {
                //取得該生的志願資料
                $apply = Club_apply::get('', $stu_id, $year, $seme);

                $apply_id = $apply['apply_id'];
                // 若沒申請過
                if (empty($apply_id)) {
                    // 取得該生詳細資料
                    $stu = Tools::get_stu($stu_id, $year);
                    // 產生申請資料
                    $apply_id = Club_apply::store($stu_id, $year, $seme, $stu['stu_name'], $stu['stu_grade'], $stu['stu_class'], $stu['stu_seat_no'], $stu['stu_no']);
                    // 取得申請資料
                    $apply    = Club_apply::get('', $stu_id, $year, $seme);
                    $apply_id = $apply['apply_id'];
                }

                // 找出所有社團
                $club_arr = Club_main::get_clubs($year, $seme, $apply['stu_grade']);
                // asort($club_arr);
                self::rand_apply($club_arr, $year, $seme, $apply_id);
            }
        }

    }

    // 亂數選填（沒人選的社團優先）
    public static function rand_apply($club_arr, $year, $seme, $apply_id = '')
    {
        global $xoopsTpl, $xoopsDB;

        // 刪除原有申請
        $sql = "delete from `" . $xoopsDB->prefix("club_choice") . "`
        where `apply_id` = '{$apply_id}'";
        $xoopsDB->queryF($sql) or Utility::web_error($sql, __FILE__, __LINE__);

        // 重新申請
        $choice_sort = 1;
        foreach ($club_arr as $club_id => $count) {
            self::store($apply_id, $club_id, $choice_sort);
            $choice_sort++;
        }

    }

    // 修改錄取狀態
    public static function set_choice_result($apply_id, $club_id, $val = '')
    {
        global $xoopsDB;
        Utility::xoops_security_check();
        $apply_id = (int) $apply_id;
        $club_id = (int) $club_id;
        $val = ($val === '') ? '' : addslashes((string) $val);
        Tools::chk_apply_power(__FILE__, __LINE__, 'update');
        $get_club_id = self::get_choice_result($apply_id, $val);
        if (!empty($val) and empty($get_club_id)) {
            $sql = "update `" . $xoopsDB->prefix("club_choice") . "` set choice_result='$val' where apply_id='{$apply_id}' and club_id='{$club_id}' and choice_result=''";
            $xoopsDB->queryF($sql) or Utility::web_error($sql, __FILE__, __LINE__);
        } elseif (empty($val)) {
            $sql = "update `" . $xoopsDB->prefix("club_choice") . "` set choice_result='' where apply_id='{$apply_id}' and club_id='{$club_id}'";
            $xoopsDB->queryF($sql) or Utility::web_error($sql, __FILE__, __LINE__);
        }
    }

    // 取得某人錄取狀態
    public static function get_choice_result($apply_id, $val = '')
    {
        global $xoopsDB;
        Tools::chk_apply_power(__FILE__, __LINE__, 'index');
        $sql           = "select club_id from `" . $xoopsDB->prefix("club_choice") . "` where apply_id='{$apply_id}' and choice_result='{$val}'";
        $result        = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);
        list($club_id) = $xoopsDB->fetchRow($result);
        return $club_id;
    }

    // 尚未錄取的學生列表
    public static function no_result_yet($year, $seme)
    {
        global $xoopsDB, $xoopsTpl;
        Tools::chk_apply_power(__FILE__, __LINE__, 'index');
        $apply_arr        = Club_apply::get_all($year, $seme);
        $no_result_yet    = $not_chosen    = [];
        $clubs_not_ok_sum = 0;
        foreach ($apply_arr as $apply_id => $stu) {
            $choice = self::get_all($apply_id);
            if (empty($choice)) {
                $not_chosen[] = $stu;
            }

            $club_id = self::get_choice_result($apply_id, '正取');
            if (empty($club_id)) {
                $stu_grade   = sprintf("%'.02d", $stu['stu_grade']);
                $stu_class   = sprintf("%'.02d", $stu['stu_class']);
                $stu_seat_no = (int) $stu['stu_seat_no'];
                $key         = "{$stu_grade}-{$stu_class}";
                if (!empty($stu)) {
                    if (!empty($choice)) {
                        $no_result_yet[$key][$stu_seat_no] = $stu;
                        $clubs_not_ok_sum++;
                    }
                } else {
                    $not_data[] = $stu_id;
                }
            }
        }

        ksort($no_result_yet);
        foreach ($no_result_yet as &$v) {
            ksort($v);
        }

        $xoopsTpl->assign('not_chosen', $not_chosen);
        $xoopsTpl->assign('no_result_yet', $no_result_yet);
        $xoopsTpl->assign('clubs_not_ok_sum', $clubs_not_ok_sum);
        $xoopsTpl->assign('not_data', $not_data);
        $xoopsTpl->assign('year', $year);
        $xoopsTpl->assign('seme', $seme);
        return $no_result_yet;
    }

    // 取得正取
    public static function choice_result_ok($club_id, $only_num = false)
    {
        global $xoopsDB;
        // 先找已經正取的人數
        $sql = "select a.choice_sort, a.club_score, b.* from `" . $xoopsDB->prefix("club_choice") . "` as a
        join `" . $xoopsDB->prefix("club_apply") . "` as b on a.apply_id=b.apply_id
        where a.club_id='$club_id' and a.choice_result='正取'";
        $result = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);
        $ok_stu = [];
        while ($stu = $xoopsDB->fetchArray($result)) {

            $stu_grade   = sprintf("%'.02d", $stu['stu_grade']);
            $stu_class   = sprintf("%'.02d", $stu['stu_class']);
            $stu_seat_no = sprintf("%'.02d", $stu['stu_seat_no']);
            $key         = "{$stu_grade}-{$stu_class}-{$stu_seat_no}";

            $ok_stu[$key] = $stu;
        }

        ksort($ok_stu);
        if ($only_num) {
            return sizeof($ok_stu);
        } else {
            return $ok_stu;
        }
    }

    // 批次亂數錄取
    public static function choice_result_all_random($year, $seme)
    {
        global $xoopsDB;
        Tools::chk_apply_power(__FILE__, __LINE__, 'update');
        // 找出所有社團
        $clubs     = Club_main::get_all($year, $seme);
        $clubs_num = sizeof($clubs);
        for ($i = 1; $i <= $clubs_num; $i++) {
            // echo "<h2>第 $i 志願</h2>";
            foreach ($clubs as $club_id => $club) {

                // 找出欲錄取總人數
                $club     = Club_main::get($club_id);
                $club_num = $club['club_num'];

                // 先已經錄取的人數
                $ok_num = self::choice_result_ok($club_id, true);

                // 還未錄取到所需人數
                if ($ok_num < $club_num) {
                    // echo "<h3>{$club['club_title']} : 應錄取 $club_num 人，目前僅 $ok_num 人</h3>";
                    self::choice_result_random($club_id, $i);
                }

            }
        }
        // exit;
    }

    // 亂數錄取
    public static function choice_result_random($club_id, $choice_sort = 1)
    {
        global $xoopsDB;
        Tools::chk_apply_power(__FILE__, __LINE__, 'update');

        // 找出錄取人數
        $club = Club_main::get($club_id);

        // 先已經錄取的人數
        $ok_num = self::choice_result_ok($club_id, true);

        // 可選填年級
        // $club_grade = explode(',', $club['club_grade']);

        // 需補齊的人數
        $need_num = $club['club_num'] - $ok_num;

        if ($need_num > 0) {
            $sql = "select a.*, b.choice_result, b.club_score from `" . $xoopsDB->prefix("club_apply") . "` as a
            join `" . $xoopsDB->prefix("club_choice") . "` as b on a.apply_id = b.apply_id
            where b.club_id='$club_id' and b.choice_sort='$choice_sort' and b.choice_result='' order by rand()";

            $result = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);
            $i      = 0;
            while ($stu = $xoopsDB->fetchArray($result)) {
                $ok_club_id = self::get_choice_result($stu['apply_id'], '正取');
                if (empty($ok_club_id)) {
                    self::set_choice_result($stu['apply_id'], $club_id, '正取');
                    $i++;
                    if ($i >= $need_num) {
                        return;
                    }
                }
            }
        }
    }

}
