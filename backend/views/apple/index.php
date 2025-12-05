<?php
/**
 * @var \yii\web\View $this
 * @var \backend\models\Apple[] $apples
 * @var \backend\models\forms\GenerateApplesForm $generateForm
 */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$this->title = 'Управление яблоками';
?>

<div style="max-width: 1200px; margin: 0 auto; padding: 20px; font-family: Arial, sans-serif;">

    <h1>🍎 Управление яблоками</h1>
    <p>Привет, <?= Html::encode(Yii::$app->user->identity->username) ?>!
        <a href="<?= Url::to(['/site/logout']) ?>" style="color: #d32f2f;">(Выйти)</a>
    </p>

    <!-- Форма генерации -->
    <div style="background: #f9f9f9; padding: 15px; border-radius: 6px; margin-bottom: 30px;">
        <?php $form = ActiveForm::begin(['method' => 'post']); ?>
        <?= $form->field($generateForm, 'count', [
            'options' => ['style' => 'margin: 0;'],
            'inputOptions' => ['min' => 1, 'max' => 20, 'type' => 'number', 'style' => 'width: 100px; padding: 5px;']
        ])->label('Сколько яблок сгенерировать (от 1 до 20):') ?>
        <div>
            <?= Html::submitButton('Сгенерировать яблоки', [
                'class' => 'btn btn-success',
                'style' => 'margin-top: 10px;'
            ]) ?>
        </div>
        <?php ActiveForm::end(); ?>
    </div>

    <!-- Ошибки -->
    <?php if (Yii::$app->session->hasFlash('error')): ?>
        <div style="color: #d32f2f; background: #ffebee; padding: 10px; border-radius: 4px; margin-bottom: 20px;">
            <?= Html::encode(Yii::$app->session->getFlash('error')) ?>
        </div>
    <?php endif; ?>

    <!-- Список -->
    <?php if (empty($apples)): ?>
        <p>Нет яблок. Нажмите «Сгенерировать яблоки», чтобы создать новые.</p>
    <?php else: ?>
        <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse; margin-top: 20px;">
            <thead>
            <tr style="background: #f0f0f0;">
                <th>ID</th>
                <th>Цвет</th>
                <th>Появилось</th>
                <th>Упало</th>
                <th>Статус</th>
                <th>Осталось</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($apples as $apple): ?>
                <tr>
                    <td><?= Html::encode($apple->id) ?></td>
                    <td><?= Html::encode($apple->color) ?></td>
                    <td><?= date('d.m.Y H:i', $apple->created_at) ?></td>
                    <td><?= $apple->fallen_at ? date('d.m.Y H:i', $apple->fallen_at) : '—' ?></td>
                    <td><strong><?= Html::encode($appleService->getStatusLabel($apple)) ?></strong></td>
                    <td><?= number_format($appleService->getSize($apple), 2) ?></td>
                    <td>
                        <?php if ($apple->status == \backend\models\Apple::STATUS_ON_TREE): ?>
                            <a href="<?= Url::to(['apple/fall', 'id' => $apple->id]) ?>"
                               onclick="return confirm('Уронить яблоко?')"
                               style="color: #1976d2; text-decoration: none;">
                                🍂 Упасть
                            </a>
                        <?php endif; ?>

                        <?php if ($apple->status == \backend\models\Apple::STATUS_FALLEN && !$appleService->isRotten($apple)): ?>
                            <?php $eatForm = new \backend\models\forms\EatAppleForm(); ?>
                            <?php $form = ActiveForm::begin([
                                'action' => ['apple/eat'],
                                'method' => 'post',
                                'options' => ['style' => 'display:inline;']
                            ]); ?>
                            <?= Html::activeHiddenInput($eatForm, "id", ['value' => $apple->id]) ?>
                            <input type="number"
                                   name="<?= Html::getInputName($eatForm, 'percent') ?>"
                                   value="10"
                                   min="1" max="100"
                                   style="width: 60px; padding: 3px; margin: 0 5px;"
                                   required
                            >
                            <button type="submit" style="padding: 3px 8px; font-size: 0.9em;">
                                🍏 Съесть (%)
                            </button>
                            <?php ActiveForm::end(); ?>
                        <?php endif; ?>

                        <?php if ($appleService->isRotten($apple)): ?>
                            <span style="color: #d32f2f;">⚠️ Гнилое</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</div>