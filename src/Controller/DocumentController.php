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
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
//use PhpOffice\PhpWord\Shared\ZipArchive;
use PhpOffice\PhpWord\Element\Table;
use PhpOffice\PhpWord\Element\Cell;
use PhpOffice\PhpWord\Shared\Converter;
use PhpOffice\PhpWord\Shared\ZipArchive;
use PhpOffice\PhpWord\Style\PageMargin;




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

        $template = new TemplateProcessor('/var/www/bahtiyarov/public/documents/template.docx');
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
    #[Route('/document/test/{meeting_id}', name: 'app_document_pdf')]
    public function generateTest(int $meeting_id,Request $request): Response
    {
        $phpWord = new PhpWord();

        // Create a new section
        $section = $phpWord->addSection();

        // Set page margins
        $section->getStyle()->setMarginTop(Converter::cmToTwip(2)); // top margin in twips (1 inch = 1440 twips)
        $section->getStyle()->setMarginRight(Converter::cmToTwip(1.5)); // right margin in twips
        $section->getStyle()->setMarginBottom(Converter::cmToTwip(2)); // bottom margin in twips
        $section->getStyle()->setMarginLeft(Converter::cmToTwip(2)); // left margin in twips

        // Create a new table
        $table = $section->addTable();

        // Set table properties
        $table->setWidth(500);




        //add font and style
        $fontStyle = new \PhpOffice\PhpWord\Style\Font();
        $fontStyle->setSize(12);
        $fontStyle->setName('Times New Roman');

        $fontStyleBold = new \PhpOffice\PhpWord\Style\Font();
        $fontStyleBold->setSize(12);
        $fontStyleBold->setName('Times New Roman');
        $fontStyleBold->setBold(true);

        // Add table headers
        $table->addRow();
        $table->addCell(Converter::cmToTwip(0.92))->addText("№ п/п",$fontStyle);
        $table->addCell(Converter::cmToTwip(4.87))->addText("Фамилия Имя Отчество",$fontStyle);
        $table->addCell(Converter::cmToTwip(8.02))->addText("Должность",$fontStyle);
        $table->addCell(Converter::cmToTwip(3.69))->addText("Примечание",$fontStyle);

        // Add table data
        for ($i = 0; $i < 10; $i++){
            $table->addRow();
            $table->addCell(Converter::cmToTwip(0.92))->addText($i+1,$fontStyle);
            $table->addCell(Converter::cmToTwip(4.87))->addText("СМИРНОВ<w:br/>Фёдор Никитич",$fontStyle);
            $table->addCell(Converter::cmToTwip(8.02))->addText("Управляющий делами Раиса Республики Алтынстан",$fontStyle);
            $table->addCell(Converter::cmToTwip(3.69))->addText("Присутствует",$fontStyle);
        }


        // Save the document
        $tempFile = tempnam(sys_get_temp_dir(), 'word');
        $phpWord->save($tempFile, 'Word2007');

        // Return the document as a response
        $response = new Response();
        $response->headers->set('Content-Type', 'application/msword');
        $response->headers->set('Content-Disposition', 'attachment; filename="table.docx"');
        $response->setContent(file_get_contents($tempFile));
        unlink($tempFile);

        return $response;
//        return $this->json("All okay");

    }
}
