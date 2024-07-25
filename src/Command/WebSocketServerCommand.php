<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputOption;

use App\WSServer\WebSocketServer;

#[AsCommand(name: 'websocket:server:start')]
class WebSocketServerCommand extends Command
{
    //protected static $defaultName = "websocket:server:start";
    private $webSocketServer;

    public function __construct(WebSocketServer $webSocketServer)
    {
        parent::__construct();
        $this->webSocketServer = $webSocketServer;
    }

    protected function configure()
    {
        $this->addOption('daemon', 'd', InputOption::VALUE_NONE, 'Run in daemon mode');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln('Starting WebSocket server...');
        $daemonMode = $input->getOption('daemon');
        $this->webSocketServer->start($daemonMode);
        echo '123';
        return Command::SUCCESS;
    }
}
