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
    public static function fileUpload(UploadedFile $file, $directory )
    {
            $fileName = time() . '.' . $file->getClientOriginalName();
            $file->move(public_path($directory), $fileName);
            $pathfile=$directory . $fileName;
            return $pathfile;
    }

   public static function formatPhone($phone, )
    {
         $formattedPhone = substr($phone, 0, 4) . '-' . substr($phone, 4,9);
         return $formattedPhone;
    }
}
