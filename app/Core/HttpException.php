<?php
/**
 * Stops the request with an error page, or with JSON under /api (Errors).
 * Thrown through abort().
 */
final class HttpException extends RuntimeException
{
    public readonly string $textKey;

    /**
     * @param string|null $textKey start of the translation keys of the page:
     *                             "<key>.title" and "<key>.message"
     */
    public function __construct(public readonly int $status, ?string $textKey = null)
    {
        $this->textKey = $textKey ?? "common.error_$status";

        parent::__construct("HTTP $status");
    }
}
