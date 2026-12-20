<?php
/**
 * Server Monitor API
 * Fetches real system metrics for Windows/Linux
 */

header('Content-Type: application/json');

// Security Check: Only allow requests with a valid session or CSRF token if needed
session_start();
if (!isset($_SESSION['session_id'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

function getSystemMetrics() {
    $os = strtoupper(substr(PHP_OS, 0, 3));
    $metrics = [
        'cpu' => 0,
        'memory' => ['used' => 0, 'total' => 16, 'percent' => 0],
        'disk' => ['used' => 0, 'total' => 500, 'percent' => 0],
        'uptime' => 0,
        'processes' => 0,
        'status' => 'online'
    ];

    if ($os === 'WIN') {
        // --- Windows Metrics ---
        
        // CPU Specs
        $cpuCores = shell_exec('wmic cpu get numberofcores /value');
        preg_match('/NumberOfCores=(\d+)/', $cpuCores, $coreMatch);
        $metrics['cpu_cores'] = isset($coreMatch[1]) ? (int)$coreMatch[1] : 8;

        $cpuClock = shell_exec('wmic cpu get maxclockspeed /value');
        preg_match('/MaxClockSpeed=(\d+)/', $cpuClock, $clockMatch);
        $metrics['cpu_clock'] = isset($clockMatch[1]) ? round($clockMatch[1] / 1000, 1) : 3.6;

        // CPU Load (Fallback to PowerShell if WMIC fails)
        $cpuLoad = shell_exec('wmic cpu get loadpercentage /value');
        if (preg_match('/LoadPercentage=(\d+)/', $cpuLoad, $matches)) {
            $metrics['cpu'] = (int)$matches[1];
        } else {
            $psCpu = shell_exec('powershell -NoProfile -Command "(Get-CimInstance Win32_Processor).LoadPercentage"');
            $metrics['cpu'] = (int)trim($psCpu);
        }

        // Memory Usage
        $memInfo = shell_exec('wmic OS get FreePhysicalMemory,TotalVisibleMemorySize /value');
        if (preg_match('/FreePhysicalMemory=(\d+)/', $memInfo, $freeMatch) && 
            preg_match('/TotalVisibleMemorySize=(\d+)/', $memInfo, $totalMatch)) {
            $free = $freeMatch[1] / 1024 / 1024; // GB
            $total = $totalMatch[1] / 1024 / 1024; // GB
            $used = $total - $free;
            $metrics['memory'] = [
                'used' => round($used, 1),
                'total' => round($total, 1),
                'percent' => round(($used / $total) * 100)
            ];
        } else {
            // PS Fallback
            $psMem = shell_exec('powershell -NoProfile -Command "$mem = Get-CimInstance Win32_OperatingSystem; \"$($mem.FreePhysicalMemory),$($mem.TotalVisibleMemorySize)\""');
            $memParts = explode(',', trim($psMem));
            if (count($memParts) === 2) {
                $free = $memParts[0] / 1024 / 1024;
                $total = $memParts[1] / 1024 / 1024;
                $used = $total - $free;
                $metrics['memory'] = ['used' => round($used, 1), 'total' => round($total, 1), 'percent' => round(($used / $total) * 100)];
            }
        }

        // Disk Usage (C:)
        $diskInfo = shell_exec('wmic logicaldisk where "DeviceID=\'C:\'" get FreeSpace,Size /value');
        if (preg_match('/FreeSpace=(\d+)/', $diskInfo, $freeMatch) && 
            preg_match('/Size=(\d+)/', $diskInfo, $totalMatch)) {
            $free = $freeMatch[1] / 1024 / 1024 / 1024; // GB
            $total = $totalMatch[1] / 1024 / 1024 / 1024; // GB
            $used = $total - $free;
            $metrics['disk'] = [
                'used' => round($used, 1),
                'total' => round($total, 1),
                'percent' => round(($used / $total) * 100)
            ];
        } else {
            // PS Fallback
            $psDisk = shell_exec('powershell -NoProfile -Command "$d = Get-CimInstance Win32_LogicalDisk -Filter \"DeviceID=\'C:\'\"; \"$($d.FreeSpace),$($d.Size)\""');
            $diskParts = explode(',', trim($psDisk));
            if (count($diskParts) === 2) {
                $free = $diskParts[0] / 1024 / 1024 / 1024;
                $total = $diskParts[1] / 1024 / 1024 / 1024;
                $metrics['disk'] = ['used' => round($total - $free, 1), 'total' => round($total, 1), 'percent' => round((($total - $free) / $total) * 100)];
            }
        }

        // Uptime
        $lastBoot = shell_exec('wmic os get lastbootuptime /value');
        if (preg_match('/LastBootUpTime=(\d+)/', $lastBoot, $matches)) {
            $bootTimeStr = $matches[1];
            $bootYear = substr($bootTimeStr, 0, 4);
            $bootMonth = substr($bootTimeStr, 4, 2);
            $bootDay = substr($bootTimeStr, 6, 2);
            $bootHour = substr($bootTimeStr, 8, 2);
            $bootMin = substr($bootTimeStr, 10, 2);
            $bootSec = substr($bootTimeStr, 12, 2);
            $bootTime = strtotime("$bootYear-$bootMonth-$bootDay $bootHour:$bootMin:$bootSec");
            $metrics['uptime'] = floor((time() - $bootTime) / 86400); // Days
        }

        // Processes
        $procCount = shell_exec('tasklist | find /c /v ""');
        $metrics['processes'] = (int)trim($procCount) - 3; // Subtract header lines
        if ($metrics['processes'] <= 0) $metrics['processes'] = (int)shell_exec('powershell -NoProfile -Command "(Get-Process).Count"');

    } else {
        // --- Linux Metrics ---
        
        // CPU Load
        $load = sys_getloadavg();
        $metrics['cpu'] = round($load[0] * 10, 1); // 1 min avg scaled

        // Memory
        $free = shell_exec('free -m');
        $lines = explode("\n", trim($free));
        $memData = preg_split('/\s+/', $lines[1]);
        $total = $memData[1] / 1024;
        $used = $memData[2] / 1024;
        $metrics['memory'] = [
            'used' => round($used, 1),
            'total' => round($total, 1),
            'percent' => round(($used / $total) * 100)
        ];

        // Disk
        $df = shell_exec('df -h /');
        $lines = explode("\n", trim($df));
        $diskData = preg_split('/\s+/', $lines[1]);
        $metrics['disk'] = [
            'used' => (float)$diskData[2],
            'total' => (float)$diskData[1],
            'percent' => (int)$diskData[4]
        ];

        // Uptime
        $uptime = shell_exec('uptime -p');
        if (preg_match('/up (\d+) days/', $uptime, $matches)) {
            $metrics['uptime'] = (int)$matches[1];
        } else {
            $metrics['uptime'] = 0;
        }

        // Processes
        $procCount = shell_exec('ps aux | wc -l');
        $metrics['processes'] = (int)trim($procCount) - 1;
    }

    // --- Services Status ---
    $servicesToCheck = [
        ['name' => 'Apache', 'port' => 80],
        ['name' => 'MySQL', 'port' => 3306],
        ['name' => 'SSH', 'port' => 22],
        ['name' => 'Redis', 'port' => 6379]
    ];
    $metrics['services'] = [];
    foreach ($servicesToCheck as $s) {
        $connection = @fsockopen('127.0.0.1', $s['port'], $errno, $errstr, 0.05);
        $metrics['services'][] = [
            'name' => $s['name'],
            'status' => $connection ? 'online' : 'offline'
        ];
        if ($connection) fclose($connection);
    }

    return $metrics;
}

try {
    echo json_encode(getSystemMetrics());
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
