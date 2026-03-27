<?php
$url = 'http://www.fpdf.org/en/dl.php?v=186&f=zip';
$zipFile = 'fpdf.zip';
$extractPath = 'app/Libraries/fpdf_full';

echo "Downloading FPDF...\n";
copy($url, $zipFile);

if (!file_exists($zipFile)) {
    die("Error: Could not download zip file.\n");
}

$zip = new ZipArchive;
if ($zip->open($zipFile) === TRUE) {
    echo "Extracting FPDF...\n";
    $zip->extractTo($extractPath);
    $zip->close();
    echo "Done extraction.\n";
    
    // Move contents to app/Libraries/font etc.
    if (!file_exists('app/Libraries/font')) {
        mkdir('app/Libraries/font', 0755, true);
    }
    
    $fontDir = $extractPath . '/fpdf186/font';
    if (file_exists($fontDir)) {
        echo "Copying fonts...\n";
        foreach (glob($fontDir . '/*') as $file) {
            copy($file, 'app/Libraries/font/' . basename($file));
        }
    }
    
    // Copy main fpdf.php just in case
    copy($extractPath . '/fpdf186/fpdf.php', 'app/Libraries/fpdf.php');
    
    echo "FPDF setup completed successfully.\n";
} else {
    echo "Error: Could not unzip file.\n";
}
unlink($zipFile);
