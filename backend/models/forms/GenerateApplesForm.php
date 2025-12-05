<?php

namespace backend\models\forms;

use yii\base\Model;

class GenerateApplesForm extends Model
{
    public int $count = 5;

    public function rules(): array
    {
        return [
            ['count', 'integer', 'min' => 1, 'max' => 20],
        ];
    }
}