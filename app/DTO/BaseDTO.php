<?php

namespace App\DTO;

use Illuminate\Http\Request;

abstract class BaseDTO
{
    /**
     * Convert DTO to array
     */
    public function toArray(): array
    {
        return get_object_vars($this);
    }

    /**
     * Create DTO from array
     * Note: PHP 7.4 doesn't support 'static' return type, using 'self' instead
     */
    public static function fromArray(array $data)
    {
        $reflection = new \ReflectionClass(static::class);
        $constructor = $reflection->getConstructor();

        if (!$constructor) {
            return new static();
        }

        $params = [];

        foreach ($constructor->getParameters() as $param) {
            $name = $param->getName();
            $params[] = $data[$name] ?? ($param->isDefaultValueAvailable() ? $param->getDefaultValue() : null);
        }

        return new static(...$params);
    }

    /**
     * Create DTO from Request
     * Child classes may override with additional parameters.
     */
    public static function fromRequest(Request $request, ...$args)
    {
        return static::fromArray($request->all());
    }

    /**
     * Convert DTO to JSON
     */
    public function toJson(): string
    {
        return json_encode($this->toArray());
    }
}
