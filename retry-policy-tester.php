#!/usr/bin/env php
<?php

require_once __DIR__ . '/src/RetryPolicyTester.php';
require_once __DIR__ . '/src/Policies/RetryPolicyInterface.php';
require_once __DIR__ . '/src/Policies/ConstantRetryPolicy.php';
require_once __DIR__ . '/src/Policies/ExponentialBackoffPolicy.php';
require_once __DIR__ . '/src/Policies/LinearBackoffPolicy.php';

try {
    $tester = new RetryPolicyTester();
    $tester->run();
} catch (Exception $e) {
    fwrite(STDERR, "Error: " . $e->getMessage() . "\n");
    exit(1);
}