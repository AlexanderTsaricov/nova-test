<?php

namespace App\MessageHandler;

use App\Message\UpdateCurrencyRatesMessage;
use App\Service\CurrencyApi;
use App\Entity\Currency;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class UpdateCurrencyRatesHandler
{
    private CurrencyApi $currencyApi;
    private EntityManagerInterface $em;

    public function __construct(CurrencyApi $currencyApi, EntityManagerInterface $em)
    {
        $this->currencyApi = $currencyApi;
        $this->em = $em;
    }

    public function __invoke(UpdateCurrencyRatesMessage $message)
    {
        $currencies = $this->em->getRepository(Currency::class)->findAll();

        foreach ($currencies as $currency) {
            $code = $currency->getCode();
            $rate = null;
            if ($code !== null) {
                $rate = $this->currencyApi->getRate($code);
            }

            if ($rate !== null) {
                $oldRate = $currency->getRate();
                if ($oldRate !== null) {
                    $currency->setOldRate($oldRate);
                }
                $currency->setRate($rate);
                echo sprintf("%s: %s обновлён\n", $code, $rate);
            } else {
                echo sprintf("%s: курс не найден\n", $code);
            }
        }

        $this->em->flush();
    }
}
