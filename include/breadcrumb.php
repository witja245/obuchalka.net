<?php

?>
<div class="archive-header pt-50 text-center">
	<div class="container">
		<h2 class="font-weight-900"><?=$arParams["~SECTION_NAME"]?></h2>
		<?$APPLICATION->IncludeComponent(
			"bitrix:breadcrumb",
			"breadcrumb_sections",
			Array(
				"PATH" => "",
				"SITE_ID" => "s1",
				"START_FROM" => "0",
				"SECTION_NAME" => $arParams["~SECTION_NAME"],
			)
		);?>
		<div class="bt-1 border-color-1 mt-30 mb-50"></div>
	</div>
</div>


