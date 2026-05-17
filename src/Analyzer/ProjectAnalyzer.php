<?php

declare(strict_types=1);

namespace DevAndreNarcizo\CodeAnalyzer\Analyzer;

use DevAndreNarcizo\CodeAnalyzer\Analyzer\Rule\RuleInterface;
use DevAndreNarcizo\CodeAnalyzer\File\FileFinder;
use DevAndreNarcizo\CodeAnalyzer\Report\AnalysisReport;
use DevAndreNarcizo\CodeAnalyzer\Report\Finding;
use PhpParser\NodeTraverser;
use PhpParser\ParserFactory;

final class ProjectAnalyzer
{
    /** @param list<RuleInterface> $rules */
    public function __construct(
        private readonly FileFinder $fileFinder,
        private readonly array $rules,
    ) {
    }

    /**
     * Analisa arquivos PHP usando AST para evitar parsing frágil por regex.
     *
     * @author André Narcizo
     */
    public function analyze(string $path): AnalysisReport
    {
        $report = new AnalysisReport();
        $parser = (new ParserFactory())->createForNewestSupportedVersion();

        foreach ($this->fileFinder->phpFiles($path) as $file) {
            $content = file_get_contents($file);
            if ($content === false) {
                $report->add(new Finding('read.error', $file, 1, 'Could not read file', Finding::SEVERITY_ERROR));
                continue;
            }

            try {
                $ast = $parser->parse($content);
            } catch (\PhpParser\Error $e) {
                $report->add(new Finding(
                    'parse.error',
                    $file,
                    1,
                    $e->getMessage(),
                    Finding::SEVERITY_ERROR,
                ));
                continue;
            }

            $traverser = new NodeTraverser();

            foreach ($this->rules as $rule) {
                foreach ($rule->getNodeVisitors($file, $report) as $visitor) {
                    $traverser->addVisitor($visitor);
                }
            }

            $traverser->traverse($ast);
        }

        return $report;
    }
}
