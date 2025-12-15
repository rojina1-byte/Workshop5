<?php

function formatName($name) {
    return ucwords(trim($name));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanSkills($string) {
    $skills = explode(",", $string);
    return array_map("trim", $skills);
}

function saveStudent($name, $email, $skillsArray) {
    $data = $name . "|" . $email . "|" . implode(",", $skillsArray) . PHP_EOL;
    file_put_contents("students.txt", $data, FILE_APPEND);
}

function uploadPortfolioFile($file) {
    if ($file['error'] !== 0) {
        throw new Exception("File upload error");
    }

    $allowedTypes = ['pdf', 'jpg', 'png'];
    $maxSize = 2 * 1024 * 1024;

    $fileSize = $file['size'];
    $fileName = $file['name'];
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowedTypes)) {
        throw new Exception("Invalid file type");
    }

    if ($fileSize > $maxSize) {
        throw new Exception("File too large");
    }

    $newName = "portfolio_" . time() . "." . $ext;
    $uploadPath = "uploads/" . $newName;

    if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
        throw new Exception("Failed to upload file");
    }

    return $newName;
}
