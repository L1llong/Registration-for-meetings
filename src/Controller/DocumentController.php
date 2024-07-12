<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;

class DocumentController extends AbstractController
{
    #[Route('/generate-document', name: 'generate_document', methods: 'POST')]
    public function generateDocument(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $text = $data['text'];
        $format = $data['format'];

        return new JsonResponse(['text' => $text, 'format' => $format]);
    }
}
