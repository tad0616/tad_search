<?php
namespace XoopsModules\Tad_search;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

use XoopsModules\Tadtools\Wcag;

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
 * Class Tools
 */
class Tools
{

    // 變數過濾
    public static function filter($key, $value, $mode = "read", $filter_arr = [])
    {
        global $xoopsDB;
        $myts = \MyTextSanitizer::getInstance();

        if (isset($filter_arr['pass']) && in_array($key, $filter_arr['pass'])) {
            return $value;
        }

        if ($mode == 'write' && isset($filter_arr['json']) && in_array($key, $filter_arr['json'], true)) {
            $value = json_encode($value, JSON_UNESCAPED_UNICODE);
        }

        if (is_array($value)) {
            foreach ($value as $k => $v) {
                $v         = self::filter($key, $v, $mode, $filter_arr);
                $value[$k] = $v;
            }
        } else {
            $str_value = (string) ($value ?? '');
            if (isset($filter_arr['int']) && in_array($key, $filter_arr['int'], true)) {
                $value = (int) $value;
            } elseif (isset($filter_arr['html']) && in_array($key, $filter_arr['html'], true)) {
                if ($mode == 'edit') {
                    $value = $myts->htmlSpecialChars($str_value);
                } else {
                    $value = ($mode == 'write') ? $xoopsDB->escape(Wcag::amend(trim($str_value))) : $myts->displayTarea($str_value, 1, 1, 1, 1, 0);
                }
            } elseif (isset($filter_arr['text']) && in_array($key, $filter_arr['text'], true)) {
                if ($mode == 'edit') {
                    $value = $myts->htmlSpecialChars($str_value);
                } else {
                    $value = ($mode == 'write') ? $xoopsDB->escape(trim($str_value)) : $myts->displayTarea($str_value, 0, 0, 0, 1, 1);
                }
            } elseif (isset($filter_arr['json']) && in_array($key, $filter_arr['json'], true)) {

                if ($mode == 'write') {
                    $value = $xoopsDB->escape(trim($str_value));
                } else {
                    $decoded = json_decode($str_value, true);
                    if (is_array($decoded)) {
                        foreach ($decoded as $k => $v) {
                            $decoded[$k] = self::filter($k, $v, $mode);
                        }
                        $value = $decoded;
                    } else {
                        $value = [];
                    }
                }

            } elseif (! isset($filter_arr['pass']) || ! in_array($key, $filter_arr['pass'], true)) {
                if ($mode == 'edit') {
                    $value = $myts->htmlSpecialChars($str_value);
                } else {
                    $value = ($mode == 'write') ? $xoopsDB->escape(trim($str_value)) : $myts->htmlSpecialChars($str_value);
                }
            }
        }

        return $value;
    }

    // 取得資料庫條件
    public static function get_and_where($where_rule = '')
    {
        global $xoopsDB;
        if (is_array($where_rule)) {
            $and_where_rule = '';
            foreach ($where_rule as $col => $value) {
                if (! is_string($col)) {
                    continue;
                }
                if (! preg_match('/^[a-zA-Z0-9_]+$/', $col)) {
                    continue;
                }
                $escaped = is_int($value) ? (string) $value : $xoopsDB->escape((string) $value);
                $and_where_rule .= " and `{$col}` = '{$escaped}'";
            }
        } else {
            $and_where_rule = (string) $where_rule;
        }
        return $and_where_rule;
    }

    // 取得資料庫排序條件
    public static function get_order($order_rule = '')
    {
        $order_items = [];
        if (is_array($order_rule)) {
            foreach ($order_rule as $col => $asc) {
                if (! preg_match('/^[a-zA-Z0-9_]+$/', (string) $col)) {
                    continue;
                }
                $dir           = strtoupper(trim((string) $asc)) === 'DESC' ? 'DESC' : 'ASC';
                $order_items[] = "`{$col}` {$dir}";
            }
            $order_rule = $order_items ? "order by " . implode(',', $order_items) : '';
        }
        return $order_rule;
    }

    // 權限檢查
    public static function chk_is_adm($other = '', $id = '', $file = '', $line = '', $to = '')
    {
        global $xoopsModule, $xoopsUser;
        $tad_search_dirname = $xoopsModule->getVar('dirname');
        if (empty($to)) {
            $to = XOOPS_URL . "/modules/{$tad_search_dirname}/index.php";
        }
        $is_adm   = !empty($_SESSION[$tad_search_dirname . '_adm']) && is_object($xoopsUser) && $xoopsUser->isAdmin($xoopsModule->mid());
        $is_other = ($other != '' && !empty($_SESSION[$other]));
        if ($is_adm || $is_other) {
            if (! empty($id) && $is_other && is_array($_SESSION[$other])) {
                if (! in_array($id, $_SESSION[$other])) {
                    redirect_header($to, 3, _MD_TADSEARCH_NO_ACCESS_TO_THIS);
                }
            }
            return true;
        } else {
            redirect_header($to, 3, _MD_TADSEARCH_NO_PRIVILEGES);
        }
    }

}
