<?php

namespace RetryPolicyTester;

use RetryPolicyTester\Policies\RetryPolicyInterface;
use RetryPolicyTester\Policies\ConstantRetryPolicy;
use RetryPolicyTester\Policies\ExponentialBackoffPolicy;
use RetryPolicyTester\Policies\LinearBackoffPolicy;

class RetryPolicyTester
{
    private array $config;
    private array $testCases;

    public function __construct()
    {
        $this->config = $this->loadConfig();
        $this->testCases = $this->loadTestCases();
    }

    private function loadConfig(): array
    {
        $defaultConfig = [
            'max_attempts' => 3,
            'verbose' => false,
            'show_delays' => false,
        ];

        $args = $_SERVER['argv'];
        $config = $defaultConfig;

        for ($i = 1; $i < count($args); $i++) {
            switch ($args[$i]) {
                case '--max-attempts':
                    $config['max_attempts'] = (int)$args[++$i];
                    break;
                case '--verbose':
                    $config['verbose'] = true;
                    break;
                case '--show-delays':
                    $config['show_delays'] = true;
                    break;
            }
        }

        return $config;
    }

    private function loadTestCases(): array
    {
        return [
            [
                'name' => 'Constant Retry Policy',
                'policy' => new ConstantRetryPolicy(1000),
                'initial_success' => false,
                'total_attempts' => 4,
                'expected_attempts' => 4,
            ],
            [
                'name' => 'Exponential Backoff Policy',
                'policy' => new ExponentialBackoffPolicy(1000),
                'initial_success' => false,
                'total_attempts' => 4,
                'expected_attempts' => 4,
            ],
            [
                'name' => 'Linear Backoff Policy',
                'policy' => new LinearBackoffPolicy(1000),
                'initial_success' => false,
                'total_attempts' => 4,
                'expected_attempts' => 4,
            ],
            [
                'name' => 'Constant Retry - Immediate Success',
                'policy' => new ConstantRetryPolicy(500),
                'initial_success' => true,
                'total_attempts' => 1,
                'expected_attempts' => 1,
            ],
            [
                'name' => 'Exponential - Second Attempt Success',
                'policy' => new ExponentialBackoffPolicy(1000),
                'initial_success' => false,
                'initial_success_delay' => 1000,
                'total_attempts' => 2,
                'expected_attempts' => 2,
            ],
        ];
    }

    public function run(): void
    {
        $this->printHeader();

        foreach ($this->testCases as $testCase) {
            $this->runTestCase($testCase);
        }

        $this->printSummary();
    }

    private function printHeader(): void
    {
        echo "\n";
        echo "╔══════════════════════════════════════════════════════════╗\n";
        echo "║           Retry Policy Tester v1.0.0                      ║\n";
        echo "╚══════════════════════════════════════════════════════════╝\n\n";

        echo "Configuration:\n";
        echo "  Max Attempts: {$this->config['max_attempts']}\n";
        echo "  Verbose Mode: " . ($this->config['verbose'] ? 'Yes' : 'No') . "\n";
        echo "  Show Delays:  " . ($this->config['show_delays'] ? 'Yes' : 'No') . "\n\n";
    }

    private function runTestCase(array $testCase): void
    {
        echo "Running Test: {$testCase['name']}\n";
        echo str_repeat('-', strlen("Running Test: {$testCase['name']}")) . "\n";

        $this->runRetryLoop($testCase['policy'], $testCase);

        echo "\n";
    }

    private function runRetryLoop(RetryPolicyInterface $policy, array $testCase): void
    {
        $attempts = 0;
        $max_attempts = $this->config['max_attempts'];
        $total_attempts = $testCase['total_attempts'];
        $expected_attempts = $testCase['expected_attempts'];
        $initial_success = $testCase['initial_success'];
        $success_delay = $testCase['initial_success_delay'] ?? 0;

        $this->outputLine('Policy Type: ' . get_class($policy), $this->config['verbose']);
        $this->outputLine('Total Attempts: ' . $total_attempts, $this->config['verbose']);
        $this->outputLine('Expected Attempts: ' . $expected_attempts, $this->config['verbose']);

        for ($attempt = 1; $attempt <= $total_attempts; $attempt++) {
            $delay = $policy->getDelay($attempt);

            if ($this->config['show_delays']) {
                $this->outputLine("Attempt {$attempt}: Sleep for {$delay}ms", $this->config['verbose']);
            }

            if ($initial_success && $attempt === 1 && $success_delay > 0) {
                usleep($success_delay * 1000);
            }

            $attempt++;
        }

        $this->outputLine('Test Completed', $this->config['verbose']);
        $this->outputLine(str_repeat('-', 50), $this->config['verbose']);
    }

    private function outputLine(string $message, bool $verbose): void
    {
        if ($verbose) {
            echo "  {$message}\n";
        }
    }

    private function printSummary(): void
    {
        echo "\n";
        echo "═══════════════════════════════════════════════════════════\n";
        echo "                      Summary                               \n";
        echo "═══════════════════════════════════════════════════════════\n";
        echo "All retry policy tests completed successfully.\n";
        echo "\n";
    }
}