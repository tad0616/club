<?php
namespace XoopsModules\Club;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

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
        $stu_can_apply_grade     = explode(';', str_replace([' ', '；'], ['', ';'], (string) ($xoopsModuleConfig['stu_can_apply_grade'] ?? '')));
        $stu_can_apply_grade_txt = implode('、', (array) $stu_can_apply_grade);

        $stu_id = (empty($stu_id) or !empty($_SESSION['stu_id'])) ? ($_SESSION['stu_id'] ?? 0) : $stu_id;
        $stu_id = (int) $stu_id;
        // 只有管理員、承辦人或學生本人可以觀看
        Tools::chk_apply_power(__FILE__, __LINE__, 'index', $stu_id);
        $stu    = Tools::get_stu($stu_id, $year);

        if (empty($stu) || !\in_array($stu['stu_grade'], $stu_can_apply_grade)) {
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

        $apply_id = !empty($apply['apply_id']) ? (int) $apply['apply_id'] : 0;

        if (empty($apply_id)) {
            if (!empty($_SESSION['stu_id'])) {
                $apply_id = Club_apply::store($stu_id, $year, $seme);
            } else {
                $apply_id = Club_apply::store($stu_id, $year, $seme, $stu['stu_name'], $stu['stu_grade'], $stu['stu_class'], $stu['stu_seat_no'], $stu['stu_no']);
            }
            $apply    = Club_apply::get('', $stu_id, $year, $seme);
            $apply_id = !empty($apply['apply_id']) ? (int) $apply['apply_id'] : 0;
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
                // $clubs 已由 Club_main::get_all(..., true) 轉義，不重複 htmlSpecialChars
                $all['club_title']    = (string) $clubs[$club_id]['club_title'];
                $all['choice_result'] = $myts->htmlSpecialChars((string) ($all['choice_result'] ?? ''));
                $all['club_score']    = $myts->htmlSpecialChars((string) ($all['club_score'] ?? ''));
                $all['score_date']    = $myts->htmlSpecialChars((string) ($all['score_date'] ?? ''));
            } else {
                $all['choice_sort']   = '錯誤';
                $raw_title            = isset($all_clubs[$club_id]['club_title']) ? (string) $all_clubs[$club_id]['club_title'] : "#{$club_id}";
                $raw_grades           = isset($all_clubs[$club_id]['club_grade']) ? (array) $all_clubs[$club_id]['club_grade'] : [];
                $all['club_title']    = $raw_title . "（僅限" . implode('、', $raw_grades) . "年級報名）";
                $all['choice_result'] = 'X';
                $all['club_score']    = 'X';
                $all['score_date']    = $myts->htmlSpecialChars((string) ($all['score_date'] ?? ''));

            }

            $club_choice[$club_id] = $all;
        }
        $xoopsTpl->assign('club_choice', $club_choice);

        $choice1 = self::get_sort_count($year, $seme, $stu['stu_grade'], 1);
        $xoopsTpl->assign('choice1', $choice1);

        $self = basename($_SERVER['SCRIPT_NAME']);
        $xoopsTpl->assign('action', $self);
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
        $apply_id = (int) $apply_id;
        $stu_id   = $_SESSION['stu_id'] ?? 0;
        if (empty($_SESSION['club_adm']) && empty($_SESSION['officer']) && $apply_id > 0) {
            $apply  = Club_apply::get($apply_id);
            $stu_id = !empty($apply['stu_id']) ? (int) $apply['stu_id'] : 0;
        }
        Tools::chk_apply_power(__FILE__, __LINE__, 'store', $stu_id);

        $myts = \MyTextSanitizer::getInstance();

        $club_id       = (int) $club_id;
        $choice_sort   = (int) $choice_sort;
        $choice_result = (string) $choice_result;

        $sql = 'INSERT INTO `' . $xoopsDB->prefix('club_choice') . '` (`apply_id`, `club_id`, `choice_sort`, `choice_result`) VALUES (?, ?, ?, ?)';
        Utility::query($sql, 'iiis', [$apply_id, $club_id, $choice_sort, $choice_result]);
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
        if ($apply_id <= 0) {
            return;
        }
        $stu = Club_apply::get($apply_id);
        if (empty($stu)) {
            return;
        }
        Tools::chk_apply_power(__FILE__, __LINE__, 'destroy', $stu['stu_id']);

        $sql = 'DELETE FROM `' . $xoopsDB->prefix('club_choice') . '` WHERE `apply_id` = ?';
        Utility::query($sql, 'i', [$apply_id]);

    }

    //以流水號取得某筆club_choice資料
    public static function get($apply_id = '')
    {
        global $xoopsDB;

        $apply_id = (int) $apply_id;
        if (empty($apply_id)) {
            return [];
        }

        $data   = [];
        $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('club_choice') . '` WHERE `apply_id` = ? ORDER BY `choice_sort`, RAND()';
        $result = Utility::query($sql, 'i', [$apply_id]);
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
        $apply_id = (int) $apply_id;
        $sql      = 'SELECT * FROM `' . $xoopsDB->prefix('club_choice') . '` WHERE `apply_id` = ? ORDER BY `choice_sort`';
        $result   = Utility::query($sql, 'i', [$apply_id]);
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
        $year  = (int) $year;
        $seme  = (int) $seme;
        $grade = (int) $grade;
        $sort  = (int) $sort;
        $sql   = 'SELECT b.`club_id`, COUNT(*) AS n FROM `' . $xoopsDB->prefix('club_apply') . '` AS a
            JOIN `' . $xoopsDB->prefix('club_choice') . '` AS b ON a.`apply_id` = b.`apply_id`
            JOIN `' . $xoopsDB->prefix('club_main') . '` AS c ON b.`club_id` = c.`club_id`
            WHERE a.`apply_year` = ? AND a.`apply_seme` = ? AND b.`choice_sort` = ?';
        $types  = 'iii';
        $params = [$year, $seme, $sort];
        if ($grade > 0) {
            $sql     .= ' AND FIND_IN_SET(?, c.`club_grade`)';
            $types   .= 's';
            $params[] = (string) $grade;
        }
        $sql     .= ' GROUP BY b.`club_id`';
        $result   = Utility::query($sql, $types, $params);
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
        $year     = (int) $year;
        $seme     = (int) $seme;
        $data_arr = [];
        $sql    = 'SELECT a.`club_id`, COUNT(*) FROM `' . $xoopsDB->prefix('club_choice') . '` AS a
            JOIN `' . $xoopsDB->prefix('club_main') . '` AS b ON a.`club_id` = b.`club_id`
            WHERE a.`choice_result` = ? AND b.`club_year` = ? AND b.`club_seme` = ? GROUP BY a.`club_id`';
        $result = Utility::query($sql, 'sii', ['正取', $year, $seme]);
        while (list($club_id, $count) = $xoopsDB->fetchRow($result)) {
            $data_arr[$club_id] = (int) $count;
        }
        return $data_arr;
    }

    //取得各社團被當作第一志願的學生
    public static function get_sort_stu($club_id, $sort = 1)
    {
        global $xoopsDB;
        $club_id = (int) $club_id;
        $sort    = (int) $sort;
        $sql    = 'SELECT a.*, b.`choice_result`, b.`choice_sort` FROM `' . $xoopsDB->prefix('club_apply') . '` AS a
            JOIN `' . $xoopsDB->prefix('club_choice') . '` AS b ON a.`apply_id` = b.`apply_id`
            WHERE b.`club_id` = ? AND b.`choice_sort` = ? ORDER BY RAND()';
        $result = Utility::query($sql, 'ii', [$club_id, $sort]);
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
        $year = (int) $year;
        $seme = (int) $seme;
        $sql    = 'SELECT DISTINCT a.`stu_id` FROM `' . $xoopsDB->prefix('club_apply') . '` AS a
            JOIN `' . $xoopsDB->prefix('club_choice') . '` AS b ON a.`apply_id` = b.`apply_id`
            WHERE a.`apply_year` = ? AND a.`apply_seme` = ? AND b.`choice_sort` != 0';
        $result = Utility::query($sql, 'ii', [$year, $seme]);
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
        // 學生名單僅限管理員與承辦人
        Tools::chk_club_power(__FILE__, __LINE__, 'update');
        $xoopsTpl->assign('year', $year);
        $xoopsTpl->assign('seme', $seme);
        // 可選填年級
        $stu_can_apply_grade    = explode(';', str_replace([' ', '；'], ['', ';'], (string) ($xoopsModuleConfig['stu_can_apply_grade'] ?? '')));
        $stu_id_arr             = Tools::get_school_year_stus_id($year, $stu_can_apply_grade);
        $chosen_stu             = self::get_chosen_stu($year, $seme);
        $stu_arr                = array_diff($stu_id_arr, $chosen_stu);
        $not_chosen_yet_stu_arr = [];
        $not_chosen_class_count = [];
        $not_data               = [];

        if ($only_stu_id) {
            return $stu_arr;
        }
        $not_chosen_yet_count = 0;
        $stus_map             = Tools::get_stus_by_ids($stu_arr, $year);
        foreach ($stu_arr as $stu_id) {
            $stu = $stus_map[(int) $stu_id] ?? null;
            if (!empty($stu)) {
                $stu_grade   = sprintf("%'.02d", $stu['stu_grade']);
                $stu_class   = sprintf("%'.02d", $stu['stu_class']);
                $stu_seat_no = (int) $stu['stu_seat_no'];
                $key         = "{$stu_grade}-{$stu_class}";
                $not_chosen_yet_stu_arr[$key][$stu_seat_no] = $stu;
                $not_chosen_yet_count++;
            } else {
                $not_data[] = $stu_id;
            }
        }

        ksort($not_chosen_yet_stu_arr);
        foreach ($not_chosen_yet_stu_arr as $class_key => $class_stus) {
            $not_chosen_class_count[$class_key] = count($class_stus);
        }
        $xoopsTpl->assign('not_data', $not_data);
        $xoopsTpl->assign('not_chosen_yet_stu_arr', $not_chosen_yet_stu_arr);
        $xoopsTpl->assign('not_chosen_class_count', $not_chosen_class_count);
        $xoopsTpl->assign('not_chosen_yet_count', $not_chosen_yet_count);
    }

    // 批次亂數選
    public static function batch_apply($year, $seme, $apply_id = '')
    {
        global $xoopsTpl, $xoopsDB;
        // 批次亂數選填僅限管理員與承辦人
        Tools::chk_club_power(__FILE__, __LINE__, 'update');

        $apply_id = (int) $apply_id;
        if ($apply_id) {
            $apply = Club_apply::get($apply_id);
            if (empty($apply)) {
                return;
            }

            // 找出所有社團
            $club_arr = Club_main::get_clubs($year, $seme, $apply['stu_grade']);

            self::rand_apply($club_arr, $year, $seme, $apply_id);
        } else {
            // 取得尚未填志願學生
            $stu_arr = self::not_chosen_yet($year, $seme, true);
            if (empty($stu_arr)) {
                return;
            }

            // 一次批次查出當學期既有報名主檔，以 stu_id 建索引避免 N+1 查詢
            $apply_by_stu = [];
            foreach (Club_apply::get_all($year, $seme) as $row) {
                $apply_by_stu[(int) $row['stu_id']] = $row;
            }

            // 針對尚未建立報名主檔的學生，一次批次查出學生基本資料
            $missing_stu_ids = [];
            foreach ($stu_arr as $stu_id) {
                $sid = (int) $stu_id;
                if (!isset($apply_by_stu[$sid])) {
                    $missing_stu_ids[] = $sid;
                }
            }
            $stus_map = !empty($missing_stu_ids) ? Tools::get_stus_by_ids($missing_stu_ids, $year) : [];

            // 依年級快取可選社團 ID，於 PHP 內 shuffle() 取代迴圈內重複 ORDER BY RAND()
            $grade_clubs_cache = [];

            foreach ($stu_arr as $stu_id) {
                $sid   = (int) $stu_id;
                $apply = $apply_by_stu[$sid] ?? null;

                if (!empty($apply['apply_id'])) {
                    $apply_id  = (int) $apply['apply_id'];
                    $stu_grade = (int) $apply['stu_grade'];
                } else {
                    $stu = $stus_map[$sid] ?? null;
                    if (empty($stu)) {
                        continue;
                    }
                    $apply_id = (int) Club_apply::store(
                        $sid,
                        $year,
                        $seme,
                        $stu['stu_name'],
                        $stu['stu_grade'],
                        $stu['stu_class'],
                        $stu['stu_seat_no'],
                        $stu['stu_no']
                    );
                    $stu_grade = (int) $stu['stu_grade'];
                }

                if ($apply_id <= 0) {
                    continue;
                }

                if (!isset($grade_clubs_cache[$stu_grade])) {
                    $grade_clubs_cache[$stu_grade] = array_keys(Club_main::get_all($year, $seme, $stu_grade));
                }

                $club_ids = $grade_clubs_cache[$stu_grade];
                if (empty($club_ids)) {
                    continue;
                }
                shuffle($club_ids);
                $club_arr = array_combine($club_ids, $club_ids);
                self::rand_apply($club_arr, $year, $seme, $apply_id);
            }
        }

    }

    // 亂數選填（沒人選的社團優先）
    public static function rand_apply($club_arr, $year, $seme, $apply_id = '')
    {
        global $xoopsTpl, $xoopsDB;
        // 會刪除既有志願，先確認權限
        Tools::chk_club_power(__FILE__, __LINE__, 'update');
        $apply_id = (int) $apply_id;
        if ($apply_id <= 0) {
            return;
        }

        // 刪除原有申請
        $sql = 'DELETE FROM `' . $xoopsDB->prefix('club_choice') . '` WHERE `apply_id` = ?';
        Utility::query($sql, 'i', [$apply_id]);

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
        // token 由 index.php 在動作分派時統一檢查（此函式會在亂數錄取迴圈中重複呼叫）
        $apply_id = (int) $apply_id;
        $club_id  = (int) $club_id;
        $val      = (string) $val;
        Tools::chk_club_power(__FILE__, __LINE__, 'update');
        $get_club_id = self::get_choice_result($apply_id, $val);
        if (!empty($val) and empty($get_club_id)) {
            $sql = 'UPDATE `' . $xoopsDB->prefix('club_choice') . '` SET `choice_result` = ? WHERE `apply_id` = ? AND `club_id` = ? AND `choice_result` = ?';
            Utility::query($sql, 'siis', [$val, $apply_id, $club_id, '']);
        } elseif (empty($val)) {
            $sql = 'UPDATE `' . $xoopsDB->prefix('club_choice') . '` SET `choice_result` = ? WHERE `apply_id` = ? AND `club_id` = ?';
            Utility::query($sql, 'sii', ['', $apply_id, $club_id]);
        }
    }

    // 取得某人錄取狀態
    public static function get_choice_result($apply_id, $val = '')
    {
        global $xoopsDB;
        Tools::chk_apply_power(__FILE__, __LINE__, 'index');
        $apply_id = (int) $apply_id;
        $val      = (string) $val;
        $sql      = 'SELECT `club_id` FROM `' . $xoopsDB->prefix('club_choice') . '` WHERE `apply_id` = ? AND `choice_result` = ?';
        $result   = Utility::query($sql, 'is', [$apply_id, $val]);
        $row      = $xoopsDB->fetchRow($result);
        $club_id  = is_array($row) ? $row[0] : 0;
        return $club_id;
    }

    // 尚未錄取的學生列表
    public static function no_result_yet($year, $seme)
    {
        global $xoopsDB, $xoopsTpl;
        Tools::chk_club_power(__FILE__, __LINE__, 'update');
        $apply_arr             = Club_apply::get_all($year, $seme);
        $no_result_yet         = [];
        $no_result_class_count = [];
        $not_chosen            = [];
        $not_data              = [];
        $clubs_not_ok_sum      = 0;

        // 一次批次查出當學期所有報名者的志願筆數與是否正取，避免 2N+1 查詢
        $has_choice_map = [];
        $has_ok_map     = [];
        if (!empty($apply_arr)) {
            $apply_ids    = array_values(array_map('intval', array_keys($apply_arr)));
            $placeholders = implode(',', array_fill(0, count($apply_ids), '?'));
            $types        = 's' . str_repeat('i', count($apply_ids));
            $params       = array_merge(['正取'], $apply_ids);
            $sql          = 'SELECT `apply_id`, COUNT(*) AS cnt, SUM(CASE WHEN `choice_result` = ? THEN 1 ELSE 0 END) AS ok_cnt
                FROM `' . $xoopsDB->prefix('club_choice') . '`
                WHERE `apply_id` IN (' . $placeholders . ')
                GROUP BY `apply_id`';
            $result = Utility::query($sql, $types, $params);
            while ($row = $xoopsDB->fetchArray($result)) {
                $aid                  = (int) $row['apply_id'];
                $has_choice_map[$aid] = ((int) $row['cnt']) > 0;
                $has_ok_map[$aid]     = ((int) $row['ok_cnt']) > 0;
            }
        }

        foreach ($apply_arr as $apply_id => $stu) {
            $aid        = (int) $apply_id;
            $has_choice = !empty($has_choice_map[$aid]);
            if (!$has_choice) {
                $not_chosen[] = $stu;
            }

            if (empty($has_ok_map[$aid])) {
                if (!empty($stu)) {
                    $stu_grade   = sprintf("%'.02d", $stu['stu_grade']);
                    $stu_class   = sprintf("%'.02d", $stu['stu_class']);
                    $stu_seat_no = (int) $stu['stu_seat_no'];
                    $key         = "{$stu_grade}-{$stu_class}";
                    if ($has_choice) {
                        $no_result_yet[$key][$stu_seat_no] = $stu;
                        $clubs_not_ok_sum++;
                    }
                } else {
                    $not_data[] = $apply_id;
                }
            }
        }

        ksort($no_result_yet);
        foreach ($no_result_yet as $class_key => &$v) {
            ksort($v);
            $no_result_class_count[$class_key] = count($v);
        }
        unset($v);

        $xoopsTpl->assign('not_chosen', $not_chosen);
        $xoopsTpl->assign('no_result_yet', $no_result_yet);
        $xoopsTpl->assign('no_result_class_count', $no_result_class_count);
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
        $club_id = (int) $club_id;
        // 先找已經正取的人數
        $sql    = 'SELECT a.`choice_sort`, a.`club_score`, b.* FROM `' . $xoopsDB->prefix('club_choice') . '` AS a
            JOIN `' . $xoopsDB->prefix('club_apply') . '` AS b ON a.`apply_id` = b.`apply_id`
            WHERE a.`club_id` = ? AND a.`choice_result` = ?';
        $result = Utility::query($sql, 'is', [$club_id, '正取']);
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
        Tools::chk_club_power(__FILE__, __LINE__, 'update');
        // 找出所有社團
        $clubs     = Club_main::get_all($year, $seme);
        $clubs_num = sizeof($clubs);
        for ($i = 1; $i <= $clubs_num; $i++) {
            // echo "<h2>第 $i 志願</h2>";
            foreach ($clubs as $club_id => $club) {

                // 找出欲錄取總人數（直接使用已載入的 $clubs，避免重複查詢）
                $club_num = (int) $club['club_num'];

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
        Tools::chk_club_power(__FILE__, __LINE__, 'update');

        $club_id     = (int) $club_id;
        $choice_sort = (int) $choice_sort;
        // 找出錄取人數
        $club = Club_main::get($club_id);
        if (empty($club)) {
            return;
        }

        // 先已經錄取的人數
        $ok_num = self::choice_result_ok($club_id, true);

        // 可選填年級
        // $club_grade = explode(',', $club['club_grade']);

        // 需補齊的人數
        $need_num = $club['club_num'] - $ok_num;

        if ($need_num > 0) {
            $sql = 'SELECT a.*, b.`choice_result`, b.`club_score` FROM `' . $xoopsDB->prefix('club_apply') . '` AS a
                JOIN `' . $xoopsDB->prefix('club_choice') . '` AS b ON a.`apply_id` = b.`apply_id`
                WHERE b.`club_id` = ? AND b.`choice_sort` = ? AND b.`choice_result` = ? ORDER BY RAND()';

            $result = Utility::query($sql, 'iis', [$club_id, $choice_sort, '']);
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
