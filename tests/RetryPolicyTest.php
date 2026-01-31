<?php

namespace RetryPolicyTester\Tests;

use RetryPolicyTester\Policies\ConstantRetryPolicy;
use RetryPolicyTester\Policies\ExponentialBackoffPolicy;
use RetryPolicyTester\Policies\LinearBackoffPolicy;
use PHPUnit\Framework\TestCase;

class RetryPolicyTest extends TestCase
{
    public function testConstantRetryPolicyReturnsSameDelay(): void
    {
        $policy = new ConstantRetryPolicy(500);

        $this->assertEquals(500, $policy->getDelay(1));
        $this->assertEquals(500, $policy->getDelay(2));
        $this->assertEquals(500, $policy->getDelay(3));
        $this->assertEquals(500, $policy->getDelay(10));
    }

    public function testExponentialBackoffPolicyCalculatesCorrectDelays(): void
    {
        $policy = new ExponentialBackoffPolicy(1000);

        $this->assertEquals(1000, $policy->getDelay(1));
        $this->assertEquals(2000, $policy->getDelay(2));
        $this->assertEquals(4000, $policy->getDelay(3));
        $this->assertEquals(8000, $policy->getDelay(4));
        $this->assertEquals(16000, $policy->getDelay(5));
    }

    public function testExponentialBackoffWithCustomMultiplier(): void
    {
        $policy = new ExponentialBackoffPolicy(500, 3.0);

        $this->assertEquals(500, $policy->getDelay(1));
        $this->assertEquals(1500, $policy->getDelay(2));
        $this->assertEquals(4500, $policy->getDelay(3));
    }

    public function testLinearBackoffPolicyCalculatesCorrectDelays(): void
    {
        $policy = new LinearBackoffPolicy(1000);

        $this->assertEquals(1000, $policy->getDelay(1));
        $this->assertEquals(2000, $policy->getDelay(2));
        $this->assertEquals(3000, $policy->getDelay(3));
        $this->assertEquals(4000, $policy->getDelay(4));
        $this->assertEquals(5000, $policy->getDelay(5));
    }

    public function testConstantRetryPolicyWithZeroDelay(): void
    {
        $policy = new ConstantRetryPolicy(0);

        $this->assertEquals(0, $policy->getDelay(1));
        $this->assertEquals(0, $policy->getDelay(100));
    }

    public function testExponentialBackoffWithZeroDelay(): void
    {
        $policy = new ExponentialBackoffPolicy(0);

        $this->assertEquals(0, $policy->getDelay(1));
        $this->assertEquals(0, $policy->getDelay(2));
    }

    public function testLinearBackoffPolicyWithZeroDelay(): void
    {
        $policy = new LinearBackoffPolicy(0);

        $this->assertEquals(0, $policy->getDelay(1));
        $this->assertEquals(0, $policy->getDelay(100));
    }
}