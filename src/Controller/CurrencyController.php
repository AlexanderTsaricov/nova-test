<?php

namespace App\Controller;

use App\Entity\Currency;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

final class CurrencyController extends AbstractController
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }
    #[Route('/currency', name: 'app_currency')]

    public function index(): Response
    {
        $rates = $this->em->getRepository(Currency::class)->findAll();
        return $this->render('currency/index.html.twig', [
            'controller_name' => 'CurrencyController',
            'rates' => $rates
        ]);
    }


    #[Route('/currency/ajax', name: 'currency_ajax_get')]
    public function ajaxGet(EntityManagerInterface $em): JsonResponse
    {
        $currencies = $em->getRepository(Currency::class)->findAll();

        $data = [];

        foreach ($currencies as $currency) {
            $data[] = [
                'name' => $currency->getName(),
                'code' => $currency->getCode(),
                'rate' => $currency->getRate(),
                'oldRate' => $currency->getOldRate()
            ];
        }

        return new JsonResponse($data);
    }

    #[Route('/currency/add', name: 'currency_ajax_add', methods: ['POST'])]
    public function ajaxAdd(Request $request, EntityManagerInterface $em)
    {
        $content = (string)$request->getContent();
        if ($content != null) {
            $data = json_decode($content, true);

            if (!$data || !isset($data['name'], $data['code'], $data['rate'])) {
                return new JsonResponse(['error' => 'Invalid data'], 400);
            }

            $currency = new Currency();
            $currency->setName($data['name']);
            $currency->setCode($data['code']);
            $currency->setRate($data['rate']);

            $em->persist($currency);
            $em->flush();

            return new JsonResponse([
                'name' => $currency->getName(),
                'code' => $currency->getCode(),
                'rate' => $currency->getRate(),
            ]);
        }
    }
}
