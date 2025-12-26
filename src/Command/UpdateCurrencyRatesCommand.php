<?php

namespace App\Command;

use App\Service\CurrencyApi;
use App\Entity\Currency;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class UpdateCurrencyRatesCommand extends Command
{
    private CurrencyApi $currencyApi;
    private EntityManagerInterface $em;

    public function __construct(CurrencyApi $currencyApi, EntityManagerInterface $em)
    {
        parent::__construct();
        $this->currencyApi = $currencyApi;
        $this->em = $em;
    }

    protected function configure(): void
    {
        $this
            ->setName('app:update-currency')
            ->setDescription('Обновляет курсы валют');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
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
                if ($oldRate != null) {
                    $currency->setOldRate($oldRate);
                }
                $currency->setRate($rate);
                $output->writeln("$code: $rate обновлён");
            } else {
                $output->writeln("$code: курс не найден");
            }
        }

        $this->em->flush();

        return Command::SUCCESS;
    }
}
