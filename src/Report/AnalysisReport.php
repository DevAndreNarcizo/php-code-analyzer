<?php

declare(strict_types=1);

namespace DevAndreNarcizo\CodeAnalyzer\Report;

final class AnalysisReport
{
    /** @var list<Finding> */
    private array $findings = [];

    public function add(Finding $finding): void
    {
        $this->findings[] = $finding;
    }

    /** @return list<Finding> */
    public function findings(): array
    {
        return $this->findings;
    }

    /** @return array{summary: array{findings: int}, findings: list<array{rule: string, file: string, line: int, message: string, severity: string}>} */
    public function toArray(): array
    {
        return [
            'summary' => [
                'findings' => count($this->findings),
            ],
            'findings' => array_map(
                static fn (Finding $finding): array => $finding->toArray(),
                $this->findings,
            ),
        ];
    }
}
