<div class="ts-header mt-3">
    <div>
        <h2 class="ts-title">
            <i class="fa fa-magnifying-glass" aria-hidden="true"></i>
            <{$smarty.const._MD_TADSEARCH_INDEX}>
            <{if $item_count|default:0}>
                <span class="ts-count-badge"><{$total|default:$item_count}></span>
            <{/if}>
        </h2>
    </div>
    <{if $session_tad_search_adm|default:false && ($smarty.session.single_mode|default:0)==0}>
        <div class="ts-actions">
            <a href="<{$xoops_url}>/modules/<{$tad_search_dirname|default:''}>/index.php?op=tad_search_add" class="btn btn-primary">
                <i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._TAD_ADD}>
            </a>
        </div>
    <{/if}>
</div>

<{if $all_tad_search|default:false}>
    <{$BootstrapTable_index|default:''}>
    <div class="table-responsive">
        <table
            class="table table-hover align-middle tad-search-table"
            data-toggle="table"
            data-pagination="true"
            data-page-size="20"
            data-page-list="[10, 20, 50, 100, All]"
            data-search="true"
            data-mobile-responsive="true"
            data-sticky-header="true"
        >
            <caption class="visually-hidden"><{$smarty.const._MD_TADSEARCH_INDEX}></caption>
            <thead>
                <tr>
                    <th scope="col" data-sortable="true"><{$smarty.const._MD_TADSEARCH_TITLE}></th>
                    <th scope="col" data-sortable="true" data-align="center"><{$smarty.const._MD_TADSEARCH_COLUMNS}></th>
                    <th scope="col" data-sortable="true" data-align="center"><{$smarty.const._MD_TADSEARCH_UID}></th>
                    <th scope="col" data-sortable="true" data-align="center"><{$smarty.const._MD_TADSEARCH_UPDATE_DATE}></th>
                    <{if $session_tad_search_adm|default:false}>
                        <th scope="col" data-sortable="false" data-align="center"><{$smarty.const._TAD_FUNCTION}></th>
                    <{/if}>
                </tr>
            </thead>
            <tbody>
                <{foreach from=$all_tad_search key=k item=data name=all_tad_search}>
                    <tr id="tr_<{$data.id}>">
                        <td>
                            <{if $data.enable == '1'}>
                                <img src="<{$xoops_url}>/modules/<{$tad_search_dirname|default:''}>/images/yes.gif" alt="<{$smarty.const._YES}>" title="<{$smarty.const._TAD_ENABLE}>">
                            <{else}>
                                <img src="<{$xoops_url}>/modules/<{$tad_search_dirname|default:''}>/images/no.gif" alt="<{$smarty.const._NO}>" title="<{$smarty.const._TAD_UNABLE}>">
                            <{/if}>
                            <a href="<{$xoops_url}>/modules/<{$tad_search_dirname|default:''}>/index.php?id=<{$data.id}>" class="fw-semibold"><{$data.title}></a>
                        </td>
                        <td>
                            <{$smarty.const._MD_TADSEARCH_NUMBER_OF_COLUMNS}><{$data.columns_count|default:0}>
                        </td>
                        <td>
                            <a href="<{$xoops_url}>/userinfo.php?uid=<{$data.uid}>"><{$data.uid_name}></a>
                        </td>
                        <td>
                            <{$data.update_date}>
                        </td>
                        <{if $session_tad_search_adm|default:false}>
                            <td class="text-nowrap">
                                <div class="d-inline-flex gap-2">
                                    <a href="<{$xoops_url}>/modules/<{$tad_search_dirname|default:''}>/index.php?op=tad_search_create&amp;id=<{$data.id}>" class="btn btn-sm btn-warning" title="<{$smarty.const._TAD_EDIT}>" aria-label="<{$smarty.const._TAD_EDIT}> <{$data.title}>"><i class="fa fa-pencil" aria-hidden="true"></i></a>
                                    <button type="button" onclick="tad_search_destroy_func(<{$data.id}>);" class="btn btn-sm btn-danger" title="<{$smarty.const._TAD_DEL}>" aria-label="<{$smarty.const._TAD_DEL}> <{$data.title}>"><i class="fa fa-trash" aria-hidden="true"></i></button>
                                </div>
                            </td>
                        <{/if}>
                    </tr>
                <{/foreach}>
            </tbody>
        </table>
    </div>

    <{if $bar|default:false}>
        <div class="bar"><{$bar}></div>
    <{/if}>

<{else}>
    <div class="ts-panel text-center py-4">
        <p class="fs-5 mb-3"><{$smarty.const._TAD_EMPTY}></p>
        <{if $session_tad_search_adm|default:false && ($smarty.session.single_mode|default:0)==0}>
            <a href="<{$xoops_url}>/modules/<{$tad_search_dirname|default:''}>/index.php?op=tad_search_add" class="btn btn-primary">
                <i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._TAD_ADD}>
            </a>
        <{/if}>
    </div>
<{/if}>
