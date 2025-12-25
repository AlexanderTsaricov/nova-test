<?php

namespace App\Controller;

use Doctrine\DBAL\Connection;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CheckTablesController extends AbstractController
{
    #[Route('/check-tables', name: 'check_tables')]
    public function index(Connection $connection): Response
    {
        $schemaManager = $connection->createSchemaManager();

        $tablesInfo = [];
        foreach ($schemaManager->listTables() as $table) {
            $columns = [];
            foreach ($table->getColumns() as $column) {
                $columns[] = [
                    'name' => $column->getName(),
                    'type' => $column->getType()->getName(),
                    'length' => $column->getLength(),
                    'nullable' => $column->getNotnull() ? false : true,
                    'default' => $column->getDefault(),
                ];
            }

            $tablesInfo[] = [
                'name' => $table->getName(),
                'columns' => $columns,
            ];
        }

        return $this->render('check_tables/index.html.twig', [
            'tables' => $tablesInfo,
        ]);
    }
}
