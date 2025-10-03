<?php
if (isset($_FILES['upload'])) {
    $file = $_FILES['upload'];
    $uploadDir = __DIR__ . "/uploads/"; // absolute path server e
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $fileName = time() . "_" . basename($file['name']);
    $targetFile = $uploadDir . $fileName;

    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
        $funcNum = $_GET['CKEditorFuncNum'];

        // absolute URL generate
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
        $domain = $_SERVER['HTTP_HOST'];
        $path = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        $url = $protocol . $domain . $path . "/uploads/" . $fileName;

        echo "<script>window.parent.CKEDITOR.tools.callFunction($funcNum, '$url', '');</script>";
    }
}
?>
