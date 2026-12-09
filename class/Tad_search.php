<?php
namespace XoopsModules\Tad_search;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

use Xmf\Request;
use XoopsModules\Tadtools\Bootstrap3Editable;
use XoopsModules\Tadtools\BootstrapTable;
use XoopsModules\Tadtools\CkEditor;
use XoopsModules\Tadtools\FormValidator;
use XoopsModules\Tadtools\SweetAlert2;
use XoopsModules\Tadtools\TadDataCenter;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_search\Tools;

/**
 * Tad Search module
 *
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * @copyright  The XOOPS Project http://sourceforge.net/projects/xoops/
 * @license    http://www.fsf.org/copyleft/gpl.html GNU public license
 * @package    Tad Search
 * @since      2.5
 * @author     tad
 * @version    $Id $
 **/

class Tad_search
{
    // 過濾用變數的設定
    public static $filter_arr = [
        'int'     => ['id', 'uid', 'view_groups', 'add_groups', 'modify_groups', 'del_groups'], //數字類的欄位
        'html'    => ['content'],                                                               //含網頁語法的欄位（所見即所得的內容）
        'text'    => [],                                                                        //純大量文字欄位
        'json'    => ['columns'],                                                               //內容為 json 格式的欄位
        'pass'    => [],                                                                        //不予過濾的欄位
        'explode' => [],                                                                        //用分號隔開的欄位
    ];

    //列出所有 tad_search 資料
    public static function index($where_arr = [], $view_cols = [], $order_arr = [], $amount = '')
    {
        global $xoopsTpl, $xoopsModule;

        $mod_name = $xoopsModule->dirname();
        if ($amount) {
            list($all_tad_search, $total, $bar) = self::get_all($mod_name, $where_arr, $view_cols, $order_arr, 'read', $amount);
            $xoopsTpl->assign('bar', $bar);
            $xoopsTpl->assign('total', $total);
        } else {
            $all_tad_search = self::get_all($mod_name, $where_arr, $view_cols, $order_arr);
        }

        $xoopsTpl->assign('all_tad_search', $all_tad_search);
        $xoopsTpl->assign('item_count', is_array($all_tad_search) ? count($all_tad_search) : 0);
        $xoopsTpl->assign('BootstrapTable_index', BootstrapTable::render(false, false, true));

        //刪除確認的JS（使用 POST 與 XOOPS Token 防止 CSRF）
        $SweetAlert2 = new SweetAlert2();
        $SweetAlert2->setVar('method', 'post');
        $SweetAlert2->render('tad_search_destroy_func', $_SERVER['PHP_SELF'], [
            'op'                  => 'tad_search_destroy',
            'XOOPS_TOKEN_REQUEST' => $GLOBALS['xoopsSecurity']->createToken(),
            'id',
        ]);

    }

    //取得tad_search所有資料陣列
    public static function get_all($mod_name = '', $where_arr = [], $view_cols = [], $order_arr = [], $filter = 'read', $amount = '')
    {
        global $xoopsDB, $xoopsModule;

        $and_where = Tools::get_and_where($where_arr);

        $view_col = empty($view_cols) ? '*' : '`' . implode('`, `', $view_cols) . '`';

        $order_sql = Tools::get_order($order_arr);
        $order     = $amount ? '' : $order_sql;

        $mod_name = empty($mod_name) ? $xoopsModule->dirname() : $mod_name;

        $sql = "SELECT $view_col FROM `" . $xoopsDB->prefix($mod_name) . "`
        WHERE 1 $and_where $order";

        // Utility::getPageBar($原sql語法, 每頁顯示幾筆資料, 最多顯示幾個頁數選項);
        if ($amount) {
            $PageBar = Utility::getPageBar($sql, $amount, 10, '', '', $_SESSION['bootstrap'], 'none', $order_sql);
            $bar     = $PageBar['bar'];
            $sql     = $PageBar['sql'];
            $total   = $PageBar['total'];
        }

        $result       = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);
        $data_arr     = [];
        $uid_name_map = [];
        while ($data = $xoopsDB->fetchArray($result)) {

            //將 uid 編號轉換成使用者姓名（或帳號），同一頁快取避免重複查詢
            $row_uid = (int) ($data['uid'] ?? 0);
            if (!array_key_exists($row_uid, $uid_name_map)) {
                $uid_name_map[$row_uid] = Utility::get_name_by_uid($row_uid);
            }
            $data['uid_name'] = $uid_name_map[$row_uid];

            if ($filter) {
                foreach ($data as $key => $value) {
                    $data[$key] = Tools::filter($key, $value, 'read', self::$filter_arr);
                }
            }

            foreach (self::$filter_arr['explode'] as $item) {
                if (isset($data[$item])) {
                    $data[$item . '_arr'] = explode(';', $data[$item]);
                }
            }

            foreach (self::$filter_arr['json'] as $item) {
                if (isset($data[$item]) && is_string($data[$item])) {
                    $data[$item . '_arr'] = json_decode($data[$item], true);
                }
            }

            $data['columns_count'] = is_array($data['columns']) ? count($data['columns']) : (is_array($data['columns_arr'] ?? null) ? count($data['columns_arr']) : 0);

            $data_arr[] = $data;
        }

        if ($amount) {
            return [$data_arr, $total, $bar];
        } else {
            return $data_arr;
        }
    }

    //以流水號秀出某筆 tad_search 資料內容
    public static function show($mod_name = '', $where_arr = [], $key_value = [], $mode = "")
    {
        global $xoopsTpl, $xoopsModule, $xoopsUser;
        if (empty($where_arr)) {
            redirect_header('index.php', 3, _MD_TADSEARCH_NO_QUERY_CRITERIA);
        }
        $mod_name = empty($mod_name) ? $xoopsModule->dirname() : $mod_name;

        $modhandler  = xoops_gethandler('module');
        $xoopsModule = $modhandler->getByDirname($mod_name);

        $all = self::get($mod_name, $where_arr);

        if (empty($all)) {
            return false;
        }

        foreach ($all as $key => $value) {
            $value     = Tools::filter($key, $value, 'read', self::$filter_arr);
            $all[$key] = $value;
        }
        $id          = (int) ($all['id'] ?? 0);
        $columns_arr = is_array($all['columns_arr'] ?? null) ? $all['columns_arr'] : [];

        $TadDataCenter = new TadDataCenter($mod_name);
        $TadDataCenter->set_col('uid_row', $id);
        $uid    = $xoopsUser ? (int) $xoopsUser->uid() : 0;
        $my_row = [];
        if ($uid) {
            $my_row = explode(',', (string) $TadDataCenter->getData($uid, 0));
            // 移除空值元素
            $my_row = array_values(array_map('intval', array_filter($my_row, static function ($value) {
                return $value !== '' && $value !== '0';
            })));
            $all['my_row'] = $my_row;
        } else {
            $all['my_row'] = [];
        }
        $all['my_row_json'] = json_encode($all['my_row']);

        $can_view = false;
        if (Utility::power_chk('view', $id, $xoopsModule->mid(), true, $mod_name)) {
            $can_view = true;
        }
        $all['can_view'] = $can_view;

        $can_add = false;
        if (Utility::power_chk('add', $id, $xoopsModule->mid(), true, $mod_name)) {
            $can_add = true;
        }
        $all['can_add'] = $can_add;

        $Bootstrap3EditableCode = '';
        $can_modify             = Utility::power_chk('modify', $id, $xoopsModule->mid(), true, $mod_name);
        $xoopsTpl->assign('can_modify', $can_modify);
        if ($can_modify || !empty($my_row)) {
            $Bootstrap3Editable     = new Bootstrap3Editable();
            $Bootstrap3EditableCode = $Bootstrap3Editable->render('.editable', XOOPS_URL . "/modules/$mod_name/ajax.php");
        }

        $can_del = false;
        if (Utility::power_chk('del', $id, $xoopsModule->mid(), true, $mod_name)) {
            $can_del = true;
        }
        $all['can_del'] = $can_del;

        $xoopsTpl->assign('Bootstrap3EditableCode', $Bootstrap3EditableCode);

        //將 uid 編號轉換成使用者姓名（或帳號）
        $uid_name        = Utility::get_name_by_uid((int) ($all['uid'] ?? 0));
        $all['uid_name'] = $uid_name;

        $SweetAlert2 = new SweetAlert2();
        $SweetAlert2->setVar('method', 'post');
        $SweetAlert2->render('tad_search_destroy_func', $_SERVER['PHP_SELF'], [
            'op'                  => 'tad_search_destroy',
            'XOOPS_TOKEN_REQUEST' => $GLOBALS['xoopsSecurity']->createToken(),
            'id',
        ]);

        $BootstrapTable        = BootstrapTable::render();
        $all['BootstrapTable'] = $BootstrapTable;

        $formValidator = new FormValidator("#searchForm{$id}", true);
        $formValidator->render();

        $TadDataCenter->set_col('config', $id);
        $config = $TadDataCenter->getData();
        foreach ($config as $config_name => $config_value) {
            $all[$config_name] = $config_value[0] ?? '';
        }

        $TadDataCenter->set_col('id', $id);

        // 目前登入者群組
        $groups = $xoopsUser ? $xoopsUser->groups() : [3];

        // 第一行資料，就是標題
        $data_arr = $TadDataCenter->getData();
        $heads    = isset($data_arr[1]) && is_array($data_arr[1]) ? $data_arr[1] : [];
        unset($data_arr[1]);

        $all_ok = $name_col = $search_col = $hide_col = $filter_col = [];

        $ok_bind_val = $is_bind = $is_search = false;
        $search_form = [];
        foreach ($heads as $key => $col_title) {
            $hide_col[$key]   = isset($columns_arr[$col_title]['hide']) ? $columns_arr[$col_title]['hide'] : 0;
            $filter_col[$key] = isset($columns_arr[$col_title]['filter']) ? $columns_arr[$col_title]['filter'] : 0;
            $all_ok[$key]     = empty($columns_arr[$col_title]['groups']) || array_intersect($groups, $columns_arr[$col_title]['groups']) ? 1 : 0;
            $name_col[$key]   = (isset($columns_arr[$col_title]['type']) && $columns_arr[$col_title]['type'] == _MD_TADSEARCH_NAME) ? 1 : 0;
            if (isset($columns_arr[$col_title]['search']) && $columns_arr[$col_title]['search']) {
                $search_col[$key] = $columns_arr[$col_title]['search'];

                // 偵測有無綁定
                if (!$ok_bind_val && substr($columns_arr[$col_title]['search'], 0, 4) == 'bind') {
                    $is_bind                      = true;
                    list($data_arr, $ok_bind_val) = self::bind($columns_arr[$col_title]['search'], $key, $data_arr);
                } elseif ($columns_arr[$col_title]['search'] != '') {
                    // 偵測有搜尋界面
                    $is_search                        = true;
                    $search_form[$key]['title']       = $col_title;
                    $search_form[$key]['placeholder'] = '';
                    if (substr($columns_arr[$col_title]['search'], 0, 3) == 'and') {
                        $search_form[$key]['type']        = 'and';
                        $search_form[$key]['require']     = 'validate[required]';
                        $search_form[$key]['color']       = '#f9e0e1';
                        $search_form[$key]['placeholder'] = $mode == 'return' ? _MB_TADSEARCH_REQUIRE : _MD_TADSEARCH_REQUIRE;
                    } elseif (substr($columns_arr[$col_title]['search'], 0, 2) == 'or') {
                        $search_form[$key]['type']    = 'or';
                        $search_form[$key]['require'] = '';
                        $search_form[$key]['color']   = '#e6f4f7';
                    }
                    if (strpos($columns_arr[$col_title]['search'], 'same') !== false) {
                        $search_form[$key]['rule'] = 'same';
                        $search_form[$key]['placeholder'] .= $mode == 'return' ? sprintf(_MB_TADSEARCH_COMPLETE_VALUE, $col_title) : sprintf(_MD_TADSEARCH_COMPLETE_VALUE, $col_title);
                    } elseif (strpos($columns_arr[$col_title]['search'], 'like') !== false) {
                        $search_form[$key]['rule'] = 'like';
                        $search_form[$key]['placeholder'] .= $mode == 'return' ? sprintf(_MB_TADSEARCH_KEYWORD, $col_title) : sprintf(_MD_TADSEARCH_KEYWORD, $col_title);
                    }
                }
            }
        }

        if ($key_value) {
            foreach ($data_arr as $row => $row_data) {
                $unset = false;
                foreach ($row_data as $col => $value) {
                    if (isset($key_value[$col]) && $key_value[$col] != '' && isset($search_form[$col]['rule'])) {
                        if ($search_form[$col]['rule'] == 'same' && $value != $key_value[$col]) {
                            $unset = true;
                        } elseif ($search_form[$col]['rule'] == 'like' && strpos((string) $value, (string) $key_value[$col]) === false) {
                            $unset = true;
                        }
                    }
                }
                if ($unset) {
                    unset($data_arr[$row]);
                }
            }
        }

        krsort($data_arr, SORT_NUMERIC);

        $content_arr = [];
        $url_mode    = $all['url_mode'] ?? 'full';
        foreach ($data_arr as $key => $data) {
            $val         = [];
            $val['pkid'] = (int) $key;
            foreach ($data as $k => $v) {
                if (isset($hide_col[$k]) && $hide_col[$k] != 1) {
                    if (!empty($all_ok[$k])) {
                        $str_v = (string) ($v ?? '');
                        if (!empty($name_col[$k]) && !$xoopsUser) {
                            $len   = mb_strlen($str_v, 'UTF-8');
                            $str_v = $len >= 2
                                ? mb_substr($str_v, 0, 1, 'UTF-8') . 'O' . mb_substr($str_v, 2, null, 'UTF-8')
                                : $str_v;
                            $val[$k] = htmlspecialchars($str_v, ENT_QUOTES, 'UTF-8');
                        } elseif (preg_match('/^https?:\/\//i', $str_v)) {
                            if ((empty($my_row) || (!$can_modify && !in_array((int) $key, $my_row, true))) && $mode != 'edit') {
                                $safe_url = htmlspecialchars($str_v, ENT_QUOTES, 'UTF-8');
                                $link_txt = ($url_mode == "short") ? _MD_TADSEARCH_URL : $safe_url;
                                $val[$k]  = "<a href=\"{$safe_url}\" target=\"_blank\" rel=\"noopener noreferrer\">{$link_txt}</a>";
                            } else {
                                $val[$k] = htmlspecialchars($str_v, ENT_QUOTES, 'UTF-8');
                            }
                        } elseif (strpos($str_v, "|http") !== false && $mode != 'edit') {
                            $link_var = explode('|', $str_v, 2);
                            if (isset($link_var[1]) && preg_match('/^https?:\/\//i', $link_var[1])) {
                                $safe_url = htmlspecialchars($link_var[1], ENT_QUOTES, 'UTF-8');
                                $safe_txt = htmlspecialchars($link_var[0], ENT_QUOTES, 'UTF-8');
                                $val[$k]  = "<a href=\"{$safe_url}\" target=\"_blank\" rel=\"noopener noreferrer\">{$safe_txt}</a>";
                            } else {
                                $val[$k] = htmlspecialchars($str_v, ENT_QUOTES, 'UTF-8');
                            }
                        } else {
                            $val[$k] = htmlspecialchars($str_v, ENT_QUOTES, 'UTF-8');
                        }
                    } else {
                        $val[$k] = '<span class="text-secondary">' . _MD_TADSEARCH_NO_VIEW_PRIVILEGES . '</span>';
                    }
                }
            }
            $content_arr[] = $val;
        }

        $all['heads']       = $heads;
        $all['contents']    = $data_arr;
        $all['json']        = json_encode($content_arr, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
        $all['total']       = count($data_arr);
        $all['all_ok']      = $all_ok;
        $all['name_col']    = $name_col;
        $all['search_col']  = $search_col;
        $all['hide_col']    = $hide_col;
        $all['filter_col']  = $filter_col;
        $all['is_bind']     = $is_bind;
        $all['ok_bind_val'] = $ok_bind_val;
        $all['is_search']   = $is_search;
        $all['search_form'] = $search_form;
        $all['key_value']   = $key_value;
        $all['ajax_token']  = $GLOBALS['xoopsSecurity']->createToken();

        if ($mode == "return") {
            return $all;
        } else {
            foreach ($all as $key => $value) {
                $xoopsTpl->assign($key, $value);
            }
        }
    }

    // 綁定檢查
    public static function bind($bind_kind = '', $search_col_key = '', $data_arr = [])
    {
        global $xoopsUser;

        $func_arr['bind email']      = 'email';
        $func_arr['bind name']       = 'name';
        $func_arr['bind schoolcode'] = 'user_intrest';

        $func        = $func_arr[$bind_kind];
        $ok_bind_val = false;
        $bind_val    = $xoopsUser ? $xoopsUser->$func() : '';
        if ($bind_val) {
            foreach ($data_arr as $row => $data) {
                // if (strpos($data[$search_col_key], $bind_val) === false) {
                if ($data[$search_col_key] != $bind_val) {
                    unset($data_arr[$row]);
                } else {
                    $ok_bind_val = $bind_val;
                }
            }
        }

        return [$data_arr, $ok_bind_val];
    }

    //以流水號取得某筆 tad_search 資料
    public static function get($mod_name = '', $where_arr = [], $pass = [], $other_rule = [])
    {
        global $xoopsDB, $xoopsModule;

        if (empty($where_arr)) {
            redirect_header('index.php', 3, _MD_TADSEARCH_NO_QUERY_CRITERIA);
        }

        $and_where = Tools::get_and_where($where_arr);
        $other_sql = implode(' ', $other_rule);

        $mod_name = empty($mod_name) ? $xoopsModule->dirname() : $mod_name;

        $sql = "SELECT * FROM `" . $xoopsDB->prefix($mod_name) . "`
        WHERE 1 $and_where $other_sql";
        $result = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);
        $data   = $xoopsDB->fetchArray($result);

        foreach (self::$filter_arr['explode'] as $item) {
            if (isset($data[$item])) {
                $data[$item . '_arr'] = explode(';', $data[$item]);
            }
        }
        foreach (self::$filter_arr['json'] as $item) {
            if (isset($data[$item])) {
                $data[$item . '_arr'] = json_decode($data[$item], true);
            }
        }

        return $data;
    }

    //tad_search 編輯表單
    public static function create($id = '')
    {
        global $xoopsTpl, $xoopsUser, $xoopsModule;
        Tools::chk_is_adm('', '', __FILE__, __LINE__);
        $mod_name = $xoopsModule->dirname();

        //抓取預設值
        $tad_search = (!empty($id)) ? self::get($mod_name, ['id' => $id]) : [];

        //預設值設定
        $def['id']          = $id;
        $user_uid           = $xoopsUser ? $xoopsUser->uid() : "";
        $def['uid']         = $user_uid;
        $def['update_date'] = date("Y-m-d H:i:s");
        $def['enable']      = '1';

        if (empty($tad_search)) {
            $tad_search = $def;
        }

        foreach ($tad_search as $key => $value) {
            $value = Tools::filter($key, $value, 'edit', self::$filter_arr);
            $xoopsTpl->assign($key, $value);
        }
        $content     = (string) ($tad_search['content'] ?? '');
        $columns_arr = is_array($tad_search['columns_arr'] ?? null) ? $tad_search['columns_arr'] : [];

        $op = (!empty($id)) ? "tad_search_update" : "tad_search_store";
        $xoopsTpl->assign('next_op', $op);

        $formValidator = new FormValidator("#myForm", true);
        $formValidator->render();

        //說明
        $ck = new CkEditor($mod_name, "content", $content);
        $ck->setHeight(150);
        $editor = $ck->render();
        $xoopsTpl->assign('content_editor', $editor);

        //加入Token安全機制
        include_once XOOPS_ROOT_PATH . "/class/xoopsformloader.php";
        $token      = new \XoopsFormHiddenToken();
        $token_form = $token->render();
        $xoopsTpl->assign("token_form", $token_form);

        $group_form = [];
        foreach ($columns_arr as $col_title => $column) {
            $col_groups             = isset($column['groups']) && is_array($column['groups']) ? $column['groups'] : [];
            $SelectCheckGroup_name  = new \XoopsFormSelectGroup(_MD_TADSEARCH_SELECT_GROUPS, "columns[$col_title][groups]", true, $col_groups, 3, true);
            $group_form[$col_title] = $SelectCheckGroup_name->render();
        }
        $xoopsTpl->assign("group_form", $group_form);

        $view_groups = new \XoopsFormSelectGroup(_MD_TADSEARCH_VIEW_PERM, "view_groups", true, Utility::get_perm($id, 'view'), 3, true);
        $xoopsTpl->assign("view_groups", $view_groups->render());

        $add_groups = new \XoopsFormSelectGroup(_MD_TADSEARCH_ADD_PERM, "add_groups", false, Utility::get_perm($id, 'add'), 3, true);
        $xoopsTpl->assign("add_groups", $add_groups->render());

        $modify_groups = new \XoopsFormSelectGroup(_MD_TADSEARCH_MODIFY_PERM, "modify_groups", false, Utility::get_perm($id, 'modify'), 3, true);
        $xoopsTpl->assign("modify_groups", $modify_groups->render());

        $del_groups = new \XoopsFormSelectGroup(_MD_TADSEARCH_DEL_PERM, "del_groups", false, Utility::get_perm($id, 'del'), 3, true);
        $xoopsTpl->assign("del_groups", $del_groups->render());

        $TadDataCenter = new TadDataCenter($mod_name);
        $TadDataCenter->set_col('config', $id);
        $config = $TadDataCenter->getData();
        foreach ($config as $config_name => $config_value) {
            $xoopsTpl->assign($config_name, $config_value[0]);
        }
        $xoopsTpl->assign('has_tad_base', self::has_tad_base());
    }

    //新增資料到 tad_search 中
    public static function store($data_arr = [])
    {
        global $xoopsDB, $xoopsUser, $xoopsModule;
        Tools::chk_is_adm('', '', __FILE__, __LINE__);

        //XOOPS表單安全檢查
        $is_post_form = empty($data_arr);
        if ($is_post_form) {
            Utility::xoops_security_check();
            $title         = trim(Request::getString('title', '', 'POST'));
            $content       = \XoopsModules\Tadtools\Wcag::amend(trim(Request::getText('content', '', 'POST')));
            $columns_raw   = array_filter(Request::getArray('columns', [], 'POST'), static function ($k) {
                return trim((string) $k) !== '';
            }, ARRAY_FILTER_USE_KEY);
            $columns       = json_encode($columns_raw, JSON_UNESCAPED_UNICODE);
            $enable        = Request::getString('enable', '1', 'POST') === '0' ? '0' : '1';
            $view_groups   = Request::getArray('view_groups', [], 'POST');
            $add_groups    = Request::getArray('add_groups', [], 'POST');
            $modify_groups = Request::getArray('modify_groups', [], 'POST');
            $del_groups    = Request::getArray('del_groups', [], 'POST');
        } else {
            $title         = trim((string) ($data_arr['title'] ?? ''));
            $content       = \XoopsModules\Tadtools\Wcag::amend(trim((string) ($data_arr['content'] ?? '')));
            $columns_raw   = $data_arr['columns'] ?? [];
            $columns       = is_string($columns_raw) ? $columns_raw : json_encode($columns_raw, JSON_UNESCAPED_UNICODE);
            $enable        = ((string) ($data_arr['enable'] ?? '1') === '0') ? '0' : '1';
            $view_groups   = isset($data_arr['view_groups']) && is_array($data_arr['view_groups']) ? $data_arr['view_groups'] : [];
            $add_groups    = isset($data_arr['add_groups']) && is_array($data_arr['add_groups']) ? $data_arr['add_groups'] : [];
            $modify_groups = isset($data_arr['modify_groups']) && is_array($data_arr['modify_groups']) ? $data_arr['modify_groups'] : [];
            $del_groups    = isset($data_arr['del_groups']) && is_array($data_arr['del_groups']) ? $data_arr['del_groups'] : [];
        }

        //取得使用者編號
        $uid         = ($xoopsUser) ? (int) $xoopsUser->uid() : 0;
        $update_date = date("Y-m-d H:i:s", xoops_getUserTimestamp(time()));

        $mod_name = $xoopsModule->dirname();
        $sql      = "INSERT INTO `" . $xoopsDB->prefix($mod_name) . "` (
            `title`,
            `content`,
            `columns`,
            `uid`,
            `update_date`,
            `enable`
        ) VALUES (?, ?, ?, ?, ?, ?)";
        $params = [$title, $content, $columns, $uid, $update_date, $enable];

        Utility::query($sql, 'sssiss', $params);

        //取得最後新增資料的流水編號
        $id = (int) $xoopsDB->getInsertId();

        if ($id > 0) {
            $TadDataCenter = new TadDataCenter($mod_name);
            $TadDataCenter->set_col('config', $id);
            $TadDataCenter->saveData();

            Utility::save_perm($view_groups, $id, 'view');
            Utility::save_perm($add_groups, $id, 'add');
            Utility::save_perm($modify_groups, $id, 'modify');
            Utility::save_perm($del_groups, $id, 'del');
        }

        return $id;
    }

    //更新tad_search某一筆資料
    public static function update($where_rule = [], $data_arr = [])
    {
        global $xoopsDB, $xoopsUser, $xoopsModule;
        Tools::chk_is_adm('', '', __FILE__, __LINE__);

        $mod_name     = $xoopsModule->dirname();
        $id           = isset($where_rule['id']) ? (int) $where_rule['id'] : Request::getInt('id', 0, 'POST');
        $allowed_cols = ['title', 'content', 'columns', 'uid', 'update_date', 'enable'];

        if (!empty($data_arr)) {
            $set_parts = [];
            $types     = '';
            $params    = [];
            foreach ($data_arr as $key => $value) {
                if (!in_array($key, $allowed_cols, true)) {
                    continue;
                }
                if ($key === 'columns') {
                    $value = is_string($value) ? $value : json_encode($value, JSON_UNESCAPED_UNICODE);
                } elseif ($key === 'content') {
                    $value = \XoopsModules\Tadtools\Wcag::amend(trim((string) $value));
                } elseif ($key === 'uid') {
                    $value = (int) $value;
                } else {
                    $value = trim((string) $value);
                }
                $set_parts[] = "`{$key}` = ?";
                $types      .= ($key === 'uid') ? 'i' : 's';
                $params[]    = $value;
            }
            if (!empty($set_parts) && $id > 0) {
                $sql      = "UPDATE `" . $xoopsDB->prefix($mod_name) . "` SET " . implode(', ', $set_parts) . " WHERE `id` = ?";
                $types   .= 'i';
                $params[] = $id;
                Utility::query($sql, $types, $params);
            }
            return $id;
        }

        //XOOPS表單安全檢查
        Utility::xoops_security_check(__FILE__, __LINE__);

        $title          = trim(Request::getString('title', '', 'POST'));
        $content        = \XoopsModules\Tadtools\Wcag::amend(trim(Request::getText('content', '', 'POST')));
        $columns_raw    = array_filter(Request::getArray('columns', [], 'POST'), static function ($k) {
            return trim((string) $k) !== '';
        }, ARRAY_FILTER_USE_KEY);
        $columns_rename = Request::getArray('columns_rename', [], 'POST');

        // 支援修改欄位名稱（同步維持欄位順序並記錄對應表，後續一併更新 data_center 第 1 列標題）
        $renamed_columns = [];
        $rename_map      = [];
        foreach ($columns_raw as $old_title => $col_cfg) {
            $target_title = isset($columns_rename[$old_title]) ? trim((string) $columns_rename[$old_title]) : (string) $old_title;
            if ($target_title === '' || array_key_exists($target_title, $renamed_columns)) {
                $target_title = (string) $old_title;
            }
            $renamed_columns[$target_title] = $col_cfg;
            if ($target_title !== (string) $old_title) {
                $rename_map[(string) $old_title] = $target_title;
            }
        }
        $columns       = json_encode($renamed_columns, JSON_UNESCAPED_UNICODE);
        $enable        = Request::getString('enable', '1', 'POST') === '0' ? '0' : '1';
        $view_groups   = Request::getArray('view_groups', [], 'POST');
        $add_groups    = Request::getArray('add_groups', [], 'POST');
        $modify_groups = Request::getArray('modify_groups', [], 'POST');
        $del_groups    = Request::getArray('del_groups', [], 'POST');

        //取得使用者編號
        $uid         = ($xoopsUser) ? (int) $xoopsUser->uid() : 0;
        $update_date = date("Y-m-d H:i:s", xoops_getUserTimestamp(time()));

        if ($id > 0) {
            $sql = "UPDATE `" . $xoopsDB->prefix($mod_name) . "` SET
                `title` = ?,
                `content` = ?,
                `columns` = ?,
                `uid` = ?,
                `update_date` = ?,
                `enable` = ?
                WHERE `id` = ?";
            $params = [$title, $content, $columns, $uid, $update_date, $enable, $id];
            Utility::query($sql, 'sssissi', $params);

            // 若有欄位改名，同步更新 data_center 第 1 列（標題列）
            if (!empty($rename_map)) {
                $mid           = (int) $xoopsModule->mid();
                $TadDataCenter = new TadDataCenter($mod_name);
                $TadDataCenter->set_col('id', $id);
                $heads_data = $TadDataCenter->getData('1');
                $heads_row  = isset($heads_data['1']) && is_array($heads_data['1']) ? $heads_data['1'] : [];
                foreach ($heads_row as $sort_idx => $head_val) {
                    if (is_string($head_val) && isset($rename_map[$head_val])) {
                        $upd_head_sql = "UPDATE `" . $xoopsDB->prefix("{$mod_name}_data_center") . "`
                            SET `data_value` = ?
                            WHERE `mid` = ? AND `col_name` = 'id' AND `col_sn` = ? AND `data_name` = '1' AND `data_sort` = ?";
                        Utility::query($upd_head_sql, 'siii', [$rename_map[$head_val], $mid, $id, (int) $sort_idx]);
                    }
                }
            }

            $TadDataCenter = new TadDataCenter($mod_name);
            $TadDataCenter->set_col('config', $id);
            $TadDataCenter->saveData();

            Utility::save_perm($view_groups, $id, 'view');
            Utility::save_perm($add_groups, $id, 'add');
            Utility::save_perm($modify_groups, $id, 'modify');
            Utility::save_perm($del_groups, $id, 'del');
        }
        return $id;
    }

    //刪除tad_search某筆資料
    public static function destroy($id = '')
    {
        global $xoopsDB, $xoopsModule;
        Tools::chk_is_adm('', '', __FILE__, __LINE__);

        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TADSEARCH_NO_PRIVILEGES);
        }
        Utility::xoops_security_check(__FILE__, __LINE__);

        $id = (int) $id;
        if ($id <= 0) {
            return;
        }

        $mod_name      = $xoopsModule->dirname();
        $TadDataCenter = new TadDataCenter($mod_name);
        $TadDataCenter->set_col('id', $id);
        $TadDataCenter->delData();
        $TadDataCenter->set_col('uid_row', $id);
        $TadDataCenter->delData();
        $TadDataCenter->set_col('config', $id);
        $TadDataCenter->delData();

        $sql = "DELETE FROM `" . $xoopsDB->prefix($mod_name) . "` WHERE `id` = ?";
        Utility::query($sql, 'i', [$id]);

        Utility::del_perm($id, 'view');
        Utility::del_perm($id, 'add');
        Utility::del_perm($id, 'modify');
        Utility::del_perm($id, 'del');
    }

    //匯入資料
    public static function import($id = '', $mode = '')
    {
        global $xoopsModule, $xoopsUser;
        $mod_name      = $xoopsModule->dirname();
        $TadDataCenter = new TadDataCenter($mod_name);

        Tools::chk_is_adm('', '', __FILE__, __LINE__);

        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TADSEARCH_NO_PRIVILEGES);
        }
        Utility::xoops_security_check(__FILE__, __LINE__);

        if (empty($_FILES['excel_file']) || ($_FILES['excel_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TADSEARCH_NO_QUERY_CRITERIA);
        }

        $tmp_name  = $_FILES['excel_file']['tmp_name'] ?? '';
        $orig_name = basename((string) ($_FILES['excel_file']['name'] ?? ''));
        $ext       = strtolower(pathinfo($orig_name, PATHINFO_EXTENSION));
        if ($ext !== 'xlsx' || !is_uploaded_file($tmp_name)) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TADSEARCH_NO_PRIVILEGES);
        }

        // 驗證檔案開頭為 ZIP magic bytes（xlsx 實質為 ZIP 壓縮檔）
        $fh    = @fopen($tmp_name, 'rb');
        $magic = $fh ? fread($fh, 4) : '';
        if ($fh) {
            fclose($fh);
        }
        if ($magic !== "PK\x03\x04") {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TADSEARCH_NO_PRIVILEGES);
        }

        if (!self::has_tad_base()) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TADSEARCH_NEED_TAD_BASE);
        }

        $id        = (int) $id;
        $is_append = ($id > 0 && $mode === 'append');

        require_once XOOPS_ROOT_PATH . '/modules/tad_base/vendor/autoload.php';

        $reader      = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xlsx');
        $spreadsheet = $reader->load($tmp_name);
        $sheet       = $spreadsheet->getSheet(0);
        // 使用 getHighestDataRow/Column 避開僅套用樣式或邊框的空白欄與空白列
        $maxRow       = $sheet->getHighestDataRow();
        $maxColLetter = $sheet->getHighestDataColumn();
        $maxColumn    = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($maxColLetter);
        $tag_tokens   = ['[d]', '[dt]', '[p]', '[t]', '[n]', '(g)', '(h)', '(f)', '(e)', '(s)', '(n)', '(%)', '(=)', '(%%)', '(==)'];

        // 接續模式：保留既有標題、欄位設定與舊資料，將新資料附加於後方
        if ($is_append) {
            $TadDataCenter->set_col('id', $id);
            $existing_data  = $TadDataCenter->getData();
            $existing_heads = isset($existing_data[1]) && is_array($existing_data[1]) ? $existing_data[1] : [];

            if (!empty($existing_heads)) {
                $existing_proj    = self::get($mod_name, ['id' => $id]);
                $existing_columns = is_array($existing_proj['columns_arr'] ?? null) ? $existing_proj['columns_arr'] : [];
                $max_existing_row = max(array_map('intval', array_keys($existing_data)));

                // 讀出新檔第 1 列的有效欄位
                $excel_headers = [];
                for ($colIdx = 1; $colIdx <= $maxColumn; $colIdx++) {
                    $cell        = $sheet->getCell([$colIdx, 1]);
                    $val         = trim((string) $cell->getCalculatedValue());
                    $clean_title = trim(str_replace($tag_tokens, '', $val));
                    if ($val === '' || $clean_title === '') {
                        continue;
                    }
                    $excel_headers[] = ['colIdx' => $colIdx, 'title' => $clean_title];
                }

                // 優先依欄位名稱對齊現有欄位；未對齊者（例如已將英文欄名改為中文）再依順序對應
                $col_map      = []; // [現有欄索引 => Excel 1-based 欄索引]
                $used_targets = [];
                $unmatched    = [];
                foreach ($excel_headers as $eh) {
                    $matched_key = array_search($eh['title'], $existing_heads, true);
                    if ($matched_key !== false && !isset($used_targets[$matched_key])) {
                        $col_map[(int) $matched_key] = $eh['colIdx'];
                        $used_targets[$matched_key]  = true;
                    } else {
                        $unmatched[] = $eh;
                    }
                }
                $remaining_targets = array_values(array_diff(array_keys($existing_heads), array_keys($used_targets)));
                foreach ($unmatched as $idx => $eh) {
                    if (isset($remaining_targets[$idx])) {
                        $col_map[(int) $remaining_targets[$idx]] = $eh['colIdx'];
                    }
                }

                // 依現有欄位格式設定格式化並附加新列
                $append_data = [];
                $new_rows    = [];
                $out_row     = $max_existing_row + 1;
                for ($row = 2; $row <= $maxRow; $row++) {
                    $row_values = [];
                    $has_data   = false;
                    foreach ($existing_heads as $col => $head_title) {
                        $col_type = $existing_columns[$head_title]['type'] ?? '';
                        if (!isset($col_map[$col])) {
                            $row_values[$col] = '';
                            continue;
                        }
                        $cell = $sheet->getCell([$col_map[$col], $row]);
                        if ($col_type == _MD_TADSEARCH_DATE) {
                            if (\PhpOffice\PhpSpreadsheet\Shared\Date::isDateTime($cell) && is_numeric($cell->getValue())) {
                                $val = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($cell->getValue())->format('Y-m-d');
                            } else {
                                $val = $cell->getCalculatedValue();
                            }
                        } elseif ($col_type == _MD_TADSEARCH_DATETIME) {
                            if (\PhpOffice\PhpSpreadsheet\Shared\Date::isDateTime($cell) && is_numeric($cell->getValue())) {
                                $val = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($cell->getValue())->format('Y-m-d H:i:s');
                            } else {
                                $val = $cell->getCalculatedValue();
                            }
                        } elseif ($col_type == _MD_TADSEARCH_TEXT) {
                            $val = $cell->getValue();
                        } else {
                            $val = $cell->getCalculatedValue();
                        }

                        $val = trim((string) $val);
                        if ($col_type == _MD_TADSEARCH_PHONE && is_numeric($val) && strlen($val) == 9 && substr($val, 0, 1) == 9) {
                            $val = "0{$val}";
                        }
                        if ($val !== '') {
                            $has_data = true;
                        }
                        $row_values[$col] = $val;
                    }

                    if ($has_data) {
                        $append_data[$out_row] = $row_values;
                        $new_rows[]            = $out_row;
                        $out_row++;
                    }
                }

                if (!empty($append_data)) {
                    $TadDataCenter->set_col('id', $id);
                    $TadDataCenter->saveCustomData($append_data);

                    // 合併新列號至目前管理者的 uid_row（保留既有紀錄）
                    $uid = $xoopsUser ? (int) $xoopsUser->uid() : 0;
                    if ($uid > 0) {
                        $TadDataCenter->set_col('uid_row', $id);
                        $old_my_row = array_filter(explode(',', (string) $TadDataCenter->getData($uid, 0)), static function ($v) {
                            return $v !== '' && $v !== '0';
                        });
                        $merged_rows = array_values(array_unique(array_merge(array_map('intval', $old_my_row), $new_rows)));
                        $TadDataCenter->saveCustomData([$uid => [implode(',', $merged_rows)]]);
                    }
                }
                return $id;
            }
        }

        if (!empty($id)) {
            $TadDataCenter->set_col('id', $id);
            $TadDataCenter->delData();
            $TadDataCenter->set_col('uid_row', $id);
            $TadDataCenter->delData();
        } elseif (empty($id) || $mode == "store") {
            $title = pathinfo($orig_name, PATHINFO_FILENAME);
            // 新匯入建立專案時預設給予管理員、註冊會員、訪客查詢權限
            $id    = self::store(['title' => $title, 'enable' => 1, 'view_groups' => [1, 2, 3]]);
        }

        $xlsx_data  = $columns = $type = $my_row = [];
        $valid_cols = []; // 有效欄位映射：[連續輸出欄索引 => Excel 1-based 欄索引]

        // 第 1 列：解析標題，忽略空白標題或去除標籤後為空的欄位
        $out_col = 0;
        for ($colIdx = 1; $colIdx <= $maxColumn; $colIdx++) {
            $cell        = $sheet->getCell([$colIdx, 1]);
            $val         = trim((string) $cell->getCalculatedValue());
            $clean_title = trim(str_replace($tag_tokens, '', $val));
            if ($val === '' || $clean_title === '') {
                continue;
            }

            $valid_cols[$out_col] = $colIdx;

            if (strpos($val, '[d]') !== false) {
                $columns[$clean_title]['type'] = $type[$out_col] = _MD_TADSEARCH_DATE;
            } elseif (strpos($val, '[dt]') !== false) {
                $columns[$clean_title]['type'] = $type[$out_col] = _MD_TADSEARCH_DATETIME;
            } elseif (strpos($val, '[p]') !== false) {
                $columns[$clean_title]['type'] = $type[$out_col] = _MD_TADSEARCH_PHONE;
            } elseif (strpos($val, '[t]') !== false) {
                $columns[$clean_title]['type'] = $type[$out_col] = _MD_TADSEARCH_TEXT;
            } elseif (strpos($val, '[n]') !== false) {
                $columns[$clean_title]['type'] = $type[$out_col] = _MD_TADSEARCH_NAME;
            }

            if (strpos($val, '(g)') !== false) {
                $columns[$clean_title]['groups'] = [2];
            }

            $columns[$clean_title]['hide']   = (strpos($val, '(h)') !== false) ? 1 : 0;
            $columns[$clean_title]['filter'] = (strpos($val, '(f)') !== false) ? 1 : 0;

            if (strpos($val, '(e)') !== false) {
                $columns[$clean_title]['search'] = 'bind email';
            } elseif (strpos($val, '(n)') !== false) {
                $columns[$clean_title]['search'] = 'bind name';
            } elseif (strpos($val, '(s)') !== false) {
                $columns[$clean_title]['search'] = 'bind schoolcode';
            } elseif (strpos($val, '(%)') !== false) {
                $columns[$clean_title]['search'] = 'or like';
            } elseif (strpos($val, '(=)') !== false) {
                $columns[$clean_title]['search'] = 'or same';
            } elseif (strpos($val, '(%%)') !== false) {
                $columns[$clean_title]['search'] = 'and like';
            } elseif (strpos($val, '(==)') !== false) {
                $columns[$clean_title]['search'] = 'and same';
            }

            $xlsx_data[1][$out_col] = $clean_title;
            $out_col++;
        }
        if (!empty($valid_cols)) {
            $my_row[] = 1;
        }

        // 第 2 列起：僅讀取有效欄位，並略過整列皆為空白的資料列
        $out_row = 2;
        for ($row = 2; $row <= $maxRow; $row++) {
            $row_values = [];
            $has_data   = false;
            foreach ($valid_cols as $col => $colIdx) {
                $cell = $sheet->getCell([$colIdx, $row]);

                if (isset($type[$col]) && $type[$col] == _MD_TADSEARCH_DATE) {
                    if (\PhpOffice\PhpSpreadsheet\Shared\Date::isDateTime($cell) && is_numeric($cell->getValue())) {
                        $val = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($cell->getValue())->format('Y-m-d');
                    } else {
                        $val = $cell->getCalculatedValue();
                    }
                } elseif (isset($type[$col]) && $type[$col] == _MD_TADSEARCH_DATETIME) {
                    if (\PhpOffice\PhpSpreadsheet\Shared\Date::isDateTime($cell) && is_numeric($cell->getValue())) {
                        $val = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($cell->getValue())->format('Y-m-d H:i:s');
                    } else {
                        $val = $cell->getCalculatedValue();
                    }
                } elseif (isset($type[$col]) && $type[$col] == _MD_TADSEARCH_TEXT) {
                    $val = $cell->getValue();
                } else {
                    $val = $cell->getCalculatedValue();
                }

                $val = trim((string) $val);
                if (isset($type[$col]) && $type[$col] == _MD_TADSEARCH_PHONE && is_numeric($val) && strlen($val) == 9 && substr($val, 0, 1) == 9) {
                    $val = "0{$val}";
                }
                if ($val !== '') {
                    $has_data = true;
                }
                $row_values[$col] = $val;
            }

            if ($has_data) {
                $xlsx_data[$out_row] = $row_values;
                $my_row[]            = $out_row;
                $out_row++;
            }
        }

        self::update(['id' => $id], ['columns' => $columns]);

        $TadDataCenter->set_col('id', $id);
        $TadDataCenter->saveCustomData($xlsx_data);

        $TadDataCenter->set_col('uid_row', $id);
        $TadDataCenter->saveCustomData([$xoopsUser->uid() => [implode(',', $my_row)]]);
        return $id;
    }

    // 將 Excel 欄位文字轉為數字
    public static function getIndex($let)
    {
        // 確保輸入為大寫字母
        $let = strtoupper($let);

        // 驗證輸入是否符合格式
        if (!preg_match('/^[A-Z]+$/', $let)) {
            throw new \InvalidArgumentException('Invalid column format. Only uppercase letters are allowed.');
        }

        // 計算數字值
        $num    = 0;
        $length = strlen($let);
        for ($i = 0; $i < $length; $i++) {
            // 使用 ASCII 值轉換字母 (A=1, B=2, ..., Z=26)
            $num *= 26;
            $num += (ord($let[$i]) - ord('A') + 1);
        }

        return $num;
    }

    // 檢查是否已安裝並啟用 tad_base（提供 PhpSpreadsheet）
    public static function has_tad_base()
    {
        if (!file_exists(XOOPS_ROOT_PATH . '/modules/tad_base/vendor/autoload.php')) {
            return false;
        }
        $moduleHandler = xoops_gethandler('module');
        $tadBaseModule = $moduleHandler->getByDirname('tad_base');
        return is_object($tadBaseModule) && $tadBaseModule->getVar('isactive');
    }

    // 上傳界面
    public static function add()
    {
        global $xoopsTpl;
        Tools::chk_is_adm('', '', __FILE__, __LINE__, 'index.php');

        include_once XOOPS_ROOT_PATH . "/class/xoopsformloader.php";
        $token = new \XoopsFormHiddenToken();
        $xoopsTpl->assign("token_form", $token->render());
        $xoopsTpl->assign("has_tad_base", self::has_tad_base());
    }

}
