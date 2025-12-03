<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class FileUploadService
{


public static function fileUpload($file, $path)
{
    if (!$file) return null;

    $directory = public_path($path);
    if (!File::exists($directory)) {
        File::makeDirectory($directory, 0755, true);
    }
    $name = uniqid() . '.' . $file->getClientOriginalExtension();
    $file->move($directory, $name);

    return $name;
}


    public static function pdfUpload($file, $path)
    {

        if (!$file) return null;
        $dir = public_path($path);
        if (!File::exists($dir)) File::makeDirectory($dir, 0755, true);
        $nums = array_filter(array_map(fn($f) => ctype_digit($n = pathinfo($f->getFilename(), PATHINFO_FILENAME)) ? (int)$n : null, File::files($dir)));
        $fileName = str_pad(($nums ? max($nums) : 0) + 1, 2, '0', STR_PAD_LEFT) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $fileName);
        return $fileName;
    }


    

    public static function deleteFile($imageUrl, $folderPath)
    {
        if (!$imageUrl || !$folderPath) return;
        $fileName = basename($imageUrl);
        $filePath = public_path($folderPath . $fileName);
        if (File::exists($filePath)) {
            File::delete($filePath);
        } else {
            Log::warning("File not found for deletion: $filePath");
        }
    }
}
