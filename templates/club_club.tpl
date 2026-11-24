<{$toolbar|default:''}>
<{if $tad_base_missing|default:false}>
    <div class="alert alert-warning">
        <strong>系統提醒：</strong>尚未安裝或啟用「tad_base」模組（提供 PhpSpreadsheet 等新版相依函式庫），請管理者至
        <a href="<{$xoops_url}>/modules/system/admin.php?fct=modulesadmin">模組管理</a> 安裝並啟用 <code>tad_base</code>。
    </div>
<{/if}>
<{if $now_op|default:false}>
    <{include file="$xoops_rootpath/modules/club/templates/op_`$now_op`.tpl"}>
<{/if}>