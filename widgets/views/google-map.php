<?php
use yii\web\View;

/** @var $this View */
/** @var $lat float */
/** @var $lng float */
/** @var $zoom int */
/** @var $height string */
/** @var $width string */
/** @var $apiKey string */

$mapId = 'map_' . uniqid();

$this->registerJsFile("https://maps.googleapis.com/maps/api/js?key={$apiKey}&callback=initMap_{$mapId}", [
    'position' => View::POS_END,
    'async' => true,
    'defer' => true,
]);

$this->registerJs("
function initMap_{$mapId}() {
    const center = { lat: {$lat}, lng: {$lng} };
    const map = new google.maps.Map(document.getElementById('{$mapId}'), {
        zoom: {$zoom},
        center: center
    });
    new google.maps.Marker({
        position: center,
        map: map
    });
}
", View::POS_END);
?>

<div id="<?= $mapId ?>" style="height: <?= $height ?>; width: <?= $width ?>;"></div>


?>
