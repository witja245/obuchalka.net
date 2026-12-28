<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

/**
 * @global CMain $APPLICATION
 */

global $APPLICATION;

//delayed function must return a string
if(empty($arResult))
	return "";

$strReturn = '';
?>
	<div class="banner-breadcrumb">
		<div class="item">
			<a href="#" class="link text-style-11 white-75 white-hover">Home<i
					class="fa-solid fa-angles-right icon"></i></a>
		</div>
		<div class="item">
			<a href="#" class="link text-style-11 white-75 white-hover">Blog<i
					class="fa-solid fa-angles-right icon"></i></a>
		</div>
		<div class="item">
			<span class="text text-style-11 white-50">Why design matters to our lives?</span>
		</div>
	</div>
<?php
//we can't use $APPLICATION->SetAdditionalCSS() here because we are inside the buffered function GetNavChain()
$css = $APPLICATION->GetCSSArray();
if(!is_array($css) || !in_array("/bitrix/css/main/font-awesome.css", $css))
{
	$strReturn .= '<link href="'.CUtil::GetAdditionalFileURL("/bitrix/css/main/font-awesome.css").'" type="text/css" rel="stylesheet" />'."\n";
}

$strReturn .= '<div class="banner-breadcrumb">';

$itemSize = count($arResult);
for($index = 0; $index < $itemSize; $index++)
{
	$title = htmlspecialcharsex($arResult[$index]["TITLE"]);

	$arrow = ($index > 0? '' : '');

	if($arResult[$index]["LINK"] <> "" && $index != $itemSize-1)
	{
		$strReturn .= '
			<div class="item" id="bx_breadcrumb_'.$index.'" itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
				'.$arrow.'
				<a class="link text-style-11 white-75 white-hover" href="'.$arResult[$index]["LINK"].'" title="'.$title.'" itemprop="item">
					'.$title.' <i
					class="fa-solid fa-angles-right icon"></i>
				</a>
				<meta itemprop="position" content="'.($index + 1).'" />
			</div>';
	}
	else
	{
		$strReturn .= '
			<div class="item">
				'.$arrow.'
				<span class="text text-style-11 white-50">'.$title.'</span>
			</div>';
	}
}

$strReturn .= '</div>';

return $strReturn;
