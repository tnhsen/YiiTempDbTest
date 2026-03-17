<?php

namespace app\commands;

use Yii;
use yii\console\Controller;
use app\components\GoogleSheetService;

class SyncController extends Controller
{
    public function actionGoogleSheets()
    {
        echo "Starting sync process...\n";
        
        $result = GoogleSheetService::syncTestYii(); 

        if ($result['status'] === 'success') {
            echo "Success: " . $result['message'] . " (" . $result['count'] . " rows updated)\n";
        } else {
            echo ucfirst($result['status']) . ": " . $result['message'] . "\n";
        }
    }
}