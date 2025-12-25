<?php

namespace App\Controller;

use App\Entity\Currency;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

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
}
