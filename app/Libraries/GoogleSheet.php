<?php

namespace App\Libraries;

use Google\Client;
use Google\Service\Sheets;
use Google\Service\Sheets\ValueRange;

class GoogleSheet
{
    protected $service;

    public function __construct()
    {
        $client = new Client();

        $client->setApplicationName('CI4 Google Sheets');
        $client->setScopes([Sheets::SPREADSHEETS]);

        $client->setAuthConfig(WRITEPATH . 'credentials.json');

        $this->service = new Sheets($client);
    }

    public function append($spreadsheetId, $range, array $row)
    {
        $body = new ValueRange([
            'values' => [$row]
        ]);

        $params = [
            'valueInputOption' => 'RAW',
            'insertDataOption' => 'INSERT_ROWS'
        ];

        return $this->service->spreadsheets_values->append(
            $spreadsheetId,
            $range,
            $body,
            $params
        );
    }
}
