<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\UploadedFile;
use App\Models\LeesVideo;

class LeesAwsService
{
    protected $s3Disk;
    protected $backupDisk;

    public function __construct()
    {
        $this->s3Disk = Storage::disk('s3');
        $this->backupDisk = config('filesystems.disks.alt-primary.enabled') 
            ? Storage::disk('alt-primary') 
            : null;
    }

    /**
     * Upload video to AWS S3 with backup
     */
    public function uploadVideo(UploadedFile $videoFile, int $userId): array
    {
        try {
            $videoPath = $this->generateVideoPath($userId);
            $fileName = uniqid() . '.' . $videoFile->getClientOriginalExtension();
            $fullPath = $videoPath . '/' . $fileName;

            // Upload to primary S3 bucket
            $primaryUrl = $this->s3Disk->putFileAs($videoPath, $videoFile, $fileName, 'public');
            
            // Upload to backup bucket if enabled
            $backupUrl = null;
            if ($this->backupDisk) {
                try {
                    $backupUrl = $this->backupDisk->putFileAs($videoPath, $videoFile, $fileName, 'public');
                } catch (\Exception $e) {
                    Log::warning('Failed to upload video to backup storage', [
                        'error' => $e->getMessage(),
                        'file' => $fullPath
                    ]);
                }
            }

            return [
                'primary_url' => $this->s3Disk->url($primaryUrl),
                'backup_url' => $backupUrl ? $this->backupDisk->url($backupUrl) : null,
                'path' => $fullPath,
                'size' => $videoFile->getSize(),
                'mime_type' => $videoFile->getMimeType()
            ];

        } catch (\Exception $e) {
            Log::error('Failed to upload video to AWS S3', [
                'error' => $e->getMessage(),
                'user_id' => $userId
            ]);
            throw $e;
        }
    }

    /**
     * Upload thumbnail to AWS S3 with backup
     */
    public function uploadThumbnail(UploadedFile $thumbnailFile, int $userId): array
    {
        try {
            $thumbnailPath = $this->generateThumbnailPath($userId);
            $fileName = uniqid() . '.' . $thumbnailFile->getClientOriginalExtension();
            $fullPath = $thumbnailPath . '/' . $fileName;

            // Upload to primary S3 bucket
            $primaryUrl = $this->s3Disk->putFileAs($thumbnailPath, $thumbnailFile, $fileName, 'public');
            
            // Upload to backup bucket if enabled
            $backupUrl = null;
            if ($this->backupDisk) {
                try {
                    $backupUrl = $this->backupDisk->putFileAs($thumbnailPath, $thumbnailFile, $fileName, 'public');
                } catch (\Exception $e) {
                    Log::warning('Failed to upload thumbnail to backup storage', [
                        'error' => $e->getMessage(),
                        'file' => $fullPath
                    ]);
                }
            }

            return [
                'primary_url' => $this->s3Disk->url($primaryUrl),
                'backup_url' => $backupUrl ? $this->backupDisk->url($backupUrl) : null,
                'path' => $fullPath,
                'size' => $thumbnailFile->getSize(),
                'mime_type' => $thumbnailFile->getMimeType()
            ];

        } catch (\Exception $e) {
            Log::error('Failed to upload thumbnail to AWS S3', [
                'error' => $e->getMessage(),
                'user_id' => $userId
            ]);
            throw $e;
        }
    }

    /**
     * Delete video and thumbnail from AWS S3
     */
    public function deleteVideo(LeesVideo $video): bool
    {
        try {
            $deleted = true;

            // Extract path from URL for primary storage
            if ($video->video_url) {
                $videoPath = $this->extractPathFromUrl($video->video_url);
                if ($videoPath && $this->s3Disk->exists($videoPath)) {
                    $deleted = $this->s3Disk->delete($videoPath) && $deleted;
                }

                // Delete from backup storage
                if ($this->backupDisk && $this->backupDisk->exists($videoPath)) {
                    $this->backupDisk->delete($videoPath);
                }
            }

            // Delete thumbnail
            if ($video->thumbnail_url) {
                $thumbnailPath = $this->extractPathFromUrl($video->thumbnail_url);
                if ($thumbnailPath && $this->s3Disk->exists($thumbnailPath)) {
                    $deleted = $this->s3Disk->delete($thumbnailPath) && $deleted;
                }

                // Delete from backup storage
                if ($this->backupDisk && $this->backupDisk->exists($thumbnailPath)) {
                    $this->backupDisk->delete($thumbnailPath);
                }
            }

            return $deleted;

        } catch (\Exception $e) {
            Log::error('Failed to delete video from AWS S3', [
                'error' => $e->getMessage(),
                'video_id' => $video->id
            ]);
            return false;
        }
    }

    /**
     * Generate video storage path
     */
    protected function generateVideoPath(int $userId): string
    {
        $basePath = config('lees.video_path', 'lees/videos');
        $datePath = date('Y/m/d');
        return "{$basePath}/{$userId}/{$datePath}";
    }

    /**
     * Generate thumbnail storage path
     */
    protected function generateThumbnailPath(int $userId): string
    {
        $basePath = config('lees.thumbnail_path', 'lees/thumbnails');
        $datePath = date('Y/m/d');
        return "{$basePath}/{$userId}/{$datePath}";
    }

    /**
     * Extract file path from S3 URL
     */
    protected function extractPathFromUrl(string $url): ?string
    {
        $bucketUrl = config('filesystems.disks.s3.url');
        if (strpos($url, $bucketUrl) === 0) {
            return substr($url, strlen($bucketUrl) + 1);
        }
        return null;
    }

    /**
     * Get video duration using AWS MediaInfo (if available)
     */
    public function getVideoDuration(UploadedFile $videoFile): int
    {
        try {
            // This is a placeholder for AWS MediaInfo integration
            // You would implement actual video analysis here
            // For now, return a default duration
            return 30;
        } catch (\Exception $e) {
            Log::warning('Failed to get video duration', [
                'error' => $e->getMessage()
            ]);
            return 30;
        }
    }

    /**
     * Generate CloudFront URL if CDN is enabled
     */
    public function getCdnUrl(string $s3Url): string
    {
        if (config('app.cdn_enabled') && config('app.cdn_domain')) {
            $cdnDomain = config('app.cdn_domain');
            $bucketUrl = config('filesystems.disks.s3.url');
            
            if (strpos($s3Url, $bucketUrl) === 0) {
                return str_replace($bucketUrl, 'https://' . $cdnDomain, $s3Url);
            }
        }
        
        return $s3Url;
    }

    /**
     * Check if file exists in S3
     */
    public function fileExists(string $path): bool
    {
        return $this->s3Disk->exists($path);
    }

    /**
     * Get file size from S3
     */
    public function getFileSize(string $path): int
    {
        try {
            return $this->s3Disk->size($path);
        } catch (\Exception $e) {
            return 0;
        }
    }
}