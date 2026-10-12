<h2 class="club">
    <{$club_year|default:''}>-<{$club_seme|default:''}> <{$club_title|default:''}>
</h2>

<div class="text-right bar">
    <{if 'destroy'|have_club_power and !$stu_arr}>
        <a href="javascript:club_main_destroy_func(<{$club_id|default:''}>);" class="btn btn-sm btn-sm btn-xs btn-danger"><i class="fa fa-times" aria-hidden="true"></i> 刪除<{$club_title|default:''}></a>
    <{/if}>
    <{if 'update'|have_club_power}>
        <a href="<{$xoops_url}>/modules/club/index.php?op=club_main_edit&club_id=<{$club_id|default:''}>" class="btn  btn-sm btn-sm btn-xs btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i> 編輯<{$club_title|default:''}></a>
    <{/if}>
    <{if 'create'|have_club_power}>
        <a href="<{$xoops_url}>/modules/club/index.php?op=club_main_create" class="btn btn-sm btn-sm btn-xs btn-info"><i class="fa fa-plus"></i> 新增社團</a>
    <{/if}>
    <a href="<{$xoops_url}>/modules/club/" class="btn btn-sm btn-sm btn-xs btn-success"><i class="fa fa-undo" aria-hidden="true"></i> 回社團一覽</a>
</div>

<div class="alert alert-warning">
    <span data-toggle="tooltip" title="正取人數 / 招收人數"><i class="fa fa-users"></i> <{$ok_num|default:''}>/<{$club_num|default:''}></span>
    <span data-toggle="tooltip" title="上課地點"><i class="fa fa-location-dot"></i> <{$club_place|default:''}></span>
    <span data-toggle="tooltip" title="授課教師"><i class="fa fa-circle-user"></i> <{$club_tea_name|default:''}></span>
    <span data-toggle="tooltip" title="可報名年級"><i class="fa fa-street-view"></i> <{foreach from=$club_grade item=grade}><{$grade|default:''}>年級 <{/foreach}></span>
</div>

<{if $club_desc|default:false}>
    <div class="my-border">
        <{$club_desc|default:''}>
    </div>
<{/if}>

<{if 'view_ok'|have_club_power}>
    <div style="margin:30px auto;">
        <div id="clubTab">
            <ul class="resp-tabs-list vert">
                <{if $ok_num|default:false}><li> <{$club_title|default:''}>正式社員 </li><{/if}>
                <li> 將<{$club_title|default:''}>填為第一志願者 </li>
                <{if $club_note|default:false}><li> 備註 </li><{/if}>
            </ul>

            <div class="resp-tabs-container vert">
                <{if $ok_num|default:false}><div> <{include file="$xoops_rootpath/modules/$xoops_dirname/templates/sub_club_ok_stu.tpl"}> </div><{/if}>
                <div> <{include file="$xoops_rootpath/modules/$xoops_dirname/templates/sub_choice1_stu.tpl"}> </div>
                <{if $club_note|default:false}><div> <{$club_note|default:''}> </div><{/if}>
            </div>
        </div>
    </div>
<{/if}>

<script type="text/javascript">
    $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
