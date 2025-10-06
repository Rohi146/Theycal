<?php

namespace App\Repositories;

use App\Models\YouTubeEmbed;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class YouTubeEmbedRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'type',
    ];

    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }

    public function model()
    {
        return YouTubeEmbed::class;
    }

    public function store($input)
    {
        try {
            DB::beginTransaction();

            $embedtag = trim($input['embedtag']);
            Log::info('Input embedtag: ' . $embedtag); // Debug log

            // Handle iframe input
            if (strpos($embedtag, '<iframe') !== false) {
                $videoId = $this->extractVideoIdFromIframe($embedtag);
                Log::info('Extracted videoId from iframe: ' . $videoId); // Debug log
                if ($videoId) {
                    $input['embedtag'] = $this->standardizeIframe($embedtag, $videoId);
                } else {
                    throw new UnprocessableEntityHttpException(__('messages.flash.invalid_youtube_iframe'));
                }
            } else {
                // Handle URL input
                $videoId = $this->extractVideoId($embedtag);
                Log::info('Extracted videoId from URL: ' . $videoId); // Debug log
                if (!$videoId) {
                    throw new UnprocessableEntityHttpException(__('messages.flash.invalid_youtube_url'));
                }
                $input['embedtag'] = $this->convertYoutubeUrlToIframe($embedtag);
            }

            // Enforce video type
            $input['type'] = YouTubeEmbed::TYPE_VIDEO;

            $embed = YouTubeEmbed::create($input);
            Log::info('Saved embedtag: ' . $embed->embedtag); // Debug log

            DB::commit();

            return $embed;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Exception in store: ' . $e->getMessage()); // Debug log
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }

    public function update($input, $id)
    {
        try {
            DB::beginTransaction();

            $embedtag = trim($input['embedtag']);
            Log::info('Input embedtag: ' . $embedtag); // Debug log

            // Handle iframe input
            if (strpos($embedtag, '<iframe') !== false) {
                $videoId = $this->extractVideoIdFromIframe($embedtag);
                Log::info('Extracted videoId from iframe: ' . $videoId); // Debug log
                if ($videoId) {
                    $input['embedtag'] = $this->standardizeIframe($embedtag, $videoId);
                } else {
                    throw new UnprocessableEntityHttpException(__('messages.flash.invalid_youtube_iframe'));
                }
            } else {
                // Handle URL input
                $videoId = $this->extractVideoId($embedtag);
                Log::info('Extracted videoId from URL: ' . $videoId); // Debug log
                if (!$videoId) {
                    throw new UnprocessableEntityHttpException(__('messages.flash.invalid_youtube_url'));
                }
                $input['embedtag'] = $this->convertYoutubeUrlToIframe($embedtag);
            }

            // Enforce video type
            $input['type'] = YouTubeEmbed::TYPE_VIDEO;

            $embed = YouTubeEmbed::findOrFail($id);
            $embed->update($input);
            Log::info('Updated embedtag: ' . $embed->embedtag); // Debug log

            DB::commit();

            return $embed;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Exception in update: ' . $e->getMessage()); // Debug log
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }

    private function extractVideoIdFromIframe($iframe)
    {
        if (preg_match('/src=["\']https:\/\/www\.youtube\.com\/embed\/([a-zA-Z0-9_-]+)(?:\?[^"\']*)?["\']/', $iframe, $matches)) {
            return $matches[1];
        }
        // Improved fallback to handle various iframe formats
        if (preg_match('/src=["\']https:\/\/www\.youtube\.com\/embed\/([^"\']+)/i', $iframe, $matches)) {
            $path = parse_url($matches[1], PHP_URL_PATH);
            return basename($path);
        }
        return '';
    }

    private function extractVideoId($url)
    {
        $videoId = '';
        $url = trim($url);

        // Handle www.youtube.com URL
        if (preg_match('/youtube\.com\/watch\?v=([a-zA-Z0-9_-]+)/', $url, $matches)) {
            $videoId = $matches[1];
        }
        // Handle youtu.be URL
        elseif (preg_match('/youtu\.be\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
            $videoId = $matches[1];
        }
        // Handle embed URL with parameters
        elseif (preg_match('/youtube\.com\/embed\/([a-zA-Z0-9_-]+)(?:\?[^"\']*)?/', $url, $matches)) {
            $videoId = $matches[1];
        }

        return $videoId;
    }

    private function standardizeIframe($iframe, $videoId)
    {
        $pattern = '/<iframe\s+[^>]*src="https:\/\/www\.youtube\.com\/embed\/[^"]+"[^>]*>/i';
        if (preg_match($pattern, $iframe, $matches)) {
            $originalSrc = '';
            if (preg_match('/src="https:\/\/www\.youtube\.com\/embed\/[^"]+"/i', $iframe, $srcMatch)) {
                $originalSrc = $srcMatch[0];
            }
            if ($originalSrc) {
                $newSrc = 'src="https://www.youtube.com/embed/' . $videoId . (strpos($originalSrc, '?') !== false ? substr($originalSrc, strpos($originalSrc, '?')) : '') . '"';
                return str_replace($originalSrc, $newSrc, $iframe);
            }
        }
        // Use the input iframe if it’s already valid, otherwise fall back to default
        if (strpos($iframe, '<iframe') !== false && strpos($iframe, '</iframe>') !== false) {
            return $iframe;
        }
        return '<iframe width="560" height="315" src="https://www.youtube.com/embed/' . $videoId . '" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>';
    }

    private function convertYoutubeUrlToIframe($url)
    {
        $videoId = $this->extractVideoId($url);
        if ($videoId) {
            return '<iframe width="560" height="315" src="https://www.youtube.com/embed/' . $videoId . '" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>';
        }
        return $url; // Return original if conversion fails
    }
}