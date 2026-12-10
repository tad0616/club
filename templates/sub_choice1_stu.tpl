<{if $apply_power.import|default:false}>
    <{if $ok_num < $club_num}>
        <div class="float-end bar">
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
        <caption class="visually-hidden">選填<{$club_title|default:''}>第一志願學生一覽表</caption>
        <thead>
            <tr class="table-info">
                <th scope="col">序號</th>
                <th scope="col">班級</th>
                <th scope="col">座號</th>
                <th scope="col">姓名</th>
                <th scope="col">狀態</th>
                <th scope="col">功能</th>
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
                            <button type="submit" class="club-action-btn" style="border:0;background:none;cursor:pointer;" aria-label="優先錄取「<{$stu.stu_name|escape}>」"><img src="images/checked.png" alt="優先錄取「<{$stu.stu_name|escape}>」" data-bs-toggle="tooltip" title="點我優先錄取"></button>
                        </form>
                    <{else}>
                        <form action="index.php" method="post" style="display:inline;">
                            <input type="hidden" name="op" value="choice_result_del_ok">
                            <input type="hidden" name="apply_id" value="<{$stu.apply_id|escape}>">
                            <input type="hidden" name="club_id" value="<{$club_id|default:''}>">
                            <input type="hidden" name="to" value="clubTab2">
                            <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$xoops_token|default:''}>">
                            <button type="submit" class="club-action-btn" style="border:0;background:none;cursor:pointer;" aria-label="取消「<{$stu.stu_name|escape}>」的正取"><img src="images/multiply.png" alt="取消「<{$stu.stu_name|escape}>」的正取" data-bs-toggle="tooltip" title="點我取消正取"></button>
                        </form>
                    <{/if}>
                </td>
            </tr>
        <{/foreach}>
        </tbody>
    </table>
<{/if}>