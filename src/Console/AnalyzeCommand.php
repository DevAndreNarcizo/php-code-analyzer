<?php

declare(strict_types=1);

namespace DevAndreNarcizo\CodeAnalyzer\Console;

use DevAndreNarcizo\CodeAnalyzer\Analyzer\ProjectAnalyzer;
use DevAndreNarcizo\CodeAnalyzer\Analyzer\Rule\ComplexMethodRule;
use DevAndreNarcizo\CodeAnalyzer\Analyzer\Rule\ConstructorDependencyRule;
use DevAndreNarcizo\CodeAnalyzer\Analyzer\Rule\MissingParamTypeRule;
use DevAndreNarcizo\CodeAnalyzer\Analyzer\Rule\MissingReturnTypeRule;
use DevAndreNarcizo\CodeAnalyzer\File\FileFinder;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\Table;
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

        $fileFinder = new FileFinder();
        $analyzer = new ProjectAnalyzer($fileFinder, [
            new MissingReturnTypeRule(),
            new MissingParamTypeRule(),
            new ConstructorDependencyRule(),
            new ComplexMethodRule(),
        ]);
        $report = $analyzer->analyze($path);

        $payload = match ($format) {
            'json' => json_encode($report->toArray(), JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR),
            'table' => $this->renderTable($report, $output),
            default => sprintf('Findings: %d', count($report->findings())),
        };

        $outputFile = $input->getOption('output');
        if (is_string($outputFile) && $outputFile !== '') {
            file_put_contents($outputFile, $payload);
        }

        if ($format !== 'table') {
            $output->writeln((string) $payload);
        }

        return Command::SUCCESS;
    }

    private function renderTable(
        \DevAndreNarcizo\CodeAnalyzer\Report\AnalysisReport $report,
        OutputInterface $output,
    ): string {
        $rows = array_map(
            fn (\DevAndreNarcizo\CodeAnalyzer\Report\Finding $f) => [
                $f->file,
                (string) $f->line,
                $f->rule,
                $f->message,
                $f->severity,
            ],
            $report->findings(),
        );

        $table = new Table($output);
        $table
            ->setHeaders(['File', 'Line', 'Rule', 'Message', 'Severity'])
            ->setRows($rows);
        $table->render();

        return '';
    }
}
