<?php

namespace App\Console\Commands;

use App\Models\VcardBlog;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class GenerateBlogSlugs extends Command
{
    protected $signature = 'blogs:generate-slugs';
    protected $description = 'Generate slugs for existing vCard blogs';

    public function handle()
    {
        $blogs = VcardBlog::all();
        foreach ($blogs as $blog) {
            $blog->slug = Str::slug($blog->title);
            $blog->save();
        }
        $this->info('Slugs generated successfully!');
    }
}
