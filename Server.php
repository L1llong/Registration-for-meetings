<?php
require_once __DIR__ . '/vendor/autoload.php';
use Workerman\Worker;

$ws_worker = new Worker("websocket://172.18.141.119:8009");

$ws_worker->onConnect = function($connection) {
    echo "New connection\n";
};

$ws_worker->onMessage = function($connection, $data) use ($ws_worker) {
    // Broadcast the message to all clients
    foreach($ws_worker->connections as $client) {
        $client->send($data);
    }
};

$ws_worker->onClose = function($connection) {
    echo "Connection closed\n";
};

Worker::runAll();
