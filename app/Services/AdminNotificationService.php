<?php

namespace App\Services;

use App\Models\Registration;
use App\Models\Contact;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AdminNotificationService
{
    /**
     * Format nomor telepon ke format internasional WhatsApp (628xxx).
     */
    public static function formatWhatsAppNumber(?string $phone): string
    {
        $raw = preg_replace('/[^0-9]/', '', $phone ?? '');
        if (str_starts_with($raw, '0')) {
            return '62' . substr($raw, 1);
        }
        if (str_starts_with($raw, '8')) {
            return '62' . $raw;
        }
        return $raw;
    }

    /**
     * Kirim notifikasi otomatis (Telegram & Email) saat ada calon siswa baru mendaftar.
     */
    public static function notifyNewRegistration(Registration $registration): void
    {
        try {
            $waPhone = self::formatWhatsAppNumber($registration->phone);
            $waMessage = "Halo {$registration->name}, terima kasih telah mendaftar program {$registration->program} di LPK Kiseki Indonesia. Kami dari Tim Admin LPK Kiseki Indonesia, ingin mengonfirmasi pendaftaran Anda dan menginformasikan tahapan selanjutnya.";
            $waUrl = "https://wa.me/{$waPhone}?text=" . urlencode($waMessage);
            $timestamp = now()->format('d M Y H:i');

            // 1. Notifikasi Telegram (jika TELEGRAM_BOT_TOKEN & TELEGRAM_CHAT_ID diatur di .env)
            $botToken = env('TELEGRAM_BOT_TOKEN');
            $chatId = env('TELEGRAM_CHAT_ID');

            if (!empty($botToken) && !empty($chatId)) {
                $telegramText = "🔔 <b>PENDAFTARAN SISWA BARU - LPK KISEKI</b>\n\n"
                    . "👤 <b>Nama:</b> " . e($registration->name) . "\n"
                    . "📧 <b>Email:</b> " . e($registration->email) . "\n"
                    . "📱 <b>No. WA:</b> " . e($registration->phone) . "\n"
                    . "🎓 <b>Program:</b> " . e($registration->program) . "\n"
                    . "💬 <b>Pesan:</b> " . e($registration->message ?: '-') . "\n"
                    . "🕒 <b>Waktu:</b> {$timestamp}\n\n"
                    . "👉 <a href=\"{$waUrl}\">Follow-Up via WhatsApp Sekarang</a>";

                Http::timeout(5)->post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                    'chat_id' => $chatId,
                    'text' => $telegramText,
                    'parse_mode' => 'HTML',
                    'disable_web_page_preview' => true,
                ]);
            }

            // 2. Notifikasi Email (jika ADMIN_NOTIFICATION_EMAIL diatur di .env)
            $adminEmail = env('ADMIN_NOTIFICATION_EMAIL');
            if (!empty($adminEmail)) {
                $subject = "[Pendaftar Baru] {$registration->name} - Program {$registration->program}";
                $htmlBody = "
                    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden;'>
                        <div style='background: #1e293b; color: #ffffff; padding: 20px; text-align: center;'>
                            <h2 style='margin: 0; font-size: 20px;'>Pendaftaran Calon Siswa Baru</h2>
                            <p style='margin: 5px 0 0; opacity: 0.8; font-size: 13px;'>LPK Kiseki Indonesia ({$timestamp})</p>
                        </div>
                        <div style='padding: 24px; background: #ffffff;'>
                            <table style='width: 100%; border-collapse: collapse; font-size: 14px;'>
                                <tr><td style='padding: 8px 0; color: #64748b; width: 130px;'><strong>Nama Lengkap</strong></td><td style='padding: 8px 0; color: #0f172a;'><strong>" . e($registration->name) . "</strong></td></tr>
                                <tr><td style='padding: 8px 0; color: #64748b;'><strong>Email</strong></td><td style='padding: 8px 0; color: #0f172a;'>" . e($registration->email) . "</td></tr>
                                <tr><td style='padding: 8px 0; color: #64748b;'><strong>No. WhatsApp</strong></td><td style='padding: 8px 0; color: #0f172a;'>" . e($registration->phone) . "</td></tr>
                                <tr><td style='padding: 8px 0; color: #64748b;'><strong>Program</strong></td><td style='padding: 8px 0; color: #1d4ed8;'><strong>" . e($registration->program) . "</strong></td></tr>
                                <tr><td style='padding: 8px 0; color: #64748b;'><strong>Pesan/Catatan</strong></td><td style='padding: 8px 0; color: #0f172a;'>" . nl2br(e($registration->message ?: '-')) . "</td></tr>
                            </table>
                            <div style='margin-top: 24px; text-align: center;'>
                                <a href='{$waUrl}' style='display: inline-block; background: #25D366; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 6px; font-weight: bold; font-size: 14px;'>Hubungi via WhatsApp (1-Klik)</a>
                            </div>
                        </div>
                    </div>
                ";

                Mail::html($htmlBody, function ($msg) use ($adminEmail, $subject) {
                    $msg->to($adminEmail)->subject($subject);
                });
            }
        } catch (\Throwable $e) {
            Log::warning('AdminNotificationService (Registration) notice: ' . $e->getMessage());
        }
    }

    /**
     * Kirim notifikasi otomatis saat ada pesan baru dari halaman Kontak.
     */
    public static function notifyNewContact(Contact $contact): void
    {
        try {
            $timestamp = now()->format('d M Y H:i');

            // 1. Notifikasi Telegram
            $botToken = env('TELEGRAM_BOT_TOKEN');
            $chatId = env('TELEGRAM_CHAT_ID');

            if (!empty($botToken) && !empty($chatId)) {
                $telegramText = "📩 <b>PESAN KONTAK BARU - LPK KISEKI</b>\n\n"
                    . "👤 <b>Nama:</b> " . e($contact->name) . "\n"
                    . "📧 <b>Email:</b> " . e($contact->email) . "\n"
                    . "📌 <b>Subjek:</b> " . e($contact->subject ?: '-') . "\n"
                    . "💬 <b>Pesan:</b> " . e($contact->message) . "\n"
                    . "🕒 <b>Waktu:</b> {$timestamp}";

                Http::timeout(5)->post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                    'chat_id' => $chatId,
                    'text' => $telegramText,
                    'parse_mode' => 'HTML',
                ]);
            }

            // 2. Notifikasi Email
            $adminEmail = env('ADMIN_NOTIFICATION_EMAIL');
            if (!empty($adminEmail)) {
                $subject = "[Pesan Kontak] " . ($contact->subject ?: 'Pertanyaan dari ' . $contact->name);
                $htmlBody = "
                    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden;'>
                        <div style='background: #1e293b; color: #ffffff; padding: 20px; text-align: center;'>
                            <h2 style='margin: 0; font-size: 20px;'>Pesan Kontak Baru</h2>
                            <p style='margin: 5px 0 0; opacity: 0.8; font-size: 13px;'>LPK Kiseki Indonesia ({$timestamp})</p>
                        </div>
                        <div style='padding: 24px; background: #ffffff;'>
                            <p><strong>Nama:</strong> " . e($contact->name) . "</p>
                            <p><strong>Email:</strong> " . e($contact->email) . "</p>
                            <p><strong>Subjek:</strong> " . e($contact->subject ?: '-') . "</p>
                            <p><strong>Pesan:</strong><br>" . nl2br(e($contact->message)) . "</p>
                        </div>
                    </div>
                ";

                Mail::html($htmlBody, function ($msg) use ($adminEmail, $contact, $subject) {
                    $msg->to($adminEmail)->replyTo($contact->email, $contact->name)->subject($subject);
                });
            }
        } catch (\Throwable $e) {
            Log::warning('AdminNotificationService (Contact) notice: ' . $e->getMessage());
        }
    }
}

