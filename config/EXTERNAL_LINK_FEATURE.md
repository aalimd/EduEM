# External Link Feature for File Management

## Overview
This feature allows instructors to add files to courses using external links (Google Drive, OneDrive, Dropbox, or any HTTPS URL) instead of uploading files directly to the server. This helps save hosting space while maintaining full functionality.

## Database Migration

**IMPORTANT:** Before using this feature, you must run the database migration.

### Steps to Apply Migration:

1. **Access phpMyAdmin** on your Hostinger hosting panel
2. **Select your database** (usually named something like `yourusername_edu_platform`)
3. **Click on the "SQL" tab**
4. **Copy and paste** the contents of `config/add_external_link_support.sql`
5. **Click "Go"** to execute the migration

The migration will:
- Add `file_type` column (to distinguish uploaded vs external files)
- Add `external_url` column (to store the external link)
- Add an index for better performance
- Set all existing files to 'uploaded' type (backward compatible)

## How to Use

### For Instructors:

1. **Navigate to File Management** (`/uploads/manage.php`)
2. **Select your course** from the dropdown
3. **Choose upload method:**
   - **Upload File**: Traditional file upload (existing functionality)
   - **External Link**: Add a link to an external file
4. **If adding external link:**
   - Enter a **File Name** (what students will see)
   - Enter the **External URL** (Google Drive, OneDrive, Dropbox, or any HTTPS link)
   - Click "Add External Link"

### Important Notes for External Links:

#### Google Drive:
- Right-click your file → "Get link" → Set to "Anyone with the link can view"
- The system will automatically convert view links to download links when possible
- Example: `https://drive.google.com/file/d/FILE_ID/view`

#### OneDrive:
- Right-click your file → "Share" → Set to "Anyone with the link can view"
- Example: `https://onedrive.live.com/...` or `https://1drv.ms/...`

#### Dropbox:
- Right-click your file → "Share" → Set to "Anyone with the link can view"
- Example: `https://www.dropbox.com/...`

#### General URLs:
- Any HTTPS URL is supported
- Make sure the link is publicly accessible (or accessible to your students)

## Features

✅ **Backward Compatible**: All existing uploaded files continue to work  
✅ **Secure**: Only HTTPS URLs are allowed  
✅ **Access Control**: External links respect the same course access permissions  
✅ **Visual Indicators**: External links are clearly marked with a green badge  
✅ **No Hosting Space Used**: External files don't consume your hosting storage  

## For Students:

- External links appear in the course materials list with a green "External Link" badge
- Clicking on an external link opens it in a new tab
- All access controls still apply (must be enrolled in the course)

## Troubleshooting

### Link Not Working?
- Make sure the sharing settings are set to "Anyone with the link can view"
- Verify the URL is correct and starts with `https://`
- Check that the file hasn't been deleted or moved

### Migration Errors?
- Make sure you're running the SQL in the correct database
- Check that the `course_files` table exists
- If columns already exist, you may need to modify the SQL to use `ALTER TABLE ... ADD COLUMN IF NOT EXISTS` (MySQL 5.7+)

## Technical Details

- **Database Columns Added:**
  - `file_type`: ENUM('uploaded', 'external_link') DEFAULT 'uploaded'
  - `external_url`: VARCHAR(1000) NULL

- **Files Modified:**
  - `uploads/manage.php`: Added external link upload form
  - `uploads/download.php`: Added redirect logic for external links
  - `uploads/browse.php`: Updated to show external links from database
  - `includes/validation.php`: Added URL validation functions

- **Security:**
  - Only HTTPS URLs accepted
  - URL validation prevents malicious links
  - Same access control as uploaded files

## Support

If you encounter any issues, check:
1. Database migration was applied successfully
2. File permissions are correct
3. URLs are properly formatted and accessible

