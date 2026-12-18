#!/bin/bash

echo "=========================="
echo " RASPBERRY PI SYSTEM INFO "
echo "=========================="

echo "Hostname:"
hostname

echo "Current user:"
whoami

echo "Current date:"
date

echo "System uptime:"
uptime

echo "Disk usage:"
df -h /

echo "Memory usage:"
free -h

echo "=========================="
echo " SYSTEM CHECK COMPLETE "
echo "=========================="
