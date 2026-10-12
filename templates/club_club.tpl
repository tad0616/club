<{assign var="this_file" value=$smarty.template|basename|replace:'db:':''}>
<{$toolbar|default:''}>
<{if $now_op|default:false}>
    <{include file="$xoops_rootpath/modules/club/templates/op_`$now_op`.tpl"}>
<{/if}>