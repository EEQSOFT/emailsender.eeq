<?php

declare(strict_types=1);

namespace App\Core;

class Data
{
    public function prepareInput(array $array): array
    {
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $array[$key] = $this->prepareInput($value);

                continue;
            }

            if (is_string($value)) {
                $array[$key] = trim($value);
            }
        }

        return $array;
    }

    public function prepareOutput(array $array): array
    {
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $array[$key] = $this->prepareOutput($value);

                continue;
            }

            if (is_string($value) && !$this->isRawOutputKey($key)) {
                $array[$key] = htmlspecialchars($value);
            }
        }

        return $array;
    }

    private function isRawOutputKey(string $key): bool
    {
        return preg_match('/^error([_0-9]*)$/', $key) === 1
            || preg_match('/^page_navigator([_0-9]*)$/', $key) === 1;
    }
}
