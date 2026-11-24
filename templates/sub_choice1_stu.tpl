<{if $apply_power.import|default:false}>
    <{if $ok_num < $club_num}>
        <div class="pull-right float-right bar">
            <form action="index.php" method="post" style="display:inline;">
                <input type="hidden" name="op" value="choice_result_random">
                <input type="hidden" name="club_id" value="<{$club_id|default:''}>">
                <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$xoops_token|default:''}>">
                <button type="submit" class="btn btn-primary"><i class="fa fa-check-square" aria-hidden="true"></i> 亂數錄取</button>
            </form>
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
                <td><{$stu@iteration}></td>
                <td><{$stu.stu_grade|escape}>-<{$stu.stu_class|escape}></td>
                <td><{$stu.stu_seat_no|escape}></td>
                <td><a href="index.php?stu_id=<{$stu.stu_id|escape}>"><{$stu.stu_name|escape}></a></td>
                <td><{$stu.choice_result|escape}></td>
                <td>
                    <{if $stu.choice_result=='' and $ok_num < $club_num}>
                        <form action="index.php" method="post" style="display:inline;">
                            <input type="hidden" name="op" value="choice_result_ok">
                            <input type="hidden" name="apply_id" value="<{$stu.apply_id|escape}>">
                            <input type="hidden" name="club_id" value="<{$club_id|default:''}>">
                            <input type="hidden" name="to" value="clubTab2">
                            <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$xoops_token|default:''}>">
                            <button type="submit" style="border:0;background:none;padding:0;cursor:pointer;"><img src="images/checked.png" alt="點我優先錄取" data-toggle="tooltip" title="點我優先錄取"></button>
                        </form>
                    <{else}>
                        <form action="index.php" method="post" style="display:inline;">
                            <input type="hidden" name="op" value="choice_result_del_ok">
                            <input type="hidden" name="apply_id" value="<{$stu.apply_id|escape}>">
                            <input type="hidden" name="club_id" value="<{$club_id|default:''}>">
                            <input type="hidden" name="to" value="clubTab2">
                            <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$xoops_token|default:''}>">
                            <button type="submit" style="border:0;background:none;padding:0;cursor:pointer;"><img src="images/multiply.png" alt="點我取消正取" data-toggle="tooltip" title="點我取消正取"></button>
                        </form>
                    <{/if}>
                </td>
            </tr>
        <{/foreach}>
        </tbody>
    </table>
<{/if}>