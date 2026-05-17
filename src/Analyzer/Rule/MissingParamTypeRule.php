<?php

declare(strict_types=1);

namespace DevAndreNarcizo\CodeAnalyzer\Analyzer\Rule;

use DevAndreNarcizo\CodeAnalyzer\Report\AnalysisReport;
use DevAndreNarcizo\CodeAnalyzer\Report\Finding;
use PhpParser\Node;
use PhpParser\NodeVisitor;
use PhpParser\NodeVisitorAbstract;

final class MissingParamTypeRule implements RuleInterface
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
                if ($node instanceof Node\Stmt\ClassMethod) {
                    foreach ($node->params as $param) {
                        if ($param->type === null) {
                            $this->report->add(new Finding(
                                'type-hints.missing-param',
                                $this->file,
                                $param->getStartLine(),
                                sprintf('Method %s has a parameter without type hint.', $node->name->toString()),
                                Finding::SEVERITY_WARNING,
                            ));
                        }
                    }
                }
                return null;
            }
        }];
    }
}
