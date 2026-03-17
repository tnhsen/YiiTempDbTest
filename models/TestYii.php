<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "testYii".
 *
 * @property int $id
 * @property string $address
 * @property string $contact
 * @property string $phone
 * @property string $note
 */
class TestYii extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'testYii';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['address', 'contact', 'phone'], 'required'],
            [['address', 'contact', 'phone', 'note'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'address' => 'Address',
            'contact' => 'Contact',
            'phone' => 'Phone',
            'note' => 'Note',
        ];
    }

}
