<?php

namespace App\Services\Image;

use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Exception;

class ImageManipulationService
{
    public function createPlaceholderWithText(string $sourcePath, string $destPath, string $text): void
    {
        try {
            $img = Image::make($sourcePath);
            
            // Add dark blur overlay
            $img->blur(20);
            $img->brightness(-30);
            
            // Add prominent text
            $img->text($text, $img->width() / 2, $img->height() / 2, function($font) {
                $font->file(5); // Internal GD font
                $font->size(40);
                $font->color('#ffffff');
                $font->align('center');
                $font->valign('middle');
            });
            
            $img->save($destPath);
        } catch (Exception $e) {
            \Illuminate\Support\Facades\Log::error("Placeholder creation failed: " . $e->getMessage());
        }
    }

    public function applyLogo(string $imagePath, ?string $logoPath = null, string $position = 'bottom-right'): string
    {
        if (!$logoPath || !file_exists($logoPath)) {
            return $imagePath; // No logo to apply
        }

        try {
            $img = Image::make($imagePath);
            $logo = Image::make($logoPath);

            // Resize logo to be 20% of the image width, maintaining aspect ratio
            $logoWidth = $img->width() * 0.20;
            $logo->resize($logoWidth, null, function ($constraint) {
                $constraint->aspectRatio();
            });

            // Insert logo
            $img->insert($logo, $position, 20, 20); // 20px padding

            $img->save($imagePath); // Overwrite or save as new? For now overwrite.

            return $imagePath;
        } catch (Exception $e) {
            // Log error?
            throw new Exception("Image manipulation failed: " . $e->getMessage());
        }
    }
}
