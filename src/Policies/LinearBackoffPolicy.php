<?php

namespace RetryPolicyTester\Policies;

class LinearBackoffPolicy implements RetryPolicyInterface
{
    private int $delayMs;

    public function __construct(int $delayMs)
    {
        $this->delayMs = $delayMs;
    }

    public function getDelay(int $attempt): int
    {
        return $this->delayMs * $attempt;
    }
}