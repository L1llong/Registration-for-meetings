<?php

namespace App\WSServer;

use Workerman\Worker;
use Workerman\Connection\TcpConnection;

class WebSocketServer
{
    public function start()
    {
//        $ws_worker = new Worker("websocket://172.18.141.119:2346");
//
//        $ws_worker->onConnect = function (TcpConnection $connection) {
//            echo "New connection\n";
//        };
//
//        $ws_worker->onMessage = function(TcpConnection $connection, $data) {
//            echo "Message received: $data\n";
//            $connection->send('Hello, you said: ' . $data);
//        };
//
//        $ws_worker->onClose = function(TcpConnection $connection) {
//            echo "Connection closed\n";
//        };
//
//        Worker::runAll();
    }
}
