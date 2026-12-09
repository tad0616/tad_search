<div class="ts-header mt-3">
    <h2 class="ts-title">
        <i class="fa fa-sliders" aria-hidden="true"></i>
        <{$title|default:$smarty.const._MD_TADSEARCH_COLUMN_SETUP}>
    </h2>
    <div class="ts-actions">
        <a href="<{$xoops_url}>/modules/<{$tad_search_dirname|default:''}>/index.php?id=<{$id|default:''}>" class="btn btn-outline-dark">
            <i class="fa fa-arrow-left" aria-hidden="true"></i> <{$smarty.const._MD_TADSEARCH_VIEW_MODE}>
        </a>
    </div>
</div>

<form action="<{$smarty.server.PHP_SELF|escape:'html'}>" method="post" id="myForm" enctype="multipart/form-data">

    <div class="ts-panel">
        <div class="row g-3 align-items-center mb-3">
            <div class="col-md-8">
                <label for="title" class="form-label"><{$smarty.const._MD_TADSEARCH_TITLE}></label>
                <input type="text" name="title" id="title" class="form-control validate[required]" value="<{$title|default:''}>" placeholder="<{$smarty.const._MD_TADSEARCH_TITLE}>">
            </div>

            <!--是否啟用-->
            <div class="col-md-4">
                <div class="form-label d-block"><{$smarty.const._MD_TADSEARCH_ENABLE}></div>
                <div class="form-check form-check-inline">
                    <input type="radio" name="enable" id="enable_1" class="form-check-input" value="1" <{if ($enable|default:'1') == "1"}>checked="checked"<{/if}>>
                    <label class="form-check-label" for="enable_1">
                        <{$smarty.const._TAD_ENABLE}>
                    </label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" name="enable" id="enable_0" class="form-check-input" value="0" <{if ($enable|default:'1') == "0"}>checked="checked"<{/if}>>
                    <label class="form-check-label" for="enable_0">
                        <{$smarty.const._TAD_UNABLE}>
                    </label>
                </div>
            </div>
        </div>

        <!--說明-->
        <div>
            <div class="form-label"><{$smarty.const._MD_TADSEARCH_CONTENT}></div>
            <{$content_editor|default:''}>
        </div>
    </div>

    <div class="mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle tad-search-table">
                    <caption class="visually-hidden"><{$smarty.const._MD_TADSEARCH_COLUMN_SETUP}></caption>
                    <thead>
                        <tr>
                            <th scope="col"><{$smarty.const._MD_TADSEARCH_COL}></th>
                            <th scope="col" class="text-center">
                                <{$smarty.const._MD_TADSEARCH_IS_HIDE}>
                                <{include file="$xoops_rootpath/modules/$tad_search_dirname/templates/sub_tip.tpl" color="success" tip=$smarty.const._MD_TADSEARCH_IS_HIDE_NOTE}>
                            </th>
                            <th scope="col" class="text-center">
                                <{$smarty.const._MD_TADSEARCH_IS_FILTER}>
                                <{include file="$xoops_rootpath/modules/$tad_search_dirname/templates/sub_tip.tpl" color="success" tip=$smarty.const._MD_TADSEARCH_IS_FILTER_NOTE}>
                            </th>
                            <th scope="col" class="text-center">
                                <{$smarty.const._MD_TADSEARCH_SEARCH_BY_THIS}>
                                <{include file="$xoops_rootpath/modules/$tad_search_dirname/templates/sub_tip.tpl" color="success" tip=$smarty.const._MD_TADSEARCH_SEARCH_BY_THIS_NOTE}>
                            </th>
                            <th scope="col" class="text-center">
                                <{$smarty.const._MD_TADSEARCH_GROUPS}>
                                <{include file="$xoops_rootpath/modules/$tad_search_dirname/templates/sub_tip.tpl" color="success" tip=$smarty.const._MD_TADSEARCH_GROUPS_NOTE}>
                            </th>
                            <th scope="col" class="text-center">
                                <{$smarty.const._MD_TADSEARCH_FORMAT}>
                                <{include file="$xoops_rootpath/modules/$tad_search_dirname/templates/sub_tip.tpl" color="success" tip=$smarty.const._MD_TADSEARCH_FORMAT_NOTE}>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <{foreach from=$columns_arr|default:[] key=col_title item=column}>
                            <tr>
                                <th scope="row">
                                    <input type="text" name="columns_rename[<{$col_title|default:''|escape:'html'}>]" value="<{$col_title|default:''|escape:'html'}>" class="form-control" aria-label="<{$smarty.const._MD_TADSEARCH_COL}> <{$col_title|default:''|escape:'html'}>">
                                </th>
                                <td class="text-center">
                                    <div class="form-check form-check-inline">
                                        <label class="form-check-label">
                                            <input class="form-check-input" type="checkbox" name="columns[<{$col_title|default:''|escape:'html'}>][hide]" value="1" <{if ($column.hide|default:0)==1}>checked<{/if}>> <{$smarty.const._MD_TADSEARCH_HIDE}>
                                        </label>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="form-check form-check-inline">
                                        <label class="form-check-label">
                                            <input class="form-check-input" type="checkbox" name="columns[<{$col_title|default:''|escape:'html'}>][filter]" value="1" <{if ($column.filter|default:0)==1}>checked<{/if}>> <{$smarty.const._MD_TADSEARCH_FILTER}>
                                        </label>
                                    </div>
                                </td>
                                <td>
                                    <select name="columns[<{$col_title|default:''|escape:'html'}>][search]" class="form-select" aria-label="<{$col_title|default:''|escape:'html'}> <{$smarty.const._MD_TADSEARCH_SEARCH_BY_THIS}>">
                                        <option value="" <{if ($column.search|default:'') == ''}>selected<{/if}>></option>
                                        <option value="and same" <{if ($column.search|default:'') == 'and same'}>selected<{/if}>><{$smarty.const._MD_TADSEARCH_AND_SAME}></option>
                                        <option value="or same" <{if ($column.search|default:'') == 'or same'}>selected<{/if}>><{$smarty.const._MD_TADSEARCH_OR_SAME}></option>
                                        <option value="and like" <{if ($column.search|default:'') == 'and like'}>selected<{/if}>><{$smarty.const._MD_TADSEARCH_AND_LIKE}></option>
                                        <option value="or like" <{if ($column.search|default:'') == 'or like'}>selected<{/if}>><{$smarty.const._MD_TADSEARCH_OR_LIKE}></option>
                                        <option value="bind email" <{if ($column.search|default:'') == 'bind email'}>selected<{/if}>><{$smarty.const._MD_TADSEARCH_BIND_EMAIL}></option>
                                        <option value="bind name" <{if ($column.search|default:'') == 'bind name'}>selected<{/if}>><{$smarty.const._MD_TADSEARCH_BIND_NAME}></option>
                                        <option value="bind schoolcode" <{if ($column.search|default:'') == 'bind schoolcode'}>selected<{/if}>><{$smarty.const._MD_TADSEARCH_BIND_SCHOOLCODE}></option>
                                    </select>
                                </td>
                                <td>
                                    <{$group_form.$col_title|default:''}>
                                </td>
                                <td>
                                    <select name="columns[<{$col_title|default:''|escape:'html'}>][type]" class="form-select" aria-label="<{$col_title|default:''|escape:'html'}> <{$smarty.const._MD_TADSEARCH_FORMAT}>">
                                        <option value="" <{if ($column.type|default:'') == ''}>selected<{/if}>></option>
                                        <option value="<{$smarty.const._MD_TADSEARCH_DATE}>" <{if ($column.type|default:'') == $smarty.const._MD_TADSEARCH_DATE}>selected<{/if}>><{$smarty.const._MD_TADSEARCH_DATE}></option>
                                        <option value="<{$smarty.const._MD_TADSEARCH_DATETIME}>" <{if ($column.type|default:'') == $smarty.const._MD_TADSEARCH_DATETIME}>selected<{/if}>><{$smarty.const._MD_TADSEARCH_DATETIME}></option>
                                        <option value="<{$smarty.const._MD_TADSEARCH_PHONE}>" <{if ($column.type|default:'') == $smarty.const._MD_TADSEARCH_PHONE}>selected<{/if}>><{$smarty.const._MD_TADSEARCH_PHONE}></option>
                                        <option value="<{$smarty.const._MD_TADSEARCH_TEXT}>" <{if ($column.type|default:'') == $smarty.const._MD_TADSEARCH_TEXT}>selected<{/if}>><{$smarty.const._MD_TADSEARCH_TEXT}></option>
                                        <option value="<{$smarty.const._MD_TADSEARCH_NAME}>" <{if ($column.type|default:'') == $smarty.const._MD_TADSEARCH_NAME}>selected<{/if}>><{$smarty.const._MD_TADSEARCH_NAME}></option>
                                    </select>
                                </td>
                            </tr>
                        <{/foreach}>
                    </tbody>
            </table>
        </div>
    </div>

    <div class="ts-panel">
        <div class="row g-3">
        <div class="col-md-auto">
            <div class="input-group mb-1">
                <label class="input-group-text" for="show_search_box"><{$smarty.const._MD_TADSEARCH_DISPLAY_SEARCHBOX}></label>
                <select name="TDC[show_search_box]" id="show_search_box" class="form-select">
                    <option value="1" <{if ($show_search_box|default:'1') != '0'}>selected<{/if}>><{$smarty.const._YES}></option>
                    <option value="0" <{if ($show_search_box|default:'1') == '0'}>selected<{/if}>><{$smarty.const._NO}></option>
                </select>
            </div>

            <div class="input-group mb-1">
                <label class="input-group-text" for="show_pkid"><{$smarty.const._MD_TADSEARCH_DISPLAY_PKID}></label>
                <select name="TDC[show_pkid]" id="show_pkid" class="form-select">
                    <option value="1" <{if ($show_pkid|default:'1') != '0'}>selected<{/if}>><{$smarty.const._YES}></option>
                    <option value="0" <{if ($show_pkid|default:'1') == '0'}>selected<{/if}>><{$smarty.const._NO}></option>
                </select>
            </div>

            <div class="input-group mb-1">
                <label class="input-group-text" for="url_mode"><{$smarty.const._MD_TADSEARCH_URL_MODE}></label>
                <select name="TDC[url_mode]" id="url_mode" class="form-select">
                    <option value="full" <{if ($url_mode|default:'full') != 'short'}>selected<{/if}>><{$smarty.const._MD_TADSEARCH_URL_FULL}></option>
                    <option value="short" <{if ($url_mode|default:'full') == 'short'}>selected<{/if}>><{$smarty.const._MD_TADSEARCH_URL_SHORT}></option>
                </select>
            </div>
        </div>

        <div class="col-md-auto">
            <label for="view_groups"><{$smarty.const._MD_TADSEARCH_VIEW_PERM}></label>
            <{$view_groups|default:''}>
        </div>
        <div class="col-md-auto">
            <label for="add_groups"><{$smarty.const._MD_TADSEARCH_ADD_PERM}></label>
            <{$add_groups|default:''}>
        </div>
        <div class="col-md-auto">
            <label for="modify_groups"><{$smarty.const._MD_TADSEARCH_MODIFY_PERM}></label>
            <{$modify_groups|default:''}>
        </div>
        <div class="col-md-auto">
            <label for="del_groups" class="form-label"><{$smarty.const._MD_TADSEARCH_DEL_PERM}></label>
            <{$del_groups|default:''}>
        </div>
    </div>
    </div>

    <div class="bar text-center">
        <{$token_form|default:''}>
        <input type='hidden' name="uid" value="<{$uid|default:''}>">
        <input type="hidden" name="op" value="<{$next_op|default:''}>">
        <input type="hidden" name="id" value="<{$id|default:''}>">

        <button type="submit" class="btn btn-primary"><i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}></button>
    </div>
</form>

<div class="ts-panel mt-4">
    <h3 class="ts-panel-title"><i class="fa fa-file-excel" aria-hidden="true"></i> <{$smarty.const._MD_TADSEARCH_REIMPORT}></h3>
    <{if !($has_tad_base|default:false)}>
        <div class="alert alert-danger" id="tad-base-alert" role="alert">
            <{$smarty.const._MD_TADSEARCH_NEED_TAD_BASE}>
        </div>
    <{/if}>
    <form action="index.php" method="post" class="mb-3" enctype="multipart/form-data">
        <{$token_form|default:''}>
        <fieldset class="mb-3">
            <legend class="form-label fs-6 mb-2"><{$smarty.const._MD_TADSEARCH_IMPORT_MODE}></legend>
            <div class="form-check mb-1">
                <input class="form-check-input" type="radio" name="mode" id="import_mode_replace" value="replace" checked>
                <label class="form-check-label" for="import_mode_replace"><{$smarty.const._MD_TADSEARCH_IMPORT_REPLACE}></label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="mode" id="import_mode_append" value="append">
                <label class="form-check-label" for="import_mode_append"><{$smarty.const._MD_TADSEARCH_IMPORT_APPEND}></label>
            </div>
        </fieldset>
        <label for="excel_file" class="visually-hidden"><{$smarty.const._MD_TADSEARCH_REIMPORT}></label>
        <div class="input-group">
            <input type="file" name="excel_file" id="excel_file" accept=".xlsx" class="form-control">
            <input type="hidden" name="op" value="tad_search_import">
            <input type="hidden" name="id" value="<{$id|default:''}>">
            <{if !($has_tad_base|default:false)}>
                <span class="d-inline-block" title="<{$smarty.const._MD_TADSEARCH_NEED_TAD_BASE}>">
                    <button type="submit" class="btn btn-primary" disabled aria-describedby="tad-base-alert"><{$smarty.const._MD_TADSEARCH_IMPORT}></button>
                </span>
            <{else}>
                <button type="submit" class="btn btn-primary"><i class="fa fa-upload" aria-hidden="true"></i> <{$smarty.const._MD_TADSEARCH_IMPORT}></button>
            <{/if}>
        </div>
        <{if !($has_tad_base|default:false)}>
            <p class="ts-hint mb-0"><{$smarty.const._MD_TADSEARCH_NEED_TAD_BASE}></p>
        <{/if}>
    </form>

    <ol class="ts-note-list">
        <{$smarty.const._MD_TADSEARCH_IMPORT_NOTE}>
    </ol>
</div>