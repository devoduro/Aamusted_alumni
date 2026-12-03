<!DOCTYPE html>
<html><body style="margin:0;background:#f3f4f6;font-family:Arial,Helvetica,sans-serif;color:#1f2937">
<table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:24px 12px">
  <table width="100%" style="max-width:560px;background:#fff;border-radius:12px;overflow:hidden" cellpadding="0" cellspacing="0">
    <tr><td style="background:#9E1C60;color:#fff;padding:20px 24px;font-size:18px;font-weight:bold">USTED Alumni Association</td></tr>
    <tr><td style="padding:24px">
      <p>Dear {{ $invoice->member->first_name }},</p>
      <p>Your <strong>{{ $invoice->plan->name }}</strong> for <strong>{{ $invoice->period_label }}</strong> is ready for payment.</p>
      <p style="font-size:28px;font-weight:bold;margin:16px 0;color:#9E1C60">GH₵ {{ number_format((float) $invoice->amount, 2) }}</p>
      <p>Tap the button, enter your Mobile Money number and approve the prompt on your phone. No login is needed.</p>
      <p style="margin:24px 0"><a href="{{ $url }}" style="background:#9E1C60;color:#fff;text-decoration:none;padding:14px 28px;border-radius:8px;display:inline-block;font-weight:bold">Pay now</a></p>
      <p style="font-size:12px;color:#6b7280">Button not working? Copy this link into your browser:<br><span style="word-break:break-all">{{ $url }}</span></p>
      <p style="font-size:12px;color:#6b7280">This link is personal to you. Please do not share it.</p>
    </td></tr>
  </table>
</td></tr></table></body></html>
