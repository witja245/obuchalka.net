<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * Bitrix vars
 *
 * @var array $arParams
 * @var array $arResult
 * @var CBitrixComponentTemplate $this
 * @var CMain $APPLICATION
 * @var CUser $USER
 */
CUtil::InitJSCore(array('ajax', 'fx', 'viewer'));
// ************************* Input params***************************************************************
$arParams["SHOW_LINK_TO_FORUM"] = ($arParams["SHOW_LINK_TO_FORUM"] == "N" ? "N" : "Y");
$arParams["FILES_COUNT"] = intval(intval($arParams["FILES_COUNT"]) > 0 ? $arParams["FILES_COUNT"] : 1);
$arParams["IMAGE_SIZE"] = (intval($arParams["IMAGE_SIZE"]) > 0 ? $arParams["IMAGE_SIZE"] : 100);
if (LANGUAGE_ID == 'ru'):
	$path = str_replace(array("\\", "//"), "/", __DIR__."/ru/script.php");
	include($path);
endif;
// *************************/Input params***************************************************************
if (!empty($arResult["MESSAGES"])):
if ($arResult["NAV_RESULT"] && $arResult["NAV_RESULT"]->NavPageCount > 1):
?>



    <div class="comments">
        <h2><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Комментарии </font></font><span class="text-outline"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">(16)</font></font></span></h2>
        <div class="comments-wrapper">
            <!-- Comment -->
            <div id="comment-1" class="comment">
                <div class="comment-metadata">
                    <div class="comment-author">
                        <div class="author-photo">
                            <img src="<?= DEFAULT_TEMPLATE_MAIN_PATH ?>/assets/images/jpg/p-1.jpg" class="image shadow" alt="Имя изображения">
                        </div>
                        <h5 class="author-name"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Элис Джонсон</font></font></h5>
                    </div>
                    <span class="comment-date">
                        <i class="icon fas fa-calendar-alt"></i>
                        <span class="text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">14 дней назад</font></font></span>
                      </span>
                </div>
                <div class="comment-content">
                    <p><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Привет, эта тема действительно потрясающая! В ней много функций, которые значительно облегчают мою работу как разработчика. Я уверен, что моим клиентам понравится увидеть конечный результат этого проекта.</font></font></p>
                </div>
                <div class="comment-action">
                    <!-- Button -->
                    <a href="#comment-1" class="button simple">
                        <span class="button-text black secondary-hover"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Ответить на комментарий</font></font></span>
                        <i class="fa-solid fa-arrow-right button-icon black secondary-hover"></i>
                    </a>
                    <i class="fa-solid fa-heart like-icon active secondary"></i>
                </div>
            </div>
            <!-- Comment -->
            <div id="comment-2" class="comment">
                <div class="comment-metadata">
                    <div class="comment-author">
                        <div class="author-photo">
                            <img src="<?= DEFAULT_TEMPLATE_MAIN_PATH ?>/assets/images/jpg/p-1.jpg" class="image shadow" alt="Имя изображения">
                        </div>
                        <h5 class="author-name"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Калед Ахмад</font></font></h5>
                    </div>
                    <span class="comment-date">
                        <i class="icon fas fa-calendar-alt"></i>
                        <span class="text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">17 дней назад</font></font></span>
                      </span>
                </div>
                <div class="comment-content">
                    <p><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Будьте добры, будьте счастливы! Он был убит в 2007 году в Нью-Йорке, Кейджуэле Бренхеме. Он был убит Джоном Сэнсэем Рэйсоном в Нью-Йорке и Сан-Франциско в Лос-Анджелесе.</font></font></p>
                </div>
                <div class="comment-action">
                    <!-- Button -->
                    <a href="#comment-2" class="button simple">
                        <span class="button-text black secondary-hover"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Ответить на комментарий</font></font></span>
                        <i class="fa-solid fa-arrow-right button-icon black secondary-hover"></i>
                    </a>
                    <i class="fa-solid fa-heart like-icon secondary"></i>
                </div>
            </div>
            <!-- Comment -->
            <div id="comment-3" class="comment">
                <div class="comment-metadata">
                    <div class="comment-author">
                        <div class="author-photo">
                            <img src="<?= DEFAULT_TEMPLATE_MAIN_PATH ?>/assets/images/jpg/p-1.jpg" class="image shadow" alt="Имя изображения">
                        </div>
                        <h5 class="author-name"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Лаура Гарсия</font></font></h5>
                    </div>
                    <span class="comment-date">
                        <i class="icon fas fa-calendar-alt"></i>
                        <span class="text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">26 дней назад</font></font></span>
                      </span>
                </div>
                <div class="comment-content">
                    <p><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Привет, эта тема просто невероятна! У меня много характеристик, которые мне нужны, чтобы работать как море, и мне было очень легко. Я уверен в том, что мои клиенты зашли в веб-сайт, который был создан для всех.</font></font></p>
                </div>
                <div class="comment-action">
                    <!-- Button -->
                    <a href="#comment-3" class="button simple">
                        <span class="button-text black secondary-hover"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Ответить на комментарий</font></font></span>
                        <i class="fa-solid fa-arrow-right button-icon black secondary-hover"></i>
                    </a>
                    <i class="fa-solid fa-heart like-icon secondary"></i>
                </div>
            </div>
            <!-- Comment -->
            <div id="comment-4" class="comment">
                <div class="comment-metadata">
                    <div class="comment-author">
                        <div class="author-photo">
                            <img src="<?= DEFAULT_TEMPLATE_MAIN_PATH ?>/assets/images/jpg/p-1.jpg" class="image shadow" alt="Имя изображения">
                        </div>
                        <h5 class="author-name"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Дмитрий Смирнов</font></font></h5>
                    </div>
                    <span class="comment-date">
                        <i class="icon fas fa-calendar-alt"></i>
                        <span class="text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">14 дней назад</font></font></span>
                      </span>
                </div>
                <div class="comment-content">
                    <p><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Привет, эта тема действительно потрясающая! У него есть множество моих функций, которые значительно ускоряют работу в качестве разработчика. Я уверен, что моим клиентам понравится конечный результат этого проекта.</font></font></p>
                </div>
                <div class="comment-action">
                    <!-- Button -->
                    <a href="#comment-4" class="button simple">
                        <span class="button-text black secondary-hover"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Ответить на комментарий</font></font></span>
                        <i class="fa-solid fa-arrow-right button-icon black secondary-hover"></i>
                    </a>
                    <i class="fa-solid fa-heart like-icon secondary"></i>
                </div>
            </div>
        </div>
        <!-- Form -->
        <div class="form-area scheme-1 secondary">
            <h3><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Оставьте ответ</font></font></h3>
            <p><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Чтобы написать комментарий, вам необходимо </font></font><a href="#" target="_blank"><u><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">войти</font></font></u></a><font style="vertical-align: inherit;"><font style="vertical-align: inherit;"> в свою учетную запись.</font></font></p>
            <form class="form-fields needs-validation" novalidate="novalidate">
                <div class="form-row row">
                    <div class="form-col col-12">
                        <textarea class="form-control rounded-3 form-textarea" id="InputCompactExampleMessage" rows="3" placeholder="Комментарий" required="required"></textarea>
                        <div class="invalid-feedback">Please type something to post a comment.</div>
                    </div>
                </div>
                <div class="form-row row">
                    <div class="form-col col-12">
                        <!-- Button -->
                        <button class="button shadow rounded-3 black secondary-hover button-collision">
                            <span class="button-text white white-hover"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Оставить комментарий</font></font></span>
                            <i class="fa-solid fa-arrow-right button-icon white white-hover"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>



    <div class="stretched-section">
        <div class="block-section">
            <span class="zzz scheme-1 mb-5 gray-75 active"></span>
        </div>
    </div>

<?
endif;

?>
<div class="comments" id="<?=$arParams["FORM_ID"]?>container">
    <h2><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Комментарии </font></font><span class="text-outline"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">(16)</font></font></span></h2>
    <?
$iCount = 0;
foreach ($arResult["MESSAGES"] as $res):
	$iCount++;
	?><table cellspacing="0" border="0" class="reviews-post-table <?=($iCount == 1 ? "reviews-post-first " : "")?><?
		?><?=($iCount == count($arResult["MESSAGES"]) ? "reviews-post-last " : "")?><?
		?><?=($iCount%2 == 1 ? "reviews-post-odd " : "reviews-post-even ")?><?
		?><?=(($res["APPROVED"] == 'Y') ? "" : "reviews-post-hidden")
		?>" bx-author-id="<?=$res["AUTHOR_ID"]?>" bx-author-name="<?=$res["AUTHOR_NAME"]?>" id="message<?=$res["ID"]?>">
		<thead><tr><td>
		<?
		if ($arParams["SHOW_AVATAR"] != "N")
		{
			?>
			<div class="review-avatar"><?
				if(is_array($res["AVATAR"]) && array_key_exists("HTML", $res["AVATAR"])): ?><?=$res["AVATAR"]["HTML"]?><?
				else: ?><img src="/bitrix/components/bitrix/forum.topic.reviews/templates/.default/images/noavatar.gif" border="0" /><? endif;
			?></div>
		<?
		}
		?>
		<?
		if ($arParams["SHOW_RATING"] == "Y")
		{
			?>
			<div class="review-rating rating_vote_graphic">
				<?
				$arRatingParams = Array(
						"ENTITY_TYPE_ID" => "FORUM_POST",
						"ENTITY_ID" => $res["ID"],
						"OWNER_ID" => $res["AUTHOR_ID"],
						"PATH_TO_USER_PROFILE" => $arParams["PATH_TO_USER"] <> ''? $arParams["PATH_TO_USER"]: $arParams["~URL_TEMPLATES_PROFILE_VIEW"]
					);
				if (!isset($res['RATING']))
					$res['RATING'] = array(
							"USER_VOTE" => 0,
							"USER_HAS_VOTED" => 'N',
							"TOTAL_VOTES" => 0,
							"TOTAL_POSITIVE_VOTES" => 0,
							"TOTAL_NEGATIVE_VOTES" => 0,
							"TOTAL_VALUE" => 0
						);


				$arRatingParams = array_merge($arRatingParams, $res['RATING']);
				$APPLICATION->IncludeComponent( "bitrix:rating.vote", $arParams["RATING_TYPE"], $arRatingParams, $component, array("HIDE_ICONS" => "Y"));
				?>
			</div>
		<?
		}
		?>
<div>
		<b><?
		if (intval($res["AUTHOR_ID"]) > 0 && !empty($res["AUTHOR_URL"])):
			?><a href="<?=$res["AUTHOR_URL"]?>"><?=$res["AUTHOR_NAME"]?></a><?
		else:
			?><?=$res["AUTHOR_NAME"]?><?
		endif;
		?></b>
		<span class='message-post-date'><?=$res["POST_DATE"]?></span>
</div>

	</td></tr>
	</thead>
	<tbody>
	<tr><td>
		<div class="reviews-text" id="message_text_<?=$res["ID"]?>"><?=$res["POST_MESSAGE_TEXT"]?></div>
<?
	foreach ($res["FILES"] as $arFile):
	?><div class="reviews-message-img"><?
		?><?$GLOBALS["APPLICATION"]->IncludeComponent(
			"bitrix:forum.interface", "show_file",
			Array(
				"FILE" => $arFile,
				"WIDTH" => $arResult["PARSER"]->image_params["width"],
				"HEIGHT" => $arResult["PARSER"]->image_params["height"],
				"CONVERT" => "N",
				"FAMILY" => "FORUM",
				"SINGLE" => "Y",
				"RETURN" => "N",
				"SHOW_LINK" => "Y"),
			null,
			array("HIDE_ICONS" => "Y"));
	?></div><?
	endforeach;
?>
	</td></tr>
	<tr class="reviews-actions">
		<td>
<?
	if ($arResult["SHOW_POST_FORM"] == "Y")
	{
		?>
		<div class="reviews-post-reply-buttons"><noindex>
			<a href="#review_anchor" style='margin-left:0;' title="<?=GetMessage("F_NAME")?>" class="reviews-button-small" bx-act="reply"><?=GetMessage("F_NAME")?></a>
<?			if ($arResult["FORUM"]["ALLOW_QUOTE"] == "Y")
			{
				?>
				<span class="separator"></span>
				<a href="#review_anchor" title="<?=GetMessage("F_QUOTE_HINT")?>" class="reviews-button-small" bx-act="quote"><?=GetMessage("F_QUOTE_FULL")?></a><?
			}
			if ($arResult["PANELS"]["MODERATE"] == "Y")
			{
				?>
				<span class="separator"></span>
				<a rel="nofollow" href="<?=htmlspecialcharsbx($res["URL"]["~MODERATE"])?>" class="reviews-button-small" bx-act="moderate"><?=GetMessage((($res["APPROVED"] == 'Y') ? "F_HIDE" : "F_SHOW"))?></a><?
			}
			if ($arResult["PANELS"]["DELETE"] == "Y")
			{
				?>
				<span class="separator"></span>
				<a rel="nofollow" href="<?=htmlspecialcharsbx($res["URL"]["~DELETE"])?>" class="reviews-button-small" bx-act="del"><?=GetMessage("F_DELETE")?></a>
<?			}
			if ($arParams["SHOW_RATING"] == "Y")
			{
				?>
				<span class="rating_vote_text">
				<span class="separator"></span>
				<?
				$arRatingParams = Array(
						"ENTITY_TYPE_ID" => "FORUM_POST",
						"ENTITY_ID" => $res["ID"],
						"OWNER_ID" => $res["AUTHOR_ID"],
						"PATH_TO_USER_PROFILE" => $arParams["PATH_TO_USER"] <> ''? $arParams["PATH_TO_USER"]: $arParams["~URL_TEMPLATES_PROFILE_VIEW"]
					);
				if (!isset($res['RATING']))
					$res['RATING'] = array(
							"USER_VOTE" => 0,
							"USER_HAS_VOTED" => 'N',
							"TOTAL_VOTES" => 0,
							"TOTAL_POSITIVE_VOTES" => 0,
							"TOTAL_NEGATIVE_VOTES" => 0,
							"TOTAL_VALUE" => 0
						);
				$arRatingParams = array_merge($arRatingParams, $res['RATING']);
				$GLOBALS["APPLICATION"]->IncludeComponent( "bitrix:rating.vote", $arParams["RATING_TYPE"], $arRatingParams, $component, array("HIDE_ICONS" => "Y"));
				?>
			</span><?
			}
?>
		</noindex></div>
<?
	}
?>
		</td>
	</tr>
	</tbody>
	</table><?
endforeach;
?>

</div>
<?










if ($arResult["NAV_STRING"] <> '' && $arResult["NAV_RESULT"]->NavPageCount > 1):
?>
<div class="reviews-navigation-box reviews-navigation-bottom">
	<div class="reviews-page-navigation">
		<?=$arResult["NAV_STRING"]?>
	</div>
	<div class="reviews-clear-float"></div>
</div>
<?
endif;


if (!empty($arResult["read"]) && $arParams["SHOW_LINK_TO_FORUM"] != "N"):
?>
<div class="reviews-link-box">
	<div class="reviews-link-box-text">
		<a href="<?=$arResult["read"]?>"><?=GetMessage("F_C_GOTO_FORUM");?></a>
	</div>
</div>

<?
endif;

endif;

if (empty($arResult["ERROR_MESSAGE"]) && !empty($arResult["OK_MESSAGE"])):
?>
<div class="reviews-note-box reviews-note-note">
	<a name="reviewnote"></a>
	<div class="reviews-note-box-text"><?=ShowNote($arResult["OK_MESSAGE"]);?></div>
</div>
<?
endif;

if ($arResult["SHOW_POST_FORM"] != "Y"):
	return false;
endif;


if (!empty($arResult["MESSAGE_VIEW"])):
?>
<div class="reviews-preview">
<div class="reviews-header-box">
	<div class="reviews-header-title"><a name="postform"><span><?=GetMessage("F_PREVIEW")?></span></a></div>
</div>

<div class="reviews-info-box reviews-post-preview">
	<div class="reviews-info-box-inner">
		<div class="reviews-post-entry">
			<div class="reviews-post-text"><?=$arResult["MESSAGE_VIEW"]["POST_MESSAGE_TEXT"]?></div>
<?
		if (!empty($arResult["REVIEW_FILES"])):
?>
			<div class="reviews-post-attachments">
				<label><?=GetMessage("F_ATTACH_FILES")?></label>
<?
			foreach ($arResult["REVIEW_FILES"] as $arFile):
?>
				<div class="reviews-post-attachment"><?
				?><?$GLOBALS["APPLICATION"]->IncludeComponent(
					"bitrix:forum.interface", "show_file",
					Array(
						"FILE" => $arFile,
						"WIDTH" => $arResult["PARSER"]->image_params["width"],
						"HEIGHT" => $arResult["PARSER"]->image_params["height"],
						"CONVERT" => "N",
						"FAMILY" => "FORUM",
						"SINGLE" => "Y",
						"RETURN" => "N",
						"SHOW_LINK" => "Y"),
					null,
					array("HIDE_ICONS" => "Y"));
				?></div>
<?
			endforeach;
?>
			</div>
<?
		endif;
?>
		</div>
	</div>
</div>
<div class="reviews-br"></div>
</div>
<?
endif;
?>
<script>
	BX.ready(function(){
		BX.message({
			no_topic_name : '<?=GetMessageJS("JERROR_NO_TOPIC_NAME")?>',
			no_message : '<?=GetMessageJS("JERROR_NO_MESSAGE")?>',
			max_len : '<?=GetMessageJS("JERROR_MAX_LEN")?>',
			f_author : ' <?=GetMessageJS("JQOUTE_AUTHOR_WRITES")?>:\n',
			f_cdm : '<?=GetMessageJS("F_DELETE_CONFIRM")?>',
			f_show : '<?=GetMessageJS("F_SHOW")?>',
			f_hide : '<?=GetMessageJS("F_HIDE")?>',
			f_wait : '<?=GetMessageJS("F_WAIT")?>',
			MINIMIZED_EXPAND_TEXT : '<?=CUtil::addslashes($arParams["MINIMIZED_EXPAND_TEXT"])?>',
			MINIMIZED_MINIMIZE_TEXT : '<?=CUtil::addslashes($arParams["MINIMIZED_MINIMIZE_TEXT"])?>'
		});
		BX.viewElementBind(BX('<?=$arParams["FORM_ID"]?>container'), {},
			function(node){
				return BX.type.isElementNode(node) && (node.getAttribute('data-bx-viewer') || node.getAttribute('data-bx-image'));
			}
		);
	});
</script>
<?
include(__DIR__."/form.php");
?>