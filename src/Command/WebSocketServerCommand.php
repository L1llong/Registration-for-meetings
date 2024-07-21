<?php
//
//namespace App\Command;
//
//use Symfony\Component\Console\Command\Command;
//use Symfony\Component\Console\Input\InputInterface;
//use Symfony\Component\Console\Output\OutputInterface;
//class WebSocketServerCommand extends Command
//{
//    protected static $defaultName = 'websocket:server:start';
//    private $webSocketServer;
//
//    public function __construct(WebSocketServer $webSocketServer)
//    {
//        parent::__construct();
//        $this->webSocketServer = $webSocketServer;
//    }
//
//    protected function execute(InputInterface $input, OutputInterface $output)
//    {
//        $output->writeln('Starting WebSocket server...');
//        $this->webSocketServer->start();
//
//        return Command::SUCCESS;
//    }
//}
