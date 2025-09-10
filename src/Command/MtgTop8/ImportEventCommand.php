<?php

declare(strict_types=1);

namespace App\Command\MtgTop8;

use App\Crawler\MtgTop8WebCrawler;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:mtgtop8:import:event', description: 'Hello PhpStorm')]
class ImportEventCommand extends Command
{
    public function __construct(
        private readonly MtgTop8WebCrawler $mtgTop8WebCrawler
    )
    {
        parent::__construct();


    }

    protected function configure(): void
    {
        $this->addArgument('eventId', InputArgument::REQUIRED, 'The event ID');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $eventId = $input->getArgument('eventId');
        ($this->mtgTop8WebCrawler)($eventId);

        return Command::SUCCESS;
    }
}
