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

<div class="news-detail">

    <h1 class="news-detail__title"><?= $arResult['NAME'] ?></h1>
    <? if ($arResult['DETAIL_PICTURE']): ?>
        <div class="news-detail__image">
            <img
                src="<?= $arResult['DETAIL_PICTURE']['SRC'] ?>"
                alt="<?= $arResult['DETAIL_PICTURE']['ALT'] ?: $arResult['NAME'] ?>"
                class="news-detail__main-image">
        </div>
    <? endif; ?>

    <div class="news-detail__text">
        <?= $arResult['DETAIL_TEXT'] ?>
    </div>

    <? if (!empty($arResult['PROPERTIES']['PICS_NEWS']['VALUE'])): ?>
        <div class="news-gallery">
            <h2 class="news-gallery__title">Галерея изображений</h2>

            <div class="news-gallery__slider swiper">
                <div class="swiper-wrapper">
                    <? foreach ($arResult['PROPERTIES']['PICS_NEWS']['VALUE'] as $fileId):
                        $file = CFile::GetFileArray($fileId);
                        if ($file): ?>
                            <div class="swiper-slide">
                                <a
                                    href="<?= $file['SRC'] ?>"
                                    data-fancybox="news-gallery"
                                    data-caption="<?= htmlspecialcharsbx($file['DESCRIPTION'] ?: $arResult['NAME']) ?>"
                                    class="news-gallery__link">
                                    <img
                                        src="<?= $file['SRC'] ?>"
                                        alt="<?= htmlspecialcharsbx($file['DESCRIPTION'] ?: $arResult['NAME']) ?>"
                                        class="news-gallery__image"
                                        loading="lazy">
                                </a>
                            </div>
                        <? endif; ?>
                    <? endforeach; ?>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </div>
    <? endif; ?>
</div>