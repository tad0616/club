<?php
use Xmf\Request;
use XoopsModules\Club\Club_choice;
use XoopsModules\Club\Club_main;
use XoopsModules\Club\Tools;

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

/*-----------執行動作判斷區----------*/
$op      = Request::getString('op');
$club_id = Request::getInt('club_id');
$year    = Request::getInt('year', Tools::get_club_year());
$seme    = Request::getInt('seme', Tools::get_club_seme());

Tools::chk_club_power(__FILE__, __LINE__, 'download');

$club = Club_main::get($club_id);
if (empty($club)) {
    redirect_header('index.php', 3, '查無此社團資料');
}

$scsModuleConfig = Tools::get_xoopsModuleConfig();
$school_name     = (string) ($scsModuleConfig['school_name'] ?? '');
$excel_title     = "{$year}-{$seme}{$school_name}「{$club['club_title']}」成績匯入檔";

list($objPHPExcel, $use_phpspreadsheet) = Tools::create_spreadsheet();
$styleArray = Tools::spreadsheet_border_style($use_phpspreadsheet, 'all');

$objPHPExcel->setActiveSheetIndex(0);
$objActSheet = $objPHPExcel->getActiveSheet();
$objActSheet->setTitle(Tools::sanitize_sheet_title($club['club_title'] ?? "社團{$club_id}"));

$objActSheet->getColumnDimension('A')->setWidth(6);
$objActSheet->getColumnDimension('B')->setWidth(6);
$objActSheet->getColumnDimension('C')->setWidth(10);
$objActSheet->getColumnDimension('D')->setWidth(10);
$objActSheet->getColumnDimension('E')->setWidth(10);

$objPHPExcel->getDefaultStyle()->getFont()->setName('新細明體')->setSize(12);

$objActSheet->setCellValue('A1', '班級')
    ->setCellValue('B1', '座號')
    ->setCellValue('C1', '學號')
    ->setCellValue('D1', '姓名')
    ->setCellValue('E1', '成績');

$i      = 1;
$ok_stu = Club_choice::choice_result_ok($club_id);
foreach ($ok_stu as $stu) {
    $i++;
    $objActSheet->setCellValue("A{$i}", "{$stu['stu_grade']}-{$stu['stu_class']}")
        ->setCellValue("B{$i}", $stu['stu_seat_no'])
        ->setCellValueExplicit("C{$i}", (string) $stu['stu_no'], 's')
        ->setCellValueExplicit("D{$i}", (string) $stu['stu_name'], 's')
        ->setCellValue("E{$i}", '');
}

$objActSheet->getStyle("A1:E{$i}")->applyFromArray($styleArray);
$objActSheet->getStyle("A1:E{$i}")->getAlignment()
    ->setVertical('center')
    ->setHorizontal('center');

Tools::output_spreadsheet($objPHPExcel, $use_phpspreadsheet, $excel_title);
