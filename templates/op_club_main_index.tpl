
<h2 class="club"><{$year|default:''}>學年度第<{$seme|default:''}>學期社團一覽</h2>


<div class="my-border">
<{if ($setup.stu_start_sign.0|default:'') and ($setup.stu_stop_sign.0|default:'')}>
    <ol>
        <{if $stu_edit_able|default:false}>
            <li>選填時間為 <{$setup.stu_start_sign.0|default:''|escape}> 至 <{$setup.stu_stop_sign.0|default:''|escape}> 止</li>
        <{else}>
            <li>目前無法排序選填，選填時間為 <{$setup.stu_start_sign.0|default:''|escape}> 至 <{$setup.stu_stop_sign.0|default:''|escape}> 止</li>
        <{/if}>
        <{if $club_power.update|default:false}>
            <li>目前允許<{$stu_can_apply_grade_txt|default:''}>年級學生選填，共計 <{$stu_count|default:''}> 人</li>
            <{if ($not_chosen_yet_count|default:0) > 0}>
                <li>目前已有 <{$chosen_count|default:''}> 人自行完成社團志願選填，尚有
                <a href="index.php?op=not_chosen_yet&year=<{$year|default:''}>&seme=<{$seme|default:''}>"><{$not_chosen_yet_count|default:''}> 人</a>尚未選填。
                </li>
                <{if !($stu_edit_able|default:false)}>
                    <li>
                    目前已結束學生的選填作業，但仍有 <{$not_chosen_yet_count|default:''}> 人未填，故請先進行
                    <form action="index.php" method="post" style="display:inline;">
                        <input type="hidden" name="op" value="batch_apply">
                        <input type="hidden" name="year" value="<{$year|default:''}>">
                        <input type="hidden" name="seme" value="<{$seme|default:''}>">
                        <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$xoops_token|default:''}>">
                        <button type="submit" class="btn btn-primary btn-sm" data-bs-toggle="tooltip" title="替 <{$not_chosen_yet_count|default:''}> 位尚未完成填寫志願序的學生進行隨機亂數選填"><i class="fa fa-random" aria-hidden="true"></i> 替<{$not_chosen_yet_count|default:''}>位學生批次亂數選填</button>
                    </form>
                    以確保所有學生都有選填志願。</li>
                <{elseif ($clubs_not_ok_sum|default:0) > 0}>
                    <li>目前已全數完成選填，共計 <{$chosen_count|default:''}> 人，可開始進行
                    <form action="index.php" method="post" style="display:inline;">
                        <input type="hidden" name="op" value="choice_result_all_random">
                        <input type="hidden" name="year" value="<{$year|default:''}>">
                        <input type="hidden" name="seme" value="<{$seme|default:''}>">
                        <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$xoops_token|default:''}>">
                        <button type="submit" class="btn btn-sm btn-primary" data-bs-toggle="tooltip" title="將 <{$clubs_not_ok_sum|default:''}> 位尚未錄取的學生依照其志願序優先順序隨機錄取"><i class="fa fa-check-square" aria-hidden="true"></i> 批次亂數錄取</button>
                    </form>。</li>
                <{/if}>
            <{/if}>

            <li>已正取數共 <{$clubs_ok_sum|default:''}> 人，尚未正取數共 <a href="index.php?op=no_result_yet&year=<{$year|default:''}>&seme=<{$seme|default:''}>"><{$clubs_not_ok_sum|default:''}></a> 人。</li>
        <{/if}>
    </ol>
<{else}>
    尚未進行學期相關設定，<a href="admin/main.php">請至後台設定之</a>。
<{/if}>
</div>

<div class="row" style="margin:10px auto;">
    <{if $club_power.search_stu|default:false}>
        <div class="col-md-5">
            <form action="index.php" method="post">
                <div class="input-group">
                    <label class="input-group-text" for="search_stu_key">搜尋學生：</label>
                    <input type="text" id="search_stu_key" name="key" value="<{$key|default:''|escape}>" class="form-control" placeholder="姓名或學號">
                    <input type="hidden" name="year" value="<{$year|default:''}>">
                    <input type="hidden" name="seme" value="<{$seme|default:''}>">
                    <button type="submit" class="btn btn-primary" name="op" value="search_stu">搜尋</button>
                </div>
            </form>
        </div>
    <{/if}>
    <div class="col-md-7 text-end" >
        <{if $club_power.create|default:false}>
            <a href="<{$xoops_url}>/modules/club/index.php?op=club_main_create" class="btn btn-info"><i class="fa fa-plus" aria-hidden="true"></i> 新增社團</a>
        <{/if}>
        <{if ($apply_power.import|default:false) and ($not_chosen_yet_count|default:0)!=0 and ($chosen_count|default:0)!=0}>
            <{if $stu_edit_able|default:false}>
                <button type="button" class="btn btn-primary disabled" disabled><i class="fa fa-random" aria-hidden="true"></i> 替<{$not_chosen_yet_count|default:''}>位學生批次亂數選填（<{$setup.stu_stop_sign.0|default:''|escape}>後啟用）</button>
            <{else}>
                <form action="index.php" method="post" style="display:inline;">
                    <input type="hidden" name="op" value="batch_apply">
                    <input type="hidden" name="year" value="<{$year|default:''}>">
                    <input type="hidden" name="seme" value="<{$seme|default:''}>">
                    <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$xoops_token|default:''}>">
                    <button type="submit" class="btn btn-primary" data-bs-toggle="tooltip" title="替 <{$not_chosen_yet_count|default:''}> 位尚未完成填寫志願序的學生進行隨機亂數選填"><i class="fa fa-random" aria-hidden="true"></i> 替<{$not_chosen_yet_count|default:''}>位學生批次亂數選填</button>
                </form>
            <{/if}>
        <{elseif ($club_power.update|default:false) and ($not_chosen_yet_count|default:0)==0 and ($clubs_not_ok_sum|default:0)!=0 and !$stu_edit_able|default:false}>
            <form action="index.php" method="post" style="display:inline;">
                <input type="hidden" name="op" value="choice_result_all_random">
                <input type="hidden" name="year" value="<{$year|default:''}>">
                <input type="hidden" name="seme" value="<{$seme|default:''}>">
                <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$xoops_token|default:''}>">
                <button type="submit" class="btn btn-primary" data-bs-toggle="tooltip" title="將 <{$clubs_not_ok_sum|default:''}> 位尚未錄取的學生依照其志願序優先順序隨機錄取"><i class="fa fa-check-square" aria-hidden="true"></i> 批次亂數錄取</button>
            </form>
        <{/if}>
    </div>
</div>

<{if ($club_power.download|default:false) and !$stu_edit_able|default:false}>
    <div class="row" style="margin:10px auto;">
        <div class="col-md-12 text-end">
            <a href="<{$xoops_url}>/modules/club/excel_list_by_club.php?year=<{$year|default:''}>&seme=<{$seme|default:''}>" class="btn btn-info"><i class="fa fa-download" aria-hidden="true"></i> 各社團名單</a>
            <a href="<{$xoops_url}>/modules/club/excel_list_by_class.php?year=<{$year|default:''}>&seme=<{$seme|default:''}>" class="btn btn-success"><i class="fa fa-download" aria-hidden="true"></i> 各班級名單</a>
            <a href="<{$xoops_url}>/modules/club/excel_club_stu.php?year=<{$year|default:''}>&seme=<{$seme|default:''}>" class="btn btn-primary"><i class="fa fa-users" aria-hidden="true"></i> 社團點名表</a>
        </div>
    </div>
<{/if}>

<{if $clubs|default:false}>
    <table class="table table-striped table-hover" style="background:white;">
        <caption class="visually-hidden"><{$year|default:''}>學年度第<{$seme|default:''}>學期社團一覽表</caption>
        <thead>
            <tr class="table-info">

                <!--學年學期-->
                <th scope="col" class="no c">學期</th>
                <!--社團名稱-->
                <th scope="col" class="no c">社團名稱</th>
                <th scope="col" class="no c"><span data-bs-toggle="tooltip" title="可選填此社團的年級">年級</span></th>
                <th scope="col" class="no c"><span data-bs-toggle="tooltip" title="社團最多招收人數">人數</span></th>
                <th scope="col" class="no c"><span data-bs-toggle="tooltip" title="將此社團設為第一志願的人數">志願一</span></th>
                <th scope="col" class="no c"><span data-bs-toggle="tooltip" title="本社團已正取的人數">正取數</span></th>
                <!--授課教師-->
                <th scope="col" class="no c">授課教師</th>
                <!--地點-->
                <th scope="col" class="no c">地點</th>
                <{if $club_power.update|default:false}>
                    <th scope="col" class="no c"><{$smarty.const._TAD_FUNCTION}></th>
                <{/if}>
            </tr>
        </thead>

        <tbody id="club_main_sort">
            <{foreach from=$clubs key=club_id item=data}>
                <tr id="tr_<{$data.club_id}>">
                    <!--學年學期-->
                    <td class="no"><{$data.club_year}>-<{$data.club_seme}></td>
                    <!--社團名稱-->
                    <td>
                        <a href="<{$xoops_url}>/modules/club/index.php?club_id=<{$data.club_id}>" <{if ($choice1.$club_id|default:0) > $data.club_num and (($not_chosen_yet_count|default:0) or ($clubs_not_ok_sum|default:0)) }>style="color:#a30000;font-weight:bold;"<{/if}>>
                        <{$data.club_title}><{if ($choice1.$club_id|default:0) > $data.club_num and (($not_chosen_yet_count|default:0) or ($clubs_not_ok_sum|default:0)) }>（超額）<{/if}>
                        </a>
                    </td>
                    <td class="no c"><{$data.club_grade_txt}></td>
                    <!--上課人數-->
                    <td class="no c"><{$data.club_num}></td>
                    <!--第一志願數-->
                    <td class="no c"><{$choice1.$club_id|default:''}></td>
                    <!--已正取數-->
                    <td class="no c"><{$clubs_ok_num.$club_id|default:''}></td>
                    <!--授課教師-->
                    <td><{$data.club_tea_name}></td>
                    <!--地點-->
                    <td><{$data.club_place}></td>
                    <{if $club_power.update|default:false}>
                        <td class="no">
                            <{if !($choice1.$club_id|default:0) and !($clubs_ok_num.$club_id|default:0)}>
                                <button type="button" onclick="club_main_destroy_func(<{$data.club_id}>);" class="btn btn-sm btn-danger club-action-btn" title="<{$smarty.const._TAD_DEL}>「<{$data.club_title}>」" aria-label="<{$smarty.const._TAD_DEL}>「<{$data.club_title}>」"><i class="fa fa-trash" aria-hidden="true"></i></button>
                            <{/if}>
                            <a href="<{$xoops_url}>/modules/club/index.php?op=club_main_edit&club_id=<{$data.club_id}>" class="btn btn-sm btn-warning club-action-btn" title="<{$smarty.const._TAD_EDIT}>「<{$data.club_title}>」" aria-label="<{$smarty.const._TAD_EDIT}>「<{$data.club_title}>」"><i class="fa fa-pencil" aria-hidden="true"></i></a>
                            <{if $club_power.download|default:false}>
                                <a href="<{$xoops_url}>/modules/club/excel_club_stu.php?club_id=<{$data.club_id}>" class="btn btn-sm btn-primary club-action-btn" data-bs-toggle="tooltip" title="下載「<{$data.club_title}>」的點名表" aria-label="下載「<{$data.club_title}>」的點名表"><i class="fa fa-users" aria-hidden="true"></i></a>
                                <a href="<{$xoops_url}>/modules/club/excel_score_import.php?club_id=<{$data.club_id}>" class="btn btn-sm btn-warning club-action-btn" data-bs-toggle="tooltip" title="下載「<{$data.club_title}>」的成績匯入檔" aria-label="下載「<{$data.club_title}>」的成績匯入檔"><i class="fa fa-download" aria-hidden="true"></i></a>
                            <{/if}>

                        </td>
                    <{/if}>
                </tr>
            <{/foreach}>
        </tbody>
    </table>
<{/if}>

<{if $club_power.destroy|default:false}>
<form id="club_main_destroy_form" action="<{$action|default:'index.php'|escape}>" method="post" style="display:none;">
    <input type="hidden" name="op" value="club_main_destroy">
    <input type="hidden" name="club_id" id="club_main_destroy_id" value="">
    <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$xoops_token|default:''}>">
</form>
<{/if}>

<script type="text/javascript">
    function club_main_destroy_func(club_id) {
        if (confirm('確定要刪除此社團嗎？')) {
            $('#club_main_destroy_id').val(club_id);
            $('#club_main_destroy_form').submit();
        }
    }
    $(document).ready(function() {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) { if (window.bootstrap && bootstrap.Tooltip) { bootstrap.Tooltip.getOrCreateInstance(el); } });
    });
</script>
