<?php

namespace Obuchalka\Comments;

use Bitrix\Main\Grid\Options as GridOptions;
use Bitrix\Main\UI\PageNavigation;

class CommentsGridBuilder
{
    private string $listId;
    private array $filter;
    private PageNavigation $nav;
    private array $urls;

    public function __construct(string $listId, array $filter = [], array $urls = [])
    {
        $this->listId = $listId;
        $this->filter = $filter;
        $this->urls = $urls + [
            'delete' => 'comments.php?action=delete&ID=',
            'list' => 'comments.php',
            'sessid' => bitrix_sessid(),
        ];
        $this->nav = $this->buildNavigation();
    }

    public function getNav(): PageNavigation
    {
        return $this->nav;
    }

    public function getColumns(): array
    {
        return [
            ["id" => "ID", "name" => 'ID', "sort" => "ID", "align" => "center", "default" => true],
            ["id" => "CREATED_DATE", "name" => 'Дата создания', "sort" => "CREATED_DATE", "align" => "center", "default" => true],
            ["id" => "AUTHOR", "name" => 'Автор', "sort" => "AUTHOR", "align" => "left", "default" => true],
            ["id" => "EMAIL", "name" => 'E-mail', "align" => "left", "default" => true],
            ["id" => "MESSAGE", "name" => 'Комментарий', "sort" => "MESSAGE", "align" => "left", "default" => true],
            ["id" => "ELEMENT_ID", "name" => 'Статья', "sort" => "ELEMENT_ID", "align" => "left", "default" => true],
        ];
    }

    public function getRows(): array
    {
        $totalCount = CommentsTable::getCount($this->filter);
        $this->nav->setRecordCount($totalCount);

        $comments = CommentsTable::getList([
            'select' => [
                "*",
                'AUTHOR_LAST_NAME' => 'USER.LAST_NAME',
                'AUTHOR_NAME' => 'USER.NAME',
                'AUTHOR_SECOND_NAME' => 'USER.SECOND_NAME',
                'AUTHOR_PHOTO' => 'USER.PERSONAL_PHOTO'
            ],
            'filter' => $this->filter,
            'order' => ['CREATED_DATE' => 'DESC'],
            'runtime' => [
                'USER' => [
                    'data_type' => \Bitrix\Main\UserTable::class,
                    'reference' => [
                        '=this.AUTHOR_ID' => 'ref.ID',
                    ]
                ],
            ],
            'limit' => $this->nav->getLimit(),
            'offset' => $this->nav->getOffset(),
        ])->fetchAll();

        $elementLinks = $this->getElementLinks(array_column($comments, 'ELEMENT_ID'));

        $rows = [];
        foreach ($comments as $comment) {
            $rows[] = $this->formatRow($comment, $elementLinks);
        }

        return $rows;
    }

    public function getActionPanel(): array
    {
        return [
            'GROUPS' => [
                [
                    'ITEMS' => [
                        [
                            'ID' => 'delete',
                            'TYPE' => 'BUTTON',
                            'TEXT' => 'Удалить',
                            'COLOR' => 'RED',
                            'ONCHANGE' => [
                                [
                                    'ACTION' => 'CALLBACK',
                                    'DATA' => [
                                        ['JS' => $this->getDeleteButtonJs()],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    private function buildNavigation(): PageNavigation
    {
        $gridOptions = new GridOptions($this->listId);
        $navParams = $gridOptions->GetNavParams();

        $nav = new PageNavigation($this->listId);
        $nav->allowAllRecords(true)
            ->setPageSize($navParams['nPageSize'])
            ->initFromUri();

        return $nav;
    }

    private function formatRow(array $comment, array $elementLinks = []): array
    {
        $id = (int)$comment['ID'];
        $isGuest = (int)$comment['AUTHOR_ID'] === 0;

        $authorName = $isGuest
            ? (string)$comment['AUTHOR']
            : trim($comment['AUTHOR_LAST_NAME'] . ' ' . $comment['AUTHOR_NAME'] . ' ' . $comment['AUTHOR_SECOND_NAME']);
        if ($authorName === '') {
            $authorName = 'Гость';
        }

        $elementId = (int)$comment['ELEMENT_ID'];
        $element = $elementLinks[$elementId] ?? null;
        if ($element) {
            $articleCell = '<a href="' . $element['url'] . '" target="_blank" title="Открыть страницу статьи">'
                . ($element['name'] !== '' ? $element['name'] : 'Статья ' . $elementId)
                . '</a>';
        } else {
            $articleCell = (string)$elementId;
        }

        $messageFull = (string)$comment['MESSAGE'];

        return [
            'id' => $id,
            'data' => [
                'ID' => $id,
                'CREATED_DATE' => $comment['CREATED_DATE'],
                'AUTHOR' => $isGuest
                    ? $this->inlineEditSpan($id, 'AUTHOR', (string)$comment['AUTHOR'], $authorName)
                    : htmlspecialcharsbx($authorName),
                'EMAIL' => $isGuest
                    ? $this->inlineEditSpan($id, 'EMAIL', (string)$comment['EMAIL'], (string)$comment['EMAIL'])
                    : '',
                'MESSAGE' => $this->inlineEditSpan($id, 'MESSAGE', $messageFull, mb_substr($messageFull, 0, 100)),
                'ELEMENT_ID' => $articleCell,
            ],
            'actions' => [
                [
                    'text' => 'Редактировать',
                    'onclick' => "if (typeof startRowInlineEdit === 'function') { startRowInlineEdit(" . $id . "); } else { alert('Файл модуля admin/comments.php на сервере устарел. Выгрузите его заново и сбросьте кеш.'); }",
                ],
                [
                    'text' => 'Удалить',
                    'onclick' => "if(confirm('Удалить комментарий?')) { window.location.href='" . $this->urls['delete'] . $id . "&sessid=" . $this->urls['sessid'] . "'; }",
                ],
            ],
        ];
    }

    /**
     * Ячейка с инлайн-редактированием: клик превращает значение в поле ввода.
     */
    private function inlineEditSpan(int $id, string $field, string $rawValue, string $displayValue): string
    {
        if ($displayValue === '') {
            $displayValue = '—';
        }

        return '<span class="ob-grid-edit" data-edit-id="' . $id . '" data-edit-field="' . $field
            . '" data-edit-value="' . htmlspecialcharsbx($rawValue)
            . '" title="Нажмите, чтобы изменить">' . htmlspecialcharsbx($displayValue) . '</span>';
    }

    /**
     * Ссылки на статьи по ELEMENT_ID: один пакетный запрос на страницу грида.
     * DETAIL_PAGE_URL подставляется ядром по настройкам инфоблока.
     */
    private function getElementLinks(array $elementIds): array
    {
        $result = [];

        $elementIds = array_values(array_unique(array_filter(array_map('intval', $elementIds))));
        if (empty($elementIds) || !\Bitrix\Main\Loader::includeModule('iblock')) {
            return $result;
        }

        $elements = \CIBlockElement::GetList(
            [],
            ['ID' => $elementIds, 'CHECK_PERMISSIONS' => 'N'],
            false,
            false,
            ['ID', 'NAME', 'DETAIL_PAGE_URL']
        );

        while ($element = $elements->GetNext()) {
            $url = str_replace('#SITE_DIR#', '/', (string)$element['DETAIL_PAGE_URL']);
            // если в URL остались неразрешённые токены шаблона — ссылку не показываем
            if ($url === '' || strpos($url, '#') !== false) {
                continue;
            }

            $result[(int)$element['ID']] = [
                'name' => (string)$element['NAME'],
                'url' => $url,
            ];
        }

        return $result;
    }

    private function getDeleteButtonJs(): string
    {
        return "
            var grid = BX.Main.gridManager.getInstanceById('{$this->listId}');
            var checkedRows = grid ? grid.getRows().getSelectedIds() : [];

            if (!checkedRows.length) {
                alert('Не выбрано ни одной записи');
                return;
            }

            if (!confirm('Удалить выбранные комментарии (' + checkedRows.length + ')?')) {
                return;
            }

            var form = document.createElement('form');
            form.method = 'POST';
            form.action = '{$this->urls['list']}';

            var sessidInput = document.createElement('input');
            sessidInput.type = 'hidden';
            sessidInput.name = 'sessid';
            sessidInput.value = BX.bitrix_sessid();
            form.appendChild(sessidInput);

            var actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action_button_{$this->listId}';
            actionInput.value = 'delete';
            form.appendChild(actionInput);

            checkedRows.forEach(function(id) {
                var idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'ID[]';
                idInput.value = id;
                form.appendChild(idInput);
            });

            document.body.appendChild(form);
            form.submit();
        ";
    }
}