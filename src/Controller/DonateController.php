<?php
declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DonateController extends AbstractController
{
    #[Route('/donate', name: 'app_donate', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('donate.html.twig');
    }
}
