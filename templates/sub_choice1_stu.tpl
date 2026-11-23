<{if 'import'|have_apply_power}>
    <{if $ok_num < $club_num}>
        <div class="pull-right float-right bar">
            <a href="index.php?op=choice_result_random&club_id=<{$club_id|default:''}>&XOOPS_TOKEN_REQUEST=<{$xoops_token|default:''}>" class="btn btn-primary"><i class="fa fa-check-square" aria-hidden="true"></i> 亂數錄取</a>
        </div>
    <{/if}>
    <h3 class="club" style="margin:20px auto;">
    <{$club_year|default:''}>-<{$club_seme|default:''}> 選填<{$club_title|default:''}>學生一覽
    </h3>

    <table class="table table-striped table-hover" style="background:white;margin:20px auto;">
        <thead>
            <tr class="info">
                <th></th>
                <th>班級</th>
                <th>座號</th>
                <th>姓名</th>
                <th>狀態</th>
                <th>功能</th>
            </tr>
        </thead>

        <tbody>
        <{foreach from=$choice1_stu_arr item=stu name=stu}>
            <tr>
                <td><{$smarty.foreach.stu.iteration}></td>
                <td><{$stu.stu_grade|escape}>-<{$stu.stu_class|escape}></td>
                <td><{$stu.stu_seat_no|escape}></td>
                <td><a href="index.php?stu_id=<{$stu.stu_id|escape}>"><{$stu.stu_name|escape}></a></td>
                <td><{$stu.choice_result|escape}></td>
                <td>
                    <{if $stu.choice_result=='' and $ok_num < $club_num}>
                        <a href="index.php?op=choice_result_ok&apply_id=<{$stu.apply_id|escape}>&club_id=<{$club_id|default:''}>&to=clubTab2&XOOPS_TOKEN_REQUEST=<{$xoops_token|default:''}>"><img src="images/checked.png" alt="點我優先錄取" data-toggle="tooltip" title="點我優先錄取"></a>
                    <{else}>
                        <a href="index.php?op=choice_result_del_ok&apply_id=<{$stu.apply_id|escape}>&club_id=<{$club_id|default:''}>&to=clubTab2&XOOPS_TOKEN_REQUEST=<{$xoops_token|default:''}>"><img src="images/multiply.png" alt="點我取消正取" data-toggle="tooltip" title="點我取消正取"></a>
                    <{/if}>
                </td>
            </tr>
        <{/foreach}>
        </tbody>
    </table>
<{/if}>