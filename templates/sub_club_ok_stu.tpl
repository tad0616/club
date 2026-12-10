<{if $club_power.view_ok|default:false}>
    <{if $apply_power.import|default:false}>
        <div class="float-end">
            <{if $club_power.download|default:false}>
                <div style="margin-bottom:4px;">
                    <a href="<{$xoops_url}>/modules/club/excel_club_stu.php?club_id=<{$club_id|default:''}>" class="btn btn-sm btn-primary" data-bs-toggle="tooltip" title="下載「<{$club_title|default:''}>」的點名表"><i class="fa fa-users" aria-hidden="true"></i> 下載點名表</a>
                    <a href="<{$xoops_url}>/modules/club/excel_score_import.php?club_id=<{$club_id|default:''}>" class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="下載「<{$club_title|default:''}>」的成績匯入檔"><i class="fa fa-download" aria-hidden="true"></i> 下載成績匯入檔</a>
                </div>
            <{/if}>

            <form action="index.php" method="post" class="d-flex align-items-center gap-2" enctype="multipart/form-data">
                <label for="scorefile" class="visually-hidden">選擇成績匯入檔（xlsx）</label>
                <input type="file" name="scorefile" class="form-control" id="scorefile" accept=".xlsx" placeholder="請選擇 xlsx 檔">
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
        <caption class="visually-hidden"><{$club_title|default:''}>正取社員一覽表</caption>
        <thead>
            <tr class="table-info">
                <th scope="col">序號</th>
                <th scope="col">班級</th>
                <th scope="col">座號</th>
                <th scope="col">姓名</th>
                <th scope="col">志願序</th>
                <th scope="col">成績</th>
                <th scope="col">功能</th>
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
                        <button type="submit" class="club-action-btn" style="border:0;background:none;cursor:pointer;" aria-label="取消「<{$stu.stu_name|escape}>」的正取"><img src="images/multiply.png" alt="取消「<{$stu.stu_name|escape}>」的正取" data-bs-toggle="tooltip" title="點我取消正取"></button>
                    </form>
                </td>
            </tr>
        <{/foreach}>
        </tbody>
    </table>
<{/if}>