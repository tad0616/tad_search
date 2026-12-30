<?php
defined('XOOPS_ROOT_PATH') || exit('Restricted access');

if (!function_exists('tad_search_clone_blocks')) {
    /**
     * 為複製安裝的模組產生 blocks/{目錄}_func.php，宣告它自己的區塊函式
     *
     * @param string $dir 模組目錄的完整路徑
     * @return bool tad_search 本身或檔案已是最新時也回傳 true；無法寫入時回傳 false
     */
    function tad_search_clone_blocks($dir)
    {
        $dirname = basename($dir);
        if ('tad_search' === $dirname || !preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $dirname)) {
            return true;
        }
        $code = "<?php\n// 由 include/clone_blocks.php 自動產生，請勿修改\n";
        foreach (['show', 'show_edit', 'index', 'index_edit'] as $func) {
            $code .= "if (!function_exists('{$dirname}_{$func}')) {\n"
                . "    function {$dirname}_{$func}(\$options = '')\n    {\n"
                . "        return tad_search_block_{$func}(\$options);\n    }\n}\n";
        }
        $file = "{$dir}/blocks/{$dirname}_func.php";
        if (is_file($file) && file_get_contents($file) === $code) {
            return true;
        }

        return strlen($code) === @file_put_contents($file, $code);
    }
}
