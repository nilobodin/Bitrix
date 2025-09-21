<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
?>

<div class="news-list">
    <div class="news-list__container">
        <? foreach ($arResult['ITEMS'] as $arItem) { ?>
            <article class="news-list__item news-item">
                <a href="<?= $arItem['DETAIL_PAGE_URL'] ?>" class="news-item__title">
                    <?= $arItem['NAME'] ?>
                </a>

                <? if ($arItem['PREVIEW_PICTURE']) { ?>
                    <img
                        src="<?= $arItem['PREVIEW_PICTURE']['SRC'] ?>"
                        alt="<?= $arItem['PREVIEW_PICTURE']['ALT'] ?: $arItem['NAME'] ?>"
                        class="news-item__image">
                <? } ?>

                <p class="news-item__description">
                    <?= $arItem['PREVIEW_TEXT'] ?>
                </p>
            </article>
        <? } ?>
    </div>
    
    <? if ($arParams['DISPLAY_BOTTOM_PAGER'] == 'Y' && $arResult['NAV_STRING']) { ?>
        <div class="news-list__pagination">
            <?= $arResult['NAV_STRING'] ?>
        </div>
    <? } ?>
</div>