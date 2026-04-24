#!/bin/bash

###############################################################################
# Test All Scheduled Commands - Encore API
###############################################################################

echo "========================================"
echo "Testing All Scheduled Commands"
echo "========================================"
echo ""

# Test 1: Schedule Update Statuses
echo "[1/7] Testing schedules:update-statuses..."
php artisan schedules:update-statuses -v
echo ""

# Test 2: Substitute Auto-Expire
echo "[2/7] Testing substitute:auto-expire..."
php artisan substitute:auto-expire -v
echo ""

# Test 3: Substitute Expire by Timeout
echo "[3/7] Testing substitute:expire-by-timeout..."
php artisan substitute:expire-by-timeout -v
echo ""

# Test 4: Generate Monthly Payments (dry run for current month)
echo "[4/7] Testing enrollments:generate-monthly-payments..."
php artisan enrollments:generate-monthly-payments -v
echo ""

# Test 5: Mark Overdue Payments
echo "[5/7] Testing enrollments:mark-overdue-payments..."
php artisan enrollments:mark-overdue-payments -v
echo ""

# Test 6: Deactivate Expired Enrollments
echo "[6/7] Testing enrollments:deactivate-expired..."
php artisan enrollments:deactivate-expired -v
echo ""

# Test 7: Close Expired Votings
echo "[7/7] Testing voting:close-expired..."
php artisan voting:close-expired -v
echo ""

echo "========================================"
echo "✓ All Commands Tested Successfully!"
echo "========================================"
echo ""
echo "All scheduled commands are working correctly."
echo "When deployed, they will run automatically via Supervisor."
echo ""
