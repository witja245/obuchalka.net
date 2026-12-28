<?php

namespace Obuchalka\Comments;

use Bitrix\Main\Request;

class CommentsDeleteHandler
{
    private string $listId;
    private array $filter;

    public function __construct(string $listId, array $filter = [])
    {
        $this->listId = $listId;
        $this->filter = $filter;
    }

    /**
     * Обрабатывает и групповое, и одиночное удаление.
     * Возвращает true, если было произведено удаление (для последующего редиректа)
     */
    public function handle(Request $request): bool
    {
        if (!$this->checkAdmin()) {
            return false;
        }

        if ($this->handleBulkDelete($request)) {
            return true;
        }

        if ($this->handleSingleDelete($request)) {
            return true;
        }

        return false;
    }

    private function checkAdmin(): bool
    {
        global $USER;

        return $USER && method_exists($USER, 'IsAdmin') && $USER->IsAdmin();
    }

    private function handleBulkDelete(Request $request): bool
    {
        if (!$request->isPost() || !check_bitrix_sessid()) {
            return false;
        }

        $actionButton = $request->get('action_button_' . $this->listId);
        if ($actionButton !== 'delete') {
            return false;
        }

        $ids = $request->get('ID');
        $actionAll = $request->get('action_all_rows_' . $this->listId);

        if ($actionAll === 'Y') {
            $allRows = CommentsTable::getList([
                'select' => ['ID'],
                'filter' => $this->filter,
            ])->fetchAll();
            $ids = array_column($allRows, 'ID');
        }

        if (!empty($ids) && is_array($ids)) {
            $this->deleteByIds($ids);
        }

        return true;
    }

    private function handleSingleDelete(Request $request): bool
    {
        if ($request->get('action') !== 'delete' || !$request->get('ID') || !check_bitrix_sessid()) {
            return false;
        }

        $this->deleteByIds([$request->get('ID')]);

        return true;
    }

    private function deleteByIds(array $ids): void
    {
        foreach ($ids as $id) {
            $id = (int)$id;
            if ($id <= 0) {
                continue;
            }

            $comment = CommentsTable::getByPrimary($id, [
                'select' => ['ID', 'PARENT_ID'],
            ])->fetch();
            if (!$comment) {
                continue;
            }

            // ответы на удаляемый комментарий переподчиняются его родителю (или становятся корневыми)
            $newParentId = (int)$comment['PARENT_ID'] > 0 ? (int)$comment['PARENT_ID'] : null;
            $children = CommentsTable::getList([
                'filter' => ['PARENT_ID' => $id],
                'select' => ['ID'],
            ])->fetchAll();
            foreach ($children as $child) {
                CommentsTable::update((int)$child['ID'], ['PARENT_ID' => $newParentId]);
            }

            CommentsTable::delete($id);
        }
    }
}
