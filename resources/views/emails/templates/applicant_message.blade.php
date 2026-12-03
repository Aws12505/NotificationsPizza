<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>{{ $subject ?? 'Message' }}</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
</head>

@php
    $headerParts = array_values(array_filter([
        $opening ?? null,
        isset($store) && $store !== '' ? 'Store '.$store : null,
    ]));
@endphp

<body style="margin:0; padding:0; background:#f4f4f5; color:#1f2937; font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f5;">
        <tr>
            <td align="center" style="padding:24px 12px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;">
                    <tr>
                        <td style="background:#ffffff; border:1px solid #e5e7eb; border-radius:8px; padding:28px 32px;">
                            @if (! empty($headerParts))
                                <p style="margin:0 0 20px 0; font-size:13px; line-height:1.5; color:#6b7280;">
                                    {{ implode(' · ', $headerParts) }}
                                </p>
                            @endif

                            <div style="font-size:15px; line-height:1.6; color:#1f2937;">
                                {!! $body_html ?? '' !!}
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding:16px 8px;">
                            <p style="margin:0; font-size:12px; line-height:1.5; color:#9ca3af;">
                                You are receiving this because you applied for a job with us.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
