<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Storage, DB, Log, Response};
use Illuminate\Http\JsonResponse;
use App\Models\Upload;
use Image;
use enshrined\svgSanitize\Sanitizer;
use Str;

class AizUploadController extends Controller
{
    private const ALLOWED_TYPES = [
        'jpg' => 'image', 'jpeg' => 'image', 'png' => 'image', 'svg' => 'image', 'webp' => 'image', 'gif' => 'image',
        'mp4' => 'video', 'mpg' => 'video', 'mpeg' => 'video', 'webm' => 'video', 'ogg' => 'video', 'avi' => 'video',
        'mov' => 'video', 'flv' => 'video', 'swf' => 'video', 'mkv' => 'video', 'wmv' => 'video',
        'wma' => 'audio', 'aac' => 'audio', 'wav' => 'audio', 'mp3' => 'audio',
        'zip' => 'archive', 'rar' => 'archive', '7z' => 'archive',
        'doc' => 'document', 'txt' => 'document', 'docx' => 'document', 'pdf' => 'document',
        'csv' => 'document', 'xml' => 'document', 'ods' => 'document', 'xlr' => 'document',
        'xls' => 'document', 'xlsx' => 'document'
    ];

    private const MAX_IMAGE_DIMENSION = 1500;
    private const MAX_IMAGE_HEIGHT = 800;
    private const IMAGE_QUALITY = 75;
    private const PAGINATION_SIZE = 60;

    public function index(Request $request)
    {
        $query = $this->buildUploadQuery($request);
        $all_uploads = $query->paginate(self::PAGINATION_SIZE)->appends($request->query());

        $view = auth()->user()->user_type === 'seller'
            ? 'seller.uploads.index'
            : 'backend.uploaded_files.index';

        return view($view, [
            'all_uploads' => $all_uploads,
            'search' => $request->search,
            'sort_by' => $request->sort
        ]);
    }

    public function create()
    {
        if ($this->isDemoMode()) {
            flash(translate('Data cannot be changed in demo mode.'))->info();
            return back();
        }

        $view = auth()->user()->user_type === 'seller'
            ? 'seller.uploads.create'
            : 'backend.uploaded_files.create';

        return view($view);
    }

    public function show_uploader(Request $request)
    {
        return view('uploader.aiz-uploader');
    }

    public function upload(Request $request): JsonResponse
    {
        try {
            if (!$request->hasFile('aiz_file')) {
                return response()->json(['error' => 'No file uploaded'], 400);
            }

            $file = $request->file('aiz_file');

            // Validate file
            if (!$file->isValid()) {
                return response()->json(['error' => 'Invalid file'], 400);
            }

            $extension = strtolower($file->getClientOriginalExtension());

            // Check if extension is allowed
            if (!isset(self::ALLOWED_TYPES[$extension])) {
                return response()->json(['error' => 'File type not allowed'], 400);
            }

            // Demo mode check for archives
            if ($this->isDemoMode() && self::ALLOWED_TYPES[$extension] === 'archive') {
                return response()->json(['error' => 'Archive uploads disabled in demo mode'], 403);
            }

            DB::beginTransaction();

            $upload = $this->createUploadRecord($file, $extension);
            $processedFile = $this->processFile($file, $extension, $upload);

            $upload->file_name = $processedFile['path'];
            $upload->file_size = $processedFile['size'];
            $upload->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'file_id' => $upload->id,
                'file_name' => $upload->file_name
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Upload failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['error' => 'Upload failed'], 500);
        }
    }

    private function createUploadRecord($file, string $extension): Upload
    {
        $upload = new Upload();
        $upload->file_original_name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $upload->extension = $extension;
        $upload->user_id = Auth::id();
        $upload->type = self::ALLOWED_TYPES[$extension];

        return $upload;
    }

    private function processFile($file, string $extension, Upload $upload): array
{
    // Sanitize the base name for filesystem use: allow only safe characters
    $safeBaseName = preg_replace('/[^a-zA-Z0-9._\-]/', '_', $upload->file_original_name);
    $safeBaseName = trim($safeBaseName, '_');
    $safeBaseName = preg_replace('/_{2,}/', '_', $safeBaseName); // collapse multiple underscores

    $filename = $safeBaseName . '_' . Str::random(9);
    $size = $file->getSize();

    // Handle SVG files
    if ($extension === 'svg') {
        return $this->processSVG($file, $filename);
    }

    // Handle image files
    if (self::ALLOWED_TYPES[$extension] === 'image') {
        return $this->processImage($file, $filename, $extension);
    }

    // Handle other files
    return $this->processOtherFile($file, $filename);
}

    private function processSVG($file, string $filename): array
    {
        try {
            $sanitizer = new Sanitizer();
            $cleanSVG = $sanitizer->sanitize(file_get_contents($file->getRealPath()));

            $path = 'uploads/all/' . $filename . '.svg';
            $fullPath = public_path($path);

            file_put_contents($fullPath, $cleanSVG);
            $this->uploadToCloud($path, 'image/svg+xml');

            return [
                'path' => $path,
                'size' => filesize($fullPath)
            ];
        } catch (\Exception $e) {
            Log::error('SVG processing failed: ' . $e->getMessage());
            throw $e;
        }
    }

    private function processImage($file, string $filename, string $extension): array
    {
        try {
            $format = get_setting('uploaded_image_format', 'default');
            $extension = $format !== 'default' ? $format : $extension;
            $path = 'uploads/all/' . $filename . '.' . $extension;

            $img = Image::make($file->getRealPath())->encode($extension, self::IMAGE_QUALITY);
            $dimensions = ['width' => $img->width(), 'height' => $img->height()];

            // Apply watermark if enabled
            if (get_setting('use_image_watermark') === 'on') {
                $this->applyWatermark($img, $dimensions['width'], $dimensions['height']);
            }

            // Optimize image dimensions
            if (get_setting('disable_image_optimization') != 1) {
                $img = $this->optimizeImageDimensions($img, $dimensions);
            }

            $fullPath = public_path($path);
            $img->save($fullPath);

            clearstatcache(true, $fullPath);
            $size = filesize($fullPath);

            $this->uploadToCloud($path, $img->mime());

            return ['path' => $path, 'size' => $size];

        } catch (\Exception $e) {
            Log::error('Image processing failed: ' . $e->getMessage());
            throw $e;
        }
    }

    private function processOtherFile($file, string $filename): array
{
    $extension = $file->getClientOriginalExtension();
    $path = 'uploads/all/' . $filename . ($extension ? '.' . $extension : '');

    // Ensure directory exists
    $fullPath = public_path($path);
    @mkdir(dirname($fullPath), 0755, true);

    // Move file to desired location with controlled name
    file_put_contents($fullPath, file_get_contents($file->getRealPath()));
    $this->uploadToCloud($path);

    return [
        'path' => $path,
        'size' => filesize($fullPath)
    ];
}

    private function optimizeImageDimensions($img, array $dimensions)
    {
        $width = $dimensions['width'];
        $height = $dimensions['height'];

        if ($width > $height && $width > self::MAX_IMAGE_DIMENSION) {
            return $img->resize(self::MAX_IMAGE_DIMENSION, null, fn($c) => $c->aspectRatio());
        } elseif ($height > self::MAX_IMAGE_DIMENSION) {
            return $img->resize(null, self::MAX_IMAGE_HEIGHT, fn($c) => $c->aspectRatio());
        }

        return $img;
    }

    private function applyWatermark(&$img, int $width, int $height): void
    {
        $position = get_setting('watermark_position', 'top-left');

        if (get_setting('image_watermark_type') === 'image') {
            $this->applyImageWatermark($img, $width, $height, $position);
        } else {
            $this->applyTextWatermark($img, $width, $height, $position);
        }
    }

    private function applyImageWatermark(&$img, int $width, int $height, string $position): void
    {
        try {
            $watermarkImg = Image::make(uploaded_asset(get_setting('watermark_image')));
            $dimension = $width > $height ? $height / 2 : $width / 2;

            $watermarkImg->resize(null, $dimension, fn($c) => $c->aspectRatio());
            $img->insert($watermarkImg, $position, 10, 10);
        } catch (\Exception $e) {
            Log::warning('Watermark image failed: ' . $e->getMessage());
        }
    }

    private function applyTextWatermark(&$img, int $width, int $height, string $position): void
    {
        try {
            [$valign, $align] = $position === 'center'
                ? ['middle', 'center']
                : explode('-', $position);

            $x = $align === 'center' ? round($width / 2) : ($align === 'right' ? $width - 20 : 20);
            $y = $valign === 'middle' ? round($height / 2) : ($valign === 'bottom' ? $height - 20 : 20);

            $img->text(get_setting('watermark_text', 'Watermark'), $x, $y, function($font) use ($valign, $align) {
                $font->file(public_path('assets/fonts/robotoMedium.ttf'));
                $font->size(get_setting('watermark_text_size', 20));
                $font->color(get_setting('watermark_text_color', '#e1e1e1'));
                $font->align($align);
                $font->valign($valign);
            });
        } catch (\Exception $e) {
            Log::warning('Watermark text failed: ' . $e->getMessage());
        }
    }

    private function uploadToCloud(string $path, ?string $mimeType = null): void
    {
        if (env('FILESYSTEM_DRIVER') === 'local') {
            return;
        }

        try {
            $fullPath = public_path($path);

            if (!file_exists($fullPath)) {
                return;
            }

            $mimeType = $mimeType ?? mime_content_type($fullPath);

            Storage::disk(env('FILESYSTEM_DRIVER'))->put($path, file_get_contents($fullPath), [
                'visibility' => 'public',
                'ContentType' => $mimeType
            ]);

            // Keep updates folder files locally
            if (!str_starts_with(basename($path), 'updates')) {
                @unlink($fullPath);
            }
        } catch (\Exception $e) {
            Log::error('Cloud upload failed: ' . $e->getMessage());
        }
    }

    public function get_uploaded_files(Request $request)
    {
        $query = $this->buildUploadQuery($request);
        return $query->paginate(self::PAGINATION_SIZE)->appends($request->query());
    }

    private function buildUploadQuery(Request $request)
    {
        $query = auth()->user()->user_type === 'seller'
            ? Upload::where('user_id', auth()->id())
            : Upload::query();

        if ($request->filled('search')) {
            $query->where('file_original_name', 'like', '%' . $request->search . '%');
        }

        $this->applySorting($query, $request->sort);

        return $query;
    }

    private function applySorting($query, ?string $sort): void
    {
        match($sort) {
            'oldest' => $query->orderBy('created_at', 'asc'),
            'smallest' => $query->orderBy('file_size', 'asc'),
            'largest' => $query->orderBy('file_size', 'desc'),
            default => $query->orderBy('created_at', 'desc')
        };
    }

    public function destroy($id)
    {
        try {
            $upload = Upload::findOrFail($id);

            if (auth()->user()->user_type === 'seller' && $upload->user_id !== auth()->id()) {
                flash(translate("You don't have permission to delete this file!"))->error();
                return back();
            }

            $this->deleteFile($upload);
            $upload->delete();

            flash(translate('File deleted successfully'))->success();
        } catch (\Exception $e) {
            Log::error('File deletion failed: ' . $e->getMessage());
            flash(translate('File deletion failed'))->error();
        }

        return back();
    }

    private function deleteFile(Upload $upload): void
    {
        try {
            if (env('FILESYSTEM_DRIVER') !== 'local') {
                Storage::disk(env('FILESYSTEM_DRIVER'))->delete($upload->file_name);
            }

            $localPath = public_path($upload->file_name);
            if (file_exists($localPath)) {
                @unlink($localPath);
            }
        } catch (\Exception $e) {
            Log::warning('File deletion warning: ' . $e->getMessage());
        }
    }

    public function bulk_uploaded_files_delete(Request $request): int
    {
        if (!$request->filled('id') || !is_array($request->id)) {
            return 0;
        }

        $deleted = 0;
        foreach ($request->id as $fileId) {
            try {
                $this->destroy($fileId);
                $deleted++;
            } catch (\Exception $e) {
                Log::error("Bulk delete failed for ID {$fileId}: " . $e->getMessage());
            }
        }

        return $deleted;
    }

    public function get_preview_files(Request $request)
    {
        $ids = array_filter(explode(',', $request->ids ?? ''));

        if (empty($ids)) {
            return [];
        }

        return Upload::whereIn('id', $ids)
            ->get()
            ->map(function($file) {
                return [
                    'id' => $file->id,
                    'file_name' => $file->external_link ?: my_asset($file->file_name),
                    'file_original_name' => $file->file_original_name,
                    'extension' => $file->extension,
                    'type' => $file->type,
                    'file_size' => $file->file_size
                ];
            })
            ->values()
            ->toArray();
    }

    public function get_files_url($imageids)
    {
        return $this->get_files($imageids);
    }

    public function get_files($imageids)
    {
        $ids = is_array($imageids) ? $imageids : explode(',', $imageids);
        $ids = array_filter($ids);

        if (empty($ids)) {
            return [];
        }

        return Upload::whereIn('id', $ids)
            ->get()
            ->map(function($file) {
                return [
                    'id' => $file->id,
                    'file_name' => $file->external_link ?: my_asset($file->file_name),
                    'file_original_name' => $file->file_original_name,
                    'extension' => $file->extension,
                    'type' => $file->type
                ];
            })
            ->values()
            ->toArray();
    }

    public function attachment_download($id)
    {
        try {
            $attachment = Upload::findOrFail($id);
            $filePath = public_path($attachment->file_name);

            if (!file_exists($filePath)) {
                throw new \Exception('File not found');
            }

            return Response::download($filePath, $attachment->file_original_name . '.' . $attachment->extension);
        } catch (\Exception $e) {
            flash(translate('File does not exist!'))->error();
            return back();
        }
    }

    public function file_info(Request $request)
    {
        $file = Upload::findOrFail($request->id);

        $view = auth()->user()->user_type === 'seller'
            ? 'seller.uploads.info'
            : 'backend.uploaded_files.info';

        return view($view, compact('file'));
    }

    private function isDemoMode(): bool
    {
        return env('DEMO_MODE') === 'On';
    }
}
