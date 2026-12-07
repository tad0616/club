<?php
namespace XoopsModules\Club;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

use XoopsModules\Club\Club_choice;
use XoopsModules\Tadtools\TadDataCenter;
use XoopsModules\Tadtools\Utility;

/**
 * Scs module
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
 * @package    Scs
 * @since      2.5
 * @author     tad
 * @version    $Id $
 **/

/**
 * Class Tools
 */
class Tools
{
    // 同一次請求共用的 GET token
    private static $url_token = null;

    // 取得可放在網址上的 token（搭配 XOOPS_TOKEN_REQUEST 參數）
    public static function get_url_token()
    {
        if (null === self::$url_token) {
            self::$url_token = $GLOBALS['xoopsSecurity']->createToken();
        }
        return self::$url_token;
    }

    // 權限不足時導回的安全網址（不使用 HTTP_REFERER，避免開放式重新導向）
    private static function deny_redirect($file, $line)
    {
        $file = basename((string) $file);
        redirect_header(XOOPS_URL . '/modules/club/index.php', 3, _TAD_PERMISSION_DENIED . "<div>{$file}:{$line}</div>");
    }

    // 取得目前學年學期
    public static function get_club_ym()
    {
        $y = self::get_club_year();
        $m = self::get_club_seme();
        return "{$y}-{$m}";
    }

    //取得學年度
    public static function get_club_year()
    {
        $y = date('Y');
        $m = date('n');
        if ($m >= 8) {
            $club_year = $y - 1911;
        } else {
            $club_year = $y - 1912;
        }
        return $club_year;
    }
    //取得學年度
    public static function get_club_seme()
    {
        $m = date('n');
        if ($m >= 6 and $m < 12) {
            $club_seme = 1;
        } else {
            $club_seme = 2;
        }
        return $club_seme;
    }

    public static function isStudent()
    {
        global $xoopsUser, $xoopsDB;
        if (!$xoopsUser) {
            return false;
        }
        if ($xoopsUser->user_icq() == 'student') {
            $email     = $xoopsUser->email();
            $name      = $xoopsUser->name();
            $stu_grade = $xoopsUser->user_from();
            // if ($stu_grade >= 7) {
            //     $stu_grade -= 6;
            // }
            $stu_class   = $xoopsUser->user_sig();
            $school_year = (int) self::get_club_year();
            $stu_id      = 0;
            $stu_seat_no = 0;
            $stu_no      = '';
            if ($email) {
                $sql = 'SELECT a.`stu_id`, b.`stu_seat_no`, a.`stu_no` FROM `' . $xoopsDB->prefix('scs_students') . '` AS a
                    LEFT JOIN `' . $xoopsDB->prefix('scs_general') . '` AS b ON a.`stu_id` = b.`stu_id` AND b.`school_year` = ?
                    WHERE a.`stu_email` = ?';
                $result = Utility::query($sql, 'is', [$school_year, (string) $email]);
                $row    = $xoopsDB->fetchRow($result);
                if (is_array($row)) {
                    list($stu_id, $stu_seat_no, $stu_no) = $row;
                }
            }

            if (empty($stu_id)) {
                $raw_name  = (string) $name;
                $stu_grade = (int) $stu_grade;
                $stu_class = (int) $stu_class;
                $sql       = 'SELECT a.`stu_id`, b.`stu_seat_no`, a.`stu_no` FROM `' . $xoopsDB->prefix('scs_students') . '` AS a
                    JOIN `' . $xoopsDB->prefix('scs_general') . '` AS b ON a.`stu_id` = b.`stu_id`
                    WHERE a.`stu_name` = ? AND b.`stu_grade` = ? AND b.`stu_class` = ? AND b.`school_year` = ?';

                $result = Utility::query($sql, 'siii', [$raw_name, $stu_grade, $stu_class, $school_year]);
                $total  = $xoopsDB->getRowsNum($result);
                if ($total > 1) {
                    redirect_header('index.php', 3, htmlspecialchars($raw_name, ENT_QUOTES, 'UTF-8') . " 共有 {$total} 筆同名資料，請設定學生電子郵件（OpenID用的Email）以便精確判斷。");
                } else {
                    $row = $xoopsDB->fetchRow($result);
                    if (is_array($row)) {
                        list($stu_id, $stu_seat_no, $stu_no) = $row;
                    }
                }
            }

            return [$stu_id, $stu_seat_no, $stu_no];
        }
        return false;
    }

    // 清理 Excel 工作表名稱（最多 31 字元且不含非法字元）
    public static function sanitize_sheet_title($title)
    {
        $clean = preg_replace('/[\\\\\/\?\*\[\]:]/u', '_', (string) $title);
        $clean = trim($clean);
        if ('' === $clean) {
            return 'Sheet';
        }
        return function_exists('mb_substr') ? mb_substr($clean, 0, 31, 'UTF-8') : substr($clean, 0, 31);
    }

    // 檢查是否已安裝並啟用 tad_base 模組（提供 PhpOffice\PhpSpreadsheet）
    public static function is_tad_base_installed()
    {
        static $installed = null;
        if (null === $installed) {
            $modhandler = xoops_gethandler('module');
            $tad_base   = $modhandler->getByDirname('tad_base');
            $installed  = is_object($tad_base) && (int) $tad_base->getVar('isactive') === 1
                && file_exists(XOOPS_ROOT_PATH . '/modules/tad_base/vendor/autoload.php');
        }
        return $installed;
    }

    // 未安裝 tad_base 時指派提醒訊息給樣板（僅對管理者顯示）
    public static function assign_tad_base_notice()
    {
        global $xoopsTpl;
        if (!is_object($xoopsTpl)) {
            return;
        }
        $missing = !empty($_SESSION['club_adm']) && !self::is_tad_base_installed();
        $xoopsTpl->assign('tad_base_missing', $missing);
    }

    // 載入 PhpSpreadsheet 自動載入器（優先 tad_base，其次 tadtools）
    private static function load_spreadsheet_autoloader()
    {
        $candidates = [
            XOOPS_ROOT_PATH . '/modules/tad_base/vendor/autoload.php',
            XOOPS_ROOT_PATH . '/modules/tadtools/vendor/autoload.php',
        ];
        foreach ($candidates as $autoload) {
            if (file_exists($autoload)) {
                require_once $autoload;
            }
            if (class_exists('\\PhpOffice\\PhpSpreadsheet\\Spreadsheet')) {
                return true;
            }
        }
        return class_exists('\\PhpOffice\\PhpSpreadsheet\\Spreadsheet');
    }

    // 檢查並載入 PhpSpreadsheet（優先 tad_base），若未安裝則相容退回 PHPExcel
    public static function create_spreadsheet()
    {
        if (self::load_spreadsheet_autoloader()) {
            return [new \PhpOffice\PhpSpreadsheet\Spreadsheet(), true];
        }
        $phpexcel = XOOPS_ROOT_PATH . '/modules/tadtools/vendor/phpoffice/phpexcel/Classes/PHPExcel.php';
        if (file_exists($phpexcel)) {
            require_once $phpexcel;
            require_once XOOPS_ROOT_PATH . '/modules/tadtools/vendor/phpoffice/phpexcel/Classes/PHPExcel/IOFactory.php';
            return [new \PHPExcel(), false];
        }
        redirect_header(XOOPS_URL . '/modules/club/index.php', 5, '請先安裝並啟用「tad_base」模組以使用 Excel 匯出功能。');
    }

    // 依引擎產生框線樣式陣列（相容 PhpSpreadsheet 與 PHPExcel）
    public static function spreadsheet_border_style($use_phpspreadsheet, $type = 'all')
    {
        if ($use_phpspreadsheet) {
            $key = ('bottom' === $type) ? 'bottom' : 'allBorders';
            return ['borders' => [$key => ['borderStyle' => 'thin']]];
        }
        $key = ('bottom' === $type) ? 'bottom' : 'allborders';
        return ['borders' => [$key => ['style' => 'thin']]];
    }

    // 輸出 .xlsx 檔案下載（相容 PhpSpreadsheet 與 PHPExcel）
    public static function output_spreadsheet($spreadsheet, $use_phpspreadsheet, $excel_title)
    {
        $spreadsheet->setActiveSheetIndex(0);
        $filename = rawurlencode($excel_title . '.xlsx');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$filename}\"; filename*=UTF-8''{$filename}");
        header('Cache-Control: max-age=0');
        if ($use_phpspreadsheet) {
            $objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
        } else {
            $objWriter = \PHPExcel_IOFactory::createWriter($spreadsheet, 'Excel2007');
        }
        $objWriter->setPreCalculateFormulas(false);
        $objWriter->save('php://output');
        exit;
    }

    // 批次取得某學年度多位學生資料（避免 N+1 查詢）
    public static function get_stus_by_ids($stu_ids, $school_year)
    {
        global $xoopsDB;
        $ids = array_values(array_unique(array_filter(array_map('intval', (array) $stu_ids))));
        if (empty($ids)) {
            return [];
        }
        $school_year  = (int) $school_year;
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $types        = str_repeat('i', count($ids)) . 'i';
        $params       = array_merge($ids, [$school_year]);
        $sql          = 'SELECT a.`stu_id`, a.`stu_grade`, a.`stu_class`, a.`stu_seat_no`, b.`stu_no`, b.`stu_name`
            FROM `' . $xoopsDB->prefix('scs_general') . '` AS a
            JOIN `' . $xoopsDB->prefix('scs_students') . '` AS b ON a.`stu_id` = b.`stu_id`
            WHERE a.`stu_id` IN (' . $placeholders . ') AND a.`school_year` = ?';
        $result = Utility::query($sql, $types, $params);
        $stus   = [];
        while ($row = $xoopsDB->fetchArray($result)) {
            $stus[(int) $row['stu_id']] = $row;
        }
        return $stus;
    }

    //取得某學年度的學生id
    public static function get_school_year_stus_id($school_year, $grade_arr = [])
    {
        global $xoopsDB;
        $stus        = [];
        $school_year = (int) $school_year;
        $grades      = array_values(array_unique(array_filter(array_map('intval', (array) $grade_arr))));
        if (!empty($grades)) {
            $placeholders = implode(',', array_fill(0, count($grades), '?'));
            $types        = 'i' . str_repeat('i', count($grades));
            $params       = array_merge([$school_year], $grades);
            $sql          = 'SELECT `stu_id` FROM `' . $xoopsDB->prefix('scs_general') . '` WHERE `school_year` = ? AND `stu_grade` IN (' . $placeholders . ')';
            $result       = Utility::query($sql, $types, $params);
        } else {
            $sql    = 'SELECT `stu_id` FROM `' . $xoopsDB->prefix('scs_general') . '` WHERE `school_year` = ?';
            $result = Utility::query($sql, 'i', [$school_year]);
        }
        while (list($stu_id) = $xoopsDB->fetchRow($result)) {
            $stus[$stu_id] = $stu_id;
        }
        return $stus;
    }

    //取得某學年度的學生id
    public static function get_stu($stu_id, $school_year)
    {
        global $xoopsDB;
        $stu_id      = (int) $stu_id;
        $school_year = (int) $school_year;
        $sql         = 'SELECT a.`stu_id`, a.`stu_grade`, a.`stu_class`, a.`stu_seat_no`, b.`stu_no`, b.`stu_name`
            FROM `' . $xoopsDB->prefix('scs_general') . '` AS a
            JOIN `' . $xoopsDB->prefix('scs_students') . '` AS b ON a.`stu_id` = b.`stu_id`
            WHERE a.`stu_id` = ? AND a.`school_year` = ?';
        $result = Utility::query($sql, 'ii', [$stu_id, $school_year]);
        $stu    = $xoopsDB->fetchArray($result);
        return $stu;
    }

    //取得某學年度的所有學生id
    public static function get_stus($school_year, $seme = '')
    {
        global $xoopsDB;
        $stu_arr     = [];
        $school_year = (int) $school_year;
        $seme        = (int) $seme;
        $sql         = 'SELECT a.`stu_id`, a.`stu_grade`, a.`stu_class`, a.`stu_seat_no`, b.`stu_no`, b.`stu_name`, e.`club_title`, e.`club_year`, e.`club_seme`
            FROM `' . $xoopsDB->prefix('scs_general') . '` AS a
            JOIN `' . $xoopsDB->prefix('scs_students') . '` AS b ON a.`stu_id` = b.`stu_id`
            JOIN `' . $xoopsDB->prefix('club_apply') . '` AS c ON b.`stu_id` = c.`stu_id` AND c.`apply_year` = ?
            JOIN `' . $xoopsDB->prefix('club_choice') . '` AS d ON c.`apply_id` = d.`apply_id`
            JOIN `' . $xoopsDB->prefix('club_main') . '` AS e ON e.`club_id` = d.`club_id`
            WHERE a.`school_year` = ? AND d.`choice_result` = ?';
        $types  = 'iis';
        $params = [$school_year, $school_year, '正取'];
        if ($seme > 0) {
            $sql     .= ' AND c.`apply_seme` = ? AND e.`club_seme` = ?';
            $types   .= 'ii';
            $params[] = $seme;
            $params[] = $seme;
        }
        $sql .= ' ORDER BY a.`stu_grade`, a.`stu_class`, a.`stu_seat_no`';

        $result = Utility::query($sql, $types, $params);
        while ($all = $xoopsDB->fetchArray($result)) {
            $stu_grade                                     = $all['stu_grade'];
            $stu_class                                     = $all['stu_class'];
            $stu_seat_no                                   = $all['stu_seat_no'];
            $stu_arr[$stu_grade][$stu_class][$stu_seat_no] = $all;
        }
        return $stu_arr;
    }
    public static function isOfficer($uid = '', $return_arr = true)
    {
        global $xoopsUser, $xoopsDB;
        if (!$xoopsUser) {
            return false;
        }
        if ($xoopsUser->user_icq() == 'teacher') {

            if (empty($uid)) {
                $uid = $xoopsUser->uid();
            }
            $uid = (string) (int) $uid;
            $sql = 'SELECT `col_sn`, `data_name` FROM `' . $xoopsDB->prefix('club_data_center') . '`
                WHERE `col_name` = ? AND `data_value` = ? AND `data_name` = ? ORDER BY `col_sn` DESC';
            $result = Utility::query($sql, 'sss', ['club_setup', $uid, 'officer']);

            $years = [];
            while (list($year, $class) = $xoopsDB->fetchRow($result)) {
                $years[$year] = $year;
            }
            if (!empty($years)) {
                if ($return_arr) {
                    return $years;
                } else {
                    return true;
                }
            }
        }
        return false;
    }

    // 將權限布林值指派給樣板，避免在 Smarty 4/5 直接呼叫未註冊 PHP 函式 modifier
    public static function assign_power_vars()
    {
        global $xoopsTpl;
        if (!is_object($xoopsTpl)) {
            return;
        }
        $is_mgr = !empty($_SESSION['club_adm']) || !empty($_SESSION['officer']);
        $xoopsTpl->assign('club_power', [
            'index'      => true,
            'show'       => true,
            'create'     => $is_mgr,
            'store'      => $is_mgr,
            'update'     => $is_mgr,
            'view_ok'    => $is_mgr,
            'download'   => $is_mgr,
            'destroy'    => $is_mgr,
            'search_stu' => $is_mgr,
        ]);
        $xoopsTpl->assign('apply_power', [
            'import'   => $is_mgr,
            'download' => $is_mgr,
            'destroy'  => $is_mgr,
        ]);
    }

    // 檢查是否有權限
    public static function chk_club_power($file, $line, $kind = '', $mode = '')
    {

        switch ($kind) {
            case 'index':
            case 'show':
                return true;
                break;

            case 'create':
            case 'store':
            case 'update':
            case 'view_ok':
            case 'download':
            case 'destroy':
            case 'search_stu':
                if (!empty($_SESSION['club_adm']) or !empty($_SESSION['officer'])) {
                    return true;
                }

                break;
        }

        if ($mode == 'return') {
            return false;
        } else {
            self::deny_redirect($file, $line);
        }

    }
    // 檢查是否有選填權限
    public static function chk_apply_power($file, $line, $kind = '', $stu_id = '', $mode = '')
    {
        global $xoopsUser;

        switch ($kind) {
            // 觀看學生的選填列表
            case 'index':
            case 'show':
                if (!empty($_SESSION['club_adm']) or !empty($_SESSION['officer'])) {
                    return true;
                } elseif (!empty($_SESSION['stu_id']) and (int) $_SESSION['stu_id'] === (int) $stu_id) {
                    return true;
                }
                break;

            case 'create':
            case 'store':
                if (!empty($_SESSION['club_adm']) or !empty($_SESSION['officer'])) {
                    return true;
                } elseif (!empty($_SESSION['stu_id']) and (int) $_SESSION['stu_id'] === (int) $stu_id) {
                    return true;
                }
                break;

            case 'update':
                if (!empty($_SESSION['club_adm']) or !empty($_SESSION['officer'])) {
                    return true;
                } elseif (!empty($_SESSION['stu_id']) and (int) $_SESSION['stu_id'] === (int) $stu_id) {
                    return true;
                }
                break;

            // 下載評分表
            case 'import':
            case 'download':
                if (!empty($_SESSION['club_adm']) or !empty($_SESSION['officer'])) {
                    return true;
                }
                break;

            case 'destroy':
                if (!empty($_SESSION['club_adm']) or !empty($_SESSION['officer'])) {
                    return true;
                }
                break;

        }

        if ($mode == 'return') {
            return false;
        } else {
            self::deny_redirect($file, $line);
        }

    }

    public static function stu_edit_able()
    {
        global $xoopsTpl;
        $TadDataCenter = new TadDataCenter('club');
        $club_year     = self::get_club_year();
        $club_seme     = self::get_club_seme();
        $TadDataCenter->set_col('club_setup', "{$club_year}-{$club_seme}");
        $setup = $TadDataCenter->getData();
        if (is_object($xoopsTpl)) {
            $xoopsTpl->assign('setup', $setup);
        }
        $now   = time();
        $start = strtotime((string) ($setup['stu_start_sign'][0] ?? ''));
        $stop  = strtotime((string) ($setup['stu_stop_sign'][0] ?? ''));
        if (empty($start) or empty($stop)) {
            return false;
        }
        $edit_able = ($now >= $start and $now <= $stop) ? true : false;
        if (is_object($xoopsTpl)) {
            $xoopsTpl->assign('stu_edit_able', $edit_able);
        }
        return $edit_able;
    }

    //取得某項陣列
    public static function get_general_data_arr($table = '', $col = 'school_year', $condition = [])
    {
        global $xoopsDB;
        $arr             = [];
        $where_condition = [];
        $types           = '';
        $params          = [];
        $where           = '';
        $table           = preg_replace('/[^a-zA-Z0-9_]/', '', (string) $table);
        $col             = preg_replace('/[^a-zA-Z0-9_]/', '', (string) $col);
        if ($condition) {
            foreach ($condition as $k => $v) {
                $k                 = preg_replace('/[^a-zA-Z0-9_]/', '', (string) $k);
                $where_condition[] = "`{$k}` = ?";
                $types            .= 's';
                $params[]          = (string) $v;
            }
            $where = 'WHERE ' . implode(' AND ', $where_condition);
        }
        $sql    = "SELECT `{$col}` FROM `" . $xoopsDB->prefix($table) . "` {$where} GROUP BY `{$col}` ORDER BY `{$col}`";
        $result = Utility::query($sql, $types, $params);
        while (list($data) = $xoopsDB->fetchRow($result)) {
            if (empty($data)) {
                continue;
            }
            if (strpos($data, ';') !== false) {
                $opt_arr = explode(';', $data);
                foreach ($opt_arr as $opt) {
                    $arr[] = $opt;
                }
            } else {
                $arr[] = $data;
            }

        }
        return $arr;
    }

    //取得輔導系統的偏好設定
    public static function get_xoopsModuleConfig()
    {
        $modhandler  = xoops_gethandler('module');
        $xoopsModule = $modhandler->getByDirname("scs");
        if (!is_object($xoopsModule)) {
            return [];
        }
        $config_handler    = xoops_gethandler('config');
        $xoopsModuleConfig = $config_handler->getConfigsByCat(0, $xoopsModule->mid());
        return $xoopsModuleConfig;
    }

    // 匯入成績
    public static function import_score($club_id)
    {
        global $xoopsDB;

        self::chk_apply_power(__FILE__, __LINE__, 'import');

        $club_id  = (int) $club_id;
        $back_url = XOOPS_URL . "/modules/club/index.php?club_id={$club_id}";
        if ($club_id <= 0 || empty($_FILES['scorefile']) || $_FILES['scorefile']['error'] !== UPLOAD_ERR_OK
            || !is_uploaded_file($_FILES['scorefile']['tmp_name'])) {
            redirect_header($back_url, 3, '請選擇要匯入的成績檔（xlsx）');
        }

        // 限制上傳檔案大小上限為 5MB
        $max_size = 5 * 1024 * 1024;
        if ((int) ($_FILES['scorefile']['size'] ?? 0) <= 0 || (int) $_FILES['scorefile']['size'] > $max_size) {
            redirect_header($back_url, 3, '成績檔大小不可超過 5MB');
        }

        // 檢查副檔名與 MIME（xlsx 實際為 zip 格式）
        $ext = strtolower(pathinfo((string) $_FILES['scorefile']['name'], PATHINFO_EXTENSION));
        $mime = '';
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo) {
                $mime = (string) finfo_file($finfo, $_FILES['scorefile']['tmp_name']);
            }
        }
        $allow_mime = ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip', 'application/octet-stream'];
        if ('xlsx' !== $ext || ('' !== $mime && !in_array($mime, $allow_mime, true))) {
            redirect_header($back_url, 3, '成績檔格式錯誤，僅接受 xlsx 檔');
        }
        $inputFileName = $_FILES['scorefile']['tmp_name'];
        $club_stu_arr  = Club_choice::choice_result_ok($club_id);
        $stu_apply_id  = [];
        foreach ($club_stu_arr as $stu) {
            $stu_apply_id[$stu['stu_no']] = $stu['apply_id'];
        }

        if (self::load_spreadsheet_autoloader() && class_exists('\\PhpOffice\\PhpSpreadsheet\\IOFactory')) {
            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xlsx');
        } else {
            $phpexcel_io = XOOPS_ROOT_PATH . '/modules/tadtools/vendor/phpoffice/phpexcel/Classes/PHPExcel/IOFactory.php';
            if (!file_exists($phpexcel_io)) {
                redirect_header($back_url, 5, '請先安裝並啟用「tad_base」模組以使用 Excel 成績匯入功能。');
            }
            require_once $phpexcel_io;
            $reader = \PHPExcel_IOFactory::createReader('Excel2007');
        }
        $PHPExcel = $reader->load($inputFileName);

        $sheet      = $PHPExcel->getSheet(0);  // 讀取第一個工作表(編號從 0 開始)
        $highestRow = $sheet->getHighestRow(); // 取得總列數

        for ($row = 2; $row <= $highestRow; $row++) {

            $stu_no     = trim((string) $sheet->getCell("C{$row}")->getValue());
            $club_score = $sheet->getCell("E{$row}")->getValue();

            if (!isset($stu_apply_id[$stu_no]) || !is_numeric($club_score)
                || (int) $club_score < 0 || (int) $club_score > 100) {
                continue;
            }
            $apply_id = (int) $stu_apply_id[$stu_no];
            $club_score = (int) $club_score;

            //寫入資料庫
            $sql = 'UPDATE `' . $xoopsDB->prefix('club_choice') . '` SET `club_score` = ? WHERE `apply_id` = ? AND `club_id` = ? AND `choice_result` = ?';
            Utility::query($sql, 'iiis', [$club_score, $apply_id, $club_id, '正取']);
        }
    }

}
