<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateEmailSubscriptionRequest;
use App\Models\EmailSubscription;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

class EmailSubscriptionController extends AppBaseController
{
    /**
     * @return Application|Factory|View
     */
    public function index(): View
    {
        return view('email_subscription.index');
    }

    /**
     * @return JsonResponse
     */
    public function store(CreateEmailSubscriptionRequest $request): JsonResponse
    {
        try {
            $user = Auth::user(); // Get the authenticated user
            if (!$user) {
                throw new \Exception('User not authenticated');
            }

            $emailSubscription = EmailSubscription::create([
                'email' => $request->input('email'),
                'user_id' => $user->id, // Optionally link to the user
            ]);
            \Log::info("Email subscription created: " . $emailSubscription->id);

            // Send WhatsApp message using the user's phone number
            $this->sendWhatsAppMessage($user, $request->input('email'));

            return response()->json([
                'success' => true,
                'message' => __('messages.placeholder.subscribed_successfully')
            ], 200);
        } catch (\Illuminate\Database\QueryException $e) {
            \Log::error("Database error in email subscription: " . $e->getMessage());

            if ($e->getCode() == 23000) {
                return response()->json([
                    'success' => false,
                    'message' => __('messages.placeholder.email_already_subscribed')
                ], 422);
            }

            return response()->json([
                'success' => false,
                'message' => 'A database error occurred: ' . $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            \Log::error("Unexpected error in email subscription: " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Send WhatsApp message using AiSensy API
     */
    private function sendWhatsAppMessage(User $user, string $email): void
{
    if (!$user->contact || !preg_match('/^[0-9]{10}$/', $user->contact)) {
        \Log::warning('Invalid or no phone number for user ID: ' . $user->id . ', contact: ' . ($user->contact ?? 'null'));
        return;
    }

    $apiKey = env('AISENSY_API_KEY');
    $campaignName = 'newsletter_subscription_welcome';
    $destination = '+91' . preg_replace('/[^0-9]/', '', $user->contact);

    $payload = [
        'apiKey' => $apiKey,
        'campaignName' => $campaignName,
        'destination' => $destination,
        'userName' => $user->full_name ?? ($user->name ?? 'Subscriber'),
    ];

    try {
        $response = Http::post('https://backend.aisensy.com/campaign/t1/api/v2', $payload);
        $responseData = $response->json();
        \Log::info('WhatsApp response: ', $responseData);
        if ($response->successful()) {
            \Log::info('WhatsApp message sent successfully: ', $responseData);
        } else {
            \Log::error('Failed to send WhatsApp message: ' . $response->status() . ' - ', $responseData);
        }
    } catch (\Exception $e) {
        \Log::error('Error sending WhatsApp message: ' . $e->getMessage());
    }
}
    /**
     * @return mixed
     */
    public function destroy(EmailSubscription $emailSubscription)
    {
        $emailSubscription->delete();

        return $this->sendSuccess('Email deleted successfully.');
    }
}