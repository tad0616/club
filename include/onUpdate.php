<?php
use XoopsModules\Club\Update;
use XoopsModules\Tadtools\Utility;

if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (!class_exists('XoopsModules\Club\Update')) {
    require dirname(__DIR__) . '/preloads/autoloader.php';
}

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

function xoops_module_update_club($module, $old_version)
{
    global $xoopsDB;

    // data_center 加入 sort
    if (Update::chk_dc_sort()) {
        Update::go_dc_sort();
    }

    // club_main.club_num 轉為整數型別
    Update::ensure_club_num_int();

    // 補齊查詢效能索引
    Update::ensure_indexes();

    // 資料表引擎轉換為 InnoDB
    Update::ensure_innodb();

    return true;
}
