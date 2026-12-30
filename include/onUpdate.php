<?php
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

defined('XOOPS_ROOT_PATH') || exit('Restricted access');
if (!class_exists('XoopsModules\Tadtools\Utility') && defined('XOOPS_ROOT_PATH') && file_exists(XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php')) {
    require_once XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (file_exists(dirname(__DIR__) . '/preloads/autoloader.php')) {
    require_once dirname(__DIR__) . '/preloads/autoloader.php';
}
// 複製安裝的模組共用同一命名空間，先載入本目錄的 Update，避免抓到其他複製品的舊版類別
if (!class_exists('XoopsModules\Tad_search\Update', false)) {
    require_once dirname(__DIR__) . '/class/Update.php';
}
$tad_search_dirname = basename(dirname(__DIR__));
if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $tad_search_dirname)) {
    return;
}
$function_name = "xoops_module_update_{$tad_search_dirname}";
if (!function_exists($function_name)) {
    $function_code = "
function $function_name(\$module, \$old_version)
{
    if(\$old_version <= 130){
        XoopsModules\\Tadtools\\Utility::mk_dir(XOOPS_ROOT_PATH . \"/uploads/$tad_search_dirname\");
        XoopsModules\\Tadtools\\Utility::mk_dir(XOOPS_ROOT_PATH . \"/uploads/$tad_search_dirname/file\");
        XoopsModules\\Tadtools\\Utility::mk_dir(XOOPS_ROOT_PATH . \"/uploads/$tad_search_dirname/image\");
        XoopsModules\\Tadtools\\Utility::mk_dir(XOOPS_ROOT_PATH . \"/uploads/$tad_search_dirname/image/.thumbs\");
        XoopsModules\\Tad_search\\Update::update_group_permission(\$module);
    }
    XoopsModules\\Tad_search\\Update::update_charset_utf8mb4(\$module);
    require_once XOOPS_ROOT_PATH . \"/modules/$tad_search_dirname/include/clone_blocks.php\";
    if (!tad_search_clone_blocks(XOOPS_ROOT_PATH . \"/modules/$tad_search_dirname\") && method_exists('XoopsBlock', 'moduleBlockFunction')) {
        \$module->setErrors(sprintf(_MI_TADSEARCH_CLONE_BLOCK_ERROR, 'modules/$tad_search_dirname/blocks'));
        return false;
    }
    return true;
}
";

    eval($function_code);
}
