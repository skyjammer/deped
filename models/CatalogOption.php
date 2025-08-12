<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "{{%catalog_option}}".
 *
 * @property int $id
 * @property string $username
 * @property string $cat_name
 */
class CatalogOption extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%catalog_option}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['username', 'cat_name'], 'required'],
            [['username'], 'string', 'max' => 255],
            [['cat_name'], 'string', 'max' => 128],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'username' => Yii::t('app', 'Username'),
            'cat_name' => Yii::t('app', 'Cat Name'),
        ];
    }

}
