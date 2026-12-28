<?php

IncludeModuleLangFile(__FILE__);

CModule::AddAutoloadClasses('obuchalka.comments', [
    'Obuchalka\Comments\CommentsTable' => 'lib/CommentsTable.php',
    'Obuchalka\Comments\CommentsDeleteHandler' => 'lib/commentsdeletehandler.php',
    'Obuchalka\Comments\CommentsGridBuilder' => 'lib/commentsgridbuilder.php',
    'Obuchalka\Comments\Controller\Comments' => 'lib/controller/comments.php',
    'Obuchalka\Comments\Main' => 'classes/general/Main.php',
]);