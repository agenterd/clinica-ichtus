<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

trait HandlesUploads
{
    protected function storeSiteImage(?UploadedFile $file, string $folder = 'uploads'): ?string
    {
        if (! $file) {
            return null;
        }

        $targetDir = dirname(base_path()).DIRECTORY_SEPARATOR.'assets'.DIRECTORY_SEPARATOR.'img'.DIRECTORY_SEPARATOR.$folder;
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $ext = $file->getClientOriginalExtension() ?: 'webp';
        $filename = $name.'-'.time().'.'.$ext;
        $file->move($targetDir, $filename);

        return 'assets/img/'.$folder.'/'.$filename;
    }
}
