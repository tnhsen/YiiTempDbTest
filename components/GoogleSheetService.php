<?php

namespace app\components;

use Yii;
use Google\Client;
use Google\Service\Sheets;
use Exception;

class GoogleSheetService
{
    public static function syncTestYii()
    {
        $authPath = Yii::getAlias('@app/config/automated-lodge-490401-m5-8bcabd84b4ae.json');
        $spreadsheetId = '1VnkshsToyC2Gj-LoJ320Nce5IvO0CdvTErbCdgPoc_w';
        $range = 'A1:E';

        try {
            $client = new Client();
            $client->setAuthConfig($authPath);
            $client->addScope(Sheets::SPREADSHEETS_READONLY);
            $service = new Sheets($client);

            $response = $service->spreadsheets_values->get($spreadsheetId, $range);
            $rows = $response->getValues();

            if (empty($rows)) {
                return ['status' => 'warning', 'message' => 'ไม่พบข้อมูลใน Google Sheets', 'count' => 0];
            }

            $transaction = Yii::$app->db->beginTransaction();
            $count = 0;

            try {
                foreach ($rows as $data) {
                    $id = $data[0] ?? null;
                    if (empty($id)) { continue; }

                    $columns = [
                        'id'      => $id,
                        'address' => $data[1] ?? null,
                        'contact' => $data[2] ?? null,
                        'phone'   => $data[3] ?? null,
                        'note'    => $data[4] ?? null,
                    ];

                    Yii::$app->db->createCommand()
                        ->upsert('testYii', $columns, true)
                        ->execute();
                    
                    $count++;
                }
                $transaction->commit();
                
                return ['status' => 'success', 'message' => 'ซิงก์ข้อมูลสำเร็จ', 'count' => $count];

            } catch (Exception $e) {
                $transaction->rollBack();
                return ['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage(), 'count' => 0];
            }

        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Google API Error: ' . $e->getMessage(), 'count' => 0];
        }
    }

    public static function appenData($data)
    {
        $authPath = Yii::getAlias('@app/config/automated-lodge-490401-m5-8bcabd84b4ae.json');
        $spreadsheetId = '1VnkshsToyC2Gj-LoJ320Nce5IvO0CdvTErbCdgPoc_w';
        $range = 'A1:E';

        try{
            $client = new Client();
            $client->setAuthConfig($authPath);
            $client->addScope(Sheets::SPREADSHEETS);

            $service = new Sheets($client);
            $body = new \Google\Service\Sheets\ValueRange([
                'values' => [$data]
            ]);
            $params = [
                'valueInputOption' => 'USER_ENTERED'
            ];

            $result = $service->spreadsheets_values->append($spreadsheetId, $range, $body, $params);
            return ['status' => 'success', 'message' => 'เพิ่มข้อมูลสำเร็จ', 'result' => $result->getUpdates()->getUpdatedCells() . ' cells updated'];
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Google API Error: ' . $e->getMessage()];
        }
    }

    public static function getNextId()
    {
        $authPath = Yii::getAlias('@app/config/automated-lodge-490401-m5-8bcabd84b4ae.json');
        $spreadsheetId = '1VnkshsToyC2Gj-LoJ320Nce5IvO0CdvTErbCdgPoc_w';
        $range = 'A:A'; 

        try {
            $client = new Client();
            $client->setAuthConfig($authPath);
            $client->addScope(Sheets::SPREADSHEETS_READONLY);
            $service = new Sheets($client);

            $response = $service->spreadsheets_values->get($spreadsheetId, $range);
            $rows = $response->getValues();

            if (empty($rows)) {
                return 1; 
            }

            $maxId = 0;
            foreach ($rows as $row) {
                $id = isset($row[0]) ? (int)$row[0] : 0;
                if ($id > $maxId) {
                    $maxId = $id;
                }
            }

            return $maxId + 1; 

        } catch (\Exception $e) {
            return false; 
        }
    }


}