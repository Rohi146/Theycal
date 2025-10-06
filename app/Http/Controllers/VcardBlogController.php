<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateVcardBlogRequest;
use App\Http\Requests\UpdateVcardBlogRequest;
use App\Models\VcardBlog;
use App\Repositories\VcardBlogRepository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use App\Mail\VcardBlogNotification;
use App\Models\VcardEmailSubscription;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class VcardBlogController extends AppBaseController
{
    /**
     * @var VcardBlogRepository
     */
    private $vcardBlogRepo;

    /**
     * VcardBlogController constructor.
     */
    public function __construct(VcardBlogRepository $vcardBlogRepo)
    {
        $this->vcardBlogRepo = $vcardBlogRepo;
    }

    /**
     * @return Application|Factory|View
     */
    public function index(): \Illuminate\View\View
    {
        return view('vcards.blogs.index');
    }

    /**
     * Store a newly created blog.
     *
     * @return mixed
     */
    public function store(CreateVcardBlogRequest $request)
    {
        $input = $request->all();

        // ✅ Auto-generate slug from title
        $input['slug'] = Str::slug($input['title']);

        $blog = $this->vcardBlogRepo->store($input);

        // ✅ Fetch all subscribers for the vcard
        $subscribers = VcardEmailSubscription::where('vcard_id', $input['vcard_id'])->get();

        foreach ($subscribers as $subscriber) {
            Mail::to($subscriber->email)->send(new VcardBlogNotification($blog));
        }

        return $this->sendResponse($blog, __('messages.flash.create_blog'));
    }

    /**
     * Edit a blog.
     *
     * @return mixed
     */
    public function edit(VcardBlog $vcardBlog)
    {
        return $this->sendResponse([
            'id' => $vcardBlog->id,
            'title' => $vcardBlog->title,
            'slug' => $vcardBlog->slug, // ✅ Include slug in response
            'description' => $vcardBlog->description,
        ], 'VCard Blog successfully retrieved.');
    }

    /**
     * Update the specified blog.
     *
     * @return mixed
     */
    public function update(UpdateVcardBlogRequest $request, VcardBlog $vcardBlog)
    {
        $input = $request->all();

        // ✅ Update slug if title is changed
        if ($request->has('title') && $request->title !== $vcardBlog->title) {
            $input['slug'] = Str::slug($request->title);
        }

        $blog = $this->vcardBlogRepo->update($input, $vcardBlog->id);

        return $this->sendResponse($blog, __('messages.flash.update_blog'));
    }

    
    /**
     * Delete a blog.
     *
     * @return mixed
     */
    public function destroy(VcardBlog $vcardBlog)
    {
        $vcardBlog->clearMediaCollection(VcardBlog::BLOG_PATH);
        $vcardBlog->delete();

        return $this->sendSuccess(__('messages.flash.delete_blog'));
    }
public function uploadEditorImage(Request $request)
{
    try {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $file = $request->file('image');
        $randomId = uniqid();
        $path = "vcards/blogs/{$randomId}";
        $filename = $file->getClientOriginalName();
        $file->move(public_path("uploads/{$path}"), $filename);

        $imageUrl = url("uploads/{$path}/{$filename}");
        \Log::info('Image URL: ' . $imageUrl);

        return $this->sendResponse(['url' => $imageUrl], 'Image uploaded successfully.');
    } catch (\Exception $e) {
        return $this->sendError('Failed to upload image: ' . $e->getMessage());
    }
}

}
