<?php

namespace App\Http\Controllers;

use App\Models\SmsMessage;
use App\Models\SmsTemplate;
use App\Models\SmsRecipient;
use App\Models\Member;
use App\Services\MNotifyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class SmsController extends Controller
{
    protected $mnotifyService;

    public function __construct(MNotifyService $mnotifyService)
    {
        $this->mnotifyService = $mnotifyService;
    }

    /**
     * Display SMS messages list.
     */
    public function index(Request $request)
    {
        $query = SmsMessage::with(['sender', 'template'])
                          ->orderBy('created_at', 'desc');

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%")
                  ->orWhereHas('sender', function($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Status filter
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Date range filter
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $smsMessages = $query->paginate(20);

        return view('sms.index', compact('smsMessages'));
    }

    /**
     * Show the form for creating a new SMS.
     */
    public function create()
    {
        $templates = SmsTemplate::active()->orderBy('name')->get();
        $members = Member::select('id', 'first_name', 'last_name', 'phone', 'program', 'faculty', 'department', 'graduation_year', 'gender', 'date_of_birth', 'class_of_degree')
                        ->whereNotNull('phone')
                        ->orderBy('first_name')
                        ->get();

        // Get filter options for alumni
        $programs = Member::distinct()->whereNotNull('program')->pluck('program')->filter()->sort()->values();
        $faculties = Member::distinct()->whereNotNull('faculty')->pluck('faculty')->filter()->sort()->values();
        $departments = Member::distinct()->whereNotNull('department')->pluck('department')->filter()->sort()->values();
        $graduationYears = Member::distinct()->whereNotNull('graduation_year')->pluck('graduation_year')->filter()->sort()->values();
        
        $genders = ['male' => 'Male', 'female' => 'Female'];
        
        $classOfDegree = [
            'first_class' => 'First Class',
            'second_class_upper' => 'Second Class Upper',
            'second_class_lower' => 'Second Class Lower',
            'third_class' => 'Third Class',
            'pass' => 'Pass'
        ];

        // Get balance from MNotify
        $balance = $this->mnotifyService->getBalance();

        // Get previously used sender names
        $senderNames = SmsMessage::distinct()
                                 ->whereNotNull('sender_name')
                                 ->pluck('sender_name')
                                 ->take(10);

        return view('sms.create', compact('templates', 'members', 'balance', 'programs', 'faculties', 'departments', 'graduationYears', 'genders', 'classOfDegree', 'senderNames'));
    }

    /**
     * Store a newly created SMS.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'message' => 'required|string|max:1600',
            'recipient_type' => 'required|in:all,members,program,faculty,department,custom',
            'program' => 'nullable|string',
            'faculty' => 'nullable|string',
            'department' => 'nullable|string',
            'graduation_year' => 'nullable|integer',
            'custom_recipients' => 'required_if:recipient_type,custom|array',
            'custom_recipients.*' => 'exists:members,id',
            'template_id' => 'nullable|exists:sms_templates,id',
            'sender_name' => 'nullable|string|max:11',
            'is_scheduled' => 'boolean',
            'scheduled_at' => 'required_if:is_scheduled,true|date|after:now',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Get recipients based on type
            $recipients = $this->getRecipients($request);

            if (empty($recipients)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No valid recipients found'
                ], 400);
            }

            // Calculate cost estimation
            $costEstimate = $this->mnotifyService->estimateCost($request->message, count($recipients));

            // Create SMS message record
            $smsMessage = SmsMessage::create([
                'sender_id' => Auth::id(),
                'template_id' => $request->template_id,
                'title' => $request->title,
                'message' => $request->message,
                'recipient_type' => $request->recipient_type,
                'recipient_filter' => $this->getRecipientFilter($request),
                'total_recipients' => count($recipients),
                'status' => 'pending',
                'scheduled_at' => $request->is_scheduled ? $request->scheduled_at : null,
                'estimated_cost' => $costEstimate['estimated_cost'],
                'sender_name' => $request->sender_name,
                'is_scheduled' => $request->boolean('is_scheduled'),
            ]);

            // Create recipient records
            foreach ($recipients as $recipient) {
                SmsRecipient::create([
                    'sms_message_id' => $smsMessage->id,
                    'member_id' => $recipient['member_id'] ?? null,
                    'phone_number' => $recipient['phone'],
                    'recipient_name' => $recipient['name'],
                    'status' => 'pending',
                ]);
            }

            // If not scheduled, send immediately
            if (!$request->boolean('is_scheduled')) {
                $this->sendSmsMessage($smsMessage);
            }

            // Update template usage count
            if ($request->template_id) {
                SmsTemplate::find($request->template_id)->incrementUsage();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $request->boolean('is_scheduled') ? 'SMS scheduled successfully' : 'SMS sent successfully',
                'sms_id' => $smsMessage->id,
                'cost_estimate' => $costEstimate
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('SMS creation failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create SMS. Please try again.'
            ], 500);
        }
    }

    /**
     * Display the specified SMS message.
     */
    public function show($id)
    {
        $smsMessage = SmsMessage::with(['sender', 'template', 'recipients.member'])
                               ->findOrFail($id);

        return view('sms.show', compact('smsMessage'));
    }

    /**
     * Send SMS message.
     */
    private function sendSmsMessage(SmsMessage $smsMessage)
    {
        try {
            $smsMessage->update(['status' => 'sending']);

            // Get all recipients with their member data
            $recipients = $smsMessage->recipients()->with('member')->get();
            
            $successCount = 0;
            $failedCount = 0;
            
            // Send personalized message to each recipient
            foreach ($recipients as $recipient) {
                // Personalize the message for this recipient
                $personalizedMessage = $this->personalizeMessage($smsMessage->message, $recipient);
                
                // Send to individual recipient
                $result = $this->mnotifyService->sendBulkSMS(
                    [$recipient->phone_number],
                    $personalizedMessage,
                    $smsMessage->sender_name
                );
                
                if ($result['success']) {
                    $recipient->update([
                        'status' => 'sent',
                        'sent_at' => now(),
                    ]);
                    $successCount++;
                } else {
                    $recipient->update([
                        'status' => 'failed',
                        'error_message' => $result['error'] ?? 'Unknown error',
                    ]);
                    $failedCount++;
                }
            }
            
            // Update overall message status
            $smsMessage->update([
                'status' => $failedCount === 0 ? 'sent' : ($successCount === 0 ? 'failed' : 'sent'),
                'sent_at' => now(),
                'successful_sends' => $successCount,
                'failed_sends' => $failedCount,
            ]);
            
            return true;

        } catch (\Exception $e) {
            Log::error('SMS sending failed: ' . $e->getMessage());
            $smsMessage->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Get recipients based on request type.
     */
    private function getRecipients(Request $request)
    {
        $recipients = [];
        $query = Member::whereNotNull('phone');

        // Apply filters based on recipient type and additional filters
        switch ($request->recipient_type) {
            case 'all':
                // No additional filters
                break;
            case 'members':
                // No additional filters
                break;
            case 'program':
                if ($request->program) {
                    $query->where('program', $request->program);
                }
                break;
            case 'faculty':
                if ($request->faculty) {
                    $query->where('faculty', $request->faculty);
                }
                break;
            case 'department':
                if ($request->department) {
                    $query->where('department', $request->department);
                }
                break;
            case 'custom':
                $query->whereIn('id', $request->custom_recipients);
                break;
        }

        // Apply additional filters if provided
        if ($request->filled('graduation_year')) {
            $query->where('graduation_year', $request->graduation_year);
        }
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }
        if ($request->filled('class_of_degree')) {
            $query->where('class_of_degree', $request->class_of_degree);
        }

        $members = $query->get();

        foreach ($members as $member) {
            if ($this->mnotifyService->isValidPhoneNumber($member->phone)) {
                $recipients[] = [
                    'member_id' => $member->id,
                    'phone' => $member->phone,
                    'name' => $member->first_name . ' ' . $member->last_name
                ];
            }
        }

        return $recipients;
    }

    /**
     * Get recipient filter for storage.
     */
    private function getRecipientFilter(Request $request)
    {
        $filter = ['type' => $request->recipient_type];

        // Add specific filters based on type
        if ($request->filled('program')) {
            $filter['program'] = $request->program;
        }
        if ($request->filled('faculty')) {
            $filter['faculty'] = $request->faculty;
        }
        if ($request->filled('department')) {
            $filter['department'] = $request->department;
        }
        if ($request->filled('graduation_year')) {
            $filter['graduation_year'] = $request->graduation_year;
        }
        if ($request->filled('gender')) {
            $filter['gender'] = $request->gender;
        }
        if ($request->filled('class_of_degree')) {
            $filter['class_of_degree'] = $request->class_of_degree;
        }
        if ($request->recipient_type === 'custom') {
            $filter['member_ids'] = $request->custom_recipients;
        }

        return $filter;
    }

    /**
     * Get SMS statistics.
     */
    public function stats(Request $request)
    {
        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);

        $stats = [
            'total_sent' => SmsMessage::sent()->count(),
            'total_pending' => SmsMessage::pending()->count(),
            'total_failed' => SmsMessage::failed()->count(),
            'total_scheduled' => SmsMessage::scheduled()->count(),
            'monthly_sent' => SmsMessage::sent()
                                    ->whereYear('sent_at', $year)
                                    ->whereMonth('sent_at', $month)
                                    ->count(),
            'total_cost' => SmsMessage::sent()->sum('actual_cost'),
            'success_rate' => $this->calculateSuccessRate(),
            'monthly_stats' => $this->getMonthlyStats($year),
        ];

        return response()->json($stats);
    }

    /**
     * Personalize message with member data.
     */
    private function personalizeMessage($message, $recipient)
    {
        $member = $recipient->member;
        
        if (!$member) {
            // If no member data, just use recipient name
            $message = str_replace('{{first_name}}', $recipient->recipient_name, $message);
            $message = str_replace('{{full_name}}', $recipient->recipient_name, $message);
            return $message;
        }
        
        // Replace all template variables with member data
        $replacements = [
            '{{first_name}}' => $member->first_name ?? '',
            '{{last_name}}' => $member->last_name ?? '',
            '{{full_name}}' => $member->full_name ?? '',
            '{{member_id}}' => $member->member_id ?? '',
            '{{email}}' => $member->email ?? '',
            '{{phone}}' => $member->phone ?? '',
            '{{program}}' => $member->program ?? '',
            '{{faculty}}' => $member->faculty ?? '',
            '{{department}}' => $member->department ?? '',
            '{{graduation_year}}' => $member->graduation_year ?? '',
            '{{class_of_degree}}' => $member->class_of_degree ?? '',
            '{{hall_residence}}' => $member->hall_residence ?? '',
            '{{current_position}}' => $member->current_position ?? '',
            '{{employer}}' => $member->employer ?? '',
            '{{city}}' => $member->city ?? '',
            '{{country}}' => $member->country ?? '',
        ];
        
        return str_replace(array_keys($replacements), array_values($replacements), $message);
    }

    /**
     * Calculate overall success rate.
     */
    private function calculateSuccessRate()
    {
        $total = SmsMessage::whereIn('status', ['sent', 'failed'])->sum('total_recipients');
        $successful = SmsMessage::sent()->sum('successful_sends');

        return $total > 0 ? round(($successful / $total) * 100, 2) : 0;
    }

    /**
     * Get monthly statistics.
     */
    private function getMonthlyStats($year)
    {
        return SmsMessage::sent()
                        ->whereYear('sent_at', $year)
                        ->selectRaw('MONTH(sent_at) as month, COUNT(*) as count, SUM(actual_cost) as cost')
                        ->groupBy('month')
                        ->orderBy('month')
                        ->get()
                        ->keyBy('month');
    }

    /**
     * Process scheduled SMS messages.
     */
    public function processScheduled()
    {
        $scheduledMessages = SmsMessage::scheduled()
                                     ->where('scheduled_at', '<=', now())
                                     ->get();

        $processedCount = 0;

        foreach ($scheduledMessages as $message) {
            $this->sendSmsMessage($message);
            $processedCount++;
        }

        return response()->json([
            'success' => true,
            'message' => "Processed {$processedCount} scheduled SMS messages"
        ]);
    }

    /**
     * Cancel scheduled SMS.
     */
    public function cancel($id)
    {
        $smsMessage = SmsMessage::findOrFail($id);

        if (!$smsMessage->canBeCancelled()) {
            return response()->json([
                'success' => false,
                'message' => 'This SMS cannot be cancelled'
            ], 400);
        }

        $smsMessage->update(['status' => 'cancelled']);

        return response()->json([
            'success' => true,
            'message' => 'SMS cancelled successfully'
        ]);
    }

    /**
     * Get delivery report.
     */
    public function deliveryReport($id)
    {
        $smsMessage = SmsMessage::with('recipients')->findOrFail($id);

        if ($smsMessage->mnotify_message_id) {
            $report = $this->mnotifyService->getDeliveryReport($smsMessage->mnotify_message_id);
            
            if ($report['success']) {
                $smsMessage->update([
                    'delivery_report' => $report['data']
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'data' => [
                'sms_message' => $smsMessage,
                'recipients' => $smsMessage->recipients,
                'delivery_report' => $smsMessage->delivery_report
            ]
        ]);
    }
}
