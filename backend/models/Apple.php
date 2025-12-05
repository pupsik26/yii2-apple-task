<?php

namespace backend\models;

/**
 * @property int $id
 * @property string $color
 * @property int $created_at
 * @property int|null $fallen_at
 * @property float $eaten_percent
 * @property int $status
 */
class Apple extends \yii\db\ActiveRecord
{
    const STATUS_ON_TREE = 1;
    const STATUS_FALLEN = 2;
    const STATUS_ROTTEN = 3;

    public static function tableName(): string
    {
        return '{{%apple}}';
    }

    public function rules(): array
    {
        return [
            [['color', 'created_at', 'status'], 'required'],
            ['color', 'in', 'range' => ['red', 'green', 'yellow']],
            ['eaten_percent', 'number', 'min' => 0, 'max' => 100],
            ['status', 'in', 'range' => [self::STATUS_ON_TREE, self::STATUS_FALLEN, self::STATUS_ROTTEN]],
        ];
    }
}