<?php
declare(strict_types = 1);

/**
 * File helper.php
 *
 * @package   App\Helpers
 *
 * @author    Faisal Shah <faisalshah@4techbase.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Store file in year/month sub folders.
 *
 * @param \Illuminate\Http\UploadedFile $file
 * @param string|null                   $oldFilePath
 *
 * @return string Path relative to the disk root
 */
function uploadFile(UploadedFile $file, string $oldFilePath = null): string
{
    if ($oldFilePath && Storage::disk(DISK)->exists($oldFilePath)) {
        Storage::disk(DISK)->delete($oldFilePath);
    }
    $year  = date('Y');
    $month = date('m');
    $week  = 'week-' . date('W');

    $path     = BASE_FOLDER . '/' . $year . '/' . $month . '/' . $week;
    $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

    return $file->storeAs($path, $filename, DISK);
}

/**
 * Function deleteFile
 *
 * @param string|null $filePath
 */
function deleteFile(?string $filePath): void
{
    if ($filePath && Storage::disk(DISK)->exists($filePath)) {
        Storage::disk(DISK)->delete($filePath);
    }
}
