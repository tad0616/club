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

}
