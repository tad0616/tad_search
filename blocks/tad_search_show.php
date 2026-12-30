<?php
use XoopsModules\Tad_search\Tad_search;
if (!class_exists('XoopsModules\Tadtools\Utility') && defined('XOOPS_ROOT_PATH') && file_exists(XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php')) {
    require_once XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (!class_exists('XoopsModules\Tad_search\Tad_search')) {
    require dirname(__DIR__) . '/preloads/autoloader.php';
}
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

$mod_name = basename(dirname(__DIR__));
if ('tad_search' === $mod_name) {
    if (!function_exists('tad_search_show')) {
        function tad_search_show($options = '')
        {
            return tad_search_block_show($options);
        }
    }
    if (!function_exists('tad_search_show_edit')) {
        function tad_search_show_edit($options = '')
        {
            return tad_search_block_show_edit($options);
        }
    }
} elseif (preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $mod_name)) {
    // XOOPS 2.7.7 起，區塊函式必須宣告在該模組目錄的實體檔案中，由 include/clone_blocks.php 產生
    if (is_file(__DIR__ . "/{$mod_name}_func.php")) {
        require_once __DIR__ . "/{$mod_name}_func.php";
    }
    // 舊版 XOOPS 或目錄無法寫入時
    if (!function_exists("{$mod_name}_show")) {
        eval("function {$mod_name}_show(\$options){
            return tad_search_block_show(\$options);
        }");
    }
    if (!function_exists("{$mod_name}_show_edit")) {
        eval("function {$mod_name}_show_edit(\$options){
            return tad_search_block_show_edit(\$options);
        }");
    }
}

//區塊主函式（tad_search 與所有複製品共用）
if (!function_exists('tad_search_block_show')) {
    function tad_search_block_show($options = '')
    {
        $mod_name = (string) ($options[0] ?? 'tad_search');
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $mod_name)) {
            return [];
        }
        $block['mod_name'] = $mod_name;
        $block['id']       = !empty($options[1]) ? (int) $options[1] : 1;
        $block['content']  = Tad_search::show($mod_name, ['enable' => 1, 'id' => $block['id']], [], 'return');
        return $block;
    }
}

//區塊編輯函式（tad_search 與所有複製品共用）
if (!function_exists('tad_search_block_show_edit')) {
    function tad_search_block_show_edit($options = '')
    {
        $selected_id = !empty($options[1]) ? (int) $options[1] : 1;
        $mod_name    = (string) ($options[0] ?? 'tad_search');
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $mod_name)) {
            $mod_name = 'tad_search';
        }
        $all_search = Tad_search::get_all($mod_name, ['enable' => 1]);
        $option     = '';
        foreach ($all_search as $search) {
            $selected   = $selected_id == $search['id'] ? 'selected' : '';
            $safe_title = htmlspecialchars((string) $search['title'], ENT_QUOTES, 'UTF-8');
            $option    .= "<option value='" . (int) $search['id'] . "' {$selected}>{$safe_title}</option>";
        }

        $safe_mod_name = htmlspecialchars($mod_name, ENT_QUOTES, 'UTF-8');
        $form          = "
        <ol class='my-form'>
            <li class='my-row'>
                <label class='my-label' for='tad_search_show_mod_name'>模組目錄（沒事勿改）</label>
                <div class='my-content'>
                    <input type='text' id='tad_search_show_mod_name' name='options[0]' class='my-input' value='{$safe_mod_name}'>
                </div>
            </li>
            <li class='my-row'>
                <label class='my-label' for='tad_search_show_id'>請指定一個資料查詢</label>
                <div class='my-content'>
                    <select id='tad_search_show_id' name='options[1]' class='my-input'>
                        <option value=''></option>
                        {$option}
                    </select>
                </div>
            </li>
        </ol>
        ";
        return $form;
    }
}
