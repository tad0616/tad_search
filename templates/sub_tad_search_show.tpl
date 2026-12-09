<{assign var="show_result" value=true}>
<{assign var="show_note" value=""}>

<{if $is_bind|default:false && !$ok_bind_val|default:false}>
    <{assign var="show_result" value=false }>
    <{if $xoops_isuser|default:false}>
        <{assign var="show_note" value=$smarty.const._MD_TADSEARCH_INCOMPATIBLE }>
    <{else}>
        <{assign var="show_note" value=$smarty.const._MD_TADSEARCH_NEED_LOGIN}>
    <{/if}>
<{/if}>

<{if $is_search|default:false && empty($key_value)}>
    <{assign var="show_result" value=false }>
    <{assign var="show_note" value=$smarty.const._MD_TADSEARCH_NEED_KEY_IN}>
<{/if}>
<{if ($session_tad_search_adm|default:false && $show_tools|default:false) || (!($smarty.session.single_mode|default:false) && !($from_block|default:false))}>
    <div class="row">
        <div class="col-lg-6">
            <h2 class="my">
                <a href="<{$xoops_url}>/modules/<{$tad_search_dirname|default:''}>/index.php?id=<{$id|default:''}>" data-bs-toggle="tooltip" title="<{$uid_name|default:''}> last published in <{$update_date|default:''}>" class="my"><{$title|default:''}></a>
            </h2>
        </div>
        <div class="col-lg-6 text-end">
            <{if $session_tad_search_adm|default:false && $show_tools|default:false}>
                <button type="button" onclick="tad_search_destroy_func(<{$id|default:0}>);" class="btn btn-sm btn-danger" data-bs-toggle="tooltip" title="<{$smarty.const._TAD_DEL}>" aria-label="<{$smarty.const._TAD_DEL}> <{$title|default:''}>"><i class="fa fa-times" aria-hidden="true"></i></button>
                <a href="<{$xoops_url}>/modules/<{$tad_search_dirname|default:''}>/index.php?op=tad_search_create&amp;id=<{$id|default:''}>" class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="<{$smarty.const._TAD_EDIT}>"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
                <{if $session_tad_search_adm|default:false && ($smarty.session.single_mode|default:0)==0}>
                <a href="<{$xoops_url}>/modules/<{$tad_search_dirname|default:''}>/index.php?op=tad_search_add" class="btn btn-sm btn-primary" data-bs-toggle="tooltip" title="<{$smarty.const._TAD_ADD}>"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._TAD_ADD}></a>
                <{/if}>
                <a href="<{$xoops_url}>/modules/<{$tad_search_dirname|default:''}>/excel_export.php?id=<{$id|default:''}>" class="btn btn-sm btn-success" data-bs-toggle="tooltip" title="<{$smarty.const._MD_TADSEARCH_EXPORT_EXCEL}>"><i class="fa fa-file-excel" aria-hidden="true"></i> <{$smarty.const._MD_TADSEARCH_EXPORT_EXCEL}></a>
            <{/if}>

            <{if !($smarty.session.single_mode|default:false) && !($from_block|default:false) }>
                <a href="<{$xoops_url}>/modules/<{$tad_search_dirname|default:''}>/" class="btn btn-sm btn-info" data-bs-toggle="tooltip" title="<{$smarty.const._TAD_TO_MOD}>"><i class="fa fa-home" aria-hidden="true"></i> <{$smarty.const._TAD_TO_MOD}></a>
            <{/if}>
        </div>
    </div>
<{else}>
    <h2 class="my">
        <a href="<{$xoops_url}>/modules/<{$tad_search_dirname|default:''}>/index.php?id=<{$id|default:''}>" data-bs-toggle="tooltip" title="<{$uid_name|default:''}> last published in <{$update_date|default:''}>" class="my"><{$title|default:''}></a>
    </h2>
<{/if}>


<{if $can_view|default:false}>
    <{if $content|default:false}>
        <div class="my-border">
            <{$content|default:''}>
        </div>
    <{/if}>

    <{if $show_tools|default:false}>
        <{if $can_view|default:false}>
            <span class="mx-2 my-2"><i class="fa fa-magnifying-glass" aria-hidden="true"></i> <{$smarty.const._MD_TADSEARCH_CAN_VIEW}></span>
        <{/if}>

        <{if $can_add|default:false}>
            <span class="mx-2 my-2"><i class="fa fa-square-plus" aria-hidden="true"></i> <{$smarty.const._MD_TADSEARCH_CAN_ADD}></span>
        <{/if}>

        <{if $can_modify|default:false}>
            <span class="mx-2 my-2"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._MD_TADSEARCH_CAN_MODIFY}></span>
        <{/if}>

        <{if $can_del|default:false}>
            <span class="mx-2 my-2"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._MD_TADSEARCH_CAN_DEL}></span>
        <{/if}>
    <{/if}>


    <{if $show_note|default:false}>

        <{if $can_modify|default:false && $show_tools|default:false}>
            <{if (isset($smarty.get.mode) && $smarty.get.mode=="edit")}>
                <a href="<{$xoops_url}>/modules/<{$tad_search_dirname|default:''}>/index.php?id=<{$id|default:''}>" class="btn btn-success btn-sm my-2"><i class="fa fa-eye" aria-hidden="true"></i> <{$smarty.const._MD_TADSEARCH_VIEW_MODE}></a>
            <{else}>
                <a href="<{$xoops_url}>/modules/<{$tad_search_dirname|default:''}>/index.php?id=<{$id|default:''}>&amp;mode=edit" class="btn btn-warning btn-sm my-2"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._MD_TADSEARCH_MODIFY_MODE}></a>
            <{/if}>
        <{/if}>

        <div class="alert alert-warning p-3">
            <h3 class="m-0"><{$show_note|default:''}></h3>
        </div>
    <{/if}>

    <{if $is_search|default:false}>
        <form action="<{$xoops_url}>/modules/<{$tad_search_dirname|default:''}>/index.php" method="post" id="searchForm<{$id|default:''}>">
            <div class="row">
                <{foreach from=$search_form|default:[] key=key item=col_form name=search_form}>
                    <div class="col-md-auto my-1">
                        <div class="input-group" data-bs-toggle="tooltip" title="<{$col_form.placeholder|default:''|escape:'html'}>">
                            <label class="input-group-text" for="key_value_<{$id|default:0}>_<{$key|default:''}>" style="background-color: <{$col_form.color|default:''}>;"><{$col_form.title|default:''|escape:'html'}></label>
                            <input type="text" id="key_value_<{$id|default:0}>_<{$key|default:''}>" name="key_value[<{$key|default:''}>]" class="form-control <{$col_form.require|default:''}>" placeholder="<{$col_form.placeholder|default:''|escape:'html'}>" value="<{$key_value.$key|default:''|escape:'html'}>">
                        </div>
                    </div>
                <{/foreach}>
                <div class="col-md-auto my-1">
                    <div class="input-group">
                        <input type="hidden" name="id" value="<{$id|default:''}>">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-magnifying-glass" aria-hidden="true"></i> <{$smarty.const._TAD_SEARCH}>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    <{/if}>

    <{if $show_result || (($can_modify|default:false || $can_add|default:false || !empty($my_row)) && $show_tools|default:false && (isset($smarty.get.mode) && $smarty.get.mode=="edit"))}>
        <{$BootstrapTable|default:''}>
        <{if ($can_modify|default:false || $can_add|default:false || !empty($my_row)) && $show_tools|default:false && (isset($smarty.get.mode) && $smarty.get.mode=="edit")}>
            <{$Bootstrap3EditableCode|default:''}>
        <{/if}>

        <{if ($can_del|default:false || $can_add|default:false || !empty($my_row)) && $show_tools|default:false && (isset($smarty.get.mode) && $smarty.get.mode=="edit")}>
            <button type="button" id="del_button" class="btn btn-danger btn-sm my-2"><i class="fa fa-times" aria-hidden="true"></i> <{$smarty.const._MD_TADSEARCH_DEL_DATA}></button>
        <{/if}>

        <{if $can_add|default:false && $show_tools|default:false && (isset($smarty.get.mode) && $smarty.get.mode=="edit")}>
            <button type="button" id="add_button" class="btn btn-primary btn-sm my-2"><i class="fa fa-square-plus" aria-hidden="true"></i> <{$smarty.const._MD_TADSEARCH_ADD_DATA}></button>
        <{/if}>

        <{if $can_modify|default:false && $show_tools|default:false}>
            <{if (isset($smarty.get.mode) && $smarty.get.mode=="edit")}>
                <a href="<{$xoops_url}>/modules/<{$tad_search_dirname|default:''}>/index.php?id=<{$id|default:''}>" class="btn btn-success btn-sm my-2"><i class="fa fa-eye" aria-hidden="true"></i> <{$smarty.const._MD_TADSEARCH_VIEW_MODE}></a>
            <{else}>
                <a href="<{$xoops_url}>/modules/<{$tad_search_dirname|default:''}>/index.php?id=<{$id|default:''}>&amp;mode=edit" class="btn btn-warning btn-sm my-2"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._MD_TADSEARCH_MODIFY_MODE}></a>
            <{/if}>
        <{/if}>

        <table id="<{$table_id|default:''}>" aria-label="<{$title|default:''|escape:'html'}>" <{if ($can_modify|default:false || $can_add|default:false || !empty($my_row)) && $show_tools|default:false && (isset($smarty.get.mode) && $smarty.get.mode=="edit")}> data-editable-emptytext="<{$smarty.const._MD_TADSEARCH_EMPTY}>" data-editable-url="ajax.php" data-editable-params="{op:'update_value', id:'<{$id|default:0}>', XOOPS_TOKEN_REQUEST:'<{$ajax_token|default:''|escape:'html'}>'}"<{/if}>>
        </table>

        <script>
            let data<{$table_id|default:''}> = <{$json|default:'[]'}>;

            let $table<{$table_id|default:''}> = $('#<{$table_id|default:''}>');
            const myData<{$table_id|default:''}> = <{$my_row_json|default:'[]'}>;
            const ajaxToken<{$table_id|default:''}> = '<{$ajax_token|default:''|escape:'javascript'}>';

            $(function() {
                $table<{$table_id|default:''}>.bootstrapTable({
                    idField: 'pkid',
                    toggle: 'table',
                    pagination: true,
                    pageSize: 10,
                    pageList: "[5, 10, 25, 50, 100, 200, All]",
                    multipleSelectRow: true,
                    clickToSelect: true,
                    mobileResponsive: true,
                    checkOnInit: true,
                    <{if $show_search_box|default:false}>search: true,
                    <{if !($can_modify|default:false) && empty($my_row)}>searchHighlight: true,<{/if}>
                    <{else}>search: false,<{/if}>
                    title: '<{$title|default:''|escape:'javascript'}>',
                    <{if $filter_col|default:false}>
                        filterControl: true,
                    <{/if}>
                    control: true,
                    hideColumn:'pkid',
                    columns: [
                        <{if ($can_del|default:false || $can_add|default:false) && $show_tools|default:false && (isset($smarty.get.mode) && $smarty.get.mode=="edit")}>
                        {
                            field: 'state',
                            title: '',
                            checkbox: true<{if !($can_del|default:false)}>,
                            formatter:function(value, row, index) {
                                if (myData<{$table_id|default:''}>.includes(row.pkid)) {
                                    return {disabled:false};
                                }
                                return {disabled: true};
                            }<{/if}>
                        },
                        <{/if}>
                        {
                            field: 'pkid',
                            title: '<{$smarty.const._MD_TADSEARCH_ID}>',
                            visible: false,
                            sortable: true,
                            editable: false,
                        },

                        <{foreach from=$heads|default:[] key=k item=head}>
                            {
                                field: '<{$k|default:''|escape:'javascript'}>',
                                title: '<{$head|default:''|escape:'javascript'}>',
                                <{if ($hide_col.$k|default:0)!=1}>
                                visible: true,
                                <{else}>
                                visible: false,
                                <{/if}>
                                <{if ($filter_col.$k|default:0)==1}>
                                    filterControl: 'select',
                                <{/if}>
                                <{if ($can_modify|default:false || $can_add|default:false || !empty($my_row)) && $show_tools|default:false && (isset($smarty.get.mode) && $smarty.get.mode=="edit")}>
                                editable: {
                                    type: 'text'<{if !($can_modify|default:false)}>,
                                    noEditFormatter: function(value, row, index) {
                                        if (myData<{$table_id|default:''}>.includes(row.pkid)) {
                                            return false;
                                        }
                                        if (value ===''){
                                            return ' ';
                                        }
                                        return value;
                                    }<{/if}>
                                },
                                <{/if}>
                                sortable: true
                            },
                        <{/foreach}>
                        ],
                    data: data<{$table_id|default:''}>
                });
            });


            <{if ($can_add|default:false || !empty($my_row)) && $show_tools|default:false && (isset($smarty.get.mode) && $smarty.get.mode=="edit")}>
                <{assign var="newID" value=($total|default:0)+10}>

                $('#add_button').click(function () {
                    $.post("ajax.php",{op:'add_data', id: <{$id|default:0}>, XOOPS_TOKEN_REQUEST: ajaxToken<{$table_id|default:''}>},function(pkid){
                        $table<{$table_id|default:''}>.bootstrapTable('insertRow', {
                            index: 0,
                            row: {
                                'state':'',
                                'pkid': pkid,
                                <{foreach from=$heads|default:[] key=k item=head name=head_col}>
                                    <{if ($hide_col.$k|default:0)!=1}>
                                        '<{$k|default:''|escape:'javascript'}>':'<{$smarty.const._MD_TADSEARCH_FILL}><{$head|default:''|escape:'javascript'}>'<{if !$smarty.foreach.head_col.last}>,<{/if}>
                                    <{/if}>
                                <{/foreach}>
                            }
                        });
                        // 重新載入頁面
                        window.location.reload();
                    });
                });

            <{/if}>

            <{if ($can_del|default:false || $can_add|default:false || !empty($my_row)) && $show_tools|default:false}>
                $('#del_button').click(function () {
                    let ids = $.map($table<{$table_id|default:''}>.bootstrapTable('getSelections'), function (row) {
                        <{if $can_del|default:false}>
                            return row.pkid;
                        <{else}>
                            if (myData<{$table_id|default:''}>.includes(row.pkid)) {
                                return row.pkid;
                            }
                        <{/if}>
                    });

                    $.post("ajax.php",{op:'del_data', id: <{$id|default:0}>, ids: ids, XOOPS_TOKEN_REQUEST: ajaxToken<{$table_id|default:''}>},function(){
                        $table<{$table_id|default:''}>.bootstrapTable('remove', {
                            field: 'pkid',
                            values: ids
                        });

                        // 重新載入頁面
                        window.location.reload();
                    });
                });
            <{/if}>
        </script>

        <{if $is_bind|default:false && $ok_bind_val|default:false}>
            <span class="badge bg-warning text-dark" style="font-size: 1rem; font-weight: normal;"><{$smarty.const._MD_TADSEARCH_BOUND_TO}><{$ok_bind_val|default:''|escape:'html'}></span>
        <{/if}>

    <{/if}>
<{else}>

    <div class="alert alert-warning">
        <h2><{$smarty.const._MD_TADSEARCH_CAN_NOT_VIEW}></h2>
    </div>
    <{$can_view|default:''}>
<{/if}>