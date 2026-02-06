#!/bin/bash
# Quick Migration Script
# This script applies the audit fixes to your database

echo "=========================================="
echo "Database Migration Script"
echo "=========================================="
echo ""

# Database credentials
DB_NAME="edu_platform_local"
DB_USER="root"
DB_PASS=""

# Path to artifacts
ARTIFACT_DIR="/Users/aalimd/.gemini/antigravity/brain/7ceee572-3e96-4ab3-a1ee-1564b263234f"

echo "This script will apply the following migrations:"
echo "1. Foreign key constraints for mentor_assignments"
echo "2. Composite indexes for performance"
echo ""
echo "⚠️  IMPORTANT: This will modify your database!"
echo ""
read -p "Do you want to proceed? (yes/no): " confirm

if [ "$confirm" != "yes" ]; then
    echo "Migration cancelled."
    exit 0
fi

echo ""
echo "--- Step 1: Adding Foreign Keys ---"
/Applications/XAMPP/xamppfiles/bin/mysql -u $DB_USER $DB_NAME < "$ARTIFACT_DIR/add_mentor_foreign_keys.sql"

if [ $? -eq 0 ]; then
    echo "✓ Foreign keys added successfully"
else
    echo "✗ Error adding foreign keys"
    exit 1
fi

echo ""
echo "--- Step 2: Adding Composite Indexes ---"
/Applications/XAMPP/xamppfiles/bin/mysql -u $DB_USER $DB_NAME < "$ARTIFACT_DIR/add_composite_indexes.sql"

if [ $? -eq 0 ]; then
    echo "✓ Composite indexes added successfully"
else
    echo "✗ Error adding indexes"
    exit 1
fi

echo ""
echo "=========================================="
echo "Migration Complete!"
echo "=========================================="
echo ""
echo "Next steps:"
echo "1. Run health check: /Applications/XAMPP/xamppfiles/bin/php scripts/db_health_check.php"
echo "2. Test your application"
echo "3. Monitor performance improvements"
echo ""
