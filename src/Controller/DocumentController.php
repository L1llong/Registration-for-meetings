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
    #[Route('/document/test', name: 'app_document_pdf')]
    public function generateTest(Request $request): Response
    {
        $phpWord = new PhpWord();

        // Create a new section
//        $sectionStyle = array('orientation' => 'portrait',
//            'marginLeft' => '60px', //Левое поле равно 15 мм
//            'marginRight' => '60px',
//            'marginTop' => '60px',
//            'marginBottom' => '60px',
//            );

        $section = $phpWord->addSection();

        // Set page margins
        $section->getStyle()->setMarginTop(Converter::cmToTwip(2)); // top margin in twips (1 inch = 1440 twips)
        $section->getStyle()->setMarginRight(Converter::cmToTwip(1.5)); // right margin in twips
        $section->getStyle()->setMarginBottom(Converter::cmToTwip(2)); // bottom margin in twips
        $section->getStyle()->setMarginLeft(Converter::cmToTwip(2)); // left margin in twips


        //add font and style
        $fontStyle = new \PhpOffice\PhpWord\Style\Font();
        $fontStyle->setSize(12);
        $fontStyle->setName('Times New Roman');
        $fontStyle->setLineHeight(0.994);

        $fontStyleBold = new \PhpOffice\PhpWord\Style\Font();
        $fontStyleBold->setSize(12);
        $fontStyleBold->setName('Times New Roman');
        $fontStyleBold->setBold(true);
        $fontStyleBold->setLineHeight(0.994);

        $headerFontStyle = new \PhpOffice\PhpWord\Style\Font();
        $headerFontStyle->setSize(12);
        $headerFontStyle->setName('Times New Roman');
        $headerFontStyle->setLineHeight(0.994);

        $headerFontStyleBold = new \PhpOffice\PhpWord\Style\Font();
        $headerFontStyleBold->setSize(12);
        $headerFontStyleBold->setName('Times New Roman');
        $headerFontStyleBold->setBold(true);
        $headerFontStyleBold->setLineHeight(0.994);





        //Загловок
        $header = $section -> addTextRun(array('align' => 'center'));
        $header -> addText("СПИСОК<w:br/>",$headerFontStyleBold, array('align' => 'center'));
        $header -> addText("лиц, приглашённых на совещание<w:br/>",$headerFontStyle, array('align' => 'center'));
        $header -> addText('"Совещание у Раиса Руспублики Алтыстан 29 июня 2024"',$headerFontStyle, array('align' => 'center'));

        //Add date and place
        $dateANDplace = $section->addTable(array('cellMargin' => Converter::cmToTwip(0.18)));
        $dateANDplace->setWidth(Converter::cmToTwip(17.5));

        $dateANDplace->addRow();
        $cell = $dateANDplace->addCell(Converter::cmToTwip(8.75))->addTextRun(array('align' => 'left'));
        $cell -> addText('20 июня 2024<w:br/>',$fontStyle);
        $cell -> addText('08:00 ч.',$fontStyle);
        $dateANDplace->addCell(Converter::cmToTwip(8.75))->addText("КМ РТ, 3 этаж<w:br/>",$fontStyle,array('align' => 'right'));

        $section -> addTextBreak();


        // Create a new table
        $table = $section->addTable(array('cellMargin' => Converter::cmToTwip(0.18)));



        // Set table properties
        $table->setWidth(Converter::cmToTwip(17.5));

        // Add table headers
        $table->addRow();
        $table->addCell(Converter::cmToTwip(0.92))->addText("№ п/п",$fontStyle);
        $table->addCell(Converter::cmToTwip(4.87))->addText("Фамилия Имя Отчество",$fontStyle);
        $table->addCell(Converter::cmToTwip(8.02))->addText("Должность",$fontStyle);
        $table->addCell(Converter::cmToTwip(3.69))->addText("Примечание",$fontStyle);


        $table->addRow();
        $table->addCell(Converter::cmToTwip(17.5), array('gridSpan' => 4))->addText("Администрация Раиса Республики Алтынстан:",$fontStyleBold,array('align' => 'center'));

        // Add table data
        for ($i = 0; $i < 10; $i++){
            $table->addRow();
            $table->addCell(Converter::cmToTwip(0.92))->addText($i+1,$fontStyle);
            $table->addCell(Converter::cmToTwip(4.87))->addText("СМИРНОВ<w:br/>Фёдор Никитич",$fontStyle);
            $table->addCell(Converter::cmToTwip(8.02))->addText("Руководитель Администрации Раиса Республики Алтынстан",$fontStyle);
            $cell = $table->addCell(Converter::cmToTwip(3.69));
            $cell ->addTextRun()-> addText('Присутствует<w:br/>',$fontStyleBold);
            //$cell -> addText('Фёдор Никитич',null,false);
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
