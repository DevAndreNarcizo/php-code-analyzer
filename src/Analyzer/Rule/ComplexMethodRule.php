<?php

declare(strict_types=1);

namespace DevAndreNarcizo\CodeAnalyzer\Analyzer\Rule;

use DevAndreNarcizo\CodeAnalyzer\Report\AnalysisReport;
use DevAndreNarcizo\CodeAnalyzer\Report\Finding;
use PhpParser\Node;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitor;
use PhpParser\NodeVisitorAbstract;

final class ComplexMethodRule implements RuleInterface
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
                    $complexity = $this->complexity($node);
                    if ($complexity > 10) {
                        $this->report->add(new Finding(
                            'complexity.cyclomatic',
                            $this->file,
                            $node->getStartLine(),
                            sprintf('Method %s has cyclomatic complexity %d.', $node->name->toString(), $complexity),
                            Finding::SEVERITY_WARNING,
                        ));
                    }
                }
                return null;
            }

            private function complexity(Node $node): int
            {
                $score = 1;
                $traverser = new NodeTraverser();
                $visitor = new class($score) extends NodeVisitorAbstract {
                    public int $score;

                    public function __construct(int $score)
                    {
                        $this->score = $score;
                    }

                    public function enterNode(Node $node): ?Node
                    {
                        if ($node instanceof Node\Stmt\If_
                            || $node instanceof Node\Stmt\For_
                            || $node instanceof Node\Stmt\Foreach_
                            || $node instanceof Node\Stmt\While_
                            || $node instanceof Node\Stmt\Catch_
                            || $node instanceof Node\Expr\BinaryOp\BooleanAnd
                            || $node instanceof Node\Expr\BinaryOp\BooleanOr
                        ) {
                            $this->score++;
                        }
                        return null;
                    }
                };

                $traverser->addVisitor($visitor);
                $traverser->traverse([$node]);

                return $visitor->score;
            }
        }];
    }
}
