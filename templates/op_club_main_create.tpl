<!--套用formValidator驗證機制-->
<form action="<{$action|default:'index.php'|escape}>" method="post" id="myForm" enctype="multipart/form-data" class="form-horizontal">

    <!--社團名稱-->
    <div class="form-group row mb-3">
        <label class="col-md-2 control-label col-form-label text-md-right">
            社團名稱
        </label>
        <div class="col-md-4">
            <input type="text" name="club_title" id="club_title" class="form-control validate[required]" value="<{$club_title|default:''|escape}>" placeholder="社團名稱">
        </div>

        <!--授課教師-->
        <label class="col-md-2 control-label col-form-label text-md-right">
            授課教師
        </label>
        <div class="col-md-4">
            <input type="text" name="club_tea_name" id="club_tea_name" class="form-control " value="<{$club_tea_name|default:''|escape}>" placeholder="授課教師">
        </div>
    </div>

    <!--學年-->
    <div class="form-group row mb-3">
        <label class="col-md-2 control-label col-form-label text-md-right">
            學年
        </label>
        <div class="col-md-4">
            <input type="text" name="club_year" list="club_year" class="form-control validate[required, custom[integer]]" value="<{$club_year|default:''}>" placeholder="學年">
            <datalist id="club_year">
                <{foreach from=$club_year_arr key=k item=title}>
                    <option value="<{$title|default:''}>">
                <{/foreach}>
            </datalist>
        </div>

        <!--學期-->
        <label class="col-md-2 control-label col-form-label text-md-right">
            學期
        </label>
        <div class="col-md-4">
            <input type="text" name="club_seme" list="club_seme" class="form-control validate[required, custom[integer]]" value="<{$club_seme|default:''}>" placeholder="學期">
            <datalist id="club_seme">
                <{foreach from=$club_seme_arr key=k item=title}>
                    <option value="<{$title|default:''}>">
                <{/foreach}>
            </datalist>
        </div>
    </div>

    <!--上課人數-->
    <div class="form-group row mb-3">
        <label class="col-md-2 control-label col-form-label text-md-right">
            上課人數
        </label>
        <div class="col-md-4">
            <input type="number" name="club_num" id="club_num" class="form-control validate[required, custom[integer]]" value="<{$club_num|default:''}>" placeholder="上課人數">
        </div>

        <!--地點-->
        <label class="col-md-2 control-label col-form-label text-md-right">
            地點
        </label>
        <div class="col-md-4">
            <input type="text" name="club_place" id="club_place" class="form-control " value="<{$club_place|default:''|escape}>" placeholder="地點">
        </div>
    </div>

    <!--開放選填年級-->
    <div class="form-group row mb-3">
        <label class="col-md-2 control-label col-form-label text-md-right">
            開放選填年級
        </label>
        <div class="col-md-10">
            <{foreach from=$stu_can_apply_grade item=grade}>
                <div class="form-check form-check-inline checkbox-inline">
                    <label class="form-check-label" for="club_grade_<{$grade|default:''|escape}>">
                        <input class="form-check-input validate[required]" type="checkbox" name="club_grade[]" id="club_grade_<{$grade|default:''|escape}>" value="<{$grade|default:''|escape}>" <{if isset($club_grade_map.$grade)}>checked<{/if}>> <{$grade|default:''|escape}> 年級
                    </label>
                </div>
            <{/foreach}>
        </div>

    </div>



    <!--課程說明-->
    <div class="form-group row mb-3">
        <label class="col-md-2 control-label col-form-label text-md-right">
            課程說明
        </label>
        <div class="col-md-10">
            <{$club_desc_editor|default:''}>
        </div>
    </div>


    <!--備註-->
    <div class="form-group row mb-3">
        <label class="col-md-2 control-label col-form-label text-md-right">
            備註
        </label>
        <div class="col-md-10">
            <textarea name="club_note" rows=3 id="club_note" class="form-control " placeholder="備註"><{$club_note|default:''|escape}></textarea>
        </div>
    </div>

    <div class="text-center">

        <!--教師uid-->
        <input type='hidden' name="club_tea_uid" value="<{$club_tea_uid|default:''}>">

        <{$token_form|default:''}>

        <input type="hidden" name="op" value="<{$next_op|default:''}>">
        <input type="hidden" name="club_id" value="<{$club_id|default:''}>">
        <button type="submit" class="btn btn-primary"><{$smarty.const._TAD_SAVE}></button>
    </div>
</form>
