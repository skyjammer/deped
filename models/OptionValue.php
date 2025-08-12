<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "{{%option_value}}".
 *
 * @property int $id
 * @property string $username
 * @property int $cat_option_id
 * @property string $cat_name
 * @property int $sort_order
 * @property int $image_id
 */
class OptionValue extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%option_value}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'username', 'cat_option_id', 'cat_name', 'sort_order', 'image_id'], 'required'],
             [['id', 'username', 'cat_option_id', 'cat_name', 'sort_order', 'image_id'], 'safe'],
            [['id', 'cat_option_id', 'sort_order', 'image_id'], 'integer'],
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
            'cat_option_id' => Yii::t('app', 'Cat Option ID'),
            'cat_name' => Yii::t('app', 'Cat Name'),
            'sort_order' => Yii::t('app', 'Sort Order'),
            'image_id' => Yii::t('app', 'Image ID'),
        ];
    }

}
