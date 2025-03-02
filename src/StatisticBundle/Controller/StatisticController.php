<?php
namespace App\StatisticBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class StatisticController extends AbstractController
{
    #[Route('/statistiques/formations', name: 'statistiques_formations')]
    public function index(): Response
    {
        return new Response('Statistiques disponibles');
    }
}
?>