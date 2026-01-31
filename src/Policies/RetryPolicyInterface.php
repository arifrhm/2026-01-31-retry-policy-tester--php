<?php

namespace RetryPolicyTester\Policies;

interface RetryPolicyInterface
{
    public function getDelay(int $attempt): int;
}