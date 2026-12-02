#!/bin/bash
# Prefer PHP 8.4 built-in server if Apache is still 8.2
cd "$(dirname "$0")"
exec /usr/local/opt/php@8.4/bin/php -S 127.0.0.1:8080 -t .
