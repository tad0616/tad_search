<?php
use Xmf\Request;
use XoopsModules\Tadtools\TadDataCenter;
use XoopsModules\Tadtools\Utility;

include_once "header.php";
$xoopsLogger->activated = false;

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    die('Method Not Allowed');
}

if (!isset($GLOBALS['xoopsSecurity']) || !$GLOBALS['xoopsSecurity']->check(false)) {
    http_response_code(403);
    die('Invalid security token');
}

$op        = Request::getString('op', '', 'POST');
$id        = Request::getInt('id', 0, 'POST');
$ids       = Request::getArray('ids', [], 'POST');
$data_name = Request::getInt('pk', 0, 'POST');
$data_sort = Request::getInt('name', 0, 'POST');
$value     = Request::getString('value', '', 'POST');

if ($id <= 0) {
    http_response_code(400);
    die('Invalid ID');
}

switch ($op) {
    case "add_data":
        die((string) add_data($id));

    case "del_data":
        die((string) del_data($id, $ids));

    case "update_value":
        die('已修改為：' . htmlspecialchars((string) update_value($id, $data_name, $data_sort, $value), ENT_QUOTES, 'UTF-8'));

    default:
        http_response_code(400);
        die('Invalid operation');
}

function get_user_rows($TadDataCenter, $id, $uid)
{
    if ($uid <= 0) {
        return [];
    }
    $TadDataCenter->set_col('uid_row', $id);
    $my_row     = (string) $TadDataCenter->getData($uid, 0);
    $all_my_row = array_filter(explode(',', $my_row), static function ($v) {
        return $v !== '' && $v !== '0';
    });
    return array_map('intval', $all_my_row);
}

function del_data($id, $ids = [])
{
    global $xoopsDB, $xoopsModule, $xoopsUser;
    $mod_name = $xoopsModule->dirname();
    $mid      = (int) $xoopsModule->mid();
    $uid      = $xoopsUser ? (int) $xoopsUser->uid() : 0;

    $can_del       = Utility::power_chk('del', $id, $mid, true, $mod_name);
    $TadDataCenter = new TadDataCenter($mod_name);
    $all_my_row    = get_user_rows($TadDataCenter, $id, $uid);

    if (!$can_del && empty($all_my_row)) {
        http_response_code(403);
        die('Permission denied');
    }

    $other_uid_row = null;
    foreach ($ids as $raw_data_name) {
        $target_row = (int) $raw_data_name;
        if ($target_row <= 1) {
            continue;
        }
        if ($can_del || in_array($target_row, $all_my_row, true)) {
            $sql = "DELETE FROM `" . $xoopsDB->prefix("{$mod_name}_data_center") . "`
            WHERE `mid` = ?
            AND `col_name` = ?
            AND `col_sn` = ?
            AND `data_name` = ?";
            $params = [$mid, 'id', $id, (string) $target_row];

            Utility::query($sql, 'isis', $params);

            if (in_array($target_row, $all_my_row, true)) {
                $all_my_row = array_diff($all_my_row, [$target_row]);
            } elseif ($can_del) {
                if ($other_uid_row === null) {
                    $other_uid_row = [];
                    $sql           = "SELECT `data_name`, `data_value` FROM `" . $xoopsDB->prefix("{$mod_name}_data_center") . "`
                    WHERE `mid` = ?
                    AND `col_name` = ?
                    AND `col_sn` = ?
                    AND `data_name` != ?";
                    $params = [$mid, 'uid_row', $id, (string) $uid];

                    $result = Utility::query($sql, 'isis', $params);
                    while (list($other_uid, $other_row) = $xoopsDB->fetchRow($result)) {
                        $other_uid_row[$other_uid] = array_map('intval', array_filter(explode(',', (string) $other_row), static function ($v) {
                            return $v !== '' && $v !== '0';
                        }));
                    }
                }
                foreach ($other_uid_row as $other_uid => $other_row_arr) {
                    if (in_array($target_row, $other_row_arr, true)) {
                        $other_row_arr              = array_diff($other_row_arr, [$target_row]);
                        $other_uid_row[$other_uid]  = $other_row_arr;
                        $TadDataCenter->set_col('uid_row', $id);
                        $TadDataCenter->saveCustomData([$other_uid => [implode(',', $other_row_arr)]]);
                    }
                }
            }
        }
    }

    if ($uid > 0) {
        $TadDataCenter->set_col('uid_row', $id);
        $TadDataCenter->saveCustomData([$uid => [implode(',', $all_my_row)]]);
    }
    return 'ok';
}

function add_data($id)
{
    global $xoopsDB, $xoopsModule, $xoopsUser;

    $mod_name = $xoopsModule->dirname();
    $mid      = (int) $xoopsModule->mid();
    if (!Utility::power_chk('add', $id, $mid, true, $mod_name)) {
        http_response_code(403);
        die('Permission denied');
    }

    $TadDataCenter = new TadDataCenter($mod_name);
    $uid           = $xoopsUser ? (int) $xoopsUser->uid() : 0;
    $all_my_row    = get_user_rows($TadDataCenter, $id, $uid);

    $sql = "SELECT `data_name`, `data_sort`
    FROM `" . $xoopsDB->prefix("{$mod_name}_data_center") . "`
    WHERE `mid` = ? AND `col_name` = 'id' AND `col_sn` = ?
    AND `data_name` = (
        SELECT MAX(CAST(`data_name` AS UNSIGNED))
        FROM `" . $xoopsDB->prefix("{$mod_name}_data_center") . "`
        WHERE `mid` = ? AND `col_name` = 'id' AND `col_sn` = ?
    )
    ORDER BY `data_sort`";
    $params = [$mid, $id, $mid, $id];

    $result        = Utility::query($sql, 'iiii', $params);
    $new_data_name = 0;
    $data_arr      = [];

    while (list($data_name, $data_sort) = $xoopsDB->fetchRow($result)) {
        $new_data_name                       = (int) $data_name + 1;
        $data_arr[$new_data_name][$data_sort] = '';
    }

    if ($new_data_name <= 1 || empty($data_arr)) {
        http_response_code(400);
        die('No columns found');
    }

    if ($uid > 0 && !in_array($new_data_name, $all_my_row, true)) {
        $all_my_row[] = $new_data_name;
    }

    $TadDataCenter->set_col('id', $id);
    $TadDataCenter->saveCustomData($data_arr);

    if ($uid > 0) {
        $TadDataCenter->set_col('uid_row', $id);
        $TadDataCenter->saveCustomData([$uid => [implode(',', $all_my_row)]]);
    }
    return $new_data_name;
}

function update_value($id, $data_name, $data_sort, $value)
{
    global $xoopsDB, $xoopsModule, $xoopsUser;

    $mod_name = $xoopsModule->dirname();
    $mid      = (int) $xoopsModule->mid();
    $uid      = $xoopsUser ? (int) $xoopsUser->uid() : 0;

    $can_modify    = Utility::power_chk('modify', $id, $mid, true, $mod_name);
    $TadDataCenter = new TadDataCenter($mod_name);
    $all_my_row    = get_user_rows($TadDataCenter, $id, $uid);

    if (!$can_modify && !in_array((int) $data_name, $all_my_row, true)) {
        http_response_code(403);
        die('Permission denied');
    }

    if ((int) $data_name <= 1) {
        http_response_code(400);
        die('Invalid row');
    }

    $sql = "UPDATE `" . $xoopsDB->prefix("{$mod_name}_data_center") . "`
    SET `data_value` = ?
    WHERE `mid` = ?
    AND `col_name` = 'id'
    AND `col_sn` = ?
    AND `data_name` = ?
    AND `data_sort` = ?";
    $params = [$value, $mid, $id, (string) $data_name, $data_sort];

    Utility::query($sql, 'siisi', $params);

    return $value;
}
