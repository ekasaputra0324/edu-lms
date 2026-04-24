#!/bin/bash

###############################################################################
# Encore API - Production Setup Script
# This script sets up all required services to run forever
###############################################################################

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Auto-detect project path
SCRIPT_DIR="$( cd "$( dirname "${BASH_SOURCE[0]}" )" && pwd )"
PROJECT_PATH="$( cd "$SCRIPT_DIR/.." && pwd )"
SUPERVISOR_CONF_PATH="/etc/supervisor/conf.d"

echo -e "${GREEN}========================================${NC}"
echo -e "${GREEN}Encore API - Production Setup${NC}"
echo -e "${GREEN}========================================${NC}"
echo ""
echo -e "${YELLOW}Detected Project Path: ${PROJECT_PATH}${NC}"
echo ""

# Check if running as root
if [ "$EUID" -ne 0 ]; then
    echo -e "${RED}Please run as root (use sudo)${NC}"
    exit 1
fi

echo -e "${YELLOW}[1/8] Checking dependencies...${NC}"
# Check if supervisor is installed
if ! command -v supervisorctl &> /dev/null; then
    echo "Installing Supervisor..."
    apt-get update
    apt-get install -y supervisor
else
    echo "✓ Supervisor already installed"
fi

echo ""
echo -e "${YELLOW}[2/8] Stopping existing services...${NC}"
supervisorctl stop encore-scheduler encore-queue:* encore-reverb 2>/dev/null || echo "Services not running yet (this is OK for first setup)"

echo ""
echo -e "${YELLOW}[3/8] Creating Supervisor configurations...${NC}"

# Create encore-scheduler.conf
cat > ${SUPERVISOR_CONF_PATH}/encore-scheduler.conf <<EOF
[program:encore-scheduler]
process_name=%(program_name)s
command=/usr/bin/php ${PROJECT_PATH}/artisan schedule:work
autostart=true
autorestart=true
user=www-data
redirect_stderr=true
stdout_logfile=/var/log/supervisor/encore-scheduler.log
stopwaitsecs=3600
EOF
echo "✓ Created encore-scheduler.conf"

# Create encore-queue.conf
cat > ${SUPERVISOR_CONF_PATH}/encore-queue.conf <<EOF
[program:encore-queue]
process_name=%(program_name)s_%(process_num)02d
command=/usr/bin/php ${PROJECT_PATH}/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/log/supervisor/encore-queue.log
stopwaitsecs=3600
EOF
echo "✓ Created encore-queue.conf"

# Create encore-reverb.conf
cat > ${SUPERVISOR_CONF_PATH}/encore-reverb.conf <<EOF
[program:encore-reverb]
process_name=%(program_name)s
command=/usr/bin/php ${PROJECT_PATH}/artisan reverb:start --host=127.0.0.1 --port=8080
autostart=true
autorestart=true
user=www-data
redirect_stderr=true
stdout_logfile=/var/log/supervisor/encore-reverb.log
stopwaitsecs=10
EOF
echo "✓ Created encore-reverb.conf"

echo ""
echo -e "${YELLOW}[4/8] Creating log directory...${NC}"
mkdir -p /var/log/supervisor
chown -R www-data:www-data /var/log/supervisor
echo "✓ Log directory created"

echo ""
echo -e "${YELLOW}[5/8] Setting permissions...${NC}"
chown -R www-data:www-data ${PROJECT_PATH}/storage
chown -R www-data:www-data ${PROJECT_PATH}/bootstrap/cache
chmod -R 775 ${PROJECT_PATH}/storage
chmod -R 775 ${PROJECT_PATH}/bootstrap/cache
echo "✓ Permissions set"

echo ""
echo -e "${YELLOW}[6/8] Verifying PHP path...${NC}"
PHP_PATH=$(which php)
echo "PHP Path: ${PHP_PATH}"
${PHP_PATH} -v

echo ""
echo -e "${YELLOW}[7/8] Reloading Supervisor...${NC}"
supervisorctl reread
supervisorctl update
echo "✓ Supervisor reloaded"

echo ""
echo -e "${YELLOW}[8/8] Starting all services...${NC}"
supervisorctl start encore-scheduler
supervisorctl start encore-queue:*
supervisorctl start encore-reverb

sleep 3

echo ""
echo -e "${GREEN}========================================${NC}"
echo -e "${GREEN}Service Status:${NC}"
echo -e "${GREEN}========================================${NC}"
supervisorctl status encore-scheduler encore-queue:* encore-reverb

echo ""
echo -e "${GREEN}========================================${NC}"
echo -e "${GREEN}✓ Production setup complete!${NC}"
echo -e "${GREEN}========================================${NC}"
echo ""
echo -e "${YELLOW}Project Path: ${PROJECT_PATH}${NC}"
echo ""
echo -e "${YELLOW}Services running:${NC}"
echo "  ✓ Scheduler - Runs all cron tasks (monthly payments, expired schedules, etc.)"
echo "  ✓ Queue Worker - Processes background jobs (2 workers)"
echo "  ✓ Reverb - WebSocket server for realtime chat"
echo ""
echo -e "${YELLOW}Useful commands:${NC}"
echo "  • Check status: sudo supervisorctl status"
echo "  • Restart all: sudo supervisorctl restart encore-scheduler encore-queue:* encore-reverb"
echo "  • View logs: sudo tail -f /var/log/supervisor/encore-*.log"
echo "  • Stop all: sudo supervisorctl stop encore-scheduler encore-queue:* encore-reverb"
echo ""
echo -e "${YELLOW}Log files:${NC}"
echo "  • Scheduler: /var/log/supervisor/encore-scheduler.log"
echo "  • Queue: /var/log/supervisor/encore-queue.log"
echo "  • Reverb: /var/log/supervisor/encore-reverb.log"
echo ""
echo -e "${GREEN}All services will run forever and auto-restart on failure!${NC}"
echo ""
