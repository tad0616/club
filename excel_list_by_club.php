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
$op       = Request::getString('op');
$club_id  = Request::getInt('club_id');
$stu_id   = Request::getInt('stu_id');
$apply_id = Request::getInt('apply_id');
$year     = Request::getInt('year', Tools::get_club_year());
$seme     = Request::getInt('seme', Tools::get_club_seme());

Tools::chk_club_power(__FILE__, __LINE__, 'download');

$clubs           = Club_main::get_all($year, $seme, '', false);
$scsModuleConfig = Tools::get_xoopsModuleConfig();
$school_name     = (string) ($scsModuleConfig['school_name'] ?? '');
$excel_title     = "{$year}-{$seme}{$school_name}社團結果依社團排列";

list($objPHPExcel, $use_phpspreadsheet) = Tools::create_spreadsheet();
$objPHPExcel->setActiveSheetIndex(0);
$objActSheet = $objPHPExcel->getActiveSheet();
$objActSheet->setTitle(Tools::sanitize_sheet_title($excel_title));

$styleArray = Tools::spreadsheet_border_style($use_phpspreadsheet, 'all');

$objActSheet->getColumnDimension('A')->setWidth(6);
$objActSheet->getColumnDimension('B')->setWidth(6);
$objActSheet->getColumnDimension('C')->setWidth(15);
$objActSheet->getColumnDimension('D')->setWidth(15);
$objActSheet->getColumnDimension('E')->setWidth(6);
$objActSheet->getColumnDimension('F')->setWidth(6);
$objActSheet->getColumnDimension('G')->setWidth(30);

$objActSheet->setCellValue('A1', '學年度')
    ->setCellValue('B1', '學期')
    ->setCellValue('C1', '姓名')
    ->setCellValue('D1', '學號')
    ->setCellValue('E1', '班級')
    ->setCellValue('F1', '座號')
    ->setCellValue('G1', '社團名稱');

$objActSheet->getStyle("A1:G1")->getFill()->setFillType('solid')->getStartColor()->setARGB('FFBFE9F2');

// 快取各社團正取名單，避免下方各社團分頁重複查詢
$club_ok_stus = [];
$i            = 1;
$n            = 0;
foreach ($clubs as $cid => $club) {
    $ok_stu             = Club_choice::choice_result_ok($cid);
    $club_ok_stus[$cid] = $ok_stu;
    foreach ($ok_stu as $stu) {
        $i++;
        $objActSheet->setCellValue("A{$i}", $club['club_year'])
            ->setCellValue("B{$i}", $club['club_seme'])
            ->setCellValueExplicit("C{$i}", (string) $stu['stu_name'], 's')
            ->setCellValueExplicit("D{$i}", (string) $stu['stu_no'], 's')
            ->setCellValue("E{$i}", "{$stu['stu_grade']}-{$stu['stu_class']}")
            ->setCellValue("F{$i}", $stu['stu_seat_no'])
            ->setCellValueExplicit("G{$i}", (string) $club['club_title'], 's');
        if ($n % 2) {
            $objActSheet->getStyle("A{$i}:G{$i}")->getFill()->setFillType('solid')->getStartColor()->setARGB('FFDFDFDF');
        }
    }
    $n++;
}

$objActSheet->getStyle("A1:G{$i}")->applyFromArray($styleArray);
$objActSheet->getStyle("A1:G{$i}")->getAlignment()
    ->setVertical('center')
    ->setHorizontal('center');

$p = 1;
foreach ($clubs as $cid => $club) {
    $objPHPExcel->createSheet();
    $objPHPExcel->setActiveSheetIndex($p);
    $objActSheet = $objPHPExcel->getActiveSheet();
    $objActSheet->setTitle(Tools::sanitize_sheet_title($club['club_title'] ?? "社團{$cid}"));

    $objActSheet->getColumnDimension('A')->setWidth(6);
    $objActSheet->getColumnDimension('B')->setWidth(6);
    $objActSheet->getColumnDimension('C')->setWidth(15);
    $objActSheet->getColumnDimension('D')->setWidth(15);
    $objActSheet->getColumnDimension('E')->setWidth(6);
    $objActSheet->getColumnDimension('F')->setWidth(6);
    $objActSheet->getColumnDimension('G')->setWidth(30);

    $objActSheet->setCellValue('A1', '學年度')
        ->setCellValue('B1', '學期')
        ->setCellValue('C1', '姓名')
        ->setCellValue('D1', '學號')
        ->setCellValue('E1', '班級')
        ->setCellValue('F1', '座號')
        ->setCellValue('G1', '社團名稱');

    $objActSheet->getStyle("A1:G1")->getFill()->setFillType('solid')->getStartColor()->setARGB('FFBFE9F2');

    $i      = 1;
    $ok_stu = $club_ok_stus[$cid] ?? [];
    foreach ($ok_stu as $stu) {
        $i++;
        $objActSheet->setCellValue("A{$i}", $club['club_year'])
            ->setCellValue("B{$i}", $club['club_seme'])
            ->setCellValueExplicit("C{$i}", (string) $stu['stu_name'], 's')
            ->setCellValueExplicit("D{$i}", (string) $stu['stu_no'], 's')
            ->setCellValue("E{$i}", "{$stu['stu_grade']}-{$stu['stu_class']}")
            ->setCellValue("F{$i}", $stu['stu_seat_no'])
            ->setCellValueExplicit("G{$i}", (string) $club['club_title'], 's');
    }

    $objActSheet->getStyle("A1:G{$i}")->applyFromArray($styleArray);
    $objActSheet->getStyle("A1:G{$i}")->getAlignment()
        ->setVertical('center')
        ->setHorizontal('center');

    $p++;
}

Tools::output_spreadsheet($objPHPExcel, $use_phpspreadsheet, $excel_title);
