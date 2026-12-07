<h2 class="my">搜尋「<{$key|default:''|escape}>」結果</h2>

<{if $club_power.search_stu|default:false}>
    <div class="row" style="margin:10px auto;">
        <div class="col-md-5">
            <form action="index.php" method="post">
                <div class="input-group">
                    <label class="input-group-text" for="search_stu_key">搜尋學生：</label>
                    <input type="text" id="search_stu_key" name="key" value="<{$key|default:''|escape}>" class="form-control" placeholder="姓名或學號">
                    <input type="hidden" name="year" value="<{$year|default:''}>">
                    <input type="hidden" name="seme" value="<{$seme|default:''}>">
                    <button type="submit" class="btn btn-primary" name="op" value="search_stu">搜尋</button>
                </div>
            </form>
        </div>
        <div class="col-md-7 text-end" >
        </div>
    </div>
<{/if}>

<table class="table table-striped">
    <caption class="visually-hidden">搜尋學生結果</caption>
    <thead>
        <tr>
            <th scope="col">學期</th>
            <th scope="col">班級</th>
            <th scope="col">座號</th>
            <th scope="col">姓名</th>
            <th scope="col">學號</th>
            <th scope="col">填寫日期</th>
        </tr>
    </thead>
    <tbody>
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
    </tbody>
</table>