<?php
$hostname = gethostname();
$ipAddress = trim(shell_exec('hostname -I'));
$uptime = shell_exec('uptime -p');
$memory = explode(' ', trim(shell_exec("free -m | awk '/^Mem:/ {print $2, $3, $7}'")));
$totalRam = $memory[0];
$usedRam = $memory[1];
$availableRam = $memory[2];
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

	<p>Operating System: Raspberry Pi OS</p>
    </section>

    <section>
        <h2>Network Information</h2>
        <p>Network Interface: wlan0</p>
        <p>IP Address: <?php echo htmlspecialchars($ipAddress); ?></p>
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
