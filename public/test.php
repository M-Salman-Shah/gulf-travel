<?php
switch (4) {
    case 1 :
    case 2 :
    case 3 || 89 || 4 :
        echo " Type One ";
//        break;
    case 4 :
    case 5 :
        echo " Type Two ";
//        break;
    case 6 :
    case 7 :
    case 8 :
        echo " Type Three ";
//        break;
    default;
        echo "unknown";
}

function showfile()
{

    $filePath = public_path("uploads/files/text.php");

    // Check if the file exists
    if (file_exists($filePath)) {
        // Read the file content
        $content = file_get_contents($filePath);
        echo "File Content: " . $content;
    } else {
        echo "File not found.";
    }
}

showfile();
