# tad_search 開發指引

## 模組概述

- 用途：建置供使用者查詢資料的 XOOPS 模組（資料查詢），支援匯入 Excel 建立查詢表、線上新增／修改／刪除與匯出 Excel、多種查詢與篩選模式、依群組限制欄位可見性及自動綁定 Email／姓名／學校代碼，並支援複製並修改目錄名稱以無限次重複安裝。
- 重要入口與目錄：
  - 前台：`index.php`（列表、查詢、表單與匯入）、`ajax.php`（線上新增／修改／刪除列資料）、`excel_export.php`（匯出 `.xlsx`）
  - 後台：`admin/main.php`（資料管理介面）、`admin/menu.php`
  - 核心類別：`class/Tad_search.php`（查詢、匯入、CRUD、權限與綁定）、`class/Tools.php`（條件組合與管理權限檢查）、`class/Update.php`、`class/Helper.php`；自動載入於 `preloads/autoloader.php`
  - 區塊：`blocks/tad_search_show.php`（指定資料查詢）、`blocks/tad_search_index.php`（可查詢之資料）
  - 樣板：`templates/`（`tad_search_index.tpl`、`tad_search_admin.tpl`、`op_tad_search_*.tpl`、`sub_*.tpl`）與 `templates/blocks/`
  - 安裝與資料表：`xoops_version.php`、`sql/mysql.sql`、`include/onInstall.php`、`include/onUpdate.php`、`include/onUninstall.php`
  - 語系與紀錄：`language/tchinese_utf8/`、`language/english/`、`README`

## 上層 XOOPS 開發指引

- 網站層共用規範：`../../CLAUDE.md`（相對於本檔）。已在 context 中就不重讀；否則在修改程式／樣板／資料表或安排測試前先讀。
- 讀不到時明確回報；與本檔規則衝突時先指出，不自行取捨。

## 開工前讀什麼

| 任務主題 | 先讀文件 |
|---|---|
| 模組定義、資料表、偏好設定與區塊註冊 | `xoops_version.php`、`sql/mysql.sql` |
| 查詢顯示、匯入、綁定與權限核心邏輯 | `class/Tad_search.php`、`class/Tools.php` |
| 前後台流程與路由 | `index.php`、`admin/main.php` |
| 線上編輯資料與 Excel 匯出 | `ajax.php`、`excel_export.php` |
| 區塊顯示與編輯選項 | `blocks/tad_search_show.php`、`blocks/tad_search_index.php` |
| 安裝與版本升級 | `include/onInstall.php`、`include/onUpdate.php` |
| 前後台樣板 | `templates/tad_search_index.tpl`、`templates/tad_search_admin.tpl`、`templates/op_tad_search_show.tpl` |

## 編碼慣例

- **支援複製目錄重複安裝**：不可將模組目錄名或資料表名寫死為 `tad_search`。目錄名透過 `basename(__DIR__)`、`$xoopsModule->dirname()` 或區塊 `$options[0]` 動態取得；資料表分別為 `{$dirname}`、`{$dirname}_data_center`、`{$dirname}_files_center`。`xoops_version.php` 在非 `tad_search` 目錄時會動態產生對應 SQL 與圖示至 `uploads/tad_search/`。
- **資料儲存與權限**：主表僅存查詢設定與欄位定義（`columns`），查詢列資料、`config` 與使用者列紀錄（`uid_row`）皆透過 `TadDataCenter` 存取於 `{$dirname}_data_center`；項目權限（`view`、`add`、`modify`、`del`）由 `Utility::save_perm()`／`del_perm()` 管理。
- **命名空間與管理檢查**：核心類別命名空間固定為 `XoopsModules\Tad_search`；管理權限透過 `Tools::chk_is_adm()` 並搭配動態 session 鍵 `$_SESSION["{$dirname}_adm"]` 檢查。

## 驗證

- 語法檢查：修改 PHP 後依 `../../CLAUDE.md` 的 PowerShell 指令，分別以 PHP 8.3 與 8.5 執行 `php -l`，確認無語法錯誤。
- 功能手動驗證：於本機 `http://localhost/modules/tad_search/` 與後台 `admin/main.php` 確認列表、查詢顯示、線上新增／編輯／刪除（`ajax.php`）、Excel 匯入與匯出（`excel_export.php`）及兩個區塊皆正常顯示且無 PHP／Smarty 錯誤。

## 瀏覽網站

需要瀏覽或操作網頁時使用 ego-browser skill。需要登入時記下 TaskSpace ID，呼叫 `handOff()` 後停下（不呼叫 `finish()`），等我回覆「已登入」或「登入完成」再接回同一個 TaskSpace。

## 修補追蹤與交接

若模組根目錄有 `MODULE-CHECK.md`，接手稽核或修補前先讀問題清單與最近一筆紀錄（最新在最上方），再依問題編號核對原始碼及驗證結果。「已修正但未驗證」不等於結案。追蹤檔不是開發指引，也不構成修改授權。
