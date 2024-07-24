<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Workerman\Worker;

use App\WSServer\WebSocketServer;

#[AsCommand(name: 'websocket:server:stop')]
class WebSocketServerStopCommand extends Command
{
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln('Stopping WebSocket server...');
        Worker::stopAll();

        return Command::SUCCESS;
    }
}
