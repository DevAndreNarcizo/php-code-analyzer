<?php

declare(strict_types=1);

namespace DevAndreNarcizo\CodeAnalyzer\Analyzer\Rule;

use DevAndreNarcizo\CodeAnalyzer\Report\AnalysisReport;
use DevAndreNarcizo\CodeAnalyzer\Report\Finding;
use PhpParser\Node;
use PhpParser\NodeVisitor;
use PhpParser\NodeVisitorAbstract;

final class MissingReturnTypeRule implements RuleInterface
{
    /** @return list<NodeVisitor> */
    public function getNodeVisitors(string $file, AnalysisReport $report): array
    {
        return [new class($file, $report) extends NodeVisitorAbstract {
            public function __construct(
                private readonly string $file,
                private readonly AnalysisReport $report,
            ) {
            }

            public function enterNode(Node $node): ?Node
            {
                if ($node instanceof Node\Stmt\ClassMethod && $node->returnType === null && !$node->isMagic()) {
                    $this->report->add(new Finding(
                        'type-hints.missing-return',
                        $this->file,
                        $node->getStartLine(),
                        sprintf('Method %s has no return type.', $node->name->toString()),
                        Finding::SEVERITY_INFO,
                    ));
                }
                return null;
            }
        }];
    }
}
