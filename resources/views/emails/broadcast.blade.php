<!DOCTYPE html>
<html><body style="margin:0;background:#f3f4f6;font-family:Arial,Helvetica,sans-serif;color:#1f2937">
<table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:24px 12px">
  <table width="100%" style="max-width:560px;background:#fff;border-radius:12px;overflow:hidden" cellpadding="0" cellspacing="0">
    <tr><td style="background:#9E1C60;color:#fff;padding:20px 24px;font-size:18px;font-weight:bold">USTED Alumni Association</td></tr>
    <tr><td style="padding:24px">
      <p>Dear {{ $name }},</p>
      <h2 style="margin:0 0 12px;font-size:18px">{{ $subject }}</h2>
      <div style="white-space:pre-line;line-height:1.5">{{ $body }}</div>
      <p style="margin:24px 0"><a href="{{ $url }}" style="background:#9E1C60;color:#fff;text-decoration:none;padding:12px 24px;border-radius:8px;display:inline-block;font-weight:bold">View details</a></p>
    </td></tr>
  </table>
</td></tr></table></body></html>
