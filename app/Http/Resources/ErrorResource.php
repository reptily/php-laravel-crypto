<?php

namespace App\Http\Resources;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ErrorResource extends JsonResource
{
    public const MESSAGE = 'message';

    public static $wrap = null;

    public function __construct($resource, private readonly int $status = 422)
    {
        parent::__construct($resource);
    }

    public function toArray(Request $request): array
    {
        return [
            self::MESSAGE => $this->resource[self::MESSAGE],
        ];
    }

    public function withResponse(Request $request, JsonResponse $response): void
    {
        $response->setStatusCode($this->status);
    }
}
