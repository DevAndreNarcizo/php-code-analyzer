<?php

declare(strict_types=1);

namespace DevAndreNarcizo\CodeAnalyzer\Analyzer\Rule;

use DevAndreNarcizo\CodeAnalyzer\Report\AnalysisReport;
use DevAndreNarcizo\CodeAnalyzer\Report\Finding;
use PhpParser\Node;
use PhpParser\NodeVisitor;
use PhpParser\NodeVisitorAbstract;

final class ConstructorDependencyRule implements RuleInterface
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
                if ($node instanceof Node\Stmt\Class_) {
                    foreach ($node->getMethods() as $method) {
                        if ($method->name->toString() !== '__construct') {
                            continue;
                        }
                        if (count($method->params) > 5) {
                            $this->report->add(new Finding(
                                'solid.constructor-dependencies',
                                $this->file,
                                $method->getStartLine(),
                                'Constructor has more than 5 dependencies; possible SRP violation.',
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
