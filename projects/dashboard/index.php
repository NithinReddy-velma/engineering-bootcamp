<?php
$hostname = gethostname();
$ipAddress = trim(shell_exec('hostname -I'));
$uptime = shell_exec('uptime -p');
$memory = explode(' ', trim(shell_exec("free -m | awk '/^Mem:/ {print $2, $3, $7}'")));
$totalRam = $memory[0];
$usedRam = $memory[1];
$availableRam = $memory[2];
$ramUsage = round(($usedRam / $totalRam) * 100, 1);
$cpuCores = trim(shell_exec('nproc'));
$cpuTemp = trim(shell_exec('cat /sys/class/thermal/thermal_zone0/temp'));
$cpuTemp = round($cpuTemp / 1000, 1);
$disk = explode(' ', trim(shell_exec("df -BM / | awk 'NR==2 {print $2, $3, $4, $5}'")));

$diskTotal = $disk[0];
$diskUsed = $disk[1];
$diskAvailable = $disk[2];
$diskUsage = $disk[3];
$diskUsagePercent = (float) str_replace('%', '', $diskUsage);

function getCpuUsage() {
    $readCpu = function () {
        $stat = file_get_contents('/proc/stat');
        $line = strtok($stat, "\n");
        $values = preg_split('/\s+/', trim($line));

        array_shift($values);

        $values = array_map('intval', $values);

        $total = array_sum(array_slice($values, 0, 8));
        $idle = $values[3] + $values[4];

        return [$total, $idle];
    };

    [$total1, $idle1] = $readCpu();

    usleep(500000);

    [$total2, $idle2] = $readCpu();

    $totalDifference = $total2 - $total1;
    $idleDifference = $idle2 - $idle1;

    if ($totalDifference <= 0) {
        return 0;
    }

    return round(
        (($totalDifference - $idleDifference) / $totalDifference) * 100,
        1
    );
}

$cpuUsage = getCpuUsage();

function getNetworkSpeed($interface) {
    $rxPath = "/sys/class/net/$interface/statistics/rx_bytes";
    $txPath = "/sys/class/net/$interface/statistics/tx_bytes";

    $rx1 = (int) file_get_contents($rxPath);
    $tx1 = (int) file_get_contents($txPath);

    usleep(1000000);

    $rx2 = (int) file_get_contents($rxPath);
    $tx2 = (int) file_get_contents($txPath);

    $download = round(($rx2 - $rx1) / 1024, 2);
    $upload = round(($tx2 - $tx1) / 1024, 2);

    return [$download, $upload];
}

[$downloadSpeed, $uploadSpeed] = getNetworkSpeed('wlan0');

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Raspberry Pi Monitor</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Raspberry Pi Monitor</h1>
    <p>System and Network Monitoring Dashboard</p>
</header>

<main>

    <section>
        <h2>System Information</h2>
        <p>Hostname: <?php echo htmlspecialchars($hostname); ?></p>
	<p>System Uptime: <?php echo htmlspecialchars(trim($uptime)); ?></p>
        <p>Total RAM: <?php echo $totalRam; ?> MB</p>
	<p>Used RAM: <?php echo $usedRam; ?> MB</p>
	<p>Available RAM: <?php echo $availableRam; ?> MB</p>
	<p>CPU Cores: <?php echo htmlspecialchars($cpuCores); ?></p>
	<p>CPU Temperature: <?php echo htmlspecialchars($cpuTemp); ?> °C</p>
	<p>Operating System: Raspberry Pi OS</p>
	
	
	<p>Total Disk: <?php echo htmlspecialchars($diskTotal); ?></p>
	<p>Used Disk: <?php echo htmlspecialchars($diskUsed); ?></p>
	<p>Available Disk: <?php echo htmlspecialchars($diskAvailable); ?></p>
	
    	
	<div class="metric">
    <div class="metric-heading">
        <span>CPU Usage</span>
        <span><?php echo $cpuUsage; ?>%</span>
    </div>
    <div class="progress">
        <div class="progress-fill cpu-fill"
             style="width: <?php echo max(0, min(100, $cpuUsage)); ?>%">
        </div>
    </div>
</div>

<div class="metric">
    <div class="metric-heading">
        <span>RAM Usage</span>
        <span><?php echo $ramUsage; ?>%</span>
    </div>
    <div class="progress">
        <div class="progress-fill ram-fill"
             style="width: <?php echo max(0, min(100, $ramUsage)); ?>%">
        </div>
    </div>
</div>

<div class="metric">
    <div class="metric-heading">
        <span>Disk Usage</span>
        <span><?php echo $diskUsagePercent; ?>%</span>
    </div>
    <div class="progress">
        <div class="progress-fill disk-fill"
             style="width: <?php echo max(0, min(100, $diskUsagePercent)); ?>%">
        </div>
    </div>
</div>

	</section>

    <section>
        <h2>Network Information</h2>
        <p>Network Interface: wlan0</p>
        <p>IP Address: <?php echo htmlspecialchars($ipAddress); ?></p>
	<p>Download Speed: <?php echo $downloadSpeed; ?> KiB/s</p>
	<p>Upload Speed: <?php echo $uploadSpeed; ?> KiB/s</p>    
</section>

    <section>
        <h2>Project Status</h2>
        <p>PHP integration successful!</p>
    </section>

</main>

<footer>
    <p>Raspberry Pi Engineering Project</p>
</footer>

</body>
</html>
