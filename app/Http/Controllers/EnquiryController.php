<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateEnquiryRequest;
use App\Jobs\SendEmailJob;
use App\Mail\InquiryThankYouMail;
use App\Models\Enquiry;
use App\Mail\InquiryMail;
use App\Models\Vcard;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactUsMail;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log; // Added for logging
use Illuminate\Support\Facades\Http; // Added for HTTP requests

class EnquiryController extends AppBaseController
{
    /**
     * @throws Exception
     */
    public function index(Request $request, $id): \Illuminate\View\View
    {
        return view('enquiry.index');
    }

    public function store(CreateEnquiryRequest $request, Vcard $vcard)
    {
        $input = $request->all();
        $input['vcard_id'] = $vcard->id;
        $input['vcard_name'] = $vcard->name;
        $enquiry = Enquiry::create($input);

        if (isset($input['attachment']) && !empty($input['attachment'])) {
            $enquiry->addMedia($input['attachment'])->toMediaCollection(Enquiry::ATTACHMENT, config('app.media_disc'));
        }

        // Send Email to Vcard Owner
        $ownerEmail = empty($vcard->email) ? $vcard->user->email : $vcard->email;
        if (!empty($ownerEmail)) {
            Mail::to($ownerEmail)->send(new InquiryMail($input));
        }

        // Send Thank-You Email to User Who Submitted the Inquiry
        if (!empty($input['email'])) {
            Mail::to($input['email'])->send(new InquiryThankYouMail($input));
        }

        // Send WhatsApp message to user
        $this->sendWhatsAppMessage($vcard, $input['name'], $input['message'], $input['phone']);

        setLocalLang(getLocalLanguage());

        return $this->sendSuccess(__('messages.placeholder.enquiry_sent'));
    }

    /**
     * Send WhatsApp message using AiSensy API
     */
    private function sendWhatsAppMessage(Vcard $vcard, string $enquirerName, string $message, string $userPhone): void
    {
        if (!$userPhone || !preg_match('/^[0-9]{10}$/', $userPhone)) {
            Log::warning('Invalid or no phone number for user: ' . ($userPhone ?? 'null'));
            return;
        }

        $apiKey = env('AISENSY_API_KEY');
        $campaignName = env('AISENSY_ENQUIRY_CAMPAIGN_NAME', 'enquiry_notification_alert');
        $destination = '+91' . preg_replace('/[^0-9]/', '', $userPhone);

        $payload = [
            'apiKey' => $apiKey,
            'campaignName' => $campaignName,
            'destination' => $destination,
            'userName' => $vcard->name ?? 'vCard Owner',
            'templateParams' => [
                $enquirerName,
                $vcard->name,
                $message
            ],
        ];

        try {
            $response = Http::post('https://backend.aisensy.com/campaign/t1/api/v2', $payload);
            $responseData = $response->json();
            Log::info('WhatsApp response: ', $responseData);
            if ($response->successful()) {
                Log::info('WhatsApp message sent successfully: ', $responseData);
            } else {
                Log::error('Failed to send WhatsApp message: ' . $response->status() . ' - ', $responseData);
            }
        } catch (\Exception $e) {
            Log::error('Error sending WhatsApp message: ' . $e->getMessage());
        }
    }

    public function show($id): JsonResponse
    {
        $enquiry = Enquiry::with('vcard', 'media')->where('id', '=', $id)->first();
        return $this->sendResponse($enquiry, 'Testimonial successfully retrieved.');
    }

    /**
     * @return Application|Factory|View
     *
     * @throws Exception
     */
    public function enquiryList(Request $request): \Illuminate\View\View
    {
        return view('enquiry.list');
    }

    public function destroy(Enquiry $enquiry): JsonResponse
    {
        $enquiry->delete();

        return $this->sendSuccess('Enquiry deleted successfully.');
    }

    public function inquiriesAttachmentDownload($id)
    {
        try {
            $enquiry = Enquiry::findOrFail($id);

            $documentMedia = $enquiry->media[0];
            $documentPath = $documentMedia->getPath();

            if (config('app.media_disc') === 'public') {
                $documentPath = Str::after($documentMedia->getUrl(), '/uploads');
            }

            $file = Storage::disk(config('app.media_disc'))->get($documentPath);

            $headers = [
                'Content-Type' => $documentMedia->mime_type,
                'Content-Description' => 'File Transfer',
                'Content-Disposition' => "attachment; filename={$documentMedia->file_name}",
                'filename' => $documentMedia->file_name,
            ];

            return response($file, 200, $headers);
        } catch (Exception $e) {
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }
}