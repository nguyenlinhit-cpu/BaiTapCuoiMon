<?php
require_once __DIR__ . '/../Admin/PhienAdmin.php';

$gocWebsite = explode('/ckfinder/', $_SERVER['SCRIPT_NAME'] ?? '', 2)[0];

return [
    'authentication' => static function (): bool {
        if (session_status() === PHP_SESSION_ACTIVE && session_name() !== 'SachOnlineAdmin') {
            return false;
        }
        batDauPhienAdmin();
        $quanTri = isset($_SESSION['admin']['maad']);
        session_write_close();
        return $quanTri;
    },
    'licenseName' => getenv('CKFINDER_LICENSE_NAME') ?: '',
    'licenseKey' => getenv('CKFINDER_LICENSE_KEY') ?: '',
    'csrfProtection' => true,
    'checkDoubleExtension' => true,
    'secureImageUploads' => true,
    'disallowUnsafeCharacters' => true,
    'defaultResourceTypes' => 'Images',
    'backends' => [[
        'name' => 'default',
        'adapter' => 'local',
        'root' => __DIR__ . '/../Uploads',
        'baseUrl' => $gocWebsite . '/Uploads/',
    ]],
    'resourceTypes' => [[
        'name' => 'Images',
        'directory' => 'Buoi5',
        'backend' => 'default',
        'maxSize' => '5M',
        'allowedExtensions' => 'jpg,jpeg,png,gif,webp',
    ]],
    'accessControl' => [[
        'role' => '*',
        'resourceType' => 'Images',
        'folder' => '/',
        'FOLDER_VIEW' => true,
        'FOLDER_CREATE' => false,
        'FOLDER_RENAME' => false,
        'FOLDER_DELETE' => false,
        'FILE_VIEW' => true,
        'FILE_UPLOAD' => true,
        'FILE_RENAME' => false,
        'FILE_DELETE' => false,
    ]],
];
