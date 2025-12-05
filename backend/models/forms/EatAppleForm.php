<?php

namespace backend\models\forms;

use yii\base\Model;

class EatAppleForm extends Model
{
    public int $id;
    public float $percent = 10.0;

    public function rules(): array
    {
        return [
            ['id', 'required'],
            ['id', 'integer'],
            ['percent', 'number', 'min' => 0.1, 'max' => 100],
        ];
    }
}