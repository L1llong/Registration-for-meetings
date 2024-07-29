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
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Element\Table;
use PhpOffice\PhpWord\Element\Cell;
use PhpOffice\PhpWord\Shared\Converter;
use PhpOffice\PhpWord\Shared\ZipArchive;
use PhpOffice\PhpWord\Style\PageMargin;
use PhpOffice\PhpWord\Writer\Word2007;
use PhpOffice\PhpWord\Settings;
use TCPDF;
use DOMDocument;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\KernelInterface;


//require 'vendor/autoload.php';

class DocumentController extends AbstractController
{
    #[Route('/document/docx/{meeting_id}', name: 'app_document')]
    public function generateDOCX(int $meeting_id, Request $request, MeetingsServ $meetingsServ, ParticipantServ $participantServ, DocumentServ $documentServ, EntityManagerInterface $em): Response
    {
//        $meeting_id = $request->query->get('meeting_id');
        $type = $request->query->get('type');

        //Getting info
        $meeting_info = $documentServ->MeetingInfo($em, $meeting_id, $meetingsServ)[0];
        $participant_info = $documentServ->ParticipantsInfo($em, $meeting_id, $meetingsServ);


        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Times New Roman Cyr');
        $section = $phpWord->addSection();
        // Set page margins
        $section->getStyle()->setMarginTop(Converter::cmToTwip(2)); // top margin in twips (1 inch = 1440 twips)
        $section->getStyle()->setMarginRight(Converter::cmToTwip(1.5)); // right margin in twips
        $section->getStyle()->setMarginBottom(Converter::cmToTwip(2)); // bottom margin in twips
        $section->getStyle()->setMarginLeft(Converter::cmToTwip(2)); // left margin in twips

        $fontName = 'timesnrcyrmt';
        //add font and style
        $fontStyle = new \PhpOffice\PhpWord\Style\Font();
        $fontStyle->setSize(12);
        $fontStyle->setName($fontName);
        $fontStyle->setLineHeight(0.994);

        $fontStyleBold = new \PhpOffice\PhpWord\Style\Font();
        $fontStyleBold->setSize(12);
        $fontStyleBold->setName($fontName);
        $fontStyleBold->setBold(true);
        $fontStyleBold->setLineHeight(0.994);


        $fontStyleRed = new \PhpOffice\PhpWord\Style\Font();
        $fontStyleRed->setSize(12);
        $fontStyleRed->setName($fontName);
        $fontStyleRed->setLineHeight(0.994);
        $fontStyleRed->setColor('FF0000');


        $fontStyleRedBold = new \PhpOffice\PhpWord\Style\Font();
        $fontStyleRedBold->setSize(12);
        $fontStyleRedBold->setName($fontName);
        $fontStyleRedBold->setBold(true);
        $fontStyleRedBold->setLineHeight(0.994);
        $fontStyleRedBold->setColor('FF0000');


        $headerFontStyle = new \PhpOffice\PhpWord\Style\Font();
        $headerFontStyle->setSize(12);
        $headerFontStyle->setName($fontName);
        $headerFontStyle->setLineHeight(0.994);

        $headerFontStyleBold = new \PhpOffice\PhpWord\Style\Font();
        $headerFontStyleBold->setSize(12);
        $headerFontStyleBold->setName($fontName);
        $headerFontStyleBold->setBold(true);
        $headerFontStyleBold->setLineHeight(0.994);;
        $phpWord->setDefaultFontSize(12);
        $phpWord->setDefaultFontName($fontName);

        //Загловок
        $header = $section->addTextRun(array('align' => 'center'));
        $header->addText("СПИСОК<w:br/>", $headerFontStyleBold, array('align' => 'center'));
        $header->addText("лиц, приглашённых на совещание<w:br/>", $headerFontStyle, array('align' => 'center'));
        $header->addText("«" . $meeting_info['meeting_name'] . "»", $headerFontStyle, array('align' => 'center'));


        //Add date and place
        $dateANDplace = $section->addTable(array('cellMargin' => Converter::cmToTwip(0.18)));
        $dateANDplace->setWidth(Converter::cmToTwip(17.5));

        $dateANDplace->addRow();
        $cell = $dateANDplace->addCell(Converter::cmToTwip(8.75))->addTextRun(array('align' => 'left'));

        $datee = explode(" ", $meeting_info['meeting_datetime'])[0];
        $time = explode(" ", $meeting_info['meeting_datetime'])[1];

        $dayMonthYear = explode("-", $datee);

        switch ($dayMonthYear[1]) {
            case "01":
                $cell->addText($dayMonthYear[0] . " января " . $dayMonthYear[2] . '<w:br/>', $fontStyle);
                break;
            case "02":
                $cell->addText($dayMonthYear[0] . " февраля " . $dayMonthYear[2] . '<w:br/>', $fontStyle);
                break;
            case "03":
                $cell->addText($dayMonthYear[0] . " марта " . $dayMonthYear[2] . '<w:br/>', $fontStyle);
                break;
            case "04":
                $cell->addText($dayMonthYear[0] . " апреля " . $dayMonthYear[2] . '<w:br/>', $fontStyle);
                break;
            case "05":
                $cell->addText($dayMonthYear[0] . " мая " . $dayMonthYear[2] . '<w:br/>', $fontStyle);
                break;
            case "06":
                $cell->addText($dayMonthYear[0] . " июня " . $dayMonthYear[2] . '<w:br/>', $fontStyle);
                break;
            case "07":
                $cell->addText($dayMonthYear[0] . " июля " . $dayMonthYear[2] . '<w:br/>', $fontStyle);
                break;
            case "08":
                $cell->addText($dayMonthYear[0] . " августа " . $dayMonthYear[2] . '<w:br/>', $fontStyle);
                break;
            case "09":
                $cell->addText($dayMonthYear[0] . " сентября " . $dayMonthYear[2] . '<w:br/>', $fontStyle);
                break;
            case "10":
                $cell->addText($dayMonthYear[0] . " октября " . $dayMonthYear[2] . '<w:br/>', $fontStyle);
                break;
            case "11":
                $cell->addText($dayMonthYear[0] . " ноября " . $dayMonthYear[2] . '<w:br/>', $fontStyle);
                break;
            case "12":
                $cell->addText($dayMonthYear[0] . " декабря " . $dayMonthYear[2] . '<w:br/>', $fontStyle);
                break;
        }

        $cell->addText($time . ' ч.', $fontStyle);
        $dateANDplace->addCell(Converter::cmToTwip(8.75))->addText($meeting_info['meeting_place'] . "<w:br/>", $fontStyle, array('align' => 'right'));

        $section->addTextBreak();


        // Create a new table
        $table = $section->addTable(array(
            'cellMargin' => Converter::cmToTwip(0.18),
            'layout' => \PhpOffice\PhpWord\Style\Table::LAYOUT_FIXED,
                )
        );


        // Set table properties
        $table->setWidth(Converter::cmToTwip(17.5));

        // Add table headers
        $table->addRow();
        $table->addCell(Converter::cmToTwip(0.92))->addText("№<w:br/>п/п", $fontStyle);
        $table->addCell(Converter::cmToTwip(4.87))->addText("Фамилия Имя Отчество", $fontStyle);
        $table->addCell(Converter::cmToTwip(8.02))->addText("Должность", $fontStyle);
        $table->addCell(Converter::cmToTwip(3.69))->addText("Примечание", $fontStyle);

        // Add table data
        $prev_group = "";
        $i = 0;
        foreach ($participant_info as $p_i) {
            $i++;
            if ($p_i['group'] != $prev_group) {
                $prev_group = $p_i['group'];
                $table->addRow();
                $table->addCell(Converter::cmToTwip(17.5), array('gridSpan' => 4))->addText($p_i['group'], $fontStyleBold, array('align' => 'center'));
            }

            if ($p_i['fileReason'] == "Присутствует") {
                $table->addRow();
                $table->addCell(Converter::cmToTwip(0.92))->addText($i . '.', $fontStyle);
                $table->addCell(Converter::cmToTwip(4.87))->addText($p_i['firstName'] . "<w:br/>" . $p_i['secondName'], $fontStyle);
                $table->addCell(Converter::cmToTwip(8.02))->addText($p_i['post'], $fontStyle);
                $cell = $table->addCell(Converter::cmToTwip(3.69));
                $cell->addTextRun()->addText('Присутствует', $fontStyleBold);
            } elseif ($p_i['fileReason'] == "Другое") {
                $table->addRow();
                $table->addCell(Converter::cmToTwip(0.92))->addText($i . '.', $fontStyle);
                $table->addCell(Converter::cmToTwip(4.87))->addText($p_i['firstName'] . "<w:br/>" . $p_i['secondName'], $fontStyle);
                $table->addCell(Converter::cmToTwip(8.02))->addText($p_i['post'], $fontStyle);
                $cell = $table->addCell(Converter::cmToTwip(3.69))->addTextRun();
                if ($p_i['anotherReason'] == 'null') {
                    if ($p_i['comment'] != '')
                        $cell->addText($p_i['comment'], $fontStyleRed);
                } else {
                    $cell->addText($p_i['anotherReason'] . "<w:br/>", $fontStyleRedBold);
                    if ($p_i['comment'] != '') {
                        $cell->addText($p_i['comment'], $fontStyleRed);
                        if (isset($p_i['assists'])) {
                            foreach ($p_i['assists'] as $repl) {
                                $parts = explode(' ', $repl['assistant_name']);
                                $families = $parts[0];
                                $initials = substr($parts[1], 0, 1) . '.' . substr($parts[2], 0, 1) . '.';

                                $result = $families . ' ' . $initials;
                                $cell->addText(', ' . $result . '- зам.', $fontStyleRed);
                            }
                        }
                    } else {
                        $i = 0;
                        if (isset($p_i['assists'])) {
                            foreach ($p_i['assists'] as $repl) {
                                $parts = explode(' ', $repl['assistant_name']);
                                $families = $parts[0];
                                $initials = (str_split($parts[1]))[0] . '.' . (str_split($parts[1]))[0] . '.';
                                $result = $families . ' ' . $initials;
                                if ($i < 1)
                                    $cell->addText($result . '- зам.', $fontStyleRed);
                                else
                                    $cell->addText(', ' . $result . '- зам.', $fontStyleRed);
                                $i += 1;
                            }
                        }
                    }
                }
            } elseif ($p_i['fileReason'] == 'Отсутствует') {
                $table->addRow();
                $table->addCell(Converter::cmToTwip(0.92))->addText($i . '.', $fontStyle);
                $table->addCell(Converter::cmToTwip(4.87))->addText($p_i['firstName'] . "<w:br/>" . $p_i['secondName'], $fontStyle);
                $table->addCell(Converter::cmToTwip(8.02))->addText($p_i['post'], $fontStyle);
                $cell = $table->addCell(Converter::cmToTwip(3.69));
                $cell->addTextRun()->addText('Отсутствует', $fontStyleRedBold);
            } else {
                $table->addRow();
                $table->addCell(Converter::cmToTwip(0.92))->addText($i . '.', $fontStyle);
                $table->addCell(Converter::cmToTwip(4.87))->addText($p_i['firstName'] . "<w:br/>" . $p_i['secondName'], $fontStyle);
                $table->addCell(Converter::cmToTwip(8.02))->addText($p_i['post'], $fontStyle);
                $cell = $table->addCell(Converter::cmToTwip(3.69))->addTextRun();
                $cell->addText($p_i['fileReason'] . "<w:br/>", $fontStyleRedBold);

                $smth_before = false;
                if (isset($p_i['city'])) {
                    if ($smth_before) $cell->addText(', ',$fontStyleRed);
                    $cell->addText($p_i['city'], $fontStyleRed);
                    $smth_before = true;
                }
                if (isset($p_i['date'])) {
                    if ($smth_before) $cell->addText(', ',$fontStyleRed);
                    $cell->addText($p_i['date'], $fontStyleRed);
                    $smth_before = true;
                }
                if ($p_i['comment'] != '') {
                    if ($smth_before) $cell->addText(', ',$fontStyleRed);
                    $cell->addText($p_i['comment'], $fontStyleRed);
                    $smth_before = true;
                }
                if (isset($p_i['assists'])) {
                    foreach ($p_i['assists'] as $repl) {
                        if ($smth_before) $cell->addText(', ',$fontStyleRed);
                        $parts = explode(' ', $repl['assistant_name']);
                        $cell->addText($parts[0] . ' ' . mb_substr($parts[1], 0, 1).'. '. mb_substr($parts[2], 0, 1).'. - зам.', $fontStyleRed);
                        $smth_before = true;
                    }
                }
            }
        }


        $localFile = $this->getParameter('kernel.project_dir') . '/public/documents/' . $meeting_info['meeting_name'] . ' ' . $datee . ' ' . $time . '.docx';
        $localFilePdf = $this->getParameter('kernel.project_dir') . '/public/documents/' . $meeting_info['meeting_name'] . ' ' . $datee . ' ' . $time . '.pdf';
        $localFileHTML = $this->getParameter('kernel.project_dir') . '/public/documents/' . $meeting_info['meeting_name'] . ' ' . $datee . ' ' . $time . '.html';


        $tempFile = tempnam(sys_get_temp_dir(), 'word');
        $phpWord->save($tempFile, 'Word2007');
        $response = new Response();
        $response->headers->set('Content-Type', 'application/msword');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $meeting_info['meeting_name'] . ' ' . $datee . ' ' . $time . ' .docx"');
        $response->setContent(file_get_contents($tempFile));
        unlink($tempFile);
        return $response;
//        return $this->json('all ok');

    }


    #[
        Route('/document/pdf/{meeting_id}', name: 'app_document_das')]
    public function generatePDF(int $meeting_id, Request $request, MeetingsServ $meetingsServ, ParticipantServ $participantServ, DocumentServ $documentServ, EntityManagerInterface $em): Response
    {
        $dom = new DOMDocument();


        $meeting_info = $documentServ->MeetingInfo($em, $meeting_id, $meetingsServ)[0];
        $participant_info = $documentServ->ParticipantsInfo($em, $meeting_id, $meetingsServ);

        $datee = explode(" ", $meeting_info['meeting_datetime'])[0];
        $time = explode(" ", $meeting_info['meeting_datetime'])[1];

        $dayMonthYear = explode("-", $datee);

        switch ($dayMonthYear[1]) {
            case "01":
                $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " января " . $dayMonthYear[2]);
                $dateTime_span_date->appendChild($dom->createElement('br'));
                break;
            case "02":
                $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " февраля " . $dayMonthYear[2]);
                $dateTime_span_date->appendChild($dom->createElement('br'));
                break;
            case "03":
                $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " марта " . $dayMonthYear[2]);
                $dateTime_span_date->appendChild($dom->createElement('br'));
                break;
            case "04":
                $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " апреля " . $dayMonthYear[2]);
                $dateTime_span_date->appendChild($dom->createElement('br'));
                break;
            case "05":
                $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " мая " . $dayMonthYear[2]);
                $dateTime_span_date->appendChild($dom->createElement('br'));
                break;
            case "06":
                $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " июня " . $dayMonthYear[2]);
                $dateTime_span_date->appendChild($dom->createElement('br'));
                break;
            case "07":
                $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " июля " . $dayMonthYear[2]);
                $dateTime_span_date->appendChild($dom->createElement('br'));
                break;
            case "08":
                $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " августа " . $dayMonthYear[2]);
                $dateTime_span_date->appendChild($dom->createElement('br'));
                break;
            case "09":
                $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " сентября " . $dayMonthYear[2]);
                $dateTime_span_date->appendChild($dom->createElement('br'));
                break;
            case "10":
                $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " октября " . $dayMonthYear[2]);
                $dateTime_span_date->appendChild($dom->createElement('br'));
                break;
            case "11":
                $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " ноября " . $dayMonthYear[2]);
                $dateTime_span_date->appendChild($dom->createElement('br'));
                break;
            case "12":
                $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " декабря " . $dayMonthYear[2]);
                $dateTime_span_date->appendChild($dom->createElement('br'));
                break;
        }


        $html = $dom->createElement('html');
        $body = $dom->createElement('body');


        $head = $dom->createElement('head');
        $head->appendChild($dom->createElement('style', "
        @font-face {
        font-family: 'Times New Roman Cyr';
        src: url('" . $this->getParameter('kernel.project_dir') . '/vendor/dompdf/dompdf/lib/fonts/timesnrcyrmt.ttf' . "');
        font-weight: normal;
        }
        @font-face {
        font-family: 'Times New Roman Bold';
        src: url('" . $this->getParameter('kernel.project_dir') . '/vendor/dompdf/dompdf/lib/fonts/timesnrcyrmt_bold.ttf' . "');
        font-weight: bold;
        }
        td {
        box-sizing: border-box;
        vertical-align: top;
        line-height: 1.08;
        padding: 0.18cm;
        }
        table{
        border: none;
        width: 100%;
        table-layout: fixed;
        page-break-inside: avoid;
        }
         "));


        $meta = $dom->createElement('meta');
        $meta->setAttribute('charset', 'UTF-8');
        $meta->setAttribute('http-equiv', '"Content-Type"');
        $meta->setAttribute('content', '"text/html"');


//Heaader
        $header_div = $dom->createElement('div');
        $header_p = ($dom->createElement('p'));

        $header_p->setAttribute('style', 'text-align: center;');
        $header_span_1 = $dom->createElement('span', 'СПИСОК');
        $header_span_1->setAttribute('style', 'font-weight: bold;');
        $header_span_2 = $dom->createElement('span', 'лиц, приглашённых на совещание');
        $header_span_3 = $dom->createElement('span', "«" . $meeting_info['meeting_name'] . "»");


//DateTime and Place
        $tableDateTimePlace = $dom->createElement('table');
        $tableDateTimePlace->setAttribute('style', 'border: none; width: 100%;');

///DateTime
        $dateTimePlace_tr = $dom->createElement('tr');
        $dateTime_td = $dom->createElement('td');
        $dateTime_td->setAttribute('style', 'width: 50%; text-align: left; padding-top: 0.35cm; padding-left: 0.18cm; padding-right: 0.18cm;');
        $dateTime_p = $dom->createElement('p');

        $dateTime_span_time = $dom->createElement('span', $time . ' ч.');

        $dateTime_p->appendChild($dateTime_span_date);
        $dateTime_p->appendChild($dateTime_span_time);
        $dateTime_td->appendChild($dateTime_p);

///Place
        $place_td = $dom->createElement('td', $meeting_info['meeting_place']);
        $place_td->setAttribute('style', 'width: 50%; text-align: right; padding-top: 0.35cm; padding-left: 0.18cm; padding-right: 0.18cm;');

        $dateTimePlace_tr->appendChild($dateTime_td);
        $dateTimePlace_tr->appendChild($place_td);
        $tableDateTimePlace->appendChild($dateTimePlace_tr);

//Participant Table
        $participantTable = $dom->createElement('table');
        $participantTable->setAttribute('style', 'border: none; width: 100%; table-layout: fixed;');

        $tableHeaderPosition_td = $dom->createElement('td');
        $tableHeaderPosition_td->setAttribute('style', 'width: 5.8%;');
        $tableHeaderPosition_td->appendChild($dom->createElement('span', '№'));
        $tableHeaderPosition_td->appendChild($dom->createElement('br'));
        $tableHeaderPosition_td->appendChild($dom->createElement('span', 'п/п'));

        $tableHeaderName_td = $dom->createElement('td', 'Фамилия Имя Отчество');
        $tableHeaderName_td->setAttribute('style', 'width: 4.87cm;');

        $tableHeaderPost_td = $dom->createElement('td', 'Должность');
        $tableHeaderPost_td->setAttribute('style', 'width: 8.02cm;');

        $tableHeaderComment_td = $dom->createElement('td', 'Примечание');
        $tableHeaderComment_td->setAttribute('style', 'width: 21%;');

        $participantHeader_tr = $dom->createElement('tr');
        $participantHeader_tr->appendChild($tableHeaderPosition_td);
        $participantHeader_tr->appendChild($tableHeaderName_td);
        $participantHeader_tr->appendChild($tableHeaderPost_td);
        $participantHeader_tr->appendChild($tableHeaderComment_td);


        $participantTable->appendChild($participantHeader_tr);
        $i = 0;
        $prev_group = '';
        foreach ($participant_info as $p_i) {
            $i++;
            if ($p_i['group'] != $prev_group) {
                $group_tr = $dom->createElement('tr');
                $prev_group = $p_i['group'];
                $group_td = $dom->createElement('td', $p_i['group']);
                $group_td->setAttribute('style', 'width: 100%; text-align: center;');
                $group_td->setAttribute('colspan', 4);
//                $group_td->setAttribute('valign','top');
                $group_tr->appendChild($group_td);
                $group_tr->setAttribute('style', 'width: 100%; text-align: center; font-weight: bold;');
                $participantTable->appendChild($group_tr);
            }
            $participant_tr = $dom->createElement('tr');

            $pos_td = $dom->createElement('td', $i . '.');
            $pos_td->setAttribute('style', 'width: 5.6%;');

            $name_td = $dom->createElement('td');
            $name_td->setAttribute('style', 'width: 4.87cm;');
            $name_td->appendChild($dom->createElement('span', $p_i['firstName']));
            $name_td->appendChild($dom->createElement('br'));
            $name_td->appendChild($dom->createElement('span', $p_i['secondName']));
//            $name_td->setAttribute('valign','top');

            $post_td = $dom->createElement('td', $p_i['post']);
            $post_td->setAttribute('style', 'width: 8.02cm;');
//            $post_td->setAttribute('valign','top');


            $comment_td = $dom->createElement('td');
            if ($p_i['fileReason'] == "Присутствует") {


                $comment_td = $dom->createElement('td', 'Присутствует');
                $comment_td->setAttribute('style', 'width: 21%; font-weight: bold;');
            } elseif ($p_i['fileReason'] == "Другое") {


                if ($p_i['anotherReason'] == 'null') {
                    if ($p_i['comment'] != '') {
                        $comment_td = $dom->createElement('td', $p_i['comment']);
                        $comment_td->setAttribute('style', 'width: 21%; color: red;');
                    }
                } else {
                    $smth_before = false;
                    $comment_span_1 = $dom->createElement('span', $p_i['anotherReason']);
                    $comment_span_1->setAttribute('style', 'font-weight: bold; color: red;');
                    $comment_td->appendChild($comment_span_1);
                    if ($p_i['comment'] != '') {
                        if ($smth_before) $comment_td->appendChild($dom->createElement('span',', '));
                        $comment_td->appendChild($dom->createElement('span',$p_i['comment']));
                        $smth_before = true;
                    }
                    if (isset($p_i['assists'])) {
                        foreach ($p_i['assists'] as $repl) {
                            if ($smth_before) $comment_td->appendChild($dom->createElement('span',', '));
                            $parts = explode(' ', $repl['assistant_name']);
                            $comment_td->appendChild($dom->createElement('span',$parts[0] . ' ' . mb_substr($parts[1], 0, 1).'. '. mb_substr($parts[2], 0, 1).'. - зам.'));
                            $smth_before = true;
                        }
                    }
                }
            } elseif ($p_i['fileReason'] == 'Отсутствует') {

                $comment_td = $dom->createElement('td', 'Отсутствует');
                $comment_td->setAttribute('style', 'width: 21%; font-weight: bold; color: red;');
            } else {
                $smth_before = false;
                $comment_span_1_reason = $dom->createElement('span', $p_i['fileReason']);
                $comment_span_1_reason->setAttribute('style', 'font-weight: bold; color: red;');
                $comment_td->appendChild($comment_span_1_reason);
                $comment_td->appendChild($dom->createElement('br'));
                $comment_td->setAttribute('style','color: red;');

                if (isset($p_i['city'])){
                    if ($smth_before) $comment_td->appendChild($dom->createElement('span',', '));
                    $comment_td->appendChild($dom->createElement('span',$p_i['city']));
                    $smth_before=true;
                }
                if(isset($p_i['date'])){
                    if ($smth_before) $comment_td->appendChild($dom->createElement('span',', '));
                    $comment_td->appendChild($dom->createElement('span','до '.$p_i['date']));
                    $smth_before=true;
                }
                if ($p_i['comment'] != '') {
                    if ($smth_before) $comment_td->appendChild($dom->createElement('span',', '));
                    $comment_td->appendChild($dom->createElement('span',$p_i['comment']));
                    $smth_before = true;
                }
                if (isset($p_i['assists'])) {
                    foreach ($p_i['assists'] as $repl) {
                        if ($smth_before) $comment_td->appendChild($dom->createElement('span',', '));
                        $parts = explode(' ', $repl['assistant_name']);
                        $comment_td->appendChild($dom->createElement('span',$parts[0] . ' ' . mb_substr($parts[1], 0, 1).'. '. mb_substr($parts[2], 0, 1).'. - зам.'));
                        $smth_before = true;
                    }
                }


            }

            $participant_tr->appendChild($pos_td);
            $participant_tr->appendChild($name_td);
            $participant_tr->appendChild($post_td);
            $participant_tr->appendChild($comment_td);
            $participantTable->appendChild($participant_tr);
            $participantTable->setAttribute('cellpadding', '0.18cm');
        }


//Final append
        $head->appendChild($meta);
        $html->appendChild($head);

        $header_span_1->appendChild($dom->createElement('br'));
        $header_p->appendChild($header_span_1);
        $header_span_2->appendChild($dom->createElement('br'));
        $header_p->appendChild($header_span_2);
        $header_p->appendChild($header_span_3);
        $header_div->appendChild($header_p);
        $body->appendChild($header_div);
        $body->appendChild($tableDateTimePlace);
//        $body->appendChild($dom->createElement('br'));
        $body->appendChild($participantTable);
        $body->setAttribute('style', 'padding: 2cm; padding-right: 1.5cm;');

        $html->appendChild($body);

        $html->setAttribute('style', "width: 21cm ;font-family: 'Times New Roman Cyr'; font-size: 12pt;");
        $dom->appendChild($html);


        $tempFileHTML = tempnam(sys_get_temp_dir(), 'html');
        file_put_contents($tempFileHTML, $dom->saveHTML());

        $localFile = $this->getParameter('kernel.project_dir') . '/public/documents/' . $meeting_info['meeting_name'] . ' ' . $datee . ' ' . $time . '.docx';
        $localFilePdf = $this->getParameter('kernel.project_dir') . '/public/documents/' . $meeting_info['meeting_name'] . ' ' . $datee . ' ' . $time . '.pdf';
        $localFileHTML = $this->getParameter('kernel.project_dir') . '/public/documents/' . $meeting_info['meeting_name'] . ' ' . $datee . ' ' . $time . '.html';

        $tempFilePDF = tempnam(sys_get_temp_dir(), 'pdf');

        $dompdf = new DOMPDF();
        $options = new Options();
        $options->setDefaultFont('Times New Roman Cyr');
        $options->setIsRemoteEnabled(true);
        $dompdf->setOptions($options);
        $htmlFile = file_get_contents($tempFileHTML);
        $dompdf->load_html($htmlFile);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $pdf = $dompdf->output();
        file_put_contents($tempFilePDF, $pdf);

        $response = new Response();
        $response->headers->set('Content-Type', 'application/pdf');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $meeting_info['meeting_name'] . ' ' . $datee . ' ' . $time . ' .pdf"');
        $response->setContent(file_get_contents($tempFilePDF));
        unlink($tempFilePDF);
        unlink($tempFileHTML);
        return $response;
    }
}
//$dom = new DOMDocument();
//
//
//$meeting_info = $documentServ->MeetingInfo($em, $meeting_id, $meetingsServ)[0];
//$participant_info = $documentServ->ParticipantsInfo($em, $meeting_id, $meetingsServ);
//
//$datee = explode(" ", $meeting_info['meeting_datetime'])[0];
//$time = explode(" ", $meeting_info['meeting_datetime'])[1];
//
//$dayMonthYear = explode("-", $datee);
//
//switch ($dayMonthYear[1]) {
//    case "01":
//        $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " января " . $dayMonthYear[2]);
//        $dateTime_span_date->appendChild($dom->createElement('br'));
//        break;
//    case "02":
//        $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " февраля " . $dayMonthYear[2]);
//        $dateTime_span_date->appendChild($dom->createElement('br'));
//        break;
//    case "03":
//        $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " марта " . $dayMonthYear[2]);
//        $dateTime_span_date->appendChild($dom->createElement('br'));
//        break;
//    case "04":
//        $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " апреля " . $dayMonthYear[2]);
//        $dateTime_span_date->appendChild($dom->createElement('br'));
//        break;
//    case "05":
//        $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " мая " . $dayMonthYear[2]);
//        $dateTime_span_date->appendChild($dom->createElement('br'));
//        break;
//    case "06":
//        $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " июня " . $dayMonthYear[2]);
//        $dateTime_span_date->appendChild($dom->createElement('br'));
//        break;
//    case "07":
//        $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " июля " . $dayMonthYear[2]);
//        $dateTime_span_date->appendChild($dom->createElement('br'));
//        break;
//    case "08":
//        $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " августа " . $dayMonthYear[2]);
//        $dateTime_span_date->appendChild($dom->createElement('br'));
//        break;
//    case "09":
//        $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " сентября " . $dayMonthYear[2]);
//        $dateTime_span_date->appendChild($dom->createElement('br'));
//        break;
//    case "10":
//        $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " октября " . $dayMonthYear[2]);
//        $dateTime_span_date->appendChild($dom->createElement('br'));
//        break;
//    case "11":
//        $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " ноября " . $dayMonthYear[2]);
//        $dateTime_span_date->appendChild($dom->createElement('br'));
//        break;
//    case "12":
//        $dateTime_span_date = $dom->createElement('span', $dayMonthYear[0] . " декабря " . $dayMonthYear[2]);
//        $dateTime_span_date->appendChild($dom->createElement('br'));
//        break;
//}
//
//
//$html = $dom->createElement('html');
//$body = $dom->createElement('body');
//$body->setAttribute('style', 'width: 21cm; align-items: center; padding: 2cm; padding-right: 1.5cm;');
//
//
//$head = $dom->createElement('head');
//$head -> appendChild($dom->createElement('style',"
//        @font-face {
//        font-family: 'Times New Roman Cyr';
//        src: url('".$this->getParameter('kernel.project_dir').'/vendor/dompdf/dompdf/lib/fonts/timesnrcyrmt.ttf'."');
//        font-weight: normal;
//        }
//        @font-face {
//        font-family: 'Times New Roman Bold';
//        src: url('".$this->getParameter('kernel.project_dir').'/vendor/dompdf/dompdf/lib/fonts/timesnrcyrmt_bold.ttf'."');
//        font-weight: bold;
//        }
//        td {
//        box-sizing: border-box;
//        vertical-align: top;
//        line-height: 1.08;
//        padding: 0.18cm;
//        }
//        table{
//        border: none;
//        width: 100%;
//        table-layout: fixed;
//        }
//        body { line-height: 1.08; }
//         "));
//
//
//
//$meta = $dom->createElement('meta');
//$meta->setAttribute('charset', 'UTF-8');
//$meta->setAttribute('http-equiv','"Content-Type"');
//$meta->setAttribute('content','"text/html"');
//
//
////Heaader
//$header_div = $dom->createElement('div');
//$header_p = ($dom->createElement('p'));
//
//$header_p->setAttribute('style', 'text-align: center;');
//$header_span_1 = $dom->createElement('span', 'СПИСОК');
//$header_span_1->setAttribute('style', 'font-weight: bold;');
//$header_span_2 = $dom->createElement('span', 'лиц, приглашённых на совещание');
//$header_span_3 = $dom->createElement('span', "«" . $meeting_info['meeting_name'] . "»");
//
//
////DateTime and Place
//$tableDateTimePlace = $dom->createElement('table');
//$tableDateTimePlace->setAttribute('style', 'border: none; width: 100%;');
//
/////DateTime
//$dateTimePlace_tr = $dom->createElement('tr');
//$dateTime_td = $dom->createElement('td');
//$dateTime_td->setAttribute('style', 'width: 50%; text-align: left; padding-top: 0.35cm; padding-left: 0.18cm; padding-right: 0.18cm;');
//$dateTime_p = $dom->createElement('p');
//
//$dateTime_span_time = $dom->createElement('span', $time . ' ч.');
//
//$dateTime_p->appendChild($dateTime_span_date);
//$dateTime_p->appendChild($dateTime_span_time);
//$dateTime_td->appendChild($dateTime_p);
//
/////Place
//$place_td = $dom->createElement('td',$meeting_info['meeting_place']);
//$place_td->setAttribute('style', 'width: 50%; text-align: right; padding-top: 0.35cm; padding-left: 0.18cm; padding-right: 0.18cm;');
//
//$dateTimePlace_tr->appendChild($dateTime_td);
//$dateTimePlace_tr->appendChild($place_td);
//$tableDateTimePlace->appendChild($dateTimePlace_tr);
//
////Participant Table
//$participantTable = $dom->createElement('table');
//$participantTable -> setAttribute('style','border: none; width: 100%; table-layout: fixed;');
//
//$tableHeaderPosition_td = $dom->createElement('td');
//$tableHeaderPosition_td->setAttribute('style', 'width: 5.8%;');
//$tableHeaderPosition_td->appendChild($dom->createElement('span','№'));
//$tableHeaderPosition_td->appendChild($dom->createElement('br'));
//$tableHeaderPosition_td->appendChild($dom->createElement('span','п/п'));
//
//$tableHeaderName_td = $dom->createElement('td','Фамилия Имя Отчество');
//$tableHeaderName_td->setAttribute('style', 'width: 4.87cm;');
//
//$tableHeaderPost_td = $dom->createElement('td','Должность');
//$tableHeaderPost_td->setAttribute('style', 'width: 8.02cm;');
//
//$tableHeaderComment_td = $dom->createElement('td','Примечание');
//$tableHeaderComment_td->setAttribute('style', 'width: 21%;');
//
//$participantHeader_tr = $dom->createElement('tr');
//$participantHeader_tr -> appendChild($tableHeaderPosition_td);
//$participantHeader_tr -> appendChild($tableHeaderName_td);
//$participantHeader_tr -> appendChild($tableHeaderPost_td);
//$participantHeader_tr -> appendChild($tableHeaderComment_td);
//
//
//$participantTable->appendChild($participantHeader_tr);
//$i = 0;
//$prev_group = '';
//foreach ($participant_info as $p_i) {
//    $i++;
//    if ($p_i['group'] != $prev_group) {
//        $group_tr = $dom->createElement('tr');
//        $prev_group = $p_i['group'];
//        $group_td = $dom->createElement('td',$p_i['group']);
//        $group_td->setAttribute('style', 'width: 100%; text-align: center;');
//        $group_td->setAttribute('colspan',4);
////                $group_td->setAttribute('valign','top');
//        $group_tr->appendChild($group_td);
//        $group_tr->setAttribute('style', 'width: 100%; text-align: center; font-weight: bold;');
//        $participantTable->appendChild($group_tr);
//    }
//    $participant_tr = $dom->createElement('tr');
//
//    $pos_td = $dom->createElement('td', $i.'.');
//    $pos_td->setAttribute('style', 'width: 5.6%;');
//
//    $name_td = $dom->createElement('td');
//    $name_td->setAttribute('style', 'width: 4.87cm;');
//    $name_td->appendChild($dom->createElement('span', $p_i['firstName'])) ;
//    $name_td->appendChild($dom->createElement('br'));
//    $name_td->appendChild($dom->createElement('span', $p_i['secondName'])) ;
////            $name_td->setAttribute('valign','top');
//
//    $post_td = $dom->createElement('td',$p_i['post']);
//    $post_td->setAttribute('style', 'width: 8.02cm;');
////            $post_td->setAttribute('valign','top');
//
//
//    $comment_td = $dom->createElement('td');
//    if ($p_i['fileReason'] == "Присутствует") {
//
//        $name_span_first = $dom->createElement('span', $p_i['firstName']);
//        $name_span_second = $dom->createElement('span', $p_i['secondName']);
////                $post_p = $dom->createElement('p', $p_i['post']);
//        $comment_td = $dom->createElement('td','Присутствует');
//        $comment_td->setAttribute('style', 'width: 21%; font-weight: bold;');
//    } elseif ($p_i['fileReason'] == "Другое") {
//        $name_span_first = $dom->createElement('span', $p_i['firstName']);
//        $name_span_second = $dom->createElement('span', $p_i['secondName']);
//        $post_p = $dom->createElement('p', $p_i['post']);
//
//        if ($p_i['anotherReason'] == 'null') {
//            if ($p_i['comment'] != '') {
//                $comment_td = $dom->createElement('td', $p_i['comment']);
//                $comment_td->setAttribute('style','width: 21%; color: red;');
//            }
//        } else {
//            $comment_span_1 = $dom->createElement('span',$p_i['anotherReason']);
//            $comment_span_1 ->setAttribute('style','font-weight: bold; color: red;');
//            $comment_td->appendChild($comment_span_1);
//            if ($p_i['comment'] != '') {
//                $comment_span_2 = $dom->createElement('span',$p_i['comment']);
//                $comment_span_2 ->setAttribute('style','color: red;');
//                $comment_td->appendChild($comment_span_2);
//
//
//                foreach ($p_i['assists'] as $repl) {
//                    $parts = explode(' ', $repl['assistant_name']);
//                    $familia = $parts[0];
//                    $initials = (str_split($parts[1]))[0] . '.' . (str_split($parts[1]))[0] . '.';
//
//                    $result = $familia . ' ' . $initials;
//                    $assist_span = $dom->createElement('span',', ' . $result . '-зам.');
//                    $assist_span->setAttribute('style','color: red;');
//                    $comment_td->appendChild($assist_span);
//                }
//            } else {
//                $i = 0;
//                foreach ($p_i['assists'] as $repl) {
//                    if ($i < 1) {
//                        $assist_span = $dom->createElement('span',$result . '-зам.');
//                        $assist_span->setAttribute('style','color: red;');
//                        $comment_td->appendChild($assist_span);
//                    }
//                    else {
//                        $assist_span = $dom->createElement('span',', ' . $result . '-зам.');
//                        $assist_span->setAttribute('style','color: red;');
//                        $comment_td->appendChild($assist_span);
//                    }
//                }
//
//
//
//            }
//        }
//    } else {
//        $name_span_first = $dom->createElement('span', $p_i['firstName']);
//        $name_span_second = $dom->createElement('span', $p_i['secondName']);
//        $post_p = $dom->createElement('p', $p_i['post']);
//
//
//        $comment_span_1_reason = $dom->createElement('span', $p_i['fileReason']);
//        $comment_span_1_reason->setAttribute('style', 'font-weight: bold; color: red;');
//        $comment_td->appendChild($comment_span_1_reason);
//        if ($p_i['comment'] != '') {
//            $comment_span_2_reason = $dom->createElement('span', $p_i['fileReason']);
//            $comment_span_2_reason->setAttribute('style', 'color: red;');
//            $comment_td->appendChild($comment_span_2_reason);
//        }
//
//
//    }
//
//    $participant_tr->appendChild($pos_td);
//    $participant_tr->appendChild($name_td);
//    $participant_tr->appendChild($post_td);
//    $participant_tr->appendChild($comment_td);
//    $participantTable->appendChild($participant_tr);
//    $participantTable->setAttribute('cellpadding','0.18cm');
//}
//
//
//
////Final append
//$head->appendChild($meta);
//$html->appendChild($head);
//
//$header_span_1->appendChild($dom->createElement('br'));
//$header_p->appendChild($header_span_1);
//$header_span_2->appendChild($dom->createElement('br'));
//$header_p->appendChild($header_span_2);
//$header_p->appendChild($header_span_3);
//$header_div->appendChild($header_p);
//$body->appendChild($header_div);
//$body->appendChild($tableDateTimePlace);
////        $body->appendChild($dom->createElement('br'));
//$body->appendChild($participantTable);
//$html->appendChild($body);
//
//$html->setAttribute('style', "font-family: 'Times New Roman Cyr'; font-size: 12pt;");
//$dom->appendChild($html);


//    #[Route('/document/pdf', name: 'app_document')]
//    public function generatePDF(Request $request, MeetingsServ $meetingsServ, ParticipantServ $participantServ, DocumentServ $documentServ, EntityManagerInterface $em): Response
//    {
//        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
//
//
//        //Getting info
//        $meeting_id = 8;
//        $meeting_info = $documentServ->MeetingInfo($em, $meeting_id, $meetingsServ)[0];
//        $participant_info = $documentServ->ParticipantsInfo($em, $meeting_id, $meetingsServ);
//
//
//        $datee = explode(" ", $meeting_info['meeting_datetime'])[0];
//        $time = explode(" ", $meeting_info['meeting_datetime'])[1];
//
//        $fontName = 'Times New Roman Cyr';
//        //add font and style
//        $fontStyle = new \PhpOffice\PhpWord\Style\Font();
//        $fontStyle->setSize(12);
//        $fontStyle->setName($fontName);
//        $fontStyle->setLineHeight(0.994);
//
//        $fontStyleBold = new \PhpOffice\PhpWord\Style\Font();
//        $fontStyleBold->setSize(12);
//        $fontStyleBold->setName($fontName);
//        $fontStyleBold->setBold(true);
//        $fontStyleBold->setLineHeight(0.994);
//
//
//        $fontStyleRed = new \PhpOffice\PhpWord\Style\Font();
//        $fontStyleRed->setSize(12);
//        $fontStyleRed->setName($fontName);
//        $fontStyleRed->setLineHeight(0.994);
//        $fontStyleRed->setColor('FF0000');
//
//
//        $fontStyleRedBold = new \PhpOffice\PhpWord\Style\Font();
//        $fontStyleRedBold->setSize(12);
//        $fontStyleRedBold->setName($fontName);
//        $fontStyleRedBold->setBold(true);
//        $fontStyleRedBold->setLineHeight(0.994);
//        $fontStyleRedBold->setColor('FF0000');
//
//
//        $headerFontStyle = new \PhpOffice\PhpWord\Style\Font();
//        $headerFontStyle->setSize(12);
//        $headerFontStyle->setName($fontName);
//        $headerFontStyle->setLineHeight(0.994);
//
//        $headerFontStyleBold = new \PhpOffice\PhpWord\Style\Font();
//        $headerFontStyleBold->setSize(12);
//        $headerFontStyleBold->setName($fontName);
//        $headerFontStyleBold->setBold(true);
//        $headerFontStyleBold->setLineHeight(0.994);
//
//        $pdf->AddPage();
//        $pdf->SetFont('helvetica', '', 12);
//
//        $pdf->SetMargins(20, 20, 15, 20);
//
//        $pdf -> Cell(0,0,"Список\nлиц, приглашённых на совещание\r"."«" . $meeting_info['meeting_name'] . "»",0,'C',false);
//
//
////        $header = $section->addTextRun(array('align' => 'center'));
////        $header->addText("СПИСОК<w:br/>", $headerFontStyleBold, array('align' => 'center'));
////        $header->addText("people, приглашённых на совещание<w:br/>", $headerFontStyle, array('align' => 'center'));
////        $header->addText("«" . $meeting_info['meeting_name'] . "»", $headerFontStyle, array('align' => 'center'));
//
//
//        $localFilePdf = $this->getParameter('kernel.project_dir').'/public/documents/' . $meeting_info['meeting_name'] . ' ' . $datee . ' ' . $time . '.pdf';
//        $pdf->Output($localFilePdf, 'F');
//
//        $response = new Response();
//        $response->headers->set('Content-Type', 'application/pdf');
//        $response->headers->set('Content-Disposition', 'attachment; filename="' . $meeting_info['meeting_name'] . ' ' . $datee . ' ' . $time . ' .pdf"');
//
//        $response->setContent(file_get_contents($localFilePdf));
//
//        return $response;
////        return $this -> json('Fuck this shit');
//    }


//    #[Route('/document/wor/{meeting_id}', name: 'app_document_pdf')]
//    public function generateWord(int $meeting_id,Request $request, MeetingsServ $meetingsServ, ParticipantServ $participantServ, DocumentServ $documentServ, EntityManagerInterface $em): Response


//            $tempFile = tempnam(sys_get_temp_dir(), 'word');
//            $phpWord->save($tempFile, 'Word2007');
//            $localFile = $this->getParameter('kernel.project_dir').'/public/documents/' . $meeting_info['meeting_name'] . ' ' . $datee . ' ' . $time . '.docx';
//            $localFilePdf = $this->getParameter('kernel.project_dir').'/public/documents/' . $meeting_info['meeting_name'] . ' ' . $datee . ' ' . $time . '.pdf';
//            rename($tempFile, $localFile);
//
//            $tcpdfPath = $this->getParameter('kernel.project_dir').'/vendor/tecnickcom/tcpdf';
//            \PhpOffice\PhpWord\Settings::setPdfRendererPath($tcpdfPath);
//            \PhpOffice\PhpWord\Settings::setPdfRendererName('TCPDF');
//
//            $phpWord = \PhpOffice\PhpWord\IOFactory::load($localFile);
//            $phpWord->setDefaultFontSize(12);
//            $phpWord->setDefaultFontName($fontName);
//            $xmlWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord , 'PDF');
//            $xmlWriter->save($localFilePdf);
