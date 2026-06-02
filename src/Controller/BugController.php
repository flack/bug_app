<?php
namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class BugController
{
    #[Route('/month/{year}/{month}', name: 'archive_month', requirements: ['year' => '\d{4}', 'month' => '\d+'])]
    public function number(int $month, int $year): Response
    {
        return new Response(
            '<html><body>Date: '.$month.'/'.$year.'</body></html>'
        );
    }
}