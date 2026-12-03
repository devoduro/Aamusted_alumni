<?php

namespace App\Services;

use App\Models\Announcement;
use App\Models\Job;
use App\Models\Member;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

/** Sends an announcement or a job opportunity to alumni by email and/or SMS (SMS goes through Speso when SMS_PROVIDER=speso). */
class MemberBroadcaster
{
    public function __construct(private MNotifyService $sms) {}

    public function announcement(Announcement $a, bool $email, bool $sms): array
    {
        $url = route('announcements.show', $a);
        $body = Str::limit(trim(strip_tags($a->content)), 600);

        return $this->deliver(Member::active(), $email, $sms, "Announcement: {$a->title}", $body, $url,
            'USTED Alumni: ' . Str::limit($a->title, 60) . '. ' . Str::limit(trim(strip_tags($a->content)), 90) . " {$url}", false);
    }

    public function job(Job $j, bool $email, bool $sms): array
    {
        $url = route('jobs.show', $j);
        $meta = collect([$j->company, $j->location, $j->application_deadline ? 'Deadline ' . $j->application_deadline->format('d M Y') : null])->filter()->implode(' · ');
        $body = $meta . "\n\n" . Str::limit(trim(strip_tags((string) $j->description)), 500);

        return $this->deliver(Member::active(), $email, $sms, "Job opportunity: {$j->title}", $body, $url,
            'USTED Alumni job: ' . Str::limit($j->title, 50) . ($j->company ? " at {$j->company}" : '') . ". Details & apply: {$url}", true);
    }

    private function deliver($members, bool $email, bool $sms, string $subject, string $body, string $url, string $smsText, bool $jobAlert): array
    {
        $stats = ['emailed' => 0, 'texted' => 0, 'failed' => 0];
        $members->orderBy('id')->chunkById(100, function ($chunk) use ($email, $sms, $subject, $body, $url, $smsText, $jobAlert, &$stats) {
            foreach ($chunk as $m) {
                if ($email && filled($m->email) && ($m->receive_newsletter !== false) && (! $jobAlert || $m->receive_job_alerts !== false)) {
                    try {
                        Mail::send('emails.broadcast', ['name' => $m->first_name, 'subject' => $subject, 'body' => $body, 'url' => $url], fn ($msg) => $msg->to($m->email)->subject($subject));
                        $stats['emailed']++;
                    } catch (Throwable $e) {
                        report($e);
                        $stats['failed']++;
                    }
                }
                if ($sms && filled($m->phone) && $m->receive_sms !== false && (! $jobAlert || $m->receive_job_alerts !== false)) {
                    $r = $this->sms->sendSMS($m->phone, $smsText);
                    ($r['success'] ?? false) ? $stats['texted']++ : $stats['failed']++;
                }
            }
        });

        return $stats;
    }
}
