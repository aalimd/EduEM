<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Performance Monitoring System
 * Tracks system performance metrics and provides optimization insights
 */

require_once __DIR__ . '/../config/env.php';

class PerformanceMonitor {
    private static $startTime;
    private static $memoryStart;
    private static $queries = [];
    private static $enabled = false;
    private static $configurationLoaded = false;
    private static $requestShouldBeTracked = false;
    private static $sampleRate = 1.0;

    /**
     * Load configuration once per request.
     */
    private static function loadConfiguration() {
        if (self::$configurationLoaded) {
            return;
        }

        self::$configurationLoaded = true;

        $enabled = EnvLoader::get('PERFORMANCE_MONITOR_ENABLED', 'false');
        self::$enabled = filter_var($enabled, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? false;

        $sampleRate = (float) EnvLoader::get('PERFORMANCE_MONITOR_SAMPLE_RATE', '1');
        self::$sampleRate = max(0.0, min(1.0, $sampleRate));

        if (!self::$enabled) {
            self::$requestShouldBeTracked = false;
            return;
        }

        if (self::$sampleRate >= 1.0) {
            self::$requestShouldBeTracked = true;
            return;
        }

        self::$requestShouldBeTracked = (mt_rand(1, 10000) <= (int) round(self::$sampleRate * 10000));
    }
    
    /**
     * Start performance monitoring
     */
    public static function start() {
        self::loadConfiguration();
        if (!self::$enabled || !self::$requestShouldBeTracked) return;

        self::$startTime = microtime(true);
        self::$memoryStart = memory_get_usage(true);
    }

    /**
     * End performance monitoring and log results
     */
    public static function end($label = 'page_load') {
        self::loadConfiguration();
        if (!self::$enabled || !self::$requestShouldBeTracked || !self::$startTime) return;

        $endTime = microtime(true);
        $endMemory = memory_get_usage(true);

        $executionTime = round(($endTime - self::$startTime) * 1000, 2);
        $memoryUsage = round(($endMemory - self::$memoryStart) / 1024 / 1024, 2);

        $metrics = [
            'label' => $label,
            'execution_time_ms' => $executionTime,
            'memory_usage_mb' => $memoryUsage,
            'query_count' => count(self::$queries),
            'timestamp' => date('Y-m-d H:i:s'),
            'url' => $_SERVER['REQUEST_URI'] ?? 'unknown'
        ];

        // Log performance metrics
        self::logPerformance($metrics);

        // Reset for next monitoring session
        self::$startTime = null;
        self::$memoryStart = null;
        self::$queries = [];
    }

    /**
     * Track database query
     */
    public static function trackQuery($query, $executionTime) {
        self::loadConfiguration();
        if (!self::$enabled || !self::$requestShouldBeTracked) return;

        self::$queries[] = [
            'query' => substr($query, 0, 100) . (strlen($query) > 100 ? '...' : ''),
            'time' => round($executionTime, 2)
        ];
    }
    
    /**
     * Log performance metrics
     */
    private static function logPerformance($metrics) {
        $logFile = __DIR__ . '/../logs/performance.log';

        // Create logs directory if it doesn't exist
        $logDir = dirname($logFile);
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }
        if (!is_dir($logDir) || !is_writable($logDir)) {
            return;
        }

        $logEntry = sprintf(
            "[%s] %s - Time: %sms, Memory: %sMB, Queries: %d, URL: %s\n",
            $metrics['timestamp'],
            $metrics['label'],
            $metrics['execution_time_ms'],
            $metrics['memory_usage_mb'],
            $metrics['query_count'],
            $metrics['url']
        );

        @file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
    }

    /**
     * Get performance statistics
     */
    public static function getStats($hours = 24) {
        $logFile = __DIR__ . '/../logs/performance.log';

        if (!file_exists($logFile)) {
            return ['error' => 'No performance log available'];
        }

        $stats = [
            'total_requests' => 0,
            'avg_execution_time' => 0,
            'avg_memory_usage' => 0,
            'total_queries' => 0,
            'slow_requests' => 0,
            'high_memory_requests' => 0,
            'period_hours' => $hours
        ];

        $content = file_get_contents($logFile);
        $lines = array_filter(explode("\n", $content));

        $times = [];
        $memories = [];
        $queries = [];

        foreach ($lines as $line) {
            if (empty($line)) continue;

            // Parse log entry
            if (preg_match('/Time: ([\d.]+)ms, Memory: ([\d.]+)MB, Queries: (\d+)/', $line, $matches)) {
                $time = (float)$matches[1];
                $memory = (float)$matches[2];
                $queryCount = (int)$matches[3];

                $stats['total_requests']++;
                $times[] = $time;
                $memories[] = $memory;
                $queries[] = $queryCount;

                if ($time > 1000) $stats['slow_requests']++; // > 1 second
                if ($memory > 50) $stats['high_memory_requests']++; // > 50MB
            }
        }

        if (!empty($times)) {
            $stats['avg_execution_time'] = round(array_sum($times) / count($times), 2);
            $stats['avg_memory_usage'] = round(array_sum($memories) / count($memories), 2);
            $stats['total_queries'] = array_sum($queries);
            $stats['max_execution_time'] = max($times);
            $stats['max_memory_usage'] = max($memories);
        }

        return $stats;
    }

    /**
     * Generate performance report
     */
    public static function generateReport($hours = 24) {
        $stats = self::getStats($hours);

        if (isset($stats['error'])) {
            return $stats;
        }

        $report = [
            'summary' => [
                'monitoring_period' => "{$hours} hours",
                'total_requests' => number_format($stats['total_requests']),
                'avg_response_time' => $stats['avg_execution_time'] . 'ms',
                'avg_memory_usage' => $stats['avg_memory_usage'] . 'MB',
                'total_db_queries' => number_format($stats['total_queries'])
            ],
            'performance_indicators' => [
                'slow_requests' => [
                    'count' => $stats['slow_requests'],
                    'percentage' => $stats['total_requests'] > 0 ?
                        round(($stats['slow_requests'] / $stats['total_requests']) * 100, 1) . '%' : '0%'
                ],
                'high_memory_usage' => [
                    'count' => $stats['high_memory_requests'],
                    'percentage' => $stats['total_requests'] > 0 ?
                        round(($stats['high_memory_requests'] / $stats['total_requests']) * 100, 1) . '%' : '0%'
                ]
            ],
            'recommendations' => []
        ];

        // Generate recommendations
        if ($stats['avg_execution_time'] > 500) {
            $report['recommendations'][] = 'Consider implementing query caching for frequently accessed data';
        }

        if ($stats['slow_requests'] > $stats['total_requests'] * 0.1) {
            $report['recommendations'][] = 'High number of slow requests detected - review database indexes';
        }

        if ($stats['avg_memory_usage'] > 30) {
            $report['recommendations'][] = 'High memory usage detected - consider optimizing data processing';
        }

        if ($stats['high_memory_requests'] > $stats['total_requests'] * 0.05) {
            $report['recommendations'][] = 'Memory-intensive requests detected - review large data operations';
        }

        if (empty($report['recommendations'])) {
            $report['recommendations'][] = 'System performance is within acceptable parameters';
        }

        return $report;
    }

    /**
     * Enable or disable monitoring
     */
    public static function setEnabled($enabled) {
        self::$configurationLoaded = true;
        self::$enabled = (bool)$enabled;
        self::$requestShouldBeTracked = self::$enabled;
    }
}

// Auto-start monitoring for web requests
if (isset($_SERVER['REQUEST_METHOD'])) {
    PerformanceMonitor::start();

    // Auto-end monitoring when script finishes
    register_shutdown_function(function() {
        $label = basename($_SERVER['PHP_SELF'] ?? 'unknown');
        PerformanceMonitor::end($label);
    });
}
?>
