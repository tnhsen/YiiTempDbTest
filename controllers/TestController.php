<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\TestYii;
use Google\Client;
use Google\Service\Sheets;
use yii\data\ActiveDataProvider;
use app\components\GoogleSheetService;

class TestController extends Controller
{
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => TestYii::find(),
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => [
                'defaultOrder' => [
                'id' => SORT_ASC,
                ],
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
        
    }

    public function actionSync()
    {
        $result = GoogleSheetService::syncTestYii();

        if($result['status'] === 'success') {
            Yii::$app->session->setFlash('success', $result['message'] . " (" . $result['count'] . " rows updated)");
        } else {
            Yii::$app->session->setFlash($result['status'], $result['message']);
        }
        
        return $this->redirect(['index']);

    }

    public function actionCreate()
    {
        $model = new TestYii();

        $exsitingAddresses = \app\models\TestYii::find()
            ->select('address')
            ->distinct()
            ->where(['not', ['address' => null]])
            ->andWhere(['!=', 'address', ''])
            ->column();

        if($model->load(Yii::$app->request->post()) && $model->validate()) {
            
            $nextId = \app\components\GoogleSheetService::getNextId();
            
            if ($nextId === false) {
                Yii::$app->session->setFlash('error', 'ไม่สามารถสร้าง ID ใหม่จาก Google Sheets ได้ กรุณาลองใหม่');
                return $this->redirect(['index']);
            }

            $model->id = $nextId;

            $sheetDatas = [
                $model->id,
                $model->address,
                $model->contact,
                $model->phone,
                $model->note,
            ];

            $result = GoogleSheetService::appenData($sheetDatas);
            if($result['status'] === 'success') {
                Yii::$app->session->setFlash('success', $result['message']);
                return $this->redirect(['index']);
            } else {
                Yii::$app->session->setFlash($result['status'], $result['message']);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'exsitingAddresses' => $exsitingAddresses,
        ]);
    }

    public function actionClear()
    {
        try {
            Yii::$app->db->createCommand()->truncateTable('testYii')->execute();
            Yii::$app->session->setFlash('success', 'ล้างข้อมูลเรียบร้อยแล้ว!');
            
        } catch (\Exception $e) {
            Yii::$app->session->setFlash('error', 'ไม่สามารถล้างฐานข้อมูลได้: ' . $e->getMessage());
            
        }

        return $this->redirect(['index']);
    }
}