<div class="container-fluid tad-search-wrap" style="margin-bottom: 30px;">
    <{if $now_op|default:false}>
        <{include file="$xoops_rootpath/modules/$tad_search_dirname/templates/op_`$now_op`.tpl"}>
    <{/if}>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(el) {
                new bootstrap.Tooltip(el);
            });
        }
    });
</script>