<?php

namespace App\Controller\Api;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use App\Entity\Quote;
use App\Repository\QuoteRepository;

final class QuoteController extends AbstractController
{
    #[Route('/api/quotes', name: 'api_quotes_show', methods: ['GET'])]
    public function getQuotes(Request $request,
                              EntityManagerInterface $em) : JsonResponse
    {
        $expectedKey = $_ENV['API_SECRET_KEY'];
        // 2. Get the provided key (either query or header)
        $providedKey = $request->query->get('key')
            ?? $request->headers->get('Authorization');
        // If header is "Bearer <key>", extract it
        if (str_starts_with($providedKey ?? '', 'Bearer ')) {
            $providedKey = trim(substr($providedKey, 7));
        }
        // 3. Validate the key
        if ($providedKey !== $expectedKey) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $quotes = $em->getRepository(Quote::class)->findBy([], ['id' => 'DESC']);

        return $this->json($quotes);
    }
}
