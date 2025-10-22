<?php

namespace App\Services;

use ImageKit\ImageKit;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class ImageKitService
{
    protected ImageKit $imageKit;

    public function __construct(ImageKit $imageKit)
    {
        $this->imageKit = $imageKit;
    }

    /**
     * Upload an image to ImageKit
     *
     * @param UploadedFile $file
     * @param string $folder
     * @param array $options
     * @return array|null
     */
    public function uploadImage(UploadedFile $file, string $folder = '/uploads/', array $options = []): ?array
    {
        try {
            $fileContents = file_get_contents($file->getPathname());
            
            $uploadOptions = array_merge([
                'file' => base64_encode($fileContents),
                'fileName' => $file->getClientOriginalName(),
                'folder' => $folder,
            ], $options);

            $uploadResponse = $this->imageKit->upload($uploadOptions);

            if ($uploadResponse && $uploadResponse->error === null) {
                // Extract data from the result property
                $result = $uploadResponse->result ?? null;
                
                if ($result) {
                    Log::info('Image uploaded successfully to ImageKit', [
                        'fileId' => $result->fileId ?? null,
                        'url' => $result->url ?? null,
                        'fileName' => $file->getClientOriginalName()
                    ]);

                    return [
                        'success' => true,
                        'fileId' => $result->fileId ?? null,
                        'url' => $result->url ?? null,
                        'filePath' => $result->filePath ?? null,
                        'name' => $result->name ?? null,
                        'size' => $result->size ?? null,
                    ];
                }
            }

            Log::error('Failed to upload image to ImageKit', [
                'response' => $uploadResponse,
                'fileName' => $file->getClientOriginalName()
            ]);

            return null;

        } catch (\Exception $e) {
            Log::error('Exception during ImageKit upload', [
                'message' => $e->getMessage(),
                'fileName' => $file->getClientOriginalName()
            ]);

            return null;
        }
    }

    /**
     * Delete an image from ImageKit
     *
     * @param string $fileId
     * @return bool
     */
    public function deleteImage(string $fileId): bool
    {
        try {
            $deleteResponse = $this->imageKit->deleteFile($fileId);

            if ($deleteResponse && $deleteResponse->success) {
                Log::info('Image deleted successfully from ImageKit', [
                    'fileId' => $fileId
                ]);

                return true;
            }

            Log::error('Failed to delete image from ImageKit', [
                'fileId' => $fileId,
                'response' => $deleteResponse
            ]);

            return false;

        } catch (\Exception $e) {
            Log::error('Exception during ImageKit delete', [
                'message' => $e->getMessage(),
                'fileId' => $fileId
            ]);

            return false;
        }
    }

    /**
     * Get image details from ImageKit
     *
     * @param string $fileId
     * @return array|null
     */
    public function getImageDetails(string $fileId): ?array
    {
        try {
            $detailsResponse = $this->imageKit->getFileDetails($fileId);

            if ($detailsResponse && $detailsResponse->success) {
                return [
                    'success' => true,
                    'data' => $detailsResponse
                ];
            }

            Log::error('Failed to get image details from ImageKit', [
                'fileId' => $fileId,
                'response' => $detailsResponse
            ]);

            return null;

        } catch (\Exception $e) {
            Log::error('Exception during ImageKit get details', [
                'message' => $e->getMessage(),
                'fileId' => $fileId
            ]);

            return null;
        }
    }

    /**
     * Generate a URL with transformations
     *
     * @param string $path
     * @param array $transformations
     * @return string
     */
    public function getTransformedUrl(string $path, array $transformations = []): string
    {
        try {
            return $this->imageKit->url([
                'path' => $path,
                'transformation' => $transformations
            ]);
        } catch (\Exception $e) {
            Log::error('Exception during ImageKit URL generation', [
                'message' => $e->getMessage(),
                'path' => $path,
                'transformations' => $transformations
            ]);

            return $path; // Return original path as fallback
        }
    }

    /**
     * List images from ImageKit
     *
     * @param array $options
     * @return array|null
     */
    public function listImages(array $options = []): ?array
    {
        try {
            $listResponse = $this->imageKit->listFiles($options);

            if ($listResponse && $listResponse->success) {
                return [
                    'success' => true,
                    'files' => $listResponse->files ?? []
                ];
            }

            Log::error('Failed to list images from ImageKit', [
                'response' => $listResponse,
                'options' => $options
            ]);

            return null;

        } catch (\Exception $e) {
            Log::error('Exception during ImageKit list images', [
                'message' => $e->getMessage(),
                'options' => $options
            ]);

            return null;
        }
    }

    /**
     * Upload image from URL to ImageKit
     *
     * @param string $imageUrl
     * @param string $fileName
     * @param string $folder
     * @param array $options
     * @return array|null
     */
    public function uploadImageFromUrl(string $imageUrl, string $fileName, string $folder = '/uploads/', array $options = []): ?array
    {
        try {
            Log::info('Starting image upload from URL to ImageKit', [
                'image_url' => $imageUrl,
                'fileName' => $fileName,
                'folder' => $folder
            ]);

            // Download image from URL
            $response = Http::timeout(30)->get($imageUrl);
            
            if (!$response->successful()) {
                Log::error('Failed to download image from URL', [
                    'image_url' => $imageUrl,
                    'status' => $response->status(),
                    'response' => $response->body()
                ]);
                return null;
            }

            $imageContent = $response->body();
            $imageSize = strlen($imageContent);

            Log::info('Image downloaded successfully', [
                'image_url' => $imageUrl,
                'size' => $imageSize
            ]);

            // Upload to ImageKit
            $uploadOptions = array_merge([
                'file' => base64_encode($imageContent),
                'fileName' => $fileName,
                'folder' => $folder,
            ], $options);

            $uploadResponse = $this->imageKit->upload($uploadOptions);

            if ($uploadResponse && $uploadResponse->error === null) {
                // Extract data from the result property
                $result = $uploadResponse->result ?? null;
                
                if ($result) {
                    Log::info('Image uploaded successfully to ImageKit from URL', [
                        'fileId' => $result->fileId ?? null,
                        'url' => $result->url ?? null,
                        'fileName' => $fileName,
                        'original_url' => $imageUrl
                    ]);

                    return [
                        'success' => true,
                        'fileId' => $result->fileId ?? null,
                        'url' => $result->url ?? null,
                        'filePath' => $result->filePath ?? null,
                        'name' => $result->name ?? null,
                        'size' => $result->size ?? null,
                        'originalUrl' => $imageUrl,
                    ];
                }
            }

            Log::error('Failed to upload image to ImageKit from URL', [
                'response' => $uploadResponse,
                'fileName' => $fileName,
                'original_url' => $imageUrl
            ]);

            return null;

        } catch (\Exception $e) {
            Log::error('Exception during ImageKit upload from URL', [
                'error' => $e->getMessage(),
                'image_url' => $imageUrl,
                'fileName' => $fileName ?? 'unknown'
            ]);
            return null;
        }
    }
}
