<?php
use XoopsModules\Tad_search\Tad_search;
if (!class_exists('XoopsModules\Tadtools\Utility') && defined('XOOPS_ROOT_PATH') && file_exists(XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php')) {
    require_once XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (! class_exists('XoopsModules\Tad_search\Tad_search')) {
    require XOOPS_ROOT_PATH . '/modules/tad_search/preloads/autoloader.php';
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

$mod_name = basename(dirname(dirname(__FILE__)));
if ($mod_name != 'tad_search' && preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $mod_name)) {
    if (!function_exists("{$mod_name}_index")) {
        eval("function {$mod_name}_index(\$options){
            return tad_search_index(\$options);
        }");
    }
    if (!function_exists("{$mod_name}_index_edit")) {
        eval("function {$mod_name}_index_edit(\$options){
            return tad_search_index_edit(\$options);
        }");
    }
}

//區塊主函式 (tad_search_index)
if (! function_exists('tad_search_index')) {
    function tad_search_index($options = '')
    {
        $mod_name = (string) ($options[0] ?? 'tad_search');
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $mod_name)) {
            return [];
        }
        $block['mod_name'] = $mod_name;
        $block['content']  = Tad_search::get_all($mod_name, ['enable' => 1]);

        return $block;
    }
}

//區塊編輯函式 (tad_search_index_edit)
if (! function_exists('tad_search_index_edit')) {
    function tad_search_index_edit($options = '')
    {
        $mod_name      = (string) ($options[0] ?? 'tad_search');
        $safe_mod_name = htmlspecialchars($mod_name, ENT_QUOTES, 'UTF-8');
        $form          = "
        <ol class='my-form'>
            <li class='my-row'>
                <label class='my-label' for='tad_search_index_mod_name'>模組目錄（沒事勿改）</label>
                <div class='my-content'>
                    <input type='text' id='tad_search_index_mod_name' name='options[0]' class='my-input' value='{$safe_mod_name}'>
                </div>
            </li>
        </ol>
        ";
        return $form;
    }
}
