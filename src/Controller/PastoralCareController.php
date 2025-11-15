<?php
declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PastoralCareController extends AbstractController
{
    #[Route('/pastoral-care', name: 'app_pastoral_care', methods: ['GET'])]
    public function careSupport(): Response
    {
        return $this->render('pastoral_care.html.twig');
    }
}
