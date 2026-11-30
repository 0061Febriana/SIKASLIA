<?php
$file = __DIR__ . DIRECTORY_SEPARATOR . 'RANGKUMAN-SISTEM-SIKASLIA.docx';
if (file_exists($file)) {
    header('Content-Description: File Transfer');
    header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
    header('Content-Disposition: attachment; filename="RANGKUMAN-SISTEM-SIKASLIA.docx"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($file));
    readfile($file);
    exit;
} else {
    echo "File rangkuman tidak ditemukan.";
}
?>
