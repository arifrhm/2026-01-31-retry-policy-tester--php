<?php

namespace RetryPolicyTester\Policies;

class ExponentialBackoffPolicy implements RetryPolicyInterface
{
    private int $initialDelayMs;
    private float $multiplier;

    public function __construct(int $initialDelayMs, float $multiplier = 2.0)
    {
        $this->initialDelayMs = $initialDelayMs;
        $this->multiplier = $multiplier;
    }

    public function getDelay(int $attempt): int
    {
        return (int)($this->initialDelayMs * pow($this->multiplier, $attempt - 1));
    }
}