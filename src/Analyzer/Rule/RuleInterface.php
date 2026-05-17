<?php

declare(strict_types=1);

namespace DevAndreNarcizo\CodeAnalyzer\Analyzer\Rule;

use DevAndreNarcizo\CodeAnalyzer\Report\AnalysisReport;
use PhpParser\NodeVisitor;

interface RuleInterface
{
    /** @return list<NodeVisitor> */
    public function getNodeVisitors(string $file, AnalysisReport $report): array;
}
