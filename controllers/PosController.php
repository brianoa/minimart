<?php
namespace app\controllers;

use yii\web\Controller;
use app\models\PosForm;

class PosController extends Controller
{
    public function actionIndex()
    {
        $model = new PosForm();
        // You can process form submission here later
        return $this->render('index', [
            'model' => $model,
        ]);
    }
}
