<h2 class="my">搜尋「<{$key|default:''|escape}>」結果</h2>

<{if $club_power.search_stu|default:false}>
    <div class="row" style="margin:10px auto;">
        <div class="col-md-5">
            <form action="index.php" method="post">
                <div class="input-group">
                    <div class="input-group-prepend input-group-addon">
                        <span class="input-group-text">搜尋學生：</span>
                    </div>
                    <input type="text" name="key" value="<{$key|default:''|escape}>" class="form-control" placeholder="姓名或學號">
                    <div class="input-group-append input-group-btn">
                        <input type="hidden" name="year" value="<{$year|default:''}>">
                        <input type="hidden" name="seme" value="<{$seme|default:''}>">
                        <button type="submit" class="btn btn-primary" name="op" value="search_stu">搜尋</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-md-7 text-right" >
        </div>
    </div>
<{/if}>

<table class="table table-striped">
    <tr>
        <th>學期</th>
        <th>班級</th>
        <th>座號</th>
        <th>姓名</th>
        <th>學號</th>
        <th>填寫日期</th>
    </tr>
    <{foreach from=$all_stu item=stu}>
        <tr>
            <td><{$stu.apply_year|escape}>-<{$stu.apply_seme|escape}></td>
            <td><{$stu.stu_grade|escape}>-<{$stu.stu_class|escape}></td>
            <td><{$stu.stu_seat_no|escape}></td>
            <td><a href="index.php?mode=apply_by_officer&stu_id=<{$stu.stu_id|escape}>"><{$stu.stu_name|escape}></a></td>
            <td><a href="index.php?mode=apply_by_officer&stu_id=<{$stu.stu_id|escape}>"><{$stu.stu_no|escape}></a></td>
            <td><{$stu.apply_time|escape}></td>
        </tr>
    <{/foreach}>
</table>