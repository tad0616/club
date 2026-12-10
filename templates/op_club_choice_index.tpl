<{if $clubs|default:false}>
    <h2 class="club"><{$apply.stu_grade|escape}>年<{$apply.stu_class|escape}>班<{$apply.stu_name|escape}>的社團志願選填</h2>
    <{if $stu_edit_able|default:false}>
        <div id="club_choice_save_msg" role="status" aria-live="polite">
            <div class="alert alert-info">
                <ol>
                    <li>請直接按住社團名稱拖曳排序，或使用卡片右側的上移／下移按鈕調整志願序</li>
                    <li>左邊若為 <span class="choice_sort">?</span> 表示尚未進行志願排序</li>
                    <li>左邊若有數字，如： <span class="choice_sort">1</span> 表示該社團是您的第 1 志願</li>
                    <li>右邊數字，如：<span class="badge club-choice1-badge rounded-pill">12</span>，表示有 12 個人將該社團設為第一志願</li>
                    <li>選填時間為 <{$setup.stu_start_sign.0|default:''|escape}> 至 <{$setup.stu_stop_sign.0|default:''|escape}> 止</li>
                </ol>
            </div>
        </div>
    <{else}>
        <div class="alert alert-danger">
        目前無法排序選填，選填時間為 <{$setup.stu_start_sign.0|default:''|escape}> 至 <{$setup.stu_stop_sign.0|default:''|escape}> 止
        </div>
    <{/if}>

    <{if $apply_power.import|default:false}>
        <div class="row">
            <div class="col-md-5 text-start">
                <form action="index.php" method="post">
                    <div class="input-group">
                        <label class="input-group-text" for="club_id">內定正取：</label>
                        <select name="club_id" id="club_id" class="form-select">
                            <option value="">尚未錄取任何社團</option>
                            <{foreach from=$club_choice key=club_id item=choice}>
                                <option value="<{$choice.club_id}>" <{if $choice.choice_result=="正取"}>selected<{/if}>><{$choice.club_title}></option>
                            <{/foreach}>
                        </select>
                        <input type="hidden" name="apply_id" value="<{$apply_id|default:''}>">
                        <input type="hidden" name="to" value="clubTab1">
                        <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$xoops_token|default:''}>">
                        <button type="submit" class="btn btn-primary" name="op" value="choice_result_ok">儲存</button>
                    </div>
                </form>
            </div>
            <div class="col-md-7 text-end">
                <a href="index.php?op=not_chosen_yet&year=<{$year|default:''}>&seme=<{$seme|default:''}>" class="btn btn-success"><i class="fa fa-undo" aria-hidden="true"></i> 回尚未選填學生一覽</a>
                <{if $mode=='apply_by_officer'}>
                    <form action="index.php" method="post" style="display:inline;">
                        <input type="hidden" name="op" value="batch_apply">
                        <input type="hidden" name="year" value="<{$year|default:''}>">
                        <input type="hidden" name="seme" value="<{$seme|default:''}>">
                        <input type="hidden" name="apply_id" value="<{$apply_id|default:''}>">
                        <input type="hidden" name="stu_id" value="<{$apply.stu_id|escape}>">
                        <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$xoops_token|default:''}>">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-random" aria-hidden="true"></i> 替<{$apply.stu_name|escape}>亂數選填</button>
                    </form>
                <{/if}>
            </div>
        </div>
    <{/if}>

    <div class="row" id="club_choice_sort">
        <{foreach from=$club_choice key=club_id item=choice}>
            <div class="col-md-4" id="sort_<{$club_id|default:''}>">
                <div class="club_choice d-flex align-items-center justify-content-between gap-2" style="min-height: 2.6em; <{if $choice.choice_result=="正取" and ($stu_can_see_result=='1' or ($stu_can_see_result=='0' and !($smarty.session.stu_id|default:false)))}>background:#fff9c4;<{/if}>" <{if $choice1.$club_id|default:0}>data-bs-toggle="tooltip" title="已有<{$choice1.$club_id|default:0}>人將之設為第一志願"<{/if}>>
                    <div class="flex-grow-1">
                        <span class="choice_sort"><{if $choice.choice_sort|default:false}><{$choice.choice_sort}><{else}>?<{/if}></span>
                        <{if $choice.choice_result=="正取" and ($stu_can_see_result=='1' or ($stu_can_see_result=='0' and !($smarty.session.stu_id|default:false)))}>
                            <span style="color: #0000a0; font-weight: bold;"><{$choice.choice_result}></span>
                            <{if $choice.club_score|default:false}> (<span style="color: #005a00; font-weight: bold;"><{$choice.club_score}>分</span>)<{/if}>
                        <{/if}>
                        <a href="index.php?club_id=<{$choice.club_id}>"><{$choice.club_title}></a>
                        <{if $choice1.$club_id|default:0}>
                            <span class="badge club-choice1-badge rounded-pill"><{$choice1.$club_id|default:0}></span>
                        <{/if}>
                    </div>
                    <{if $stu_edit_able|default:false}>
                        <div class="d-inline-flex gap-1 flex-shrink-0">
                            <button type="button" class="btn btn-outline-secondary club-action-btn club-move-btn club-move-up" aria-label="將「<{$choice.club_title}>」志願往上移" title="往上移"><i class="fa fa-arrow-up" aria-hidden="true"></i></button>
                            <button type="button" class="btn btn-outline-secondary club-action-btn club-move-btn club-move-down" aria-label="將「<{$choice.club_title}>」志願往下移" title="往下移"><i class="fa fa-arrow-down" aria-hidden="true"></i></button>
                        </div>
                    <{/if}>
                </div>
            </div>
        <{/foreach}>
    </div>

    <{if $stu_edit_able|default:false}>
        <span id="club_choice_token" style="display:none"><{$token_form|default:''}></span>
        <script type="text/javascript">
            $(document).ready(function(){
                document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) { if (window.bootstrap && bootstrap.Tooltip) { bootstrap.Tooltip.getOrCreateInstance(el); } });

                function updateMoveButtons() {
                    var $items = $('#club_choice_sort > .col-md-4');
                    $items.each(function(index) {
                        $(this).find('.club-move-up').prop('disabled', index === 0);
                        $(this).find('.club-move-down').prop('disabled', index === $items.length - 1);
                    });
                }

                function saveChoiceSort() {
                    var order = $('#club_choice_sort').sortable('serialize');
                    $.post('club_choice_save_sort.php', order + "&apply_id=<{$apply_id|default:''}>&" + $('#club_choice_token input').serialize(), function(theResponse){
                        $('#club_choice_save_msg').html(theResponse);
                        $('#club_choice_sort .choice_sort').each(function(index) {
                            $(this).text(index + 1);
                        });
                    });
                }

                $('#club_choice_sort').sortable({
                    opacity: 0.6,
                    cursor: 'move',
                    cancel: 'button, a',
                    update: function() {
                        updateMoveButtons();
                        saveChoiceSort();
                    }
                });

                $('#club_choice_sort').on('click', '.club-move-up', function() {
                    var $item = $(this).closest('.col-md-4');
                    var $prev = $item.prev('.col-md-4');
                    if ($prev.length) {
                        $item.insertBefore($prev);
                        updateMoveButtons();
                        saveChoiceSort();
                        if ($(this).prop('disabled')) {
                            $item.find('.club-move-down').trigger('focus');
                        } else {
                            $(this).trigger('focus');
                        }
                    }
                });

                $('#club_choice_sort').on('click', '.club-move-down', function() {
                    var $item = $(this).closest('.col-md-4');
                    var $next = $item.next('.col-md-4');
                    if ($next.length) {
                        $item.insertAfter($next);
                        updateMoveButtons();
                        saveChoiceSort();
                        if ($(this).prop('disabled')) {
                            $item.find('.club-move-up').trigger('focus');
                        } else {
                            $(this).trigger('focus');
                        }
                    }
                });

                updateMoveButtons();
            });
        </script>
    <{/if}>
<{/if}>
