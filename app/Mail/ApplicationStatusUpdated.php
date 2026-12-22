<?php

namespace App\Mail;

use App\Enums\ApplicationStatus;
use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApplicationStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public string $statusValue;
    public string $statusLabel;
    public string $headline;
    public string $messageBody;
    public string $accentColor;

    public function __construct(public JobApplication $application)
    {
        $this->application->loadMissing(['user:id,name,email', 'jobListing:id,title,department']);

        $statusEnum = $this->application->status instanceof ApplicationStatus
            ? $this->application->status
            : ApplicationStatus::tryFrom((string) $this->application->status);

        $this->statusValue = $statusEnum?->value ?? (string) $this->application->status;
        $roleTitle = $this->application->jobListing?->title ?? 'posisi yang dilamar';

        [$this->statusLabel, $this->headline, $this->messageBody, $this->accentColor] = match ($this->statusValue) {
            ApplicationStatus::SCREENING->value => [
                'Dalam Seleksi',
                'Lamaran Anda sedang ditinjau',
                "Tim rekrutmen PT Talenvyra Sinergi Indonesia sedang meninjau CV Anda untuk posisi {$roleTitle}. Kami akan segera menghubungi Anda untuk tahap berikutnya.",
                '#4f46e5',
            ],
            ApplicationStatus::INTERVIEW->value => [
                'Tahap Wawancara',
                'Selamat! Anda lolos ke tahap wawancara',
                "Berdasarkan hasil evaluasi kami untuk posisi {$roleTitle}, Anda diundang untuk melanjutkan ke tahap wawancara. Tim HR kami akan segera mengirimkan jadwal melalui email ini.",
                '#0d254c',
            ],
            ApplicationStatus::HIRED->value => [
                'Diterima',
                'Selamat bergabung bersama Talenvyra!',
                "Dengan senang hati kami informasikan bahwa Anda telah diterima untuk posisi {$roleTitle} di PT Talenvyra Sinergi Indonesia. Tim HR kami akan menghubungi Anda terkait proses onboarding.",
                '#059669',
            ],
            ApplicationStatus::REJECTED->value => [
                'Belum Terpilih',
                'Pembaruan status lamaran Anda',
                "Terima kasih atas waktu dan ketertarikan Anda melamar posisi {$roleTitle}. Saat ini kami memutuskan untuk melanjutkan kandidat lain, namun profil Anda tetap tersimpan di Talent Pool kami untuk peluang di masa mendatang.",
                '#64748b',
            ],
            default => [
                'Diperbarui',
                'Status lamaran Anda diperbarui',
                "Terdapat pembaruan status pada lamaran Anda untuk posisi {$roleTitle}. Silakan masuk ke portal pelamar untuk melihat detail terbaru.",
                '#0d254c',
            ],
        };
    }

    public function envelope(): Envelope
    {
        $roleTitle = $this->application->jobListing?->title ?? 'TALENVYRA';

        return new Envelope(
            subject: "[TALENVYRA] Pembaruan Lamaran: {$roleTitle} — {$this->statusLabel}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.application-status-updated',
        );
    }
}