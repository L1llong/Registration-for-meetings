<?php

namespace App\Service;


use App\Service\MeetingsServ;
use App\Service\ParticipantServ;

use App\Entity\Assistance;
use App\Entity\Participant;
use App\Entity\Person;
use App\Entity\WorkGroup;
use App\Repository\AssistanceRepository;
use App\Repository\MeetingRepository;
use App\Repository\MeetingWorkGroupRepository;
use App\Repository\ParticipantRepository;
use App\Repository\PersonRepository;
use Doctrine\ORM\EntityManagerInterface;

use Dompdf\Dompdf;
use Dompdf\Options;
//require 'vendor/autoload.php';
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\KernelInterface;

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

class DocumentServ
{
    private $assistanceRepository;
    private $meetingRepository;
    private $meetingWorkGroupRepository;


    public function __construct(EntityManagerInterface $entityManager,PersonRepository $personRepository,ParticipantRepository $participantRepository,AssistanceRepository $assistanceRepository,MeetingRepository $meetingRepository, MeetingWorkGroupRepository $meetingWorkGroupRepository)
    {
        $this->meetingRepository = $meetingRepository;
        $this->assistanceRepository = $assistanceRepository;
        $this->meetingWorkGroupRepository = $meetingWorkGroupRepository;
    }

    public function MeetingInfo(EntityManagerInterface $em, $meeting_id){
        $participantRepository = $em -> getRepository(Participant::class);

        $participants = $participantRepository->getRowsByColumn('meeting',$meeting_id);
        $meeting = $participants[0] -> getMeeting();

        $data[] = [
            'meeting_name' => $meeting -> getName(),
            'meeting_place' => $meeting -> getPlace(),
            'meeting_datetime' => $meeting -> getDatetime() -> format('d-m-Y H:i'),
        ];
        return $data;

    }
    public function ParticipantsInfo(EntityManagerInterface $em, $meeting_id, MeetingsServ $meetingsServ){
        $participantRepository = $em -> getRepository(Participant::class);
        $personRepository = $em -> getRepository(Person::class);
        $assistanceRepository = $em -> getRepository(Assistance::class);


        $meeting_info = $meetingsServ -> getMeetingInfo($meeting_id);
        $participants_group = $meeting_info['participants'];


        $data = [];
        foreach($participants_group as $pg) {
            foreach ($pg['participants'] as $part) {
                $firstName = mb_strtoupper(explode(" ", $part['name'])[0]);
                $secondName = explode(" ", $part['name'])[1] . " " . explode(" ", $part['name'])[2];
                $post = $part['post'];
                if ($part['isPresent']) {
                    $data[] = [
                        'firstName' => $firstName,
                        'secondName' => $secondName,
                        'post' => $post,
                        'group' => $pg['name'],

                        'fileReason' => "Присутствует",
                    ];
                } elseif ($part['reason'] == 'Болен') {
                    $data[] = [
                        'firstName' => $firstName,
                        'secondName' => $secondName,
                        'post' => $post,
                        'group' => $pg['name'],

                        'fileReason' => "Болен",
                        'assists' => $part['replacements'],
                        'comment' => $part['comment'],
                    ];
                } elseif ($part['reason'] == 'Отпуск') {
                    $data[] = [
                        'firstName' => $firstName,
                        'secondName' => $secondName,
                        'post' => $post,
                        'group' => $pg['name'],

                        'fileReason' => "Отпуск",
                        'date' => $part['date'],
                        'assists' => $part['replacements'],
                        'comment' => $part['comment'],
                    ];
                } elseif ($part['reason'] == 'Командировка') {
                    $data[] = [
                        'firstName' => $firstName,
                        'secondName' => $secondName,
                        'post' => $post,
                        'group' => $pg['name'],

                        'fileReason' => "Командировка",
                        'city' => $part['city'],
                        'assists' => $part['replacements'],
                        'comment' => $part['comment'],
                    ];
                } elseif ($part['reason'] == 'Другое') {
                    $temop = $part['comment'];
                    if(stristr($temop,"<w:br/>")) {
                        $temp2 = explode("<w:br/>", $temop);
                        $data[] = [
                            'firstName' => $firstName,
                            'secondName' => $secondName,
                            'post' => $post,
                            'group' => $pg['name'],

                            'fileReason' => "Другое",
                            'anotherReason' => $temp2[0],
                            'comment' => $temp2[1],
                        ];
                    }
                    else{
                        $data[] = [
                            'firstName' => $firstName,
                            'secondName' => $secondName,
                            'post' => $post,
                            'group' => $pg['name'],

                            'fileReason' => "Другое",
                            'anotherReason' => 'null',
                            'assists' => $part['replacements'],
                            'comment' => $part['comment'],
                        ];
                    }
                }elseif($part['reason'] == ''){
                    $data[] = [
                        'firstName' => $firstName,
                        'secondName' => $secondName,
                        'post' => $post,
                        'group' => $pg['name'],

                        'fileReason' => "Отсутствует",
                    ];
                }
            }
        }

        return $data;
    }
    function convertDocToHtml($docFilePath)
    {
        $phpWord = IOFactory::load($docFilePath);
        return IOFactory::createWriter($phpWord, 'HTML')->save('php://memory');
    }

    function convertHtmlToPdf($html, $pdfFilePath)
    {
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');

        $dompdf->render();

        file_put_contents($pdfFilePath, $dompdf->output());
    }


}
