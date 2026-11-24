<{if $club_power.view_ok|default:false}>
    <{if $apply_power.import|default:false}>
        <div class="pull-right float-right">
            <{if $club_power.download|default:false}>
                <div style="margin-bottom:4px;">
                    <a href="<{$xoops_url}>/modules/club/excel_club_stu.php?club_id=<{$club_id|default:''}>" class="btn btn-sm btn-primary" data-toggle="tooltip" title="下載「<{$club_title|default:''}>」的點名表"><i class="fa fa-users"></i> 下載點名表</a>
                    <a href="<{$xoops_url}>/modules/club/excel_score_import.php?club_id=<{$club_id|default:''}>" class="btn btn-sm btn-warning" data-toggle="tooltip" title="下載「<{$club_title|default:''}>」的成績匯入檔"><i class="fa fa-download"></i> 下載成績匯入檔</a>
                </div>
            <{/if}>

            <form action="index.php" method="post" class="form-inline"  enctype="multipart/form-data">
                <input type="file"  name="scorefile" class="form-control" id="scorefile" placeholder="請選擇 xlsx 檔">
                <input type="hidden" name="club_id" value="<{$club_id|default:''}>">
                <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$xoops_token|default:''}>">
                <button type="submit" name="op" value="import_score" class="btn btn-info">匯入成績</button>
            </form>
        </div>
    <{/if}>
    <h3 class="club" style="margin:20px auto;">
    <{$club_year|default:''}>-<{$club_seme|default:''}> <{$club_title|default:''}>正取社員一覽
    </h3>

    <table class="table table-striped table-hover" style="background:white;margin:20px auto;">
        <thead>
            <tr class="info">
                <th></th>
                <th>班級</th>
                <th>座號</th>
                <th>姓名</th>
                <th>志願序</th>
                <th>成績</th>
                <th>功能</th>
            </tr>
        </thead>

        <tbody>
        <{foreach from=$ok_stu item=stu name=stu}>
            <tr>
                <td><{$stu@iteration}></td>
                <td><{$stu.stu_grade|escape}>-<{$stu.stu_class|escape}></td>
                <td><{$stu.stu_seat_no|escape}></td>
                <td><a href="index.php?stu_id=<{$stu.stu_id|escape}>"><{$stu.stu_name|escape}></a></td>
                <td>第 <{$stu.choice_sort|escape}> 志願</td>
                <td><{$stu.club_score|escape}></td>
                <td>
                    <form action="index.php" method="post" style="display:inline;">
                        <input type="hidden" name="op" value="choice_result_del_ok">
                        <input type="hidden" name="apply_id" value="<{$stu.apply_id|escape}>">
                        <input type="hidden" name="club_id" value="<{$club_id|default:''}>">
                        <input type="hidden" name="to" value="clubTab1">
                        <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$xoops_token|default:''}>">
                        <button type="submit" style="border:0;background:none;padding:0;cursor:pointer;"><img src="images/multiply.png" alt="點我取消正取" data-toggle="tooltip" title="點我取消正取"></button>
                    </form>
                </td>
            </tr>
        <{/foreach}>
        </tbody>
    </table>
<{/if}>