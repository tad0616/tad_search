<{if $all_tad_search|default:false}>
    <div class="table-responsive mt-4">
        <table class="table table-hover align-middle tad-search-table">
            <caption class="visually-hidden"><{$smarty.const._MD_TADSEARCH_INDEX}></caption>
            <thead>
                <tr>
                    <th scope="col"><{$smarty.const._MD_TADSEARCH_TITLE}></th>
                    <th scope="col" class="text-center"><{$smarty.const._MD_TADSEARCH_COLUMNS}></th>
                    <th scope="col" class="text-center"><{$smarty.const._MD_TADSEARCH_UID}></th>
                    <th scope="col" class="text-center"><{$smarty.const._MD_TADSEARCH_UPDATE_DATE}></th>
                    <{if $session_tad_search_adm|default:false}>
                        <th scope="col" class="text-center"><{$smarty.const._TAD_FUNCTION}></th>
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
                            <a href="<{$xoops_url}>/modules/<{$tad_search_dirname|default:''}>/index.php?id=<{$data.id}>"><{$data.title}></a>
                        </td>
                        <td class="text-center">
                            <{$smarty.const._MD_TADSEARCH_NUMBER_OF_COLUMNS}><{$data.columns_count|default:0}>
                        </td>
                        <td class="text-center">
                            <a href="<{$xoops_url}>/userinfo.php?uid=<{$data.uid}>"><{$data.uid_name}></a>
                        </td>
                        <td class="text-center">
                            <{$data.update_date}>
                        </td>
                        <{if $session_tad_search_adm|default:false}>
                            <td class="text-center text-nowrap">
                                <button type="button" onclick="tad_search_destroy_func(<{$data.id}>);" class="btn btn-sm btn-danger" title="<{$smarty.const._TAD_DEL}>" aria-label="<{$smarty.const._TAD_DEL}> <{$data.title}>"><i class="fa fa-trash" aria-hidden="true"></i></button>
                                <a href="<{$xoops_url}>/modules/<{$tad_search_dirname|default:''}>/index.php?op=tad_search_create&amp;id=<{$data.id}>" class="btn btn-sm btn-warning" title="<{$smarty.const._TAD_EDIT}>" aria-label="<{$smarty.const._TAD_EDIT}> <{$data.title}>"><i class="fa fa-pencil" aria-hidden="true"></i></a>
                            </td>
                        <{/if}>
                    </tr>
                <{/foreach}>
            </tbody>
        </table>
    </div>

    <{if $session_tad_search_adm|default:false && ($smarty.session.single_mode|default:0)==0}>
        <div class="text-end my-3">
            <a href="<{$xoops_url}>/modules/<{$tad_search_dirname|default:''}>/index.php?op=tad_search_add" class="btn btn-info">
                <i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._TAD_ADD}>
            </a>
        </div>
    <{/if}>

    <div class="bar"><{$bar|default:''}></div>

<{else}>
    <div class="alert alert-warning text-center">
        <{if $session_tad_search_adm|default:false && ($smarty.session.single_mode|default:0)==0}>
            <a href="<{$xoops_url}>/modules/<{$tad_search_dirname|default:''}>/index.php?op=tad_search_add" class="btn btn-info">
                <i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._TAD_ADD}>
            </a>
        <{else}>
            <h3><{$smarty.const._TAD_EMPTY}></h3>
        <{/if}>
    </div>
<{/if}>
