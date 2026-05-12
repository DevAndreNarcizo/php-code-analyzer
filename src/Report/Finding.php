<?php

declare(strict_types=1);

namespace DevAndreNarcizo\CodeAnalyzer\Report;

final readonly class Finding
{
    public function __construct(
        public string $rule,
        public string $file,
        public int $line,
        public string $message,
        public string $severity = 'warning',
    ) {
    }

    /** @return array{rule: string, file: string, line: int, message: string, severity: string} */
    public function toArray(): array
    {
        return [
            'rule' => $this->rule,
            'file' => $this->file,
            'line' => $this->line,
            'message' => $this->message,
            'severity' => $this->severity,
        ];
    }
}
