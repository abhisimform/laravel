<?php

namespace App\Http\Requests\Traits;

trait SanitizesInput
{
    protected function sanitizeString(?string $value): ?string
    {
        return $value ? trim(strip_tags($value)) : null;
    }
}
