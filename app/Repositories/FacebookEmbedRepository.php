<?php

namespace App\Repositories;

use App\Models\FacebookEmbed;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Yajra\DataTables\Exceptions\Exception;
use Illuminate\Support\Facades\Log;

class FacebookEmbedRepository
{
    /**
     * @return mixed
     */
    public function store($input)
    {
        try {
            DB::beginTransaction();

            // Validate the embedtag against the type
            $this->validateEmbedTag($input);

            $embed = FacebookEmbed::create($input);

            DB::commit();

            return $embed;
        } catch (Exception $e) {
            DB::rollBack();

            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }

    /**
     * @return Builder|Builder[]|Collection|Model
     */
    public function update($input, $id)
    {
        try {
            DB::beginTransaction();

            // Validate the embedtag against the type
            $this->validateEmbedTag($input);

            $facebookEmbed = FacebookEmbed::findOrFail($id);
            $facebookEmbed->update($input);

            DB::commit();

            return $facebookEmbed;
        } catch (Exception $e) {
            DB::rollBack();

            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }

    /**
     * Validate the embedtag against the selected type
     *
     * @param array $input
     * @throws UnprocessableEntityHttpException
     */
    protected function validateEmbedTag($input)
    {
        // Extract the src attribute from the iframe
        preg_match('/src="([^"]+)"/', $input['embedtag'], $match);
        if (!isset($match[1])) {
            throw new UnprocessableEntityHttpException(__('messages.flash.embedtag_content'));
        }

        $src = $match[1];
        $urlParts = parse_url($src);
        $path = $urlParts['path'] ?? '';

        // Extract the href parameter to further validate the content
        parse_str($urlParts['query'] ?? '', $query);
        $href = $query['href'] ?? '';
        $hrefParts = explode('/', parse_url($href, PHP_URL_PATH) ?: '');

        // Check if the embedtag represents a Post or Video
        $isPost = (strpos($path, 'post.php') !== false && (in_array('posts', $hrefParts) || isset($query['story_fbid'])));
        $isVideo = (strpos($path, 'video.php') !== false && (
            in_array('videos', $hrefParts) ||
            in_array('reel', $hrefParts)
        ));

        // Validate the type against the embedtag content
        if (!$isPost && !$isVideo) {
            throw new UnprocessableEntityHttpException(__('messages.flash.embedtag_content'));
        }

        if ($input['type'] == FacebookEmbed::TYPE_POST && !$isPost) {
            throw new UnprocessableEntityHttpException(__('messages.flash.post_type_content'));
        }

        if ($input['type'] == FacebookEmbed::TYPE_VIDEO && !$isVideo) {
            Log::warning('Video validation failed for href: ' . $href . '. This may be due to an unsupported URL type.');
            throw new UnprocessableEntityHttpException(__('messages.flash.video_type_content') . ' Note: Only Posts, Videos, and Reels are supported.');
        }
    }
}