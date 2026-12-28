<?php
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php');

$APPLICATION->SetTitle('Личный кабинет');

global $USER;

if (!$USER->IsAuthorized()) {
    LocalRedirect('/');
    return;
}

$userId = (int)$USER->GetID();
$rsUser = CUser::GetByID($userId);
$arUser = $rsUser->Fetch() ?: [];

$status = ['NAME' => '', 'COLOR' => ''];
$rsUField = CUserFieldEnum::GetList([], ['USER_FIELD_NAME' => 'UF_STATUS']);
while ($arUField = $rsUField->GetNext()) {
    if (($arUser['UF_STATUS'] ?? '') == $arUField['ID']) {
        $status['NAME'] = (string)$arUField['VALUE'];
        $status['COLOR'] = (string)$arUField['XML_ID'];
    }
}

$statusColor = preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $status['COLOR']) ? $status['COLOR'] : '';

$fullName = trim(
    (string)($arUser['LAST_NAME'] ?? '') . ' '
    . (string)($arUser['NAME'] ?? '') . ' '
    . (string)($arUser['SECOND_NAME'] ?? '')
);
if ($fullName === '') {
    $fullName = (string)$USER->GetLogin();
}

$initialChar = static function (string $value): string {
    $value = trim($value);
    if ($value === '') {
        return '';
    }
    return function_exists('mb_substr') ? mb_substr($value, 0, 1) : substr($value, 0, 1);
};
$initials = $initialChar((string)($arUser['NAME'] ?? '')) . $initialChar((string)($arUser['LAST_NAME'] ?? ''));
if ($initials === '') {
    $initials = $initialChar($fullName);
}
$initials = function_exists('mb_strtoupper') ? mb_strtoupper($initials) : strtoupper($initials);

$photoSrc = !empty($arUser['PERSONAL_PHOTO']) ? (string)CFile::GetPath($arUser['PERSONAL_PHOTO']) : '';

$profileRows = [
    ['label' => 'Полное имя', 'value' => $fullName, 'fallback' => '—'],
    ['label' => 'Статус', 'value' => $status['NAME'], 'fallback' => '—'],
    ['label' => 'Логин', 'value' => (string)($arUser['LOGIN'] ?? ''), 'fallback' => '—'],
    ['label' => 'Email', 'value' => (string)($arUser['EMAIL'] ?? ''), 'fallback' => '—'],
    ['label' => 'Телефон', 'value' => (string)($arUser['WORK_PHONE'] ?? ''), 'fallback' => '—'],
    ['label' => 'Дата регистрации', 'value' => (string)($arUser['DATE_REGISTER'] ?? ''), 'fallback' => '—'],
];

$profileNav = [
    ['href' => '/personal/edit_profile.php', 'label' => 'Редактировать профиль'],
    ['href' => '/auth/?forgot_password=yes', 'label' => 'Сменить пароль'],
    ['href' => '/pokupka-premium.php', 'label' => 'Премиум доступ'],
];
$logoutUrl = (string)$APPLICATION->GetCurPageParam(
    'logout=yes',
    ['login', 'logout', 'register', 'forgot_password', 'change_password', 'confirm_registration', 'confirm_code', 'confirm_user_id', 'backurl']
);
$logoutUrl .= (strpos($logoutUrl, '?') === false ? '?' : '&') . bitrix_sessid_get();
?>
<section class="ob-page-hero ob-page-hero--dark">
    <div class="ob-container">
        <div class="ob-page-hero__frame">
            <ol class="ob-breadcrumbs">
                <li><a href="/">Главная</a></li>
                <li aria-current="page">Личный кабинет</li>
            </ol>
            <p class="ob-kicker ob-kicker--lime">Профиль</p>
            <h1 class="ob-page-title">Личный кабинет<span>.</span></h1>
            <p class="ob-page-hero__lead">Здесь собраны данные аккаунта, настройки профиля и быстрые ссылки на разделы сайта.</p>
        </div>
    </div>
</section>

<section class="ob-section ob-profile">
    <div class="ob-container ob-profile__layout">
        <aside class="ob-contact-form ob-profile__card">
            <div class="ob-profile__avatar">
                <?php if ($photoSrc !== ''): ?>
                    <img src="<?= htmlspecialcharsbx($photoSrc) ?>" alt="<?= htmlspecialcharsbx($fullName) ?>">
                <?php else: ?>
                    <span aria-hidden="true"><?= htmlspecialcharsbx($initials) ?></span>
                <?php endif; ?>
            </div>

            <h2 class="ob-profile__name"><?= htmlspecialcharsbx($fullName) ?></h2>

            <?php if ($status['NAME'] !== ''): ?>
                <span class="ob-profile__status"<?= $statusColor !== '' ? ' style="color:' . htmlspecialcharsbx($statusColor) . ';border-color:' . htmlspecialcharsbx($statusColor) . '"' : '' ?>>
                    <?= htmlspecialcharsbx($status['NAME']) ?>
                </span>
            <?php endif; ?>

            <ul class="ob-profile__nav">
                <?php foreach ($profileNav as $navItem): ?>
                    <li>
                        <a href="<?= htmlspecialcharsbx($navItem['href']) ?>">
                            <?= htmlspecialcharsbx($navItem['label']) ?>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6"></path>
                            </svg>
                        </a>
                    </li>
                <?php endforeach; ?>
                <?php if ($logoutUrl !== ''): ?>
                    <li><a class="ob-profile__logout" href="<?= htmlspecialcharsbx($logoutUrl) ?>">Выйти из аккаунта</a></li>
                <?php endif; ?>
            </ul>
        </aside>

        <div class="ob-profile__content">
            <div class="ob-profile__panel">
                <p class="ob-kicker">Данные аккаунта</p>
                <h2 class="ob-profile__title">Основная информация</h2>

                <dl class="ob-profile__list">
                    <?php foreach ($profileRows as $row): ?>
                        <div class="ob-profile__row">
                            <dt><?= htmlspecialcharsbx($row['label']) ?></dt>
                            <dd><?= htmlspecialcharsbx($row['value'] !== '' ? $row['value'] : $row['fallback']) ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>

                <div class="ob-profile__actions">
                    <a class="ob-button" href="/personal/edit_profile.php">
                        Редактировать профиль
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6"></path>
                        </svg>
                    </a>
                    <a class="ob-text-link" href="/auth/?forgot_password=yes">Сменить пароль</a>
                </div>
            </div>

            <div class="ob-profile__hint-card">
                <p class="ob-kicker">Безопасность</p>
                <h3>Пароль и доступ</h3>
                <p>Если вы подозреваете, что пароль мог стать известен третьим лицам, смените его и завершите сеансы на других устройствах.</p>
                <a class="ob-text-link" href="/auth/?forgot_password=yes">Сменить пароль →</a>
            </div>
        </div>
    </div>
</section>

<?php require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php'); ?>
