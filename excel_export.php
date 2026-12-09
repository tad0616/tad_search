<?php
use Xmf\Request;
use XoopsModules\Tadtools\TadDataCenter;
use XoopsModules\Tad_search\Tad_search;
use XoopsModules\Tad_search\Tools;
/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';
Tools::chk_is_adm('', '', __FILE__, __LINE__);

/*-----------變數過濾----------*/
$op = Request::getString('op');
$id = Request::getInt('id');
$tad_search_dirname = basename(__DIR__);

$search = Tad_search::get($tad_search_dirname, ['id' => $id]);
if (empty($search)) {
    redirect_header('index.php', 3, _MD_TADSEARCH_NO_QUERY_CRITERIA);
}

if (!Tad_search::has_tad_base()) {
    redirect_header('index.php', 3, _MD_TADSEARCH_NEED_TAD_BASE);
}

require_once XOOPS_ROOT_PATH . '/modules/tad_base/vendor/autoload.php';
$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
//----------內容-----------//
$raw_title   = preg_replace('/[\r\n"\\\\\/:*?<>|]+/', '_', (string) ($search['title'] ?? 'export'));
$title       = "{$raw_title}-" . date("Y-m-d-H-i-s");
$sheet_title = mb_substr($raw_title !== '' ? $raw_title : 'Sheet1', 0, 31, 'UTF-8');
$spreadsheet->setActiveSheetIndex(0); //設定預設顯示的工作表
$objActSheet = $spreadsheet->getActiveSheet(); //指定預設工作表為 $objActSheet
$objActSheet->setTitle($sheet_title); //設定標題

// 抓出標題資料

$col = 0;
foreach ($search['columns_arr'] as $col_title => $column) {
    $tag = '';
    if (isset($column['type'])) {
        if ($column['type'] == _MD_TADSEARCH_DATE) {
            $tag .= '[d]';
        } elseif ($column['type'] == _MD_TADSEARCH_DATETIME) {
            $tag .= '[dt]';
        } elseif ($column['type'] == _MD_TADSEARCH_PHONE) {
            $tag .= '[p]';
        } elseif ($column['type'] == _MD_TADSEARCH_TEXT) {
            $tag .= '[t]';
        } elseif ($column['type'] == _MD_TADSEARCH_NAME) {
            $tag .= '[n]';
        }
    }

    if (isset($column['groups']) && !empty($column['groups'])) {
        $tag .= '(g)';
    }
    if (isset($column['hide']) && $column['hide'] == 1) {
        $tag .= '(h)';
    }

    if (isset($column['search'])) {
        if ($column['search'] == 'bind email') {
            $tag .= '(e)';
        } elseif ($column['search'] == 'bind name') {
            $tag .= '(n)';
        } elseif ($column['search'] == 'bind schoolcode') {
            $tag .= '(s)';
        } elseif ($column['search'] == 'or like') {
            $tag .= '(%)';
        } elseif ($column['search'] == 'or same') {
            $tag .= '(=)';
        } elseif ($column['search'] == 'and like') {
            $tag .= '(%%)';
        } elseif ($column['search'] == 'and same') {
            $tag .= '(==)';
        }
    }

    $objActSheet->setCellValue([$col + 1, 1], $col_title . $tag); //直欄從1開始，橫列從1開始
    $col++;
}

$TadDataCenter = new TadDataCenter($tad_search_dirname);
$TadDataCenter->set_col('id', $id);
$data_arr = $TadDataCenter->getData();
unset($data_arr[1]);

foreach ($data_arr as $row => $data) {
    foreach ($data as $col => $val) {
        $objActSheet->setCellValue([(int) $col + 1, (int) $row], $val);
    }
}

$safe_filename = rawurlencode($title . '.xlsx');
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"{$title}.xlsx\"; filename*=UTF-8''{$safe_filename}");
header('Cache-Control: max-age=0');
$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');

// 避免excel下載錯誤訊息
while (ob_get_level() > 0) {
    ob_end_clean();
}
$objWriter->setPreCalculateFormulas(false);
$objWriter->save('php://output');
exit;
