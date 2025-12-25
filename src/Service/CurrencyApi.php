<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class CurrencyApi
{
    private HttpClientInterface $client;

    public function __construct(HttpClientInterface $client)
    {
        $this->client = $client;
    }

    public function getRate(string $code): ?float
    {
        $response = $this->client->request('GET', 'https://www.cbr.ru/scripts/XML_daily.asp');
        $content = $response->getContent();

        $xml = @simplexml_load_string($content);
        if ($xml === false) {
            return null;
        }

        foreach ($xml->Valute as $valute) {
            if ((string)$valute->CharCode === $code) {
                $value = (string)$valute->Value;
                $nominal = (int)$valute->Nominal;
                $value = str_replace(',', '.', $value);
                return (float)$value / $nominal;
            }
        }

        return null;
    }
}
