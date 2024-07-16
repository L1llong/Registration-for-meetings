<?php

namespace App\Controller;

use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpWord\TemplateProcessor;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DocumentController extends AbstractController
{
    #[Route('/document', name: 'app_document')]
    public function index(): JsonResponse
    {
        return $this->json([
            'message' => 'Welcome to your new controller!',
            'path' => 'src/Controller/DocumentController.php',
        ]);
    }

    #[Route('/document/word', name: 'app_document_word')]
    public function generateWord(Request $request): Response
    {
//        $data = $request->request->all();

        $data = array('name' => 'Мое собрание в ворде', 'count' => 42);

        $template = new TemplateProcessor('public/documents/template.docx');
        $template->setValue('name', $data['name']);
        $template->setValue('count', $data['count']);

        $filename = '..\\..\\public\\documents\\' . 'document_' . uniqid() . '.docx';
        $template->saveAs($filename);

        return $this->json([
            'message' => 'Success word',
        ]);
    }


    #[Route('/document/pdf', name: 'app_document_pdf')]
    public function generatePdf(Request $request): Response
    {
//        $data = $request->request->all();
        $data = array('name' => 'Мое собрание в пдф', 'count' => 42);

        $html = $this->renderView('template.html.twig', $data);

        $options = new Options();
//        $options->set('defaultFont', 'DejaVu Sans'); Надо установить шрифт, поддерживающий кириллицу
//        $options->set('font_cache', realpath(''),); Положить шрифт в папку fonts в корне и сюда указать путь
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('chroot', realpath('.'));

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->render();

        $filename = 'document_' . uniqid() . '.pdf';
        $out = $dompdf->output();

        file_put_contents('..\\..\\public\\documents\\' . $filename, $out);

        return $this->json([
            'message' => 'Success pdf',
        ]);
    }
}
