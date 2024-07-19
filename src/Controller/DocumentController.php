<?php


namespace App\Controller;




use App\Service\DocumentServ;
use App\Service\MarkServ;
use App\Service\MeetingsServ;
use App\Service\ParticipantServ;


use Doctrine\ORM\EntityManagerInterface;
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
    #[Route('/document/word/{meeting_id}', name: 'app_document_pdf')]
    public function generateWord(int $meeting_id,Request $request, MeetingsServ $meetingsServ, ParticipantServ $participantServ, DocumentServ $documentServ, EntityManagerInterface $em): Response
    {
        //Getting info
        $meeting_info = $documentServ -> MeetingInfo($em,$meeting_id,$meetingsServ)[0];
        $participant_info = $documentServ -> ParticipantsInfo($em,$meeting_id,$meetingsServ);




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



        $fontStyleRed = new \PhpOffice\PhpWord\Style\Font();
        $fontStyleRed->setSize(12);
        $fontStyleRed->setName('Times New Roman');
        $fontStyleRed->setLineHeight(0.994);
        $fontStyleRed->setColor('FF0000');


        $fontStyleRedBold = new \PhpOffice\PhpWord\Style\Font();
        $fontStyleRedBold->setSize(12);
        $fontStyleRedBold->setName('Times New Roman');
        $fontStyleRedBold->setBold(true);
        $fontStyleRedBold->setLineHeight(0.994);
        $fontStyleRedBold->setColor('FF0000');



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
        $header -> addText("«".$meeting_info['meeting_name']."»",$headerFontStyle, array('align' => 'center'));







        //Add date and place
        $dateANDplace = $section->addTable(array('cellMargin' => Converter::cmToTwip(0.18)));
        $dateANDplace->setWidth(Converter::cmToTwip(17.5));

        $dateANDplace->addRow();
        $cell = $dateANDplace->addCell(Converter::cmToTwip(8.75))->addTextRun(array('align' => 'left'));

        $datee = explode(" ",$meeting_info['meeting_datetime'])[0];
        $time = explode(" ",$meeting_info['meeting_datetime'])[1];

        $dayMonthYear = explode("-",$datee);

        switch ($dayMonthYear[1]) {
            case "01":
                $cell -> addText($dayMonthYear[0]." января ".$dayMonthYear[2].'<w:br/>',$fontStyle);
                break;
            case "02":
                $cell -> addText($dayMonthYear[0]." февраля ".$dayMonthYear[2].'<w:br/>',$fontStyle);
                break;
            case "03":
                $cell -> addText($dayMonthYear[0]." марта ".$dayMonthYear[2].'<w:br/>',$fontStyle);
                break;
            case "04":
                $cell -> addText($dayMonthYear[0]." апреля ".$dayMonthYear[2].'<w:br/>',$fontStyle);
                break;
            case "05":
                $cell -> addText($dayMonthYear[0]." мая ".$dayMonthYear[2].'<w:br/>',$fontStyle);
                break;
            case "06":
                $cell -> addText($dayMonthYear[0]." июня ".$dayMonthYear[2].'<w:br/>',$fontStyle);
                break;
            case "07":
                $cell -> addText($dayMonthYear[0]." июля ".$dayMonthYear[2].'<w:br/>',$fontStyle);
                break;
            case "08":
                $cell -> addText($dayMonthYear[0]." августа ".$dayMonthYear[2].'<w:br/>',$fontStyle);
                break;
            case "09":
                $cell -> addText($dayMonthYear[0]." сентября ".$dayMonthYear[2].'<w:br/>',$fontStyle);
                break;
            case "10":
                $cell -> addText($dayMonthYear[0]." октября ".$dayMonthYear[2].'<w:br/>',$fontStyle);
                break;
            case "11":
                $cell -> addText($dayMonthYear[0]." ноября ".$dayMonthYear[2].'<w:br/>',$fontStyle);
                break;
            case "12":
                $cell -> addText($dayMonthYear[0]." декабря ".$dayMonthYear[2].'<w:br/>',$fontStyle);
                break;
        }

        $cell -> addText($time.' ч.',$fontStyle);
        $dateANDplace->addCell(Converter::cmToTwip(8.75))->addText($meeting_info['meeting_place']."<w:br/>",$fontStyle,array('align' => 'right'));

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

        // Add table data
        $prev_group = "";
        $i = 0;
        foreach ($participant_info as $p_i){
            $i ++;
            if ($p_i['group'] != $prev_group){
                $prev_group = $p_i['group'];
                $table->addRow();
                $table->addCell(Converter::cmToTwip(17.5), array('gridSpan' => 4))->addText($p_i['group'],$fontStyleBold,array('align' => 'center'));
            }
            if($p_i['fileReason'] == "Присутствует"){
                $table->addRow();
                $table->addCell(Converter::cmToTwip(0.92))->addText($i.'.',$fontStyle);
                $table->addCell(Converter::cmToTwip(4.87))->addText($p_i['firstName']."<w:br/>".$p_i['secondName'],$fontStyle);
                $table->addCell(Converter::cmToTwip(8.02))->addText($p_i['post'],$fontStyle);
                $cell = $table->addCell(Converter::cmToTwip(3.69));
                $cell ->addTextRun()-> addText('Присутствует',$fontStyleBold);
            }
            elseif($p_i['fileReason'] == "Другое"){
                $table->addRow();
                $table->addCell(Converter::cmToTwip(0.92))->addText($i.'.',$fontStyle);
                $table->addCell(Converter::cmToTwip(4.87))->addText($p_i['firstName']."<w:br/>".$p_i['secondName'],$fontStyle);
                $table->addCell(Converter::cmToTwip(8.02))->addText($p_i['post'],$fontStyle);

                if ($p_i['anotherReason'] == 'null')
                    if($p_i['comment'] != '')
                        $table->addCell(Converter::cmToTwip(3.69)) -> addText($p_i['comment'],$fontStyleRed);
                else{
                    $cell = $table->addCell(Converter::cmToTwip(3.69))->addTextRun();
                    $cell->addText($p_i['anotherReason'] . "<w:br/>", $fontStyleRedBold);
                    if($p_i['comment'] != '') {
                        $cell->addText($p_i['comment'], $fontStyleRed);
                        foreach($p_i['assists'] as $repl){
                            $parts = explode(' ', $repl['assistant_name']);
                            $familia = $parts[0];
                            $initials = substr($parts[1], 0, 1). '.'. substr($parts[2], 0, 1). '.';

                            $result = $familia.' '. $initials;
                            $cell -> addText(', '.$result.'-зам.',$fontStyleRed);
                        }
                    }
                    else{
                        $i = 0;
                        foreach($p_i['assists'] as $repl){
                            if ($i < 1)
                                $cell -> addText($result.'-зам.',$fontStyleRed);
                            else
                                $cell -> addText(', '.$result.'-зам.',$fontStyleRed);

                        }
                    }
                }
            }
            else{
                $table->addRow();
                $table->addCell(Converter::cmToTwip(0.92))->addText($i.'.',$fontStyle);
                $table->addCell(Converter::cmToTwip(4.87))->addText($p_i['firstName']."<w:br/>".$p_i['secondName'],$fontStyle);
                $table->addCell(Converter::cmToTwip(8.02))->addText($p_i['post'],$fontStyle);

                $cell = $table->addCell(Converter::cmToTwip(3.69)) -> addTextRun();
                $cell -> addText($p_i['fileReason']."<w:br/>",$fontStyleRedBold);
                if($p_i['comment'] != '')
                    $cell -> addText($p_i['comment'],$fontStyleRed);


            }
        }





        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save('..\\documents\\helloWorld.docx');

//        $tempFile = tempnam(sys_get_temp_dir(), 'word');
//        $phpWord->save($tempFile, 'Word2007');
//        // Return the document as a response
//        $response = new Response();
//        $response->headers->set('Content-Type', 'application/msword');
//        $response->headers->set('Content-Disposition', 'attachment; filename="'.$meeting_info['meeting_name'].'.docx"');
//        $response->setContent(file_get_contents($tempFile));
//        unlink($tempFile);


//        return $response;
        return $this->json('Ready');

    }
}
