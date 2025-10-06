<?php

namespace App\Http\Controllers;

use App\Http\Requests\SendMailRequest;
use App\Mail\SendEmail as MailSendEmail;
use App\Models\EmailSubscription;
use App\Models\SendEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SendMailController extends Controller
{
    /**
     * Display the send mail form and email logs.
     */
    public function index(): \Illuminate\View\View
    {
        // Fetch all emails for selection
        $newEmail = EmailSubscription::pluck('email', 'email')->toArray();
        $emailLogs = SendEmail::orderBy('created_at', 'desc')->get();

        return view('sadmin.send_mail.index', compact('newEmail', 'emailLogs'));
    }

    /**
     * Store a new email (sent or draft) without redirection.
     */
    public function store(SendMailRequest $request)
    {
        $input = $request->all();
        $status = $request->input('status', 'sent'); // Default to 'sent'

        // Validate based on status
        $request->validate([
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'custom_email' => $status === 'sent' ? 'required|array' : 'nullable|array',
        ]);

        try {
            // Save to database
            $sendEmail = SendEmail::create([
                'subject' => $input['subject'],
                'description' => $input['description'],
                'status' => $status,
            ]);

            // Send Email if status is 'sent'
            if ($status === 'sent' && isset($input['custom_email'])) {
                foreach ($input['custom_email'] as $email) {
                    Mail::to($email)->send(new MailSendEmail([
                        'subject' => $input['subject'],
                        'description' => $input['description'],
                        'email' => $email,
                    ]));
                }
            }

            // Return success response for AJAX
            return response()->json([
                'success' => true,
                'message' => $status === 'draft' ? 'Draft saved successfully!' : 'Mail sent successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Edit a draft email.
     */
    public function edit($id)
    {
        $email = SendEmail::findOrFail($id);
        $newEmail = EmailSubscription::pluck('email', 'email')->toArray();

        return view('sadmin.send_mail.edit', compact('email', 'newEmail'));
    }

    /**
     * Update a draft or sent email.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:draft,sent',
            'custom_email' => 'nullable|array',
        ]);

        try {
            $email = SendEmail::findOrFail($id);

            // Update email record
            $email->update([
                'subject' => $request->subject,
                'description' => $request->description,
                'status' => $request->status,
            ]);

            // Send email if status is 'sent'
            if ($request->status === 'sent' && isset($request->custom_email)) {
                foreach ($request->custom_email as $recipient) {
                    Mail::to($recipient)->send(new MailSendEmail([
                        'subject' => $request->subject,
                        'description' => $request->description,
                        'email' => $recipient,
                    ]));
                }
            }

            return response()->json([
                'success' => true,
                'message' => $request->status === 'draft' ? 'Draft updated successfully!' : 'Mail sent successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete an email or draft.
     */
    public function destroy($id)
    {
        try {
            $email = SendEmail::findOrFail($id);
            $email->delete();

            return response()->json([
                'success' => true,
                'message' => 'Email deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while deleting the email: ' . $e->getMessage()
            ], 500);
        }
    }
}
