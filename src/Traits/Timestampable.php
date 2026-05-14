<?php

declare(strict_types=1);

namespace App\Traits;

trait Timestampable
{
    private string $createdAt;

    private function initTimestamps(): void
    {
        $this->createdAt = date('Y-m-d H:i:s');
    }

    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
}
