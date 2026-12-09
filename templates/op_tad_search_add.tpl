<h2 class="my"><{$smarty.const._MD_TADSEARCH_IMPORT_AND_ADD}></h2>

<{if !($has_tad_base|default:false)}>
    <div class="alert alert-danger" role="alert">
        <{$smarty.const._MD_TADSEARCH_NEED_TAD_BASE}>
    </div>
<{/if}>

<form action="index.php" method="post" class="my-4" enctype="multipart/form-data">
    <{$token_form|default:''}>
    <label for="excel_file" class="visually-hidden"><{$smarty.const._MD_TADSEARCH_IMPORT_XLSX}></label>
    <div class="input-group">
        <input type="file" name="excel_file" id="excel_file" accept=".xlsx" class="form-control">
        <input type="hidden" name="op" value="tad_search_import">
        <input type="hidden" name="mode" value="store">
        <button type="submit" class="btn btn-primary" <{if !($has_tad_base|default:false)}>disabled<{/if}>><{$smarty.const._MD_TADSEARCH_IMPORT_XLSX}></button>
    </div>
</form>

<div class="alert alert-info">
    <ol class="m-0">
        <{$smarty.const._MD_TADSEARCH_IMPORT_NOTE}>
    </ol>
</div>