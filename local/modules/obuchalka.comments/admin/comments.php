<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_admin_before.php");

use Bitrix\Main\Context;
use Obuchalka\Comments\CommentsDeleteHandler;
use Obuchalka\Comments\CommentsGridBuilder;
use Obuchalka\Comments\CommentsTable as Comments;

IncludeModuleLangFile(__FILE__);

Bitrix\Main\Loader::IncludeModule("obuchalka.comments");

$list_id = 'admin_grid_comments';
$request = Context::getCurrent()->getRequest();

// доступ только для администраторов
if (!$USER->IsAdmin()) {
    $APPLICATION->AuthForm('Доступ к списку комментариев имеют только администраторы.');
}

/**
 * Фильтр
 */
$filterOption = new Bitrix\Main\UI\Filter\Options('filter_' . $list_id);
$filterData = $filterOption->getFilter([]);

$filter = [];

if (!empty($filterData['ID'])) {
    $filter['ID'] = $filterData['ID'];
}
if (!empty($filterData['NAME'])) {
    $filter['%AUTHOR'] = $filterData['NAME'];
}
if (!empty($filterData['MESSAGE'])) {
    $filter['%MESSAGE'] = $filterData['MESSAGE'];
}

/**
 * Список полей фильтра
 */
$filter_list = [
    [
        "id" => "ID",
        'type' => 'number',
        "name" => 'ID комментария',
        "default" => true,
    ],
    [
        "id" => "NAME",
        'type' => 'text',
        "name" => 'Автор',
        "default" => true,
    ],
    [
        "id" => "MESSAGE",
        'type' => 'text',
        "name" => 'Текст комментария',
        "default" => true,
    ],
];

/**
 * Инлайн-редактирование поля комментария из грида
 */
if ($request->getRequestMethod() === 'POST' && (string)$request->get('action') === 'inline_save') {
    header('Content-Type: application/json; charset=UTF-8');

    $inlineFail = function (string $message) {
        echo json_encode(['status' => 'error', 'error' => $message], JSON_UNESCAPED_UNICODE);
        die();
    };
    $inlineOk = function () {
        echo json_encode(['status' => 'ok'], JSON_UNESCAPED_UNICODE);
        die();
    };

    if (!check_bitrix_sessid()) {
        $inlineFail('Сессия устарела. Обновите страницу и попробуйте снова.');
    }

    $id = (int)$request->getPost('ID');
    $field = (string)$request->getPost('FIELD');
    $value = trim((string)$request->getPost('VALUE'));

    $comment = $id > 0
        ? Comments::getByPrimary($id, ['select' => ['ID', 'AUTHOR_ID']])->fetch()
        : null;

    if (!$comment) {
        $inlineFail('Комментарий не найден.');
    }

    if (!in_array($field, ['MESSAGE', 'AUTHOR', 'EMAIL'], true)) {
        $inlineFail('Недопустимое поле для редактирования.');
    }

    if ($field === 'MESSAGE') {
        if ($value === '' || mb_strlen($value) > 255) {
            $inlineFail('Текст комментария обязателен и не может быть длиннее 255 символов.');
        }
    } else {
        if ((int)$comment['AUTHOR_ID'] > 0) {
            $inlineFail('Имя и e-mail можно менять только у гостевых комментариев.');
        }
        if (mb_strlen($value) > 255) {
            $inlineFail('Значение не может быть длиннее 255 символов.');
        }
    }

    $result = Comments::update($id, [$field => $value]);
    if (!$result->isSuccess()) {
        $inlineFail(implode(', ', $result->getErrorMessages()));
    }

    $inlineOk();
}

/**
 * Удаление: одиночное (GET-ссылка из строки грида) и групповое (POST из панели действий)
 */
$deleteHandler = new CommentsDeleteHandler($list_id, $filter);
if ($deleteHandler->handle($request)) {
    LocalRedirect('comments.php?lang=' . LANGUAGE_ID);
}

$APPLICATION->SetTitle('Комментарии статей');

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_admin_after.php");
?>

<div class="adm-toolbar-panel-container">
    <div class="adm-toolbar-panel-flexible-space">
        <?php
        $APPLICATION->IncludeComponent('bitrix:main.ui.filter', '', [
            'FILTER_ID' => $list_id,
            'GRID_ID' => $list_id,
            'FILTER' => $filter_list,
            'ENABLE_LIVE_SEARCH' => true,
            'ENABLE_LABEL' => true
        ]);
        ?>
    </div>
    <div class="adm-toolbar-panel-align-right">
    </div>
</div>
<div style="margin:12px 0;color:#7a8288;font-size:12px">
    Чтобы изменить комментарий, нажмите на текст с меткой «✎» в колонке «Комментарий», «Автор» или «E-mail» либо выберите «Редактировать» в меню строки — поля откроются прямо в гриде.
</div>
<?php
/**
 * Формирование грида
 */
$gridBuilder = new CommentsGridBuilder($list_id, $filter, [
    'delete' => 'comments.php?action=delete&lang=' . LANGUAGE_ID . '&ID=',
    'list' => 'comments.php?lang=' . LANGUAGE_ID,
    'sessid' => bitrix_sessid(),
]);

$columns = $gridBuilder->getColumns();
$rows = $gridBuilder->getRows();
$nav = $gridBuilder->getNav();
$actionPanel = $gridBuilder->getActionPanel();

$APPLICATION->IncludeComponent(
    'bitrix:main.ui.grid',
    '',
    [
        'GRID_ID' => $list_id,
        'COLUMNS' => $columns,
        'ROWS' => $rows,
        'NAV_OBJECT' => $nav,
        'SHOW_ROW_CHECKBOXES' => true,
        'SHOW_CHECK_ALL_CHECKBOXES' => true,
        'SHOW_ROW_ACTIONS_MENU' => true,
        'SHOW_GRID_SETTINGS_MENU' => true,
        'SHOW_NAVIGATION_PANEL' => true,
        'SHOW_PAGINATION' => true,
        'SHOW_SELECTED_COUNTER' => true,
        'SHOW_ACTION_PANEL' => true,
        'ACTION_PANEL' => $actionPanel,
        'AJAX_MODE' => 'Y',
        'AJAX_OPTION_JUMP' => 'N',
        'AJAX_OPTION_HISTORY' => 'N',
        'PAGE_SIZES' => [
            ['NAME' => "5", 'VALUE' => '5'],
            ['NAME' => "10", 'VALUE' => '10'],
            ['NAME' => "20", 'VALUE' => '20'],
            ['NAME' => "50", 'VALUE' => '50'],
        ],
    ],
    false,
    ['HIDE_ICONS' => true]
);
?>

<style>
    .main-grid-cell-content .ob-grid-edit { cursor: pointer; border-bottom: 1px dashed rgba(0,0,0,.35); }
    .main-grid-cell-content .ob-grid-edit:hover { border-bottom-color: #2067b0; }
    .main-grid-cell-content .ob-grid-edit::after { content: ' ✎'; color: #9ca3a9; font-size: 11px; }
    .ob-grid-edit-wrap { display: inline-flex; flex-direction: column; gap: 6px; min-width: 280px; max-width: 480px; }
    .ob-grid-edit-wrap textarea, .ob-grid-edit-wrap input { width: 100%; box-sizing: border-box; padding: 6px 8px; border: 1px solid #c5ccd2; border-radius: 3px; font: inherit; font-size: 13px; }
    .ob-grid-edit-wrap textarea { min-height: 88px; resize: vertical; }
    .ob-grid-edit-actions { display: flex; gap: 8px; }
    .ob-grid-edit-actions button { padding: 4px 12px; border: 1px solid #c5ccd2; border-radius: 3px; background: #fff; cursor: pointer; font-size: 13px; }
    .ob-grid-edit-actions .ob-grid-edit-save { background: #2067b0; border-color: #2067b0; color: #fff; }
    .ob-grid-edit-actions .ob-grid-edit-save:hover { background: #1b5697; }
</style>

<script>
(function () {
    'use strict';

    var gridId = <?= json_encode($list_id) ?>;
    var langId = <?= json_encode(LANGUAGE_ID) ?>;

    /**
     * Кнопка «Редактировать» в меню строки: открывает все редактируемые поля строки сразу.
     */
    window.startRowInlineEdit = function (id) {
        var cells = document.querySelectorAll('[data-edit-id="' + parseInt(id, 10) + '"]');
        var firstInput = null;

        cells.forEach(function (cell) {
            if (cell.querySelector('.ob-grid-edit-wrap')) {
                return;
            }
            startInlineEdit(cell);
            if (!firstInput) {
                firstInput = cell.querySelector('textarea, input');
            }
        });

        if (firstInput) {
            firstInput.focus();
        }
    };

    function reloadGrid() {
        var grid = (window.BX && BX.Main && BX.Main.gridManager) ? BX.Main.gridManager.getInstanceById(gridId) : null;
        if (grid) {
            grid.reloadTable('GET', {});
        } else {
            window.location.reload();
        }
    }

    function restoreCell(cell, originalHtml) {
        cell.innerHTML = originalHtml;
    }

    function saveInline(id, field, value, cell, originalHtml) {
        var data = new FormData();
        data.append('sessid', BX.bitrix_sessid());
        data.append('action', 'inline_save');
        data.append('ID', id);
        data.append('FIELD', field);
        data.append('VALUE', value);

        fetch('comments.php?lang=' + langId, { method: 'POST', body: data, credentials: 'same-origin' })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('bad response');
                }
                return response.json();
            })
            .then(function (result) {
                if (result && result.status === 'ok') {
                    reloadGrid();
                } else {
                    alert(result && result.error ? result.error : 'Ошибка сохранения');
                    restoreCell(cell, originalHtml);
                }
            })
            .catch(function () {
                alert('Ошибка сети при сохранении. Попробуйте ещё раз.');
                restoreCell(cell, originalHtml);
            });
    }

    function startInlineEdit(cell) {
        var originalHtml = cell.innerHTML;
        var id = cell.getAttribute('data-edit-id');
        var field = cell.getAttribute('data-edit-field');
        var value = cell.getAttribute('data-edit-value') || '';

        var wrap = document.createElement('div');
        wrap.className = 'ob-grid-edit-wrap';

        var input = document.createElement(field === 'MESSAGE' ? 'textarea' : 'input');
        input.value = value;
        input.maxLength = 255;
        if (field === 'MESSAGE') {
            input.rows = 4;
        }

        var actions = document.createElement('div');
        actions.className = 'ob-grid-edit-actions';

        var saveBtn = document.createElement('button');
        saveBtn.type = 'button';
        saveBtn.className = 'ob-grid-edit-save';
        saveBtn.textContent = 'Сохранить';

        var cancelBtn = document.createElement('button');
        cancelBtn.type = 'button';
        cancelBtn.textContent = 'Отмена';

        actions.appendChild(saveBtn);
        actions.appendChild(cancelBtn);
        wrap.appendChild(input);
        wrap.appendChild(actions);

        cell.innerHTML = '';
        cell.appendChild(wrap);
        input.focus();

        function finish(save) {
            if (!save) {
                restoreCell(cell, originalHtml);
                return;
            }
            if (field === 'MESSAGE' && !input.value.trim()) {
                alert('Комментарий не может быть пустым');
                return;
            }
            saveInline(id, field, input.value, cell, originalHtml);
        }

        saveBtn.addEventListener('click', function () { finish(true); });
        cancelBtn.addEventListener('click', function () { finish(false); });
        input.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                finish(false);
            }
            if (event.key === 'Enter' && (field !== 'MESSAGE' || event.ctrlKey || event.metaKey)) {
                event.preventDefault();
                finish(true);
            }
        });
    }

    document.addEventListener('click', function (event) {
        var cell = event.target && event.target.closest ? event.target.closest('[data-edit-field]') : null;
        if (!cell || cell.querySelector('.ob-grid-edit-wrap')) {
            return;
        }
        event.preventDefault();
        startInlineEdit(cell);
    });
})();
</script>
