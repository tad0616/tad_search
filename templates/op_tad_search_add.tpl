<div class="ts-header mt-3">
    <h2 class="ts-title">
        <i class="fa fa-file-excel" aria-hidden="true"></i>
        <{$smarty.const._MD_TADSEARCH_IMPORT_AND_ADD}>
    </h2>
    <div class="ts-actions">
        <a href="<{$xoops_url}>/modules/<{$tad_search_dirname|default:''}>/index.php" class="btn btn-outline-dark">
            <i class="fa fa-home" aria-hidden="true"></i> <{$smarty.const._TAD_TO_MOD}>
        </a>
    </div>
</div>

<{if !($has_tad_base|default:false)}>
    <div class="alert alert-danger" id="tad-base-alert" role="alert">
        <{$smarty.const._MD_TADSEARCH_NEED_TAD_BASE}>
    </div>
<{/if}>

<div class="ts-panel">
    <form action="index.php" method="post" enctype="multipart/form-data">
        <{$token_form|default:''}>
        <label for="excel_file" class="form-label"><{$smarty.const._MD_TADSEARCH_IMPORT_XLSX}></label>
        <div class="input-group">
            <input type="file" name="excel_file" id="excel_file" accept=".xlsx" class="form-control">
            <input type="hidden" name="op" value="tad_search_import">
            <input type="hidden" name="mode" value="store">
            <{if !($has_tad_base|default:false)}>
                <span class="d-inline-block" title="<{$smarty.const._MD_TADSEARCH_NEED_TAD_BASE}>">
                    <button type="submit" class="btn btn-primary" disabled aria-describedby="tad-base-alert"><{$smarty.const._MD_TADSEARCH_IMPORT_XLSX}></button>
                </span>
            <{else}>
                <button type="submit" class="btn btn-primary"><i class="fa fa-upload" aria-hidden="true"></i> <{$smarty.const._MD_TADSEARCH_IMPORT_XLSX}></button>
            <{/if}>
        </div>
        <{if !($has_tad_base|default:false)}>
            <p class="ts-hint mb-0"><{$smarty.const._MD_TADSEARCH_NEED_TAD_BASE}></p>
        <{/if}>
    </form>
</div>

<div class="ts-panel">
    <ol class="ts-note-list">
        <{$smarty.const._MD_TADSEARCH_IMPORT_NOTE}>
    </ol>
</div>