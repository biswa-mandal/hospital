<?php
if (!defined('ADMIN_PORTAL') && !defined('DOCTOR_PORTAL')) exit;

function field($key, $limit = 100, $required = true)
{
    $value = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
    if (($required && $value === '') || mb_strlen($value) > $limit) {
        throw new InvalidArgumentException('Check the ' . str_replace('_', ' ', $key) . ' field.');
    }
    return $value;
}

// Decode and save a fresh image. Never use the uploaded filename.
function savePhoto($previous)
{
    $file = $_FILES['photo'] ?? null;
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return $previous;
    }
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name']) || $file['size'] > 2097152) {
        throw new InvalidArgumentException('Choose an image up to 2 MB.');
    }
    $size = @getimagesize($file['tmp_name']);
    if (!$size || $size[0] * $size[1] > 8000000 || !in_array($size[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP])) {
        throw new InvalidArgumentException('Use a JPEG, PNG or WebP image up to 8 megapixels.');
    }
    $image = @imagecreatefromstring(file_get_contents($file['tmp_name']));
    $name = 'photo-' . bin2hex(random_bytes(16)) . '.png';
    if (!$image) {
        throw new InvalidArgumentException('The image could not be opened.');
    }
    imagesavealpha($image, true);
    if (!@imagepng($image, '../assets/' . $name)) {
        throw new InvalidArgumentException('The image could not be saved.');
    }
    return $name;
}

function doctorFields($doctor)
{
    $department = oneRow("SELECT * FROM departments WHERE id = ?", [field('department')]);
    if (!$department || (!$department['is_active'] && $department['name'] !== ($doctor['specialization'] ?? ''))) {
        throw new InvalidArgumentException('Choose an active department.');
    }

    $experience = field('experience');
    $fees = field('fees');
    if (!ctype_digit($experience) || $experience > 100 || !preg_match('/^[0-9]{1,8}(\.[0-9]{1,2})?$/D', $fees)) {
        throw new InvalidArgumentException('Check the consultation fee and years of experience.');
    }
    return [
        field('name'), $department['name'], field('qualification'),
        $experience, $fees, field('availability'),
        savePhoto($doctor['image'] ?? 'doctor-placeholder.svg')
    ];
}
