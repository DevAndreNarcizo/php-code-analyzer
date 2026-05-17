<?php

declare(strict_types=1);

namespace DevAndreNarcizo\CodeAnalyzer\Tests;

use DevAndreNarcizo\CodeAnalyzer\Analyzer\ProjectAnalyzer;
use DevAndreNarcizo\CodeAnalyzer\Analyzer\Rule\ComplexMethodRule;
use DevAndreNarcizo\CodeAnalyzer\Analyzer\Rule\ConstructorDependencyRule;
use DevAndreNarcizo\CodeAnalyzer\Analyzer\Rule\MissingParamTypeRule;
use DevAndreNarcizo\CodeAnalyzer\Analyzer\Rule\MissingReturnTypeRule;
use DevAndreNarcizo\CodeAnalyzer\File\FileFinder;
use PHPUnit\Framework\TestCase;

final class ProjectAnalyzerTest extends TestCase
{
    public function testItDetectsMissingTypesAndConstructorDependencySmell(): void
    {
        $fileFinder = new FileFinder();
        $analyzer = new ProjectAnalyzer($fileFinder, [
            new MissingReturnTypeRule(),
            new MissingParamTypeRule(),
            new ConstructorDependencyRule(),
            new ComplexMethodRule(),
        ]);
        $report = $analyzer->analyze(__DIR__.'/Fixtures');
        $rules = array_map(static fn ($finding): string => $finding->rule, $report->findings());

        $this->assertContains('type-hints.missing-param', $rules);
        $this->assertContains('type-hints.missing-return', $rules);
        $this->assertContains('solid.constructor-dependencies', $rules);
    }
}
