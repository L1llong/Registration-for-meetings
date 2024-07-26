<?php

use Workerman\Worker;
use Workerman\Connection\TcpConnection;
require_once __DIR__ . '/vendor/autoload.php';


$ws_worker = new Worker("websocket://172.18.141.119:8009");

$rooms = array();

$ws_worker->onConnect = function (TcpConnection $connection) use ($rooms){
    echo "New connection\n";
};

$ws_worker->onMessage = function(TcpConnection $connection, $data) use ($rooms) {
    $data = json_decode($data, true);

    if (isset($data['meeting_id']) && isset($data['person_id'])) {
        $meeting_id = (string)$data['meeting_id'];
        $person_id = $data['person_id'];

        //инициализация комнаты, если она еще не существует
        if (!isset($rooms[$meeting_id])) {
            $rooms[$meeting_id] = [];
        }

        //если клиента нет в этой комнате => удаляем из всех комнат, добавляем в новую
        if (!isset($rooms[$meeting_id][$connection->id])) {
            echo "Adding connection to room $meeting_id with ID $connection->id\n";
            foreach ($rooms as $room_id => $connections) {
                if ($room_id != $meeting_id && isset($rooms[$room_id][$connection->id])) {
                    echo "Removing connection from room $room_id with ID $connection->id\n";
                    unset($rooms[$room_id][$connection->id]);
                }
            }
            $rooms[$meeting_id][$connection->id] = $connection;
            echo "Connection added to room $meeting_id with ID $connection->id\n";
        } else {
            echo "Connection already exists in room $meeting_id with ID $connection->id\n";
        }

        //обход всех клиентов в комнате
        foreach ($rooms[$meeting_id] as $conn) {
            $conn->send(json_encode([
                'meeting_id' => (int)$meeting_id,
                'person_id' => $person_id,
                'sender' => $conn === $connection ? 'me' : 'another person'
            ]));
        }
    };
};

$ws_worker->onClose = function(TcpConnection $connection) use ($rooms) {
    echo "Connection closed\n";
    foreach ($rooms as $room_id => $connections) {
        if (isset($rooms[$room_id][$connection->id])) {
            unset($rooms[$room_id][$connection->id]);

            if (empty($rooms[$room_id])) {
                unset($rooms[$room_id]);
            }
        }
    }
};



Worker::runAll();
echo "HERE\n";
