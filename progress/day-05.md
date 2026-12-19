# Day 5 – Raspberry Pi System & Network Monitoring Dashboard

## Completed

### PHP and Apache
- Integrated PHP with Apache.
- Created a dynamic PHP dashboard.
- Learned PHP variables, functions, arrays and shell command execution.
- Practised PHP debugging using syntax checks and Apache error logs.

### System Monitoring
- Retrieved Raspberry Pi hostname.
- Displayed system uptime.
- Monitored total, used and available RAM.
- Retrieved CPU core count.
- Retrieved CPU temperature.
- Calculated CPU usage using `/proc/stat`.
- Monitored disk capacity and usage using `df`.

### Network Monitoring
- Retrieved network interface information.
- Displayed Raspberry Pi IP address.
- Read RX and TX byte counters from Linux sysfs.
- Calculated download and upload speeds.
- Tested network traffic using ping.
- Verified connectivity with zero packet loss.

### Linux Concepts Practised
- `/proc/stat`
- `/sys/class/thermal/`
- `/sys/class/net/`
- `free -h`
- `df -h`
- `ip -s link`
- `ping`
- PHP `shell_exec()`
- PHP `file_get_contents()`

## Project Structure

```text
projects/dashboard/
├── index.html
├── index.php
└── style.css
```

## Result

Successfully deployed a Raspberry Pi system and network monitoring dashboard using Apache, PHP, HTML and CSS.

## Next Steps
- Add visual CPU, RAM and disk usage indicators.
- Implement automatic dashboard refresh.
- Improve dashboard design.
- Continue developing the monitoring application.
