<?php

namespace Theme\Ripple\Http\Controllers;

use Botble\Base\Facades\EmailHandler;
use Botble\Contact\Events\SentContactEvent;
use Botble\Contact\Models\Contact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
use Throwable;

class LeadSubmissionController extends Controller
{
    private const SOURCE_LABELS = [
        'section-lead-form'   => 'Form Tư Vấn Đặc Quyền (Trước Footer)',
        'section-lead-form-2' => 'Form Nhận Đặc Quyền (Sau Section 5)',
        'section-lead-form-3' => 'Form Nhận Đặc Quyền (Sau Section 8)',
        'section-lead-form-4' => 'Form Nhận Đặc Quyền (Sau Section 12)',
        'footer-form'         => 'Form Footer (Section 14)',
        'quote-popup'         => 'Popup Đăng Ký Báo Giá',
    ];

    public function submit(Request $request): JsonResponse
    {
        // Layer 1: Honeypot trap
        if (trim((string) $request->input('website_url', '')) !== '') {
            return $this->errorResponse('Yêu cầu không hợp lệ.', 422);
        }

        // Layer 2: Render timestamp + JS XOR token check
        $formTs = (int) $request->input('_form_ts', 0);
        $jsToken = trim((string) $request->input('_js_token', ''));
        $expectedToken = (string) ($formTs ^ 7919);
        $elapsed = time() - $formTs;

        if ($formTs <= 0 || $jsToken === '' || ! hash_equals($expectedToken, $jsToken) || $elapsed < 2 || $elapsed > 86400) {
            return $this->errorResponse('Thao tác quá nhanh hoặc phiên biểu mẫu đã hết hạn. Vui lòng tải lại trang và thử lại.', 422);
        }

        // Layer 3: IP rate limiting (5 submissions / 10 minutes) via DB + UID-scoped temp counter
        $ip = (string) ($request->ip() ?: 'unknown');
        if ($this->isIpRateLimited($ip)) {
            return $this->errorResponse('Bạn đã gửi quá nhiều yêu cầu. Vui lòng thử lại sau ít phút.', 429);
        }

        // Layer 4: Validation & anti-spam content sanitization
        $name = $this->cleanText((string) $request->input('name', ''), 60);
        if (mb_strlen($name) < 2 || $this->containsSpamPattern($name)) {
            return $this->errorResponse('Vui lòng nhập họ tên hợp lệ (tối thiểu 2 ký tự, không chứa liên kết).', 422);
        }

        $rawPhone = (string) $request->input('phone', '');
        $phone = preg_replace('/[\s.\-()]+/', '', trim($rawPhone));
        if (! preg_match('/^(0|\+84)(3|5|7|8|9|2)[0-9]{7,9}$/', (string) $phone)) {
            return $this->errorResponse('Số điện thoại không hợp lệ. Vui lòng kiểm tra lại.', 422);
        }

        $phoneCooldownActive = Contact::query()
            ->where('phone', $phone)
            ->where('created_at', '>=', now()->subSeconds(120))
            ->exists();

        if ($phoneCooldownActive) {
            return $this->errorResponse('Số điện thoại này vừa đăng ký xong. Quý khách vui lòng đợi ít phút trước khi gửi lại.', 429);
        }

        $sourceKey = trim((string) $request->input('form_source', ''));
        $sourceLabel = self::SOURCE_LABELS[$sourceKey] ?? 'Landing Page Triton Crown';

        $rawEmail = trim((string) $request->input('email', ''));
        if ($rawEmail !== '') {
            if (mb_strlen($rawEmail) > 60 || ! filter_var($rawEmail, FILTER_VALIDATE_EMAIL)) {
                return $this->errorResponse('Địa chỉ email không hợp lệ.', 422);
            }

            $blacklistDomains = setting('blacklist_email_domains');
            if ($blacklistDomains) {
                $emailDomain = Str::after(strtolower($rawEmail), '@');
                $domains = collect(json_decode($blacklistDomains, true))->pluck('value')->all();
                if (in_array($emailDomain, $domains, true)) {
                    return $this->errorResponse('Email nằm trong danh sách hạn chế. Vui lòng dùng email khác.', 422);
                }
            }
        } elseif ($sourceKey !== 'quote-popup') {
            return $this->errorResponse('Vui lòng nhập địa chỉ email.', 422);
        }

        $interest = $this->cleanText((string) $request->input('subject', ''), 120);
        if ($interest !== '' && $this->containsSpamPattern($interest)) {
            return $this->errorResponse('Nội dung quan tâm không hợp lệ.', 422);
        }

        $dbEmail = $rawEmail !== ''
            ? mb_substr($rawEmail, 0, 60)
            : mb_substr('no-email-' . preg_replace('/[^0-9]/', '', (string) $phone) . '@tritoncrown.local', 0, 60);

        $subjectLine = $interest !== ''
            ? $interest
            : 'Đăng ký tư vấn — ' . $sourceLabel;

        $contentLines = [
            'Nguồn: ' . $sourceLabel,
            'Họ tên: ' . $name,
            'Số điện thoại: ' . $phone,
        ];
        if ($rawEmail !== '') {
            $contentLines[] = 'Email: ' . $rawEmail;
        }
        if ($interest !== '') {
            $contentLines[] = 'Loại hình quan tâm: ' . $interest;
        }
        $contentLines[] = 'IP: ' . $ip;

        try {
            $contact = new Contact();
            $contact->fill([
                'name'    => $name,
                'email'   => $dbEmail,
                'phone'   => mb_substr((string) $phone, 0, 60),
                'subject' => mb_substr($subjectLine, 0, 120),
                'content' => implode("\n", $contentLines),
                'status'  => 'unread',
            ]);
            $contact->save();

            try {
                event(new SentContactEvent($contact));

                $canSendMail = ! (config('mail.default') === 'sendmail' && ! is_executable('/usr/sbin/sendmail'));
                if ($canSendMail) {
                    $args = $rawEmail !== '' ? ['replyTo' => [$name => $rawEmail]] : [];
                    EmailHandler::setModule(CONTACT_MODULE_SCREEN_NAME)
                        ->setVariableValues([
                            'contact_name'    => $contact->name ?? 'N/A',
                            'contact_subject' => $contact->subject ?? 'N/A',
                            'contact_email'   => $rawEmail !== '' ? $rawEmail : 'N/A',
                            'contact_phone'   => $contact->phone ?? 'N/A',
                            'contact_address' => 'N/A',
                            'contact_content' => $contact->content ?? 'N/A',
                        ])
                        ->sendUsingTemplate('notice', null, $args);
                }
            } catch (Throwable $mailException) {
                $this->safeLog('Lead saved but email/event failed: ' . $mailException->getMessage());
            }

            return response()->json([
                'error'   => false,
                'message' => 'Cảm ơn Quý khách! Thông tin đăng ký đã được ghi nhận.',
            ]);
        } catch (Throwable $exception) {
            $this->safeLog('Lead save error: ' . $exception->getMessage());

            return $this->errorResponse('Không thể gửi yêu cầu lúc này. Quý khách vui lòng thử lại sau.', 500);
        }
    }

    private function isIpRateLimited(string $ip): bool
    {
        $dbHits = Contact::query()
            ->where('content', 'like', '%IP: ' . $ip . '%')
            ->where('created_at', '>=', now()->subMinutes(10))
            ->count();

        if ($dbHits >= 5) {
            return true;
        }

        try {
            $uid = function_exists('posix_geteuid') ? posix_geteuid() : get_current_user();
            $rateFile = sys_get_temp_dir() . '/tc_ldp_rate_' . $uid . '_' . sha1($ip);
            $now = time();
            $hits = [];

            if (is_file($rateFile)) {
                $decoded = json_decode((string) @file_get_contents($rateFile), true);
                if (is_array($decoded)) {
                    $hits = array_values(array_filter($decoded, fn ($ts) => is_int($ts) && ($now - $ts) < 600));
                }
            }

            if (count($hits) >= 5) {
                return true;
            }

            $hits[] = $now;
            @file_put_contents($rateFile, json_encode($hits), LOCK_EX);
        } catch (Throwable) {
            // Fall back cleanly to DB rate limit only
        }

        return false;
    }

    private function cleanText(string $value, int $maxLength): string
    {
        $stripped = trim((string) preg_replace('/\s+/', ' ', strip_tags($value)));

        return mb_substr($stripped, 0, $maxLength);
    }

    private function containsSpamPattern(string $value): bool
    {
        return (bool) preg_match('/(https?:\/\/|www\.|<script|\[url=|javascript:|<\/)/i', $value);
    }

    private function safeLog(string $message): void
    {
        try {
            info($message);
        } catch (Throwable) {
            // Ignore log permission issues across local web server UIDs
        }
    }

    private function errorResponse(string $message, int $status): JsonResponse
    {
        return response()->json([
            'error'   => true,
            'message' => $message,
        ], $status);
    }
}
