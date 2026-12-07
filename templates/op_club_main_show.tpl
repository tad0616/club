<h2 class="club">
    <{$club_year|default:''}>-<{$club_seme|default:''}> <{$club_title|default:''}>
</h2>

<div class="text-end bar">
    <{if ($club_power.destroy|default:false) and !($ok_num|default:0) and !($choice1_stu_arr|default:false)}>
        <button type="button" onclick="club_main_destroy_func(<{$club_id|default:''}>);" class="btn btn-sm btn-danger"><i class="fa fa-times" aria-hidden="true"></i> 刪除<{$club_title|default:''}></button>
    <{/if}>
    <{if $club_power.update|default:false}>
        <a href="<{$xoops_url}>/modules/club/index.php?op=club_main_edit&club_id=<{$club_id|default:''}>" class="btn btn-sm btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i> 編輯<{$club_title|default:''}></a>
    <{/if}>
    <{if $club_power.create|default:false}>
        <a href="<{$xoops_url}>/modules/club/index.php?op=club_main_create" class="btn btn-sm btn-info"><i class="fa fa-plus" aria-hidden="true"></i> 新增社團</a>
    <{/if}>
    <a href="<{$xoops_url}>/modules/club/" class="btn btn-sm btn-success"><i class="fa fa-undo" aria-hidden="true"></i> 回社團一覽</a>
</div>

<div class="alert alert-warning">
    <span data-bs-toggle="tooltip" title="正取人數 / 招收人數"><i class="fa fa-users" aria-hidden="true"></i> <{$ok_num|default:''}>/<{$club_num|default:''}></span>
    <span data-bs-toggle="tooltip" title="上課地點"><i class="fa fa-location-dot" aria-hidden="true"></i> <{$club_place|default:''}></span>
    <span data-bs-toggle="tooltip" title="授課教師"><i class="fa fa-circle-user" aria-hidden="true"></i> <{$club_tea_name|default:''}></span>
    <span data-bs-toggle="tooltip" title="可報名年級"><i class="fa fa-street-view" aria-hidden="true"></i> <{foreach from=$club_grade item=grade}><{$grade|default:''}>年級 <{/foreach}></span>
</div>

<{if $club_desc|default:false}>
    <div class="my-border">
        <{$club_desc|default:''}>
    </div>
<{/if}>

<{if $club_power.view_ok|default:false}>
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

<{if $club_power.destroy|default:false}>
<form id="club_main_destroy_form" action="<{$action|default:'index.php'|escape}>" method="post" style="display:none;">
    <input type="hidden" name="op" value="club_main_destroy">
    <input type="hidden" name="club_id" id="club_main_destroy_id" value="">
    <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$xoops_token|default:''}>">
</form>
<{/if}>

<script type="text/javascript">
    function club_main_destroy_func(club_id) {
        if (confirm('確定要刪除此社團嗎？')) {
            $('#club_main_destroy_id').val(club_id);
            $('#club_main_destroy_form').submit();
        }
    }
    $(document).ready(function() {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) { if (window.bootstrap && bootstrap.Tooltip) { bootstrap.Tooltip.getOrCreateInstance(el); } });
    });
</script>
