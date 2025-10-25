<?php

use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use App\Models\Media;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

if (!function_exists('uploadImages')) {
    function uploadImages(
        array $images,
        string $directory = 'images',
        bool $resize = false,
        int $width = 150,
        int $height = 150,
        int $quality = 80
    ) {
        $paths = [];
        $manager = new ImageManager(['driver' => 'gd']);
        $storagePath = storage_path('app/public/' . trim($directory, '/'));

        if (!file_exists($storagePath)) {
            mkdir($storagePath, 0777, true);
        }

        foreach ($images as $key => $image) {
            if ($image instanceof UploadedFile) {
                try {
                    $img = $manager->make($image->getRealPath());

                    if ($resize) {
                        $img->resize($width, $height, function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        });
                    }

                    // Chuẩn hóa tên
                    $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
                    $slugName = Str::slug($originalName);
                    $extension = 'webp';

                    $finalSlug = $slugName;
                    $filename = "$finalSlug.$extension";
                    $relativePath = "$directory/$filename";

                    $counter = 1;
                    // Kiểm tra xem file đã tồn tại trong database hoặc storage
                    while (
                        Media::where('name', $filename)->exists() ||
                        Storage::disk('public')->exists($relativePath)
                    ) {
                        $finalSlug = "$slugName ($counter)";
                        $filename = "$finalSlug.$extension";
                        $relativePath = "$directory/$filename";
                        $counter++;
                    }

                    // Lưu file
                    Storage::disk('public')->put($relativePath, $img->encode($extension, $quality));

                    $paths[$key] = [
                        'name' => $filename,
                        'path' => $relativePath,
                        'format' => $extension,
                        'size' => $img->filesize(), // dùng ảnh nén
                        'width' => $img->width(),
                        'height' => $img->height(),
                    ];
                } catch (\Throwable $e) {
                    // Xoá ảnh đã lưu nếu có lỗi
                    foreach ($paths as $uploaded) {
                        Storage::disk('public')->delete($uploaded['path']);
                    }
                    throw $e;
                }
            }
        }

        return $paths;
    }
}

if (!function_exists('showImage')) {
    function showImage(?string $image): string
    {
        if (!$image) {
            return '';
        }

        /** @var \Illuminate\Filesystem\FilesystemAdapter $storage */
        $storage = Storage::disk('public');

        // Loại bỏ phần URL dư nếu có
        $storageUrl = url('storage') . '/';
        if (str_starts_with($image, $storageUrl)) {
            $image = Str::after($image, $storageUrl);
        }

        return $storage->exists($image)
            ? $storage->url($image)
            : '';
    }
}

if (!function_exists('deleteImage')) {
    function deleteImage($path)
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}

if (!function_exists('generateCode')) {
    function generateCode($table, $prefix, $length = 8, $column = 'code')
    {
        $randomLength = $length - strlen($prefix);
        if ($randomLength <= 0) {
            throw new \Exception('Length must be greater than prefix length');
        }

        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'; // chỉ chữ in hoa + số
        $charArray = str_split($characters);
        $maxAttempts = 1000;

        for ($i = 0; $i < $maxAttempts; $i++) {
            $randomPart = '';
            for ($j = 0; $j < $randomLength; $j++) {
                $randomPart .= $charArray[random_int(0, count($charArray) - 1)];
            }

            $code = $prefix . $randomPart;

            // Kiểm tra DB để tránh trùng
            $exists = DB::table($table)->where($column, $code)->exists();
            if (!$exists) {
                return $code;
            }
        }

        throw new \Exception('Cannot generate unique code after ' . $maxAttempts . ' attempts');
    }
}

if (!function_exists('successResponse')) {
    function successResponse($message = 'Thành công', $data = null, $isResponse = true, $code = 200)
    {
        $response = [
            'status' => true,
            'message' => $message,
            'data' => $data,
        ];

        return $isResponse ? response()->json($response, $code) : $response;
    }
}

if (!function_exists('errorResponse')) {
    function errorResponse($message = 'Đã xảy ra lỗi', $errors = null, $isResponse = true, $code = 400)
    {
        $response = [
            'status' => false,
            'message' => $message,
        ];

        return $isResponse ? response()->json($response, $code) : $response;
    }
}

if (!function_exists('transaction')) {
    function transaction($callback, $onError = null)
    {
        DB::beginTransaction();
        try {
            $result = $callback();
            DB::commit();
            return $result;
        } catch (\Exception $e) {
            DB::rollBack();

            if ($onError && is_callable($onError)) {
                $onError($e);
            }

            Log::error('Exception Details:', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return errorResponse('Có lỗi xảy ra, vui lòng thử lại sau!');
        }
    }
}

if (!function_exists('formatPrice')) {
    function formatPrice($price)
    {
        if (empty($price) || $price === null) return 0;

        return number_format($price, 0, ',', '.');
    }
}

function formatNumber($number)
{
    if ($number === null) {
        return null;
    }

    // Ép về float để mất phần dư .00
    $num = (float) $number;

    // Format với tối đa 2 số thập phân, rồi loại bỏ số 0 và dấu chấm thừa
    return rtrim(rtrim(number_format($num, 2, '.', ''), '0'), '.');
}

if (!function_exists('log_json')) {
    function log_json($data, $level = 'info')
    {
        Log::$level(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}
