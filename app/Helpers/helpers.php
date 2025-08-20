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
use Illuminate\Support\Str;

/**
 * Store file in year/month sub folders.
 *
 * @param \Illuminate\Http\UploadedFile $file
 * @param string                        $baseFolder
 * @param string                        $disk
 *
 * @return string Path relative to the disk root
 */
function uploadFile(UploadedFile $file, string $baseFolder = 'uploads', string $disk = 'public'): string
{
    if (! $file) {
        return '';
    }
    $path     = $baseFolder . '/' . date('Y') . '/' . date('m');
    $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

    return $file->storeAs($path, $filename, $disk);
}

