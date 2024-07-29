<?php

namespace App\Controller;

use App\Service\DocumentServ;
use App\Service\MarkServ;
use App\Service\MeetingsServ;
use App\Service\ParticipantServ;
use App\Entity\Meeting;
use App\Entity\Status;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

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

class MainPageController extends AbstractController
{
    #[Route('/main_page', name: 'app_all_meetings', methods: ['GET', 'POST'])]
    public function index(MeetingsServ $meetingsServ, Request $request): Response
    {
        $user = $this->getUser();
        if (!$user) {
            $username = false;
            $isAdmin = false;
        } else {
            $isAdmin = in_array("ROLE_ADMIN", $user->getRoles());
            $username = $user->getUsername();
        }

        $active_tab = $request->query->get('tab');
        $period = json_decode($request->getContent(), true);
        if ($active_tab !== null) {
            $data = $meetingsServ->getAllMeetings($active_tab, $period);
            $counts = $meetingsServ->getCountsMeeting($period, $active_tab);
        } else {
            $data = $meetingsServ->getAllMeetings('planned', $period);
            $counts = $meetingsServ->getCountsMeeting($period, "planned");
        }
        if ($active_tab == 'completed') {
            $start_default = (new \DateTime())->setTime(0, 0, 0);
            $final_default = new \DateTime('+7 days');
        } else {
            $start_default = (new \DateTime())->setTime(0, 0, 0)->modify('-7 days');
            $final_default = (new \DateTime())->setTime(23, 59, 59);
        }

        if ($request->isMethod('POST')) {
            return new JsonResponse([
                'meetings' => $data,
                'tab' => $active_tab,
                'username' => $username,
                'counts' => $counts,
                'period' => $period,
            ], 201);
        }

        return $this->render('main_page/index.html.twig', [
            'meetings' => $data,
            'tab' => $active_tab,
            'username' => $username,
            'counts' => $counts,
            'start_default' => $start_default->format('d-m-Y'),
            'final_default' => $final_default->format('d-m-Y'),
            'isAdmin' => $isAdmin,
        ]);
//        return $this->json([
//            'meetings' => $data,
//            'tab' => $active_tab,
//            'username' => $username,
//            'counts' => $counts
//        ]);
    }

    #[Route('/main_page/meeting_{id}', name: 'meeting_details')]
    public function meetingDetails(int $id, Request $request, MeetingsServ $meetingsServ, ParticipantServ $participantServ, DocumentServ $documentServ, EntityManagerInterface $em): Response
    {
        $dom = new DOMDocument();


        $meeting_info = $documentServ->MeetingInfo($em, $id, $meetingsServ)[0];
        $participant_info = $documentServ->ParticipantsInfo($em, $id, $meetingsServ);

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
        td {
        box-sizing: border-box;
        vertical-align: top;
        padding: 0.18cm;
        }
        table{
        font-size: 12pt;
        border: none;
        width: 100%;
        table-layout: fixed;
        }
        body { line-height: 1.08; }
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
        $tableHeaderPosition_td->setAttribute('style', 'width: 6.5%;');
        $tableHeaderPosition_td->appendChild($dom->createElement('span', '№'));
        $tableHeaderPosition_td->appendChild($dom->createElement('br'));
        $tableHeaderPosition_td->appendChild($dom->createElement('span', 'п/п'));

        $tableHeaderName_td = $dom->createElement('td', 'Фамилия Имя Отчество');
        $tableHeaderName_td->setAttribute('style', 'width: 27.8%;');

        $tableHeaderPost_td = $dom->createElement('td', 'Должность');
        $tableHeaderPost_td->setAttribute('style', 'width: 45.8%;');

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
            $pos_td->setAttribute('style', 'width: 6.5%;');

            $name_td = $dom->createElement('td');
            $name_td->setAttribute('style', 'width: 4.87cm;');
            $name_td->appendChild($dom->createElement('span', $p_i['firstName']));
            $name_td->appendChild($dom->createElement('br'));
            $name_td->appendChild($dom->createElement('span', $p_i['secondName']));
//            $name_td->setAttribute('valign','top');

            $post_td = $dom->createElement('td', $p_i['post']);
            $post_td->setAttribute('style', 'width: 8.02cm;');
//            $post_td->setAttribute('valign','top');


//            $comment_td->setAttribute('valign','top');
            $comment_td = $dom->createElement('td');
            if ($p_i['fileReason'] == "Присутствует") {

                $name_span_first = $dom->createElement('span', $p_i['firstName']);
                $name_span_second = $dom->createElement('span', $p_i['secondName']);
//                $post_p = $dom->createElement('p', $p_i['post']);
                $comment_td = $dom->createElement('td', 'Присутствует');
                $comment_td->setAttribute('style', 'width: 21%; font-weight: bold;');
            } elseif ($p_i['fileReason'] == "Другое") {
                $name_span_first = $dom->createElement('span', $p_i['firstName']);
                $name_span_second = $dom->createElement('span', $p_i['secondName']);
                $post_p = $dom->createElement('p', $p_i['post']);

                if ($p_i['anotherReason'] == 'null') {
                    if ($p_i['comment'] != '') {
                        $comment_td = $dom->createElement('td', $p_i['comment']);
                        $comment_td->setAttribute('style', 'color: red');
                    }
                } else {
                    $comment_span_1 = $dom->createElement('span', $p_i['anotherReason']);
                    $comment_span_1->setAttribute('style', 'font-weight: bold; color: red;');
                    $comment_td->appendChild($comment_span_1);
                    if ($p_i['comment'] != '') {
                        $comment_span_2 = $dom->createElement('span', "\n" . $p_i['comment']);
                        $comment_span_2->setAttribute('style', 'color: red;');
                        $comment_td->appendChild($comment_span_2);

                        if (isset($p_i['assists'])) {
                            foreach ($p_i['assists'] as $repl) {
                                $parts = explode(' ', $repl['assistant_name']);
                                $familia = $parts[0];
                                $initials = substr($parts[1], 0, 1) . '.' . substr($parts[2], 0, 1) . '.';

                                $result = $familia . ' ' . $initials;
                                $assist_span = $dom->createElement('span', ', ' . $result . '-зам.');
                                $assist_span->setAttribute('style', 'color: red;');
                                $comment_td->appendChild($assist_span);
                            }
                        }

                    } else {
                        $i = 0;
                        if (isset($p_i['assists'])) {
                            foreach ($p_i['assists'] as $repl) {
                                $parts = explode(' ', $repl['assistant_name']);
                                $familia = $parts[0];
                                $initials = substr($parts[1], 0, 1) . '.' . substr($parts[2], 0, 1) . '.';

                                $result = $familia . ' ' . $initials;
                                if ($i < 1) {
                                    $assist_span = $dom->createElement('span', $result . '-зам.');
                                    $assist_span->setAttribute('style', 'color: red;');
                                    $comment_td->appendChild($assist_span);
                                } else {
                                    $assist_span = $dom->createElement('span', ', ' . $result . '-зам.');
                                    $assist_span->setAttribute('style', 'color: red;');
                                    $comment_td->appendChild($assist_span);
                                }
                            }
                        }
                    }
                }
            } elseif ($p_i['fileReason'] == 'Отсутствует') {
                $comment_td = $dom->createElement('td', ' ');
                $comment_td->setAttribute('style', 'width: 21%; font-weight: bold; color: red;');
            } else {
                $comment_span_1_reason = $dom->createElement('span', $p_i['fileReason']);
                $comment_span_1_reason->setAttribute('style', 'font-weight: bold; color: red;');
                $comment_td->appendChild($comment_span_1_reason);

                if (isset($p_i['city'])) {
                    $comment_span_1_reason = $dom->createElement('span', "\n" . $p_i['city']);
                    $comment_span_1_reason->setAttribute('style', 'color: red;');
                    $comment_td->appendChild($comment_span_1_reason);
                }


                if ($p_i['comment'] != '') {
                    $comment_span_2_reason = $dom->createElement('span', $p_i['fileReason']);
                    $comment_span_2_reason->setAttribute('style', 'color: red;');
                    $comment_td->appendChild($comment_span_2_reason);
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
        $body->setAttribute('style', ' padding: 2cm; padding-right: 1.5cm;');
        $html->appendChild($body);

        $html->setAttribute('style', "width: 21cm; font-family: 'Times New Roman'; font-size: 12pt;");
        $dom->appendChild($html);


        $localFileHTML = $this->getParameter('kernel.project_dir') . '/public/documents/' . $meeting_info['meeting_name'] . ' ' . $datee . ' ' . $time . '.html';
        $tempFileHTML = tempnam(sys_get_temp_dir(), 'html');
        file_put_contents($tempFileHTML, $dom->saveHTML());

        return new Response(file_get_contents($tempFileHTML));

    }

    #[Route('/complete/{id}', name: 'complete_meeting', methods: ['POST'])]
    public function completeMeeting(int $id, MeetingsServ $meetingsServ, EntityManagerInterface $entityManager): Response
    {
        $meeting = $entityManager->getRepository(Meeting::class)->find($id);
        $status = $entityManager->getRepository(Status::class)->find(4);
        $meeting->setStatus($status);
        $entityManager->persist($meeting);
        $entityManager->flush();
        return new JsonResponse(['message' => 'Operation completed successfully'], 201);
    }

    #[Route('/get_participants_info_meeting_{id}', name: 'get_participants_info_meeting', methods: ['GET'])]
    public function get_participants_info_meeting(int $id, DocumentServ $documentServ, EntityManagerInterface $em, MeetingsServ $meetingsServ): Response
    {
        return new JsonResponse($documentServ->ParticipantsInfo($em, $id, $meetingsServ), 200);
    }
}
