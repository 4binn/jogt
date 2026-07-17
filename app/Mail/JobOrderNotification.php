<?php

namespace App\Mail;

use App\Models\JobOrder;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class JobOrderNotification extends Mailable
{
    use Queueable, SerializesModels;

    public JobOrder $jobOrder;
    public string $type;
    public string $roleName;

    /**
     * Create a new message instance.
     */
    public function __construct(JobOrder $jobOrder, string $type, string $roleName)
    {
        $this->jobOrder = $jobOrder;
        $this->type = $type;
        $this->roleName = $roleName;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $subjectMap = [
            'pending_signature' => 'Butuh Tanda Tangan: Job Order Baru ' . $this->jobOrder->job_number,
            'needs_assignment'  => 'Penugasan Baru: Job Order Masuk ' . $this->jobOrder->job_number,
            'completed'         => 'Selesai: Job Order Selesai Dikerjakan ' . $this->jobOrder->job_number,
            'assigned_to_tl'    => 'Penugasan Pekerjaan Baru: Job Order ' . $this->jobOrder->job_number,
        ];

        $subject = $subjectMap[$this->type] ?? 'Notifikasi Job Order ' . $this->jobOrder->job_number;

        return $this->subject($subject)
                    ->view('emails.job-order-notification');
    }
}
