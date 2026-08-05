<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\LabInventory;

class LabInventoryAlert extends Mailable
{
    use Queueable, SerializesModels;

    public $item;
    public $alertType; // 'agotado', 'critico', 'vencimiento'
    public $extraMessage;

    /**
     * Create a new message instance.
     */
    public function __construct(LabInventory $item, string $alertType, string $extraMessage = '')
    {
        $this->item = $item;
        $this->alertType = $alertType;
        $this->extraMessage = $extraMessage;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = 'Alerta de Inventario';
        if ($this->alertType === 'agotado') {
            $subject = '🚨 URGENTE: Ítem Agotado - ' . $this->item->descripcion_item;
        } elseif ($this->alertType === 'critico') {
            $subject = '⚠️ Alerta: Stock Crítico - ' . $this->item->descripcion_item;
        } elseif ($this->alertType === 'vencimiento') {
            $subject = '⏳ Aviso: Ítem por Vencer - ' . $this->item->descripcion_item;
        }

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.inventory.alert',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
