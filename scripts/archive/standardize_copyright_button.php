<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

// Script to standardize copyright button across all course modules to match the "Made by AAliMD" design

chdir(dirname(__FILE__) . '/..'); // Change to Edu directory

// Get all course directories
$courses = array_filter(glob('./courses/*'), 'is_dir');

echo "Standardizing copyright button in " . count($courses) . " courses...\n";

// Standardized copyright button HTML
$copyrightButtonHtml = "\n    <!-- Copyright/X Profile Button -->\n    <div id=\"author-box\" class=\"author-box\">\n        <a href=\"https://x.com/I_am_Doctor\" target=\"_blank\">Made by AAliMD 🇸🇦</a>\n        <button onclick=\"closeAuthorBox()\" class=\"author-close-btn\">&times;</button>\n    </div>\n";

// Standardized CSS for the author box
$authorBoxCss = "\n        /* Author Credit Box */\n        .author-box {\n            position: fixed;\n            bottom: 20px;\n            left: 20px;\n            background-color: white;\n            color: var(--dark);\n            padding: 10px 15px;\n            border-radius: 8px;\n            box-shadow: 0 4px 12px rgba(0,0,0,0.15);\n            z-index: 1002;\n            font-size: 0.9rem;\n            display: flex;\n            align-items: center;\n        }\n        .author-box a {\n            color: var(--primary);\n            text-decoration: none;\n            font-weight: 600;\n        }\n        .author-close-btn {\n            background: none;\n            border: none;\n            font-size: 1.2rem;\n            color: #9ca3af;\n            cursor: pointer;\n            margin-left: 10px;\n            padding: 0;\n            line-height: 1;\n        }\n        .author-close-btn:hover {\n             color: #ef4444 !important;\n        }";

// JavaScript function for closing the author box
$closeAuthorBoxFunction = "\n        // Close author box\n        function closeAuthorBox() {\n            const box = document.getElementById('author-box');\n            if (box) {\n                box.style.display = 'none';\n            }\n        }";

foreach ($courses as $coursePath) {
    $courseName = basename($coursePath);
    $indexPath = "$coursePath/index.php";
    
    echo "Processing $courseName... ";
    
    if (file_exists($indexPath)) {
        $content = file_get_contents($indexPath);
        
        // Check if it already has the author-box with correct styling
        if (strpos($content, 'author-box') !== false && 
            strpos($content, 'Made by AAliMD') !== false &&
            strpos($content, '.author-box {') !== false &&
            strpos($content, 'function closeAuthorBox()') !== false) {
            echo "ALREADY HAS COMPLETE STANDARDIZED COPYRIGHT BUTTON\n";
            continue;
        }
        
        // Remove any existing copyright button implementations
        $content = preg_replace('/\s*<!-- Copyright\/X Profile Button -->.*?<\/div>\s*/s', '', $content);
        $content = preg_replace('/\s*<div id="author-box".*?<\/div>\s*/s', '', $content);
        $content = preg_replace('/\s*<a href="https:\/\/x\.com\/I_am_Doctor".*?<\/a>\s*/s', '', $content);
        
        // Remove any existing author-box CSS
        $content = preg_replace('/\s*\/\* Author Credit Box \*\/\s*.author-box\s*{[^}]*}[^}]*}\s*/s', '', $content);
        
        // Remove any existing closeAuthorBox function
        $content = preg_replace('/\s*\/\/ Close author box\s*function closeAuthorBox\([^}]*}\s*/s', '', $content);
        
        // Add the CSS for the author box if there's a style section
        if (strpos($content, '</style>') !== false) {
            // Insert the CSS before the closing </style> tag
            $content = str_replace('</style>', $authorBoxCss . "\n    </style>", $content);
        }
        
        // Add the closeAuthorBox function if it doesn't exist
        if (strpos($content, '</script>') !== false) {
            // Check if function already exists
            if (strpos($content, 'closeAuthorBox') === false) {
                $content = str_replace('</script>', $closeAuthorBoxFunction . "\n    </script>", $content);
            }
        }
        
        // Add the copyright button before the closing </body> tag
        if (strpos($content, '</body>') !== false) {
            // Insert the copyright button before the closing </body> tag
            $content = str_replace('</body>', $copyrightButtonHtml . "\n</body>", $content);
        } else {
            echo "ERROR: Could not find </body> tag\n";
            continue;
        }
        
        // Save the updated content
        if (file_put_contents($indexPath, $content)) {
            echo "SUCCESS\n";
        } else {
            echo "ERROR: Failed to save file\n";
        }
    } else {
        echo "ERROR: index.php not found\n";
    }
}

echo "\nDone!\n";
?>