<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

// Script to add unified copyright button to course modules that are missing it

chdir(dirname(__FILE__) . '/..'); // Change to Edu directory

// List of courses missing the copyright button (from our previous analysis)
$coursesWithoutCopyright = ['mybackhurts', 'rrr', 'testnewname'];

// Copyright button HTML (matching the design from the Sepsis course)
$copyrightButtonHtml = "\n    <!-- Copyright/X Profile Button -->\n    <a href=\"https://x.com/I_am_Doctor\" class=\"copyright-btn\" title=\"Follow on X\" target=\"_blank\">\n        <i class=\"fab fa-twitter\"></i>\n    </a>\n";

// CSS for the copyright button (matching the design from the Sepsis course)
$copyrightButtonCss = "\n        .copyright-btn {\n            position: fixed;\n            bottom: 140px;\n            right: 20px;\n            background-color: #000000;\n            color: white;\n            width: 50px;\n            height: 50px;\n            border-radius: 50%;\n            display: flex;\n            align-items: center;\n            justify-content: center;\n            font-size: 1.5rem;\n            text-decoration: none;\n            z-index: 1002;\n            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);\n            transition: all 0.3s ease;\n        }\n\n        .copyright-btn:hover {\n            background-color: #333333;\n            transform: scale(1.1);\n            box-shadow: 0 6px 16px rgba(0,0,0,0.3);\n        }";

// CSS link for Font Awesome (needed for the Twitter icon)
$fontAwesomeLink = "<link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css\">";

echo "Adding copyright button to " . count($coursesWithoutCopyright) . " courses...\n";

foreach ($coursesWithoutCopyright as $courseName) {
    $indexPath = "./courses/$courseName/index.php";
    
    echo "Processing $courseName... ";
    
    if (file_exists($indexPath)) {
        $content = file_get_contents($indexPath);
        
        // Check if the copyright button already exists (just to be safe)
        if (strpos($content, 'https://x.com/I_am_Doctor') !== false && strpos($content, 'copyright-btn') !== false) {
            echo "ALREADY HAS COPYRIGHT BUTTON\n";
            continue;
        }
        
        // Handle courses with inline styles (like mybackhurts)
        if (strpos($content, '</style>') !== false) {
            // Insert the CSS before the closing </style> tag
            $content = str_replace('</style>', $copyrightButtonCss . "\n    </style>", $content);
        } 
        // Handle courses with external CSS (like rrr and testnewname)
        else if (strpos($content, '<link rel="stylesheet"') !== false) {
            // Add Font Awesome link if not already present
            if (strpos($content, 'fontawesome') === false && strpos($content, 'font-awesome') === false) {
                // Find the last stylesheet link and add Font Awesome after it
                $pattern = '/(<link[^>]*stylesheet[^>]*>)/';
                if (preg_match_all($pattern, $content, $matches)) {
                    $lastLink = $matches[1][count($matches[1]) - 1];
                    $newLink = $lastLink . "\n    " . $fontAwesomeLink;
                    $content = str_replace($lastLink, $newLink, $content);
                }
            }
        } else {
            echo "ERROR: Could not find appropriate place to add styles\n";
            continue;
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