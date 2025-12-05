<?php

namespace backend\controllers;

use backend\services\AppleService;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use backend\models\Apple;
use backend\models\forms\GenerateApplesForm;
use backend\models\forms\EatAppleForm;

class AppleController extends Controller
{
    private AppleService $appleService;

    public function __construct($id, $module, AppleService $appleService, $config = [])
    {
        $this->appleService = $appleService;
        parent::__construct($id, $module, $config);
    }

    // Защита: только для авторизованных
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $generateForm = new GenerateApplesForm();

        if ($generateForm->load(Yii::$app->request->post()) && $generateForm->validate()) {
            for ($i = 0; $i < $generateForm->count; $i++) {
                $this->appleService->createRandom();
            }
            return $this->redirect(['index']);
        }

        $apples = Apple::find()->all();
        foreach ($apples as $apple) {
            $this->appleService->updateStatusIfRotten($apple);
        }

        return $this->render('index', [
            'apples' => $apples,
            'generateForm' => $generateForm,
            'appleService' => $this->appleService,
        ]);
    }

    public function actionFall(int $id)
    {
        $apple = Apple::findOne($id);
        if (!$apple) throw new NotFoundHttpException();

        try {
            $this->appleService->fall($apple);
        } catch (\Exception $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['index']);
    }

    public function actionEat()
    {
        $form = new EatAppleForm();
        if ($form->load(Yii::$app->request->post()) && $form->validate()) {
            $apple = Apple::findOne($form->id);
            if ($apple) {
                try {
                    $this->appleService->eat($apple, $form->percent);
                } catch (\Exception $e) {
                    Yii::$app->session->setFlash('error', $e->getMessage());
                }
            }
        }
        return $this->redirect(['index']);
    }
}