<?php

namespace App\WSServer;

use Symfony\Component\HttpFoundation\JsonResponse;
use Workerman\Worker;
use Workerman\Connection\TcpConnection;

class WebSocketServer
{
    private $rooms = array();
//    rooms = [
//        "89" => [ connection_id => $connection,
//                  10 => $connection]
//        "91" => [ 5 => $connection,
//                  4 => $connection]
//    ]
    public function start($daemonMode = false)
    {
        $ws_worker = new Worker("websocket://172.18.141.119:8009");
        echo "here\n";

        $ws_worker->onConnect = function (TcpConnection $connection) {
            echo "New connection\n";
        };

        $ws_worker->onMessage = function(TcpConnection $connection, $data) {
            $data = json_decode($data, true);

            if (isset($data['meeting_id']) && isset($data['person_id'])) {
                $meeting_id = (string)$data['meeting_id'];
                $person_id = $data['person_id'];

                //инициализация комнаты, если она еще не существует
                if (!isset($this->rooms[$meeting_id])) {
                    $this->rooms[$meeting_id] = [];
                }

                //если клиента нет в этой комнате => удаляем из всех комнат, добавляем в новую
                if (!isset($this->rooms[$meeting_id][$connection->id])) {
                    echo "Adding connection to room $meeting_id with ID $connection->id\n";
                    foreach ($this->rooms as $room_id => $connections) {
                        if ($room_id != $meeting_id && isset($rooms[$room_id][$connection->id])) {
                            echo "Removing connection from room $room_id with ID $connection->id\n";
                            unset($this->rooms[$room_id][$connection->id]);
                        }
                    }
                    $this->rooms[$meeting_id][$connection->id] = $connection;
                    echo "Connection added to room $meeting_id with ID $connection->id\n";
                } else {
                    echo "Connection already exists in room $meeting_id with ID $connection->id\n";
                }

                //обход всех клиентов в комнате
                foreach ($this->rooms[$meeting_id] as $conn) {
                    $conn->send(json_encode([
                        'meeting_id' => (int)$meeting_id,
                        'person_id' => $person_id,
                        'sender' => $conn === $connection ? 'me' : 'another person'
                    ]));
                }
            };
        };

        $ws_worker->onClose = function(TcpConnection $connection) {
            echo "Connection closed\n";
            foreach ($this->rooms as $room_id => $connections) {
                if (isset($this->rooms[$room_id][$connection->id])) {
                    unset($this->rooms[$room_id][$connection->id]);

                    if (empty($this->rooms[$room_id])) {
                        unset($this->rooms[$room_id]);
                    }
                }
            }
        };


        if ($daemonMode) {
            Worker::runAll(true);
        } else {
            Worker::runAll();
            echo "HERE\n";
        }
    }
}
