<h2 class="club">
    <form action="main.php" method="get" class="d-inline-flex align-items-center gap-2">
        <div>
            <label for="club_ys" class="visually-hidden">選擇學年學期</label>
            <select name="club_ys" id="club_ys" class="form-select">
                <option value="">選學年學期</option>
                <{if $club_year_arr|default:false}>
                    <{foreach from=$club_year_arr item=year}>
                        <option value="<{$year|default:''|escape}>-1" <{if $club_year == $year and $club_seme == 1}>selected<{/if}>><{$year|default:''|escape}>學年度第 1 學期</option>
                        <option value="<{$year|default:''|escape}>-2" <{if $club_year == $year and $club_seme == 2}>selected<{/if}>><{$year|default:''|escape}>學年度第 2 學期</option>
                    <{/foreach}>
                    <option value="<{$next_year|default:''|escape}>-1" <{if $club_year == $next_year and $club_seme == 1}>selected<{/if}>><{$next_year|default:''|escape}>學年度第 1 學期</option>
                    <option value="<{$next_year|default:''|escape}>-2" <{if $club_year == $next_year and $club_seme == 2}>selected<{/if}>><{$next_year|default:''|escape}>學年度第 2 學期</option>
                <{else}>
                    <option value="<{$club_year|default:''|escape}>-1" <{if $club_seme == 1}>selected<{/if}>><{$club_year|default:''|escape}>學年度第 1 學期</option>
                    <option value="<{$club_year|default:''|escape}>-2" <{if $club_seme == 2}>selected<{/if}>><{$club_year|default:''|escape}>學年度第 2 學期</option>
                <{/if}>
            </select>
        </div>
        <div>
            <button type="submit" class="btn btn-outline-primary club-action-btn">切換</button>
        </div>
        <div>
            設定
        </div>
    </form>
</h2>

<div class="alert alert-info">
    只有老師利用OpenID登入過本站後，其姓名才會出現在下方選單中。
</div>

<script type="text/javascript" src="<{$xoops_url}>/modules/tadtools/My97DatePicker/WdatePicker.js"></script>
<form action="main.php" method="post" id="myForm">

    <div class="row">
        <div class="col-md-4">
            <div class="row mb-3 custom-gutter">
                <label for="club_officer" class="col-md-6 col-form-label text-sm-end">
                    <{$club_year|default:''}>學年「社團承辦人」
                </label>
                <div class="col-md-6">
                    <select class="form-select" id="club_officer" name="club[officer]">
                        <option value="">請選擇社團承辦人</option>
                        <{foreach from=$teachers key=uid item=teacher}>
                            <option value="<{$uid|default:''|escape}>" <{if ($setup.officer.0|default:'')==$uid}>selected<{/if}>><{$teacher.name|escape}>（<{$teacher.uname|escape}>）</option>
                        <{/foreach}>
                    </select>
                </div>
            </div>

        </div>
        <div class="col-md-4">
            <div class="row mb-3 custom-gutter">
                <label for="stu_start_sign" class="col-md-5 col-form-label text-sm-end">
                    學生開始選填社團日期
                </label>
                <div class="col-md-7">
                    <input type="text" name="club[stu_start_sign]" id="stu_start_sign" class="form-control" value="<{$setup.stu_start_sign.0|default:''|escape}>"  onClick="WdatePicker({dateFmt:'yyyy-MM-dd HH:mm', startDate:'%y-%M-%d'})" placeholder="">
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="row mb-3 custom-gutter">
                <label for="stu_stop_sign" class="col-md-5 col-form-label text-sm-end">
                    學生結束選填社團日期
                </label>
                <div class="col-md-7">
                    <input type="text" name="club[stu_stop_sign]" id="stu_stop_sign" class="form-control" value="<{$setup.stu_stop_sign.0|default:''|escape}>"  onClick="WdatePicker({dateFmt:'yyyy-MM-dd HH:mm', startDate:'%y-%M-%d'})" placeholder="">
                </div>
            </div>
        </div>
    </div>


    <div class="row mb-3 custom-gutter">
        <label for="club_date" class="col-md-2 col-form-label text-sm-end">
            <{$club_year|default:''}>學年社團上課日期<br>製作點名簿的日期列用<br>請用「;」隔開，如範例
        </label>
        <div class="col-md-10">
            <input type="text" name="club[club_date]" id="club_date" class="form-control" value="<{$setup.club_date.0|default:''|escape}>" placeholder="3/9 (6);3/9 (7);3/16 (6);3/16 (7);3/23 (6);3/23 (7);3/30 (6);3/30 (7);4/13 (6);4/13 (7);4/20 (6);4/20 (7);6/8 (6);6/8 (7);6/22 (6);6/22 (7)">
        </div>
    </div>

    <{if $clubs|default:false}>
        <div class="alert alert-success">
            <{$club_year|default:''}>學年第<{$club_seme|default:''}>學期已有 <{$clubs_count|default:0}> 個社團
        </div>
    <{else}>
        <div class="row">
            <div class="col-md-6">
                <div class="alert alert-danger" role="alert">
                    <{$club_year|default:''}>學年第<{$club_seme|default:''}>學期尚無社團資料
                </div>
            </div>
            <div class="col-md-6">
                <div class="input-group">
                    <select name="copy_from_ys" id="copy_from_ys" class="form-select" aria-label="選擇複製來源學年學期">
                        <option value="">不複製社團資料</option>
                        <{foreach from=$club_ys_arr key=ys item=count}>
                            <option value="<{$ys|default:''}>">複製 <{$ys|default:''}> 的社團資料（共<{$count|default:''}>個）</option>
                        <{/foreach}>
                    </select>

                    <label class="input-group-text" for="copy_students">
                        <input class="form-check-input mt-0 me-1" type="checkbox" id="copy_students" name="copy_students" value="1">
                        含學生資料
                    </label>
                    <span class="input-group-text">到<{$club_year|default:''}>學年第<{$club_seme|default:''}>學期</span>
                </div>


                <{* <div class="input-group">
                    <select name="copy_from_ys" id="copy_from_ys" class="form-select" aria-label="選擇複製來源學年學期">
                        <option value="">不複製社團資料</option>
                        <{foreach from=$club_ys_arr key=ys item=count}>
                            <option value="<{$ys|default:''}>">複製 <{$ys|default:''}> 的社團資料（共<{$count|default:''}>個）</option>
                        <{/foreach}>
                    </select>
                    <div class="input-group-text">
                        <label class="form-check-label">
                            <input class="form-check-input" type="checkbox" name="copy_students" value="1">
                            含學生資料
                        </label>
                    </div>
                    <span class="input-group-text">到<{$club_year|default:''}>學年第<{$club_seme|default:''}>學期</span>
                </div> *}>
            </div>
        </div>
    <{/if}>


    <div class="text-center" style="margin:30px auto;">
        <input type="hidden" name="club_ys" value="<{$club_year|default:''}>-<{$club_seme|default:''}>">
        <{$token_form|default:''}>
        <input type="hidden" name="op" value="save_club_officer">
        <button type="submit" class="btn btn-primary"><{$smarty.const._TAD_SAVE}></button>
    </div>
</form>
