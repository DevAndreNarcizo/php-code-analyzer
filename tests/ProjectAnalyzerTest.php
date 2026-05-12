<?php

declare(strict_types=1);

namespace DevAndreNarcizo\CodeAnalyzer\Tests;

use DevAndreNarcizo\CodeAnalyzer\Analyzer\ProjectAnalyzer;
use PHPUnit\Framework\TestCase;

final class ProjectAnalyzerTest extends TestCase
{
    public function testItDetectsMissingTypesAndConstructorDependencySmell(): void
    {
        $report = (new ProjectAnalyzer())->analyze(__DIR__.'/Fixtures');
        $rules = array_map(static fn ($finding): string => $finding->rule, $report->findings());

        $this->assertContains('type-hints.missing-param', $rules);
        $this->assertContains('type-hints.missing-return', $rules);
        $this->assertContains('solid.constructor-dependencies', $rules);
    }
}
