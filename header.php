<?php
require_once dirname(dirname(__DIR__)) . '/mainfile.php';
// 啟用模組快取缺少本模組時 preload 不會執行，這裡自行補上自動載入（已載入則略過）
require_once __DIR__ . '/preloads/autoloader.php';
require_once XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
require_once __DIR__ . '/interface.php';
