<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vcards', function (Blueprint $table) {
            $table->id();
            $table->string('url_alias', 191)->unique();
            $table->string('name');
            $table->string('occupation');
            $table->text('description');
            $table->string('meta_name')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('first_name')->nullable();
            $table->text('last_name')->nullable();
            $table->string('email')->nullable();
            $table->string('region_code')->nullable();
            $table->double('phone')->nullable();
            $table->string('location')->nullable();
            $table->unsignedBigInteger('template_id')->nullable();
            $table->boolean('share_btn')->default(true);
            $table->boolean('status')->default(true);
            $table->string('company')->nullable();
            $table->string('job_title')->nullable();
            $table->string('gst_number', 15)->nullable();
            $table->string('password')->nullable();
            $table->boolean('branding')->default(false);
            $table->string('font_family')->default('Poppins')->nullable(); // Default Poppins for the main font_family
            $table->string('font_size')->nullable();
            
            $table->string('header_font_family')->nullable();
            $table->integer('header_font_size')->nullable();
            
            $table->string('services_font_family')->nullable();
            $table->integer('services_font_size')->nullable();
            
            $table->string('business_hours_font_family')->nullable();
            $table->integer('business_hours_font_size')->nullable();
            
            $table->string('banner_font_family')->nullable();
            $table->integer('banner_font_size')->nullable();
            
            $table->string('contact_font_family')->nullable();
            $table->integer('contact_font_size')->nullable();
            
            $table->string('testimonials_font_family')->nullable();
            $table->integer('testimonials_font_size')->nullable();
            
            $table->string('map_font_family')->nullable();
            $table->integer('map_font_size')->nullable();
            
            $table->string('newsletter_font_family')->nullable();
            $table->integer('newsletter_font_size')->nullable();
            
            $table->string('profile_details_font_family')->nullable();
            $table->integer('profile_details_font_size')->nullable();
            
            $table->string('event_font_family')->nullable();
            $table->integer('event_font_size')->nullable();
            
            $table->string('appointment_font_family')->nullable();
            $table->integer('appointment_font_size')->nullable();
            
            $table->string('gallery_font_family')->nullable();
            $table->integer('gallery_font_size')->nullable();
            
            $table->string('product_font_family')->nullable();
            $table->integer('product_font_size')->nullable();
            
            $table->string('blog_font_family')->nullable();
            $table->integer('blog_font_size')->nullable();
            
            $table->string('qr_code_font_family')->nullable();
            $table->integer('qr_code_font_size')->nullable();
            
            $table->string('timing_font_family')->nullable();
            $table->integer('timing_font_size')->nullable();
            

            $table->text('custom_css')->nullable();
            $table->text('custom_js')->nullable();
            $table->string('tenant_id', 191);
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('template_id')->references('id')->on('templates')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vcards');
    }

};
