<?php
use Xmf\Request;
use XoopsModules\Club\Club_choice;
use XoopsModules\Club\Club_main;
use XoopsModules\Club\Tools;
use XoopsModules\Tadtools\TadDataCenter;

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

$TadDataCenter = new TadDataCenter('club');
$TadDataCenter->set_col('club_setup', "{$year}-{$seme}");
$setup           = $TadDataCenter->getData();
$club_date_raw   = (string) ($setup['club_date'][0] ?? '');
$club_date_arr   = '' !== $club_date_raw ? explode(';', $club_date_raw) : [];
$scsModuleConfig = Tools::get_xoopsModuleConfig();
$school_name     = (string) ($scsModuleConfig['school_name'] ?? '');

if ($club_id) {
    $club = Club_main::get($club_id);
    if (empty($club)) {
        redirect_header('index.php', 3, '查無此社團資料');
    }
    $excel_title = "{$year}-{$seme}{$school_name}「{$club['club_title']}」社團點名表";
} else {
    $clubs       = Club_main::get_all($year, $seme, '', false);
    $excel_title = "{$year}-{$seme}{$school_name}社團點名表";
}

list($objPHPExcel, $use_phpspreadsheet) = Tools::create_spreadsheet();
$styleArray = Tools::spreadsheet_border_style($use_phpspreadsheet, 'all');
$BStyle     = Tools::spreadsheet_border_style($use_phpspreadsheet, 'bottom');

$p = 0;
if ($club_id) {
    club_data($p, $club_id, $club);
} else {
    foreach ($clubs as $cid => $club) {
        club_data($p, $cid, $club);
        $p++;
    }
}

Tools::output_spreadsheet($objPHPExcel, $use_phpspreadsheet, $excel_title);

function num2alpha($n)
{
    for ($r = ""; $n >= 0; $n = intval($n / 26) - 1) {
        $r = chr($n % 26 + 0x41) . $r;
    }

    return $r;
}

function club_data($p, $club_id, $club)
{
    global $objPHPExcel, $club_date_arr, $styleArray, $BStyle, $year, $seme, $school_name;

    if ($p > 0) {
        $objPHPExcel->createSheet();
    }
    $objPHPExcel->setActiveSheetIndex($p);
    $objActSheet = $objPHPExcel->getActiveSheet();
    $objActSheet->setTitle(Tools::sanitize_sheet_title($club['club_title'] ?? "社團{$club_id}"));

    $objActSheet->getColumnDimension('A')->setWidth(6);
    $objActSheet->getColumnDimension('B')->setWidth(6);
    $objActSheet->getColumnDimension('C')->setWidth(10);
    $objActSheet->getColumnDimension('D')->setWidth(10);

    $n   = 3;
    $col = 'D';
    foreach ($club_date_arr as $club_date) {
        $n++;
        $col = num2alpha($n);
        $objActSheet->getColumnDimension($col)->setWidth(8);
    }

    $objPHPExcel->getDefaultStyle()->getFont()->setName('新細明體')->setSize(12);
    $objActSheet->getStyle("A1")->getFont()->setName('標楷體')->setSize(16)->setBold(true);
    $objActSheet->mergeCells("A1:{$col}1")->setCellValue('A1', "{$school_name}{$year}學年度第{$seme}學期 {$club['club_title']} 點名表");

    $objActSheet->setCellValue('A2', '班級')
        ->setCellValue('B2', '座號')
        ->setCellValue('C2', '學號')
        ->setCellValue('D2', '姓名');

    $n = 3;
    foreach ($club_date_arr as $club_date) {
        $n++;
        $col = num2alpha($n);
        $objActSheet->setCellValue("{$col}2", $club_date);
    }

    $i      = 2;
    $ok_stu = Club_choice::choice_result_ok($club_id);
    foreach ($ok_stu as $stu) {
        $i++;
        $objActSheet->setCellValue("A{$i}", "{$stu['stu_grade']}-{$stu['stu_class']}")
            ->setCellValue("B{$i}", $stu['stu_seat_no'])
            ->setCellValueExplicit("C{$i}", (string) $stu['stu_no'], 's')
            ->setCellValueExplicit("D{$i}", (string) $stu['stu_name'], 's');
        $n = 3;
        foreach ($club_date_arr as $club_date) {
            $n++;
            $col = num2alpha($n);
            $objActSheet->setCellValue("{$col}{$i}", '');
        }
    }

    $objActSheet->getStyle("A1:{$col}{$i}")->applyFromArray($styleArray);
    $objActSheet->getStyle("A1:{$col}{$i}")->getAlignment()
        ->setVertical('center')
        ->setHorizontal('center');

    $j = $i + 2;

    $objActSheet->mergeCells("A{$j}:C{$j}")->setCellValue("A{$j}", "任課教師簽名：");
    $objActSheet->getStyle("D{$j}:F{$j}")->applyFromArray($BStyle);
}
