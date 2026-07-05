<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class ImageUploadHelper
{
    /**
     * Handle the image upload and return the file path.
     *
     * @param  UploadedFile  $image
     * @param  string  $directory
     * @return string|null
     */
    public static function fileUpload(UploadedFile $file, $directory)
    {
        $extension = $file->getClientOriginalExtension();
        $fileName = time() . '_' . \Illuminate\Support\Str::uuid() . ($extension ? '.' . $extension : '');
        $destDir = public_path(rtrim($directory, '/') . '/');

        if (! is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $file->move($destDir, $fileName);

        return rtrim($directory, '/') . '/' . $fileName;
    }

   public static function formatPhone($phone, )
    {
         $formattedPhone = substr($phone, 0, 4) . '-' . substr($phone, 4,9);
         return $formattedPhone;
    }
}
