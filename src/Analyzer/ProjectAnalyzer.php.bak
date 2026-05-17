<?php

declare(strict_types=1);

namespace DevAndreNarcizo\CodeAnalyzer\Analyzer;

use DevAndreNarcizo\CodeAnalyzer\Report\AnalysisReport;
use PhpParser\Node;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitorAbstract;
use PhpParser\ParserFactory;
use Symfony\Component\Finder\Finder;

final class ProjectAnalyzer
{
    /**
     * Analisa arquivos PHP usando AST para evitar parsing frágil por regex.
     *
     * @author André Narcizo
     */
    public function analyze(string $path): AnalysisReport
    {
        $report = new AnalysisReport();
        $parser = (new ParserFactory())->createForNewestSupportedVersion();

        foreach ($this->phpFiles($path) as $file) {
            $ast = $parser->parse((string) file_get_contents($file));
            if ($ast === null) {
                continue;
            }

            $traverser = new NodeTraverser();
            $traverser->addVisitor(new class($file, $report) extends NodeVisitorAbstract {
                public function __construct(
                    private readonly string $file,
                    private readonly AnalysisReport $report,
                ) {
                }

                public function enterNode(Node $node): ?Node
                {
                    if ($node instanceof Node\Stmt\Class_) {
                        $this->analyzeClass($node);
                    }

                    if ($node instanceof Node\Stmt\ClassMethod) {
                        $this->analyzeMethod($node);
                    }

                    return null;
                }

                private function analyzeClass(Node\Stmt\Class_ $class): void
                {
                    foreach ($class->getMethods() as $method) {
                        if ($method->name->toString() !== '__construct') {
                            continue;
                        }

                        if (count($method->params) > 5) {
                            $this->report->add(new \DevAndreNarcizo\CodeAnalyzer\Report\Finding(
                                'solid.constructor-dependencies',
                                $this->file,
                                $method->getStartLine(),
                                'Constructor has more than 5 dependencies; possible SRP violation.',
                            ));
                        }
                    }
                }

                private function analyzeMethod(Node\Stmt\ClassMethod $method): void
                {
                    if ($method->returnType === null && !$method->isMagic()) {
                        $this->report->add(new \DevAndreNarcizo\CodeAnalyzer\Report\Finding(
                            'type-hints.missing-return',
                            $this->file,
                            $method->getStartLine(),
                            sprintf('Method %s has no return type.', $method->name->toString()),
                        ));
                    }

                    foreach ($method->params as $param) {
                        if ($param->type === null) {
                            $this->report->add(new \DevAndreNarcizo\CodeAnalyzer\Report\Finding(
                                'type-hints.missing-param',
                                $this->file,
                                $param->getStartLine(),
                                sprintf('Method %s has a parameter without type hint.', $method->name->toString()),
                            ));
                        }
                    }

                    $complexity = $this->complexity($method);
                    if ($complexity > 10) {
                        $this->report->add(new \DevAndreNarcizo\CodeAnalyzer\Report\Finding(
                            'complexity.cyclomatic',
                            $this->file,
                            $method->getStartLine(),
                            sprintf('Method %s has cyclomatic complexity %d.', $method->name->toString(), $complexity),
                        ));
                    }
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
            });
            $traverser->traverse($ast);
        }

        return $report;
    }

    /** @return list<string> */
    private function phpFiles(string $path): array
    {
        $finder = Finder::create()->files()->name('*.php')->exclude('vendor')->in($path);

        return array_map(static fn (\SplFileInfo $file): string => $file->getRealPath() ?: $file->getPathname(), iterator_to_array($finder, false));
    }
}
