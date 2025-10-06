<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateYouTubeEmbedRequest;
use App\Http\Requests\UpdateYouTubeEmbedRequest;
use App\Models\YouTubeEmbed;
use App\Repositories\YouTubeEmbedRepository;
use Illuminate\Http\Request;

class YouTubeEmbedController extends AppBaseController
{
    private $youtubeEmbedRepo;

    public function __construct(YouTubeEmbedRepository $youtubeEmbedRepo)
    {
        $this->youtubeEmbedRepo = $youtubeEmbedRepo;
    }

    public function index(Request $request, $vcardId)
    {
        $youtubeEmbeds = YouTubeEmbed::where('vcard_id', $vcardId)->get();
        return $this->sendResponse($youtubeEmbeds, 'YouTube embeds retrieved successfully.');
    }

    public function store(CreateYouTubeEmbedRequest $request)
    {
        $input = $request->all();
        $this->youtubeEmbedRepo->store($input);
        return $this->sendSuccess(__('messages.placeholder.embedtag_created'));
    }

    public function edit(YouTubeEmbed $youtubeEmbed)
    {
        return $this->sendResponse($youtubeEmbed, 'youtubeembed successfully retrieved.');
    }

    public function update(UpdateYouTubeEmbedRequest $request, YouTubeEmbed $youtubeEmbed)
    {
        $input = $request->all();
        $this->youtubeEmbedRepo->update($input, $youtubeEmbed->id);
        return $this->sendSuccess(__('messages.placeholder.embedtag_updated'));
    }

    public function destroy($youtubeEmbed)
    {
        YouTubeEmbed::destroy($youtubeEmbed);
        return $this->sendSuccess('VCard service deleted successfully.');
    }
}