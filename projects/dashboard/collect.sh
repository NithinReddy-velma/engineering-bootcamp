#!/bin/bash

DATA_FILE="$HOME/engineering-bootcamp/projects/dashboard/data/metrics.csv"
INTERFACE="wlan0"

# Get timestamp
TIMESTAMP=$(date '+%Y-%m-%d %H:%M:%S')

# Get CPU usage
read -r cpu user nice system idle iowait irq softirq steal rest < /proc/stat

TOTAL1=$((user + nice + system + idle + iowait + irq + softirq + steal))
IDLE1=$((idle + iowait))

sleep 1

read -r cpu user nice system idle iowait irq softirq steal rest < /proc/stat

TOTAL2=$((user + nice + system + idle + iowait + irq + softirq + steal))
IDLE2=$((idle + iowait))

TOTAL_DIFF=$((TOTAL2 - TOTAL1))
IDLE_DIFF=$((IDLE2 - IDLE1))

if [ "$TOTAL_DIFF" -gt 0 ]; then
    CPU_USAGE=$(awk -v total="$TOTAL_DIFF" -v idle="$IDLE_DIFF" 'BEGIN {printf "%.1f", (total-idle)*100/total}')
else
    CPU_USAGE=0
fi

# Get RAM information in MB
read -r RAM_TOTAL RAM_USED < <(free -m | awk '/^Mem:/ {print $2, $3}')

# Get CPU temperature in Celsius
CPU_TEMP=$(awk '{printf "%.1f", $1/1000}' /sys/class/thermal/thermal_zone0/temp)

# Get disk usage percentage
DISK_USAGE=$(df -P / | awk 'NR==2 {gsub("%","",$5); print $5}')

# Get network counters
RX_BYTES=$(cat "/sys/class/net/$INTERFACE/statistics/rx_bytes")
TX_BYTES=$(cat "/sys/class/net/$INTERFACE/statistics/tx_bytes")

# Save one row to CSV
echo "$TIMESTAMP,$CPU_USAGE,$RAM_USED,$RAM_TOTAL,$CPU_TEMP,$DISK_USAGE,$RX_BYTES,$TX_BYTES" >> "$DATA_FILE"

echo "Monitoring data collected successfully!"
echo "CPU: $CPU_USAGE%"
echo "RAM: $RAM_USED / $RAM_TOTAL MB"
echo "Temperature: $CPU_TEMP C"
echo "Disk: $DISK_USAGE%"
echo "RX: $RX_BYTES bytes | TX: $TX_BYTES bytes"
