<h2 class="club"><{$year|default:''}>學年度第<{$seme|default:''}>學期尚未錄取學生一覽</h2>

<div class="float-end bar">
    <a href="index.php" class="btn btn-success"><i class="fa fa-undo" aria-hidden="true"></i> 回社團一覽</a>
    <{if ($apply_power.import|default:false) and ($clubs_not_ok_sum|default:0)!=0}>
        <form action="index.php" method="post" style="display:inline;">
            <input type="hidden" name="op" value="choice_result_all_random">
            <input type="hidden" name="year" value="<{$year|default:''}>">
            <input type="hidden" name="seme" value="<{$seme|default:''}>">
            <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$xoops_token|default:''}>">
            <button type="submit" class="btn btn-primary" data-bs-toggle="tooltip" title="將 <{$clubs_not_ok_sum|default:''}> 位尚未錄取的學生依照其志願序優先順序隨機錄取"> <i class="fa fa-check-square" aria-hidden="true"></i> 批次亂數錄取</button>
        </form>
    <{/if}>
</div>
<table class="table table-striped table-hover" style="background:white;margin:20px auto;">
    <caption class="visually-hidden"><{$year|default:''}>學年度第<{$seme|default:''}>學期尚未錄取學生一覽表</caption>
    <thead>
        <tr class="table-info">

            <th scope="col">
                班級
            </th>
            <th scope="col">
                尚未錄取者（共 <{$clubs_not_ok_sum|default:''}> 位）
            </th>
        </tr>
    </thead>

    <tbody>
        <{foreach from=$no_result_yet key=class item=stu_arr}>
            <tr>
                <td class="no">
                    <{$class|default:''|escape}>（共<{$no_result_class_count.$class|default:0}>位）
                </td>
                <td>
                <{foreach from=$stu_arr key=stu_seat_no item=stu}>
                    <a href="index.php?mode=apply_by_officer&stu_id=<{$stu.stu_id|escape}>"><{$stu.stu_name|escape}>(<{$stu_seat_no|default:''}>)</a>
                <{/foreach}>
                </td>
            </tr>
        <{/foreach}>
    </tbody>
</table>

<{if $not_chosen|default:false}>
    無選填志願者：
    <{foreach from=$not_chosen item=stu}>
    <{$stu.stu_grade|escape}>年<{$stu.stu_class|escape}>班 <{$stu.stu_name|escape}> (<{$stu.stu_seat_no|escape}>) <br>
    <{/foreach}>
<{/if}>
<{if $not_data|default:false}>
    查無學生資料者：
    <{foreach from=$not_data item=stu_id}>
        <{$stu_id|default:''|escape}>
    <{/foreach}>
<{/if}>