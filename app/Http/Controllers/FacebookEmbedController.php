<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateFacebookEmbedRequest;
use App\Http\Requests\UpdateFacebookEmbedRequest;
use App\Models\FacebookEmbed;
use App\Repositories\FacebookEmbedRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FacebookEmbedController extends AppBaseController
{
    private $facebookEmbedRepo;

    public function __construct(FacebookEmbedRepository $facebookEmbedRepo)
    {
        $this->facebookEmbedRepo = $facebookEmbedRepo;
    }

    public function index(Request $request, $id)
    {
        // We'll use Livewire for the index view
    }

    public function store(CreateFacebookEmbedRequest $request)
    {
        Log::info('Facebook embed store request received');
        $input = $request->all();
        Log::info('Input data:', $input);

        // Check if embedtag is a raw URL and generate iframe or fallback
        $input['embedtag'] = $this->generateEmbedCodeIfUrl($input['embedtag'], $input['type'] ?? FacebookEmbed::TYPE_VIDEO);

        $facebookEmbed = $this->facebookEmbedRepo->store($input);
        Log::info('Facebook embed stored:', $facebookEmbed->toArray());
        return $this->sendSuccess(__('messages.placeholder.embedtag_created'));
    }

    public function update(UpdateFacebookEmbedRequest $request, $facebookEmbedId)
    {
        Log::info('Facebook embed update request received');
        $facebookEmbed = FacebookEmbed::find($facebookEmbedId);

        if (!$facebookEmbed) {
            Log::error('FacebookEmbed not found for ID: ' . $facebookEmbedId);
            return $this->sendError('FacebookEmbed not found.', 404);
        }

        $input = $request->all();
        Log::info('Input data:', $input);

        // Check if embedtag is a raw URL and generate iframe or fallback
        $input['embedtag'] = $this->generateEmbedCodeIfUrl($input['embedtag'], $input['type'] ?? $facebookEmbed->type);

        $this->facebookEmbedRepo->update($input, $facebookEmbed->id);
        Log::info('Facebook embed updated:', $facebookEmbed->fresh()->toArray());
        return $this->sendSuccess(__('messages.placeholder.embedtag_updated'));
    }

    public function edit($id)
    {
        $facebookEmbed = FacebookEmbed::findOrFail($id);
        return $this->sendResponse($facebookEmbed, 'Facebook embed successfully retrieved.');
    }

    public function destroy($facebookEmbed)
    {
        FacebookEmbed::destroy($facebookEmbed);
        return $this->sendSuccess('Facebook embed deleted successfully.');
    }

    /**
     * Generate iframe embed code if the input is a raw Facebook URL, with fallback
     *
     * @param string $embedtag
     * @param string $type
     * @return string
     */
    private function generateEmbedCodeIfUrl($embedtag, $type)
    {
        // Check if the input is a URL and not already an iframe
        if (filter_var($embedtag, FILTER_VALIDATE_URL) && !preg_match('/<iframe/', $embedtag)) {
            $detectedType = $this->detectContentType($embedtag);
            $encodedUrl = urlencode($embedtag);
            $baseWidth = 500;
            $baseHeight = ($detectedType === 'post') ? 250 : 500;

            if ($detectedType === 'post') {
                Log::info('Generating Post iframe for URL: ' . $embedtag);
                $input['type'] = FacebookEmbed::TYPE_POST;
                return "<iframe src=\"https://www.facebook.com/plugins/post.php?href={$encodedUrl}&show_text=true&width={$baseWidth}\" width=\"{$baseWidth}\" height=\"{$baseHeight}\" style=\"border:none;overflow:hidden\" scrolling=\"no\" frameborder=\"0\" allowfullscreen=\"true\" allow=\"autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share\"></iframe>";
            } elseif ($detectedType === 'video' || $detectedType === 'reel') {
                Log::info('Generating Video iframe for URL: ' . $embedtag . ' (including Reel)');
                $input['type'] = FacebookEmbed::TYPE_VIDEO; // Force Video type for Reels
                return "<iframe src=\"https://www.facebook.com/plugins/video.php?href={$encodedUrl}&show_text=0&width={$baseWidth}\" width=\"{$baseWidth}\" height=\"{$baseHeight}\" style=\"border:none;overflow:hidden\" scrolling=\"no\" frameborder=\"0\" allowfullscreen=\"true\" allow=\"autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share\"></iframe>";
            } elseif ($detectedType === null) {
                Log::warning('Unsupported URL type detected: ' . $embedtag);
                throw new \Exception('Unsupported Facebook URL type. Only Posts and Videos (including Reels) are supported.');
            }
        }

        // Return the original input if it's already an iframe or not a URL
        return $embedtag;
    }

    /**
     * Detect the content type based on the URL
     *
     * @param string $url
     * @return string|null
     */
    private function detectContentType($url)
    {
        if (strpos($url, '/posts/') !== false) return 'post';
        if (strpos($url, '/videos/') !== false) return 'video';
        if (strpos($url, '/reel/') !== false) return 'reel'; // Detected as reel but treated as video
        return null; // Invalid or unsupported URL (e.g., share links)
    }
}