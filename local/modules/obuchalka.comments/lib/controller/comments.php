<?php

namespace Obuchalka\Comments\Controller;

use Bitrix\Main\Engine\ActionFilter;
use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Error;
use Obuchalka\Comments\CommentsTable;

class Comments extends Controller
{
    private const MAX_MESSAGE_LENGTH = 255;

    public function configureActions()
    {
        return [
            'get' => [
                'prefilters' => [
                    new ActionFilter\Authentication(),
                    new ActionFilter\Csrf(),
                ],
            ],
            'update' => [
                'prefilters' => [
                    new ActionFilter\Authentication(),
                    new ActionFilter\Csrf(),
                ],
            ],
            'delete' => [
                'prefilters' => [
                    new ActionFilter\Authentication(),
                    new ActionFilter\Csrf(),
                ],
            ],
            'deleteMulti' => [
                'prefilters' => [
                    new ActionFilter\Authentication(),
                    new ActionFilter\Csrf(),
                ],
            ],
        ];
    }

    public function getAction(int $id): ?array
    {
        if (!$this->checkAdmin()) {
            return null;
        }
        $comment = $this->getComment($id);
        if (!$comment) {
            return null;
        }

        return [
            'id' => (int)$comment['ID'],
            'message' => (string)$comment['MESSAGE'],
            'author' => (string)$comment['AUTHOR'],
            'email' => (string)$comment['EMAIL'],
            'authorId' => (int)$comment['AUTHOR_ID'],
        ];
    }

    public function updateAction(int $id, string $message, ?string $author = null, ?string $email = null): ?array
    {
        if (!$this->checkAdmin()) {
            return null;
        }
        $comment = $this->getComment($id);
        if (!$comment) {
            return null;
        }

        $message = trim($message);
        if ($message === '') {
            $this->addError(new Error('Текст комментария не может быть пустым.'));
            return null;
        }
        if (mb_strlen($message) > self::MAX_MESSAGE_LENGTH) {
            $this->addError(new Error('Текст комментария не может быть длиннее ' . self::MAX_MESSAGE_LENGTH . ' символов.'));
            return null;
        }

        $fields = ['MESSAGE' => $message];
        if ($author !== null) {
            $fields['AUTHOR'] = trim($author);
        }
        if ($email !== null) {
            $fields['EMAIL'] = trim($email);
        }

        $result = CommentsTable::update($id, $fields);
        if (!$result->isSuccess()) {
            foreach ($result->getErrorMessages() as $errorMessage) {
                $this->addError(new Error($errorMessage));
            }
            return null;
        }

        return ['updated' => true, 'id' => $id];
    }

    public function deleteAction(int $id): ?array
    {
        if (!$this->checkAdmin()) {
            return null;
        }
        if ($id <= 0) {
            $this->addError(new Error('Некорректный ID комментария'));
            return null;
        }

        $this->deleteComment($id);

        return ['deleted' => true, 'id' => $id];
    }

    public function deleteMultiAction(array $ids): ?array
    {
        if (!$this->checkAdmin()) {
            return null;
        }

        $deleted = [];

        foreach ($ids as $id) {
            $id = (int)$id;
            if ($id <= 0) {
                continue;
            }

            $this->deleteComment($id);
            $deleted[] = $id;
        }

        if (empty($deleted)) {
            $this->addError(new Error('Не удалось удалить ни одного комментария'));
            return null;
        }

        return ['deleted' => true, 'ids' => $deleted];
    }

    private function checkAdmin(): bool
    {
        $user = $this->getCurrentUser();
        if (!$user || !$user->isAdmin()) {
            $this->addError(new Error('Действие доступно только администратору.'));
            return false;
        }

        return true;
    }

    private function getComment(int $id): ?array
    {
        if ($id <= 0) {
            $this->addError(new Error('Некорректный ID комментария'));
            return null;
        }

        $comment = CommentsTable::getByPrimary($id, [
            'select' => ['ID', 'AUTHOR_ID', 'AUTHOR', 'EMAIL', 'MESSAGE'],
        ])->fetch();

        if (!$comment) {
            $this->addError(new Error('Комментарий не найден'));
            return null;
        }

        return $comment;
    }

    /**
     * Удаляет комментарий; ответы на него переподчиняются родителю удалённого
     * комментария (или становятся корневыми), чтобы ветка обсуждения не терялась.
     */
    private function deleteComment(int $id): void
    {
        $comment = CommentsTable::getByPrimary($id, [
            'select' => ['ID', 'PARENT_ID'],
        ])->fetch();
        if (!$comment) {
            return;
        }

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
