<?php
namespace XoopsModules\Tad_search;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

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

/**
 * Class Update
 */
class Update
{

    public static function update_group_permission($module)
    {
        global $xoopsDB;
        $mid = $module->mid();
        $dirname = $module->dirname();
        $sql = 'SELECT count(*) FROM ' . $xoopsDB->prefix('group_permission') . " WHERE `gperm_modid`='$mid' and `gperm_name`='view'";
        $result = $xoopsDB->query($sql);
        list($count) = $xoopsDB->fetchRow($result);
        if (empty($count)) {
            $sql = 'SELECT `id` FROM ' . $xoopsDB->prefix($dirname) . "";
            $result = $xoopsDB->queryF($sql);
            while (list($id) = $xoopsDB->fetchRow($result)) {
                $sql = 'replace into ' . $xoopsDB->prefix('group_permission') . " (`gperm_groupid`, `gperm_itemid`, `gperm_modid`, `gperm_name`) values(2, '$id', '$mid', 'view'), (3, '$id', '$mid', 'view')";
                $xoopsDB->queryF($sql);
            }
        }
        return true;
    }

    public static function update_charset_utf8mb4($module)
    {
        global $xoopsDB;
        $dirname = $module->dirname();
        $tables  = [
            $xoopsDB->prefix($dirname),
            $xoopsDB->prefix("{$dirname}_data_center"),
            $xoopsDB->prefix("{$dirname}_files_center"),
        ];
        foreach ($tables as $table) {
            $sql    = "SELECT `TABLE_COLLATION` FROM `information_schema`.`TABLES` WHERE `TABLE_SCHEMA` = DATABASE() AND `TABLE_NAME` = '" . $xoopsDB->escape($table) . "'";
            $result = $xoopsDB->query($sql);
            if ($result && list($collation) = $xoopsDB->fetchRow($result)) {
                if (stripos((string) $collation, 'utf8mb4') !== 0) {
                    $xoopsDB->queryF("ALTER TABLE `{$table}` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                }
            }
        }
        return true;
    }
}
