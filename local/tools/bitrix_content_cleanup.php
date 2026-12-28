<?php
/**
 * Безопасная очистка контента obuchalka.net.
 * По умолчанию — только предпросмотр. Изменения выполняются отдельными POST-действиями.
 * Удалите файл после завершения работы.
 */
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';
global $USER, $APPLICATION;
if (!$USER->IsAdmin()) {
    http_response_code(403);
    die('Доступ только администратору.');
}
if (!CModule::IncludeModule('iblock')) die('Модуль инфоблоков не установлен.');

function cleanupH($value) { return htmlspecialcharsbx((string)$value); }
function cleanupKeepSections($iblockId) {
    $keep = [];
    $root = CIBlockSection::GetList([], ['IBLOCK_ID' => $iblockId, 'CODE' => 'bitriks'], false, ['ID', 'LEFT_MARGIN', 'RIGHT_MARGIN', 'IBLOCK_SECTION_ID'])->Fetch();
    if (!$root) return $keep;
    $branch = CIBlockSection::GetList(['LEFT_MARGIN' => 'ASC'], [
        'IBLOCK_ID' => $iblockId,
        '>=LEFT_MARGIN' => (int)$root['LEFT_MARGIN'],
        '<=RIGHT_MARGIN' => (int)$root['RIGHT_MARGIN'],
    ], false, ['ID']);
    while ($section = $branch->Fetch()) $keep[(int)$section['ID']] = true;
    $parentId = (int)$root['IBLOCK_SECTION_ID'];
    while ($parentId > 0) {
        $keep[$parentId] = true;
        $parent = CIBlockSection::GetByID($parentId)->Fetch();
        $parentId = $parent ? (int)$parent['IBLOCK_SECTION_ID'] : 0;
    }
    return array_keys($keep);
}
function cleanupKeepElements($iblockId) {
    $keep = [];
    $items = CIBlockElement::GetList(['ID' => 'ASC'], [
        'IBLOCK_ID' => $iblockId,
        'SECTION_CODE' => 'bitriks',
        'INCLUDE_SUBSECTIONS' => 'Y',
        'CHECK_PERMISSIONS' => 'N',
    ], false, false, ['ID']);
    while ($item = $items->Fetch()) $keep[(int)$item['ID']] = true;
    return array_keys($keep);
}
function cleanupCandidates($iblockId) {
    $keepSections = cleanupKeepSections($iblockId);
    $keepElements = cleanupKeepElements($iblockId);
    $sectionFilter = ['IBLOCK_ID' => $iblockId, 'ACTIVE' => 'Y'];
    $elementFilter = ['IBLOCK_ID' => $iblockId, 'ACTIVE' => 'Y'];
    if ($keepSections) $sectionFilter['!ID'] = $keepSections;
    if ($keepElements) $elementFilter['!ID'] = $keepElements;
    $sections = [];
    $result = CIBlockSection::GetList(['NAME' => 'ASC'], $sectionFilter, false, ['ID', 'NAME', 'CODE', 'ACTIVE']);
    while ($row = $result->Fetch()) $sections[] = $row;
    $elements = [];
    $result = CIBlockElement::GetList(['NAME' => 'ASC'], $elementFilter, false, false, ['ID', 'NAME', 'CODE', 'ACTIVE']);
    while ($row = $result->Fetch()) $elements[] = $row;
    return ['sections' => $sections, 'elements' => $elements];
}
function cleanupFindReferences() {
    $references = [];
    $root = $_SERVER['DOCUMENT_ROOT'];
    $paths = [$root . '/local'];
    foreach (['about', 'articles', 'services', 'contacts', 'search', 'threads', 'personal', 'auth'] as $directory) {
        if (is_dir($root . '/' . $directory)) $paths[] = $root . '/' . $directory;
    }
    $paths[] = $root . '/index.php';
    foreach ($paths as $path) {
        $files = is_file($path) ? new ArrayIterator([$path]) : new RecursiveIteratorIterator(new RecursiveCallbackFilterIterator(
            new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),
            static function ($current) {
                if ($current->isDir()) return !in_array($current->getFilename(), ['.git', 'node_modules', 'cache', 'upload'], true);
                return $current->isFile() && strtolower($current->getExtension()) === 'php' && $current->getSize() <= 2000000;
            }
        ));
        foreach ($files as $file) {
            $filename = is_string($file) ? $file : $file->getPathname();
            $content = file_get_contents($filename);
            if ($content === false) continue;
            $ids = [];
            if (preg_match_all('/["\']?IBLOCK_ID["\']?\s*(?:=>|=)\s*["\']?(\d+)/i', $content, $matches)) {
                $ids = array_merge($ids, $matches[1]);
            }
            if (preg_match_all('/["\']?IBLOCK_CODE["\']?\s*(?:=>|=)\s*["\']([^"\']+)["\']/i', $content, $matches)) {
                $codes = $matches[1];
                foreach ($codes as $code) {
                    $found = CIBlock::GetList([], ['CODE' => $code, 'CHECK_PERMISSIONS' => 'N'])->Fetch();
                    if ($found) $ids[] = $found['ID'];
                }
            }
            $relative = str_replace($root . '/', '', str_replace('\\', '/', $filename));
            foreach (array_unique($ids) as $id) $references[(int)$id][] = $relative;
        }
    }
    foreach ($references as &$pathsForId) $pathsForId = array_values(array_unique($pathsForId));
    return $references;
}

$articlesIblockId = 10;
$modernHome = CIBlock::GetList([], ['CODE' => 'modern_home', 'CHECK_PERMISSIONS' => 'N'])->Fetch();
$keepIblockIds = [$articlesIblockId];
if ($modernHome) $keepIblockIds[] = (int)$modernHome['ID'];
$references = cleanupFindReferences();
$messages = [];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_bitrix_sessid()) {
        $errors[] = 'Сессия устарела. Обновите страницу.';
    } else {
        $action = (string)($_POST['action'] ?? '');
        $confirmation = (string)($_POST['confirmation'] ?? '');
        if ($action === 'deactivate' && $confirmation === 'DEACTIVATE') {
            $candidates = cleanupCandidates($articlesIblockId);
            $elementObject = new CIBlockElement();
            $sectionObject = new CIBlockSection();
            $doneElements = 0;
            $doneSections = 0;
            foreach ($candidates['elements'] as $item) {
                if ($elementObject->Update((int)$item['ID'], ['ACTIVE' => 'N'])) $doneElements++;
                else $errors[] = 'Статья ID ' . $item['ID'] . ': ' . $elementObject->LAST_ERROR;
            }
            foreach ($candidates['sections'] as $item) {
                if ($sectionObject->Update((int)$item['ID'], ['ACTIVE' => 'N'])) $doneSections++;
                else $errors[] = 'Раздел ID ' . $item['ID'] . ': ' . $sectionObject->LAST_ERROR;
            }
            $messages[] = "Деактивировано статей: {$doneElements}; разделов: {$doneSections}.";
        } elseif ($action === 'delete_iblocks' && $confirmation === 'DELETE') {
            $selected = array_map('intval', (array)($_POST['iblocks'] ?? []));
            if (!$selected) {
                $errors[] = 'Не выбран ни один инфоблок.';
            }
            foreach (array_unique($selected) as $id) {
                if (in_array($id, $keepIblockIds, true) || !empty($references[$id])) {
                    $errors[] = "Инфоблок ID {$id} защищён или используется в коде.";
                    continue;
                }
                if (CIBlock::Delete($id)) $messages[] = "Удалён инфоблок ID {$id}.";
                else $errors[] = "Не удалось удалить инфоблок ID {$id}.";
            }
        } else {
            $errors[] = 'Некорректное действие или текст подтверждения.';
        }
    }
}

$candidates = cleanupCandidates($articlesIblockId);
$iblocks = [];
$allIblocks = CIBlock::GetList(['IBLOCK_TYPE' => 'ASC', 'NAME' => 'ASC'], ['CHECK_PERMISSIONS' => 'N']);
while ($iblock = $allIblocks->Fetch()) {
    if (in_array((int)$iblock['ID'], $keepIblockIds, true)) continue;
    $id = (int)$iblock['ID'];
    $countResult = CIBlockElement::GetList([], ['IBLOCK_ID' => $id, 'CHECK_PERMISSIONS' => 'N'], false, false, ['ID']);
    $iblock['ELEMENTS_COUNT'] = $countResult ? (int)$countResult->SelectedRowsCount() : 0;
    $iblock['REFERENCES'] = $references[$id] ?? [];
    $iblocks[] = $iblock;
}
?><!doctype html>
<html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Очистка контента — предпросмотр</title>
<style>body{font:15px/1.55 Arial,sans-serif;background:#f3f1e9;color:#17231f;margin:0;padding:30px}main{max-width:1200px;margin:auto}section{background:#fffef9;border:1px solid #d8d8cf;border-radius:12px;padding:24px;margin-bottom:20px}h1,h2{margin-top:0}table{width:100%;border-collapse:collapse}th,td{padding:10px;border-bottom:1px solid #e4e4dc;text-align:left;vertical-align:top}th{background:#e9e6dc}code{background:#e9e6dc;padding:2px 5px}.ok{background:#e4f4ce;padding:12px}.error{background:#ffe1d8;padding:12px}.warning{background:#fff1c9;padding:12px}.button{border:0;border-radius:7px;padding:12px 18px;background:#14221d;color:#fff;font-weight:700;cursor:pointer}.danger{background:#a52d20}.small{font-size:12px;color:#667069}input[type=text]{padding:10px;min-width:220px}li{margin:4px 0}label{display:inline-flex;gap:8px;align-items:center}fieldset{border:0;padding:0}details{margin-top:8px}</style></head><body><main>
<h1>Очистка контента</h1>
<section class="warning"><strong>Сначала создайте резервную копию базы.</strong><br>Сохраняются инфоблок статей <code>ID 10</code>, ветка раздела <code>bitriks</code> и инфоблок <code>modern_home</code>. Статьи и разделы только деактивируются. Удаление инфоблоков необратимо.</section>
<? foreach ($messages as $message): ?><section class="ok"><?= cleanupH($message) ?></section><? endforeach; ?>
<? foreach ($errors as $error): ?><section class="error"><?= cleanupH($error) ?></section><? endforeach; ?>

<section><h2>1. Статьи и разделы вне Битрикс</h2><p>Будут деактивированы: <strong><?= count($candidates['elements']) ?> статей</strong> и <strong><?= count($candidates['sections']) ?> разделов</strong>. Контент останется в базе.</p>
<details><summary>Показать кандидатов</summary><h3>Статьи</h3><ul><? foreach (array_slice($candidates['elements'], 0, 100) as $item): ?><li>ID <?= (int)$item['ID'] ?> — <?= cleanupH($item['NAME']) ?> <code><?= cleanupH($item['CODE']) ?></code></li><? endforeach; ?></ul><h3>Разделы</h3><ul><? foreach ($candidates['sections'] as $item): ?><li>ID <?= (int)$item['ID'] ?> — <?= cleanupH($item['NAME']) ?> <code><?= cleanupH($item['CODE']) ?></code></li><? endforeach; ?></ul></details>
<form method="post" onsubmit="return confirm('Деактивировать все перечисленные статьи и разделы?')"><?= bitrix_sessid_post() ?><input type="hidden" name="action" value="deactivate"><p><label>Для подтверждения введите <strong>DEACTIVATE</strong>: <input type="text" name="confirmation" required autocomplete="off"></label></p><button class="button" type="submit">Деактивировать перечисленное</button></form></section>

<section><h2>2. Инфоблоки, кроме статей и modern_home</h2><p>Ничего не выбрано по умолчанию. Инфоблоки со ссылками в PHP-коде защищены.</p><form method="post" onsubmit="return confirm('Удалить выбранные инфоблоки вместе с их элементами? Это необратимо.')"><?= bitrix_sessid_post() ?><input type="hidden" name="action" value="delete_iblocks">
<table><thead><tr><th>Выбор</th><th>ID</th><th>Название / код</th><th>Тип</th><th>Элементов</th><th>Использование в коде</th></tr></thead><tbody>
<? if (!$iblocks): ?><tr><td colspan="6">Других инфоблоков не найдено.</td></tr><? endif; ?>
<? foreach ($iblocks as $iblock): $id = (int)$iblock['ID']; $protected = !empty($iblock['REFERENCES']); ?><tr>
<td><?php if ($protected): ?>Защищён<?php else: ?><label><input type="checkbox" name="iblocks[]" value="<?= $id ?>">Удалить</label><?php endif; ?></td>
<td><?= $id ?></td><td><strong><?= cleanupH($iblock['NAME']) ?></strong><br><code><?= cleanupH($iblock['CODE']) ?></code></td><td><?= cleanupH($iblock['IBLOCK_TYPE_ID']) ?></td><td><?= (int)$iblock['ELEMENTS_COUNT'] ?></td>
<td><?php if ($protected): ?><ul><?php foreach (array_slice($iblock['REFERENCES'], 0, 10) as $reference): ?><li><code><?= cleanupH($reference) ?></code></li><?php endforeach; ?></ul><?php else: ?>Не обнаружено<?php endif; ?></td></tr><? endforeach; ?>
</tbody></table><p><label>Для подтверждения введите <strong>DELETE</strong>: <input type="text" name="confirmation" required autocomplete="off"></label></p><button class="button danger" type="submit">Удалить только выбранные инфоблоки</button></form></section>
<section class="small">После завершения удалите <code>local/tools/bitrix_content_cleanup.php</code> и очистите кеш Bitrix. Проверка ссылок является дополнительной защитой, но не заменяет резервную копию и ручной предпросмотр.</section>
</main></body></html>
