<?php

declare(strict_types=1);

namespace DevAndreNarcizo\CodeAnalyzer\Console;

use DevAndreNarcizo\CodeAnalyzer\Analyzer\ProjectAnalyzer;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'analyze')]
final class AnalyzeCommand extends Command
{
    protected function configure(): void
    {
        $this
            ->addArgument('path', InputArgument::REQUIRED, 'Project path to analyze')
            ->addOption('format', null, InputOption::VALUE_REQUIRED, 'Output format: table or json', 'table')
            ->addOption('output', null, InputOption::VALUE_REQUIRED, 'Optional output file path');
    }

    /**
     * Executa a análise e renderiza em tabela ou JSON.
     *
     * @author André Narcizo
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $path = (string) $input->getArgument('path');
        $format = (string) $input->getOption('format');
        $report = (new ProjectAnalyzer())->analyze($path);

        $payload = $format === 'json'
            ? json_encode($report->toArray(), JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR)
            : sprintf('Findings: %d', count($report->findings()));

        $outputFile = $input->getOption('output');
        if (is_string($outputFile) && $outputFile !== '') {
            file_put_contents($outputFile, $payload);
        }

        $output->writeln((string) $payload);

        return Command::SUCCESS;
    }
}
