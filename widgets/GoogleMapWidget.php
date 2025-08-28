<?php

namespace app\widgets;

use yii\base\Widget;

class GoogleMapWidget extends Widget
{
    public $lat = 14.6578;
    public $lng = 120.9830;
    public $zoom = 14;
    public $height = '400px';
    public $width = '100%';
    public $apiKey;

    public function run()
    {
        return $this->render('google-map', [
            'lat' => $this->lat,
            'lng' => $this->lng,
            'zoom' => $this->zoom,
            'height' => $this->height,
            'width' => $this->width,
            'apiKey' => $this->apiKey,
        ]);
    }
}
?>