<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\VcardBlog;

class VcardBlogNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $blog;
    public $vcard;
    public $vcardName;
    public $blogTitle;
    public $blogSlug;

    public function __construct(VcardBlog $blog)
    {
        $this->blog = $blog;
        $this->vcard = $blog->vcard; // assuming relationship is defined
        $this->vcardName = $blog->vcard->name ?? 'A Vcard';
        $this->blogTitle = $blog->title;
        $this->blogSlug = $blog->slug;
    }

    public function build()
    {
        return $this->view('emails.vcard_blog_notification')
            ->subject("New Blog from {$this->vcardName}")
            ->with([
                'vcardName' => $this->vcardName,
                'blogTitle' => $this->blogTitle,
                'blogSlug' => $this->blogSlug,
                'vcard' => $this->vcard,
            ]);
    }
}
