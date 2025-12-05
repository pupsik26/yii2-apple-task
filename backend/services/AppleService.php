<?php

namespace backend\services;

use backend\models\Apple;
use Exception;
use Yii;

class AppleService
{
    public const COLORS = ['red', 'green', 'yellow'];

    public function createRandom(): Apple
    {
        $apple = new Apple();
        $apple->color = self::COLORS[array_rand(self::COLORS)];
        $apple->created_at = time() - rand(0, 86400 * 3);
        $apple->eaten_percent = 0.0;
        $apple->status = Apple::STATUS_ON_TREE;
        $apple->save(false);
        return $apple;
    }

    public function fall(Apple $apple): void
    {
        if ($apple->status !== Apple::STATUS_ON_TREE) {
            throw new Exception('Яблоко уже не на дереве');
        }
        $apple->fallen_at = time();
        $apple->status = Apple::STATUS_FALLEN;
        $apple->save(false);
    }

    public function eat(Apple $apple, float $percent): void
    {
        if ($this->isRotten($apple)) {
            throw new Exception('Нельзя есть гнилое яблоко');
        }
        if ($apple->status === Apple::STATUS_ON_TREE) {
            throw new Exception('Съесть нельзя, яблоко на дереве');
        }

        $newEaten = min(100.0, $apple->eaten_percent + $percent);
        $apple->eaten_percent = $newEaten;
        $apple->save(false);

        if ($apple->eaten_percent >= 100.0) {
            $apple->delete();
        }
    }

    public function isRotten(Apple $apple): bool
    {
        if ($apple->status !== Apple::STATUS_FALLEN || $apple->fallen_at === null) {
            return false;
        }
        return (time() - $apple->fallen_at) >= (5 * 3600);
    }

    public function updateStatusIfRotten(Apple $apple): void
    {
        if ($this->isRotten($apple)) {
            $apple->status = Apple::STATUS_ROTTEN;
            $apple->save(false);
        }
    }

    public function getStatusLabel(Apple $apple): string
    {
        $this->updateStatusIfRotten($apple);
        return match ($apple->status) {
            Apple::STATUS_ON_TREE => 'Висит на дереве',
            Apple::STATUS_FALLEN => 'Упало на землю',
            Apple::STATUS_ROTTEN => 'Гнилое',
            default => 'Неизвестно',
        };
    }

    public function getSize(Apple $apple): float
    {
        return max(0.0, (100.0 - $apple->eaten_percent) / 100.0);
    }
}