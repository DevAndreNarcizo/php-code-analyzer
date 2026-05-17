<?php

declare(strict_types=1);

namespace DevAndreNarcizo\CodeAnalyzer\Report;

final readonly class Finding
{
    public const SEVERITY_ERROR = 'error';
    public const SEVERITY_WARNING = 'warning';
    public const SEVERITY_INFO = 'info';

    public function __construct(
        public string $rule,
        public string $file,
        public int $line,
        public string $message,
        public string $severity = self::SEVERITY_WARNING,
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
