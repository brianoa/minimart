<?php
namespace app\models;

use yii\base\Model;

class PosForm extends Model
{
    public $barcode;

    public function rules()
    {
        return [
            [['barcode'], 'required'],
        ];
    }
}
