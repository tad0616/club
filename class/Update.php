<?php
namespace XoopsModules\Club;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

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

/**
 * Class Update
 */
class Update
{

    //data_center 加入 sort
    public static function chk_dc_sort()
    {
        global $xoopsDB;
        $sql = 'select count(`sort`) from ' . $xoopsDB->prefix('club_data_center');
        $result = $xoopsDB->query($sql);
        if (empty($result)) {
            return true;
        }

        return false;
    }

    public static function go_dc_sort()
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE ' . $xoopsDB->prefix('club_data_center') . " ADD `sort` mediumint(9) unsigned NOT NULL default 0 COMMENT '顯示順序' after `col_id`";
        $xoopsDB->queryF($sql) or redirect_header(XOOPS_URL . '/modules/club/admin/index.php', 30, $xoopsDB->error());
    }

    // 檢查並補齊常用查詢複合索引（冪等，可重複執行）
    public static function ensure_indexes()
    {
        global $xoopsDB;
        $indexes = [
            ['table' => 'club_apply', 'name' => 'idx_club_apply_ys_stu', 'cols' => '(`apply_year`,`apply_seme`,`stu_id`)'],
            ['table' => 'club_apply', 'name' => 'idx_club_apply_stu', 'cols' => '(`stu_id`)'],
            ['table' => 'club_choice', 'name' => 'idx_club_choice_club_result', 'cols' => '(`club_id`,`choice_result`(50))'],
            ['table' => 'club_choice', 'name' => 'idx_club_choice_club_sort', 'cols' => '(`club_id`,`choice_sort`)'],
            ['table' => 'club_data_center', 'name' => 'idx_club_dc_lookup', 'cols' => '(`col_name`,`data_name`,`col_sn`)'],
            ['table' => 'club_main', 'name' => 'idx_club_main_ys', 'cols' => '(`club_year`,`club_seme`)'],
        ];

        foreach ($indexes as $idx) {
            $table  = $xoopsDB->prefix($idx['table']);
            $name   = $idx['name'];
            $result = $xoopsDB->query("SHOW INDEX FROM `{$table}` WHERE Key_name = '{$name}'");
            if ($result && $xoopsDB->getRowsNum($result) === 0) {
                $sql = "ALTER TABLE `{$table}` ADD INDEX `{$name}` {$idx['cols']}";
                $xoopsDB->queryF($sql) or redirect_header(XOOPS_URL . '/modules/club/admin/index.php', 30, $xoopsDB->error());
            }
        }
    }

    // 將 club_main.club_num 由 varchar 轉為 smallint unsigned（先清理非數字值，冪等）
    public static function ensure_club_num_int()
    {
        global $xoopsDB;
        $table  = $xoopsDB->prefix('club_main');
        $result = $xoopsDB->query("SHOW COLUMNS FROM `{$table}` LIKE 'club_num'");
        if (!$result) {
            return;
        }
        $col = $xoopsDB->fetchArray($result);
        if (!empty($col['Type']) && stripos((string) $col['Type'], 'smallint') === false) {
            $clean_sql = "UPDATE `{$table}` SET `club_num` = '0' WHERE `club_num` IS NULL OR `club_num` = '' OR `club_num` NOT REGEXP '^[0-9]+$'";
            $xoopsDB->queryF($clean_sql) or redirect_header(XOOPS_URL . '/modules/club/admin/index.php', 30, $xoopsDB->error());

            $alter_sql = "ALTER TABLE `{$table}` MODIFY `club_num` smallint(5) unsigned NOT NULL DEFAULT 0 COMMENT '上課人數'";
            $xoopsDB->queryF($alter_sql) or redirect_header(XOOPS_URL . '/modules/club/admin/index.php', 30, $xoopsDB->error());
        }
    }

    // 將模組資料表引擎由 MyISAM 轉換為 InnoDB（冪等）
    public static function ensure_innodb()
    {
        global $xoopsDB;
        $tables = ['club_apply', 'club_choice', 'club_data_center', 'club_main'];
        foreach ($tables as $t) {
            $table  = $xoopsDB->prefix($t);
            $result = $xoopsDB->query("SHOW TABLE STATUS LIKE '{$table}'");
            if (!$result) {
                continue;
            }
            $row = $xoopsDB->fetchArray($result);
            if (!empty($row['Engine']) && strcasecmp((string) $row['Engine'], 'InnoDB') !== 0) {
                $sql = "ALTER TABLE `{$table}` ENGINE=InnoDB";
                $xoopsDB->queryF($sql) or redirect_header(XOOPS_URL . '/modules/club/admin/index.php', 30, $xoopsDB->error());
            }
        }
    }

}
