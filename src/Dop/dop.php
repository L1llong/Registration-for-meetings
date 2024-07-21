<?php
$server = stream_socket_server("tcp://172.18.141.119:22", $errno, $errstr);
if (!$server) {
    die("Не удалось привязаться к порту: $errstr ($errno)");
}
