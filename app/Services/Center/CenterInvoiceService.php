<?php

namespace App\Services\Center;

use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class CenterInvoiceService
{
    /**
     * Send electronic invoice PDF for a confirmed order.
     *
     * @param int $orderId
     * @param iterable|null $items
     *
     * @return void
     */
    public function sendInvoiceForOrder(int $orderId, ?iterable $items = null): void
    {
        $order = DB::table('table_center_orders')->where('id', $orderId)->first();

        if (!$this->canSendInvoice($order)) {
            return;
        }

        try {
            $items = $items ?: DB::table('table_center_order_items')
                ->where('order_id', $orderId)
                ->get();
            $lead = DB::table('table_center_leads')->where('id', $order->lead_id)->first();
            $pdfPath = $this->generateInvoicePdf($order, $items, $lead);
            $centerName = setting('center.name', 'Trung tâm Đào tạo');

            Mail::send('center.emails.invoice_request', [
                'order' => $order,
                'items' => $items,
                'leadName' => $lead->ho_ten ?? 'Học viên',
                'leadEmail' => $lead->email ?? '',
                'centerName' => $centerName,
                'primaryColor' => setting('center.primary_color', '#0D1B3D'),
                'primaryDark' => setting('center.primary_dark', '#991b1b'),
                'contactEmail' => setting('center.contact_email', ''),
                'contactPhone' => setting('center.contact_phone', ''),
                'contactAddress' => setting('center.address', ''),
            ], function ($message) use ($order, $centerName, $pdfPath) {
                $message->to($order->vat_email)
                    ->bcc('support@edura.edu.vn')
                    ->subject("Hóa đơn điện tử cho đơn hàng {$order->order_code} - {$centerName}")
                    ->attach(storage_path('app/' . $pdfPath), [
                        'as' => 'hoa-don-' . $order->order_code . '.pdf',
                        'mime' => 'application/pdf',
                    ]);

                $this->setSender($message, $centerName);
            });

            DB::table('table_center_orders')->where('id', $orderId)->update([
                'invoice_pdf_path' => $pdfPath,
                'invoice_sent_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (Exception $e) {
            Log::warning('Electronic invoice email failed: ' . $e->getMessage());
        }
    }

    /**
     * Generate electronic invoice PDF for an order.
     *
     * @param object $order
     * @param iterable $items
     * @param object|null $lead
     *
     * @return string
     */
    public function generateInvoicePdf(object $order, iterable $items, ?object $lead = null): string
    {
        $existingPath = $order->invoice_pdf_path ?? null;
        $path = $existingPath ?: 'center_invoices/hoa-don-' . $order->order_code . '.pdf';

        if ($existingPath && Storage::disk('local')->exists($existingPath)) {
            return $existingPath;
        }

        $pdf = Pdf::loadView('center.invoices.electronic_invoice', [
            'order' => $order,
            'items' => $items,
            'lead' => $lead,
            'centerName' => setting('center.name', 'Trung tâm Đào tạo'),
            'sellerTaxCode' => setting('center.tax_code', ''),
            'sellerEmail' => setting('center.contact_email', ''),
            'sellerPhone' => setting('center.contact_phone', ''),
            'sellerAddress' => setting('center.address', ''),
        ])->setPaper('a4');

        Storage::disk('local')->put($path, $pdf->output());

        DB::table('table_center_orders')->where('id', $order->id)->update([
            'invoice_pdf_path' => $path,
            'updated_at' => now(),
        ]);

        return $path;
    }

    /**
     * Check whether an invoice can be sent.
     *
     * @param object|null $order
     *
     * @return bool
     */
    private function canSendInvoice(?object $order): bool
    {
        return $order
            && !empty($order->vat_requested)
            && !empty($order->vat_email)
            && empty($order->invoice_sent_at ?? null)
            && 'confirmed' === $order->trang_thai;
    }

    /**
     * Set the verified sender and reply-to the center contact email.
     *
     * @param Message $message
     * @param string $centerName
     *
     * @return void
     */
    private function setSender(Message $message, string $centerName): void
    {
        $message->from(config('mail.from.address'), $centerName);

        $contactEmail = setting('center.contact_email', '');
        if (filter_var($contactEmail, FILTER_VALIDATE_EMAIL)) {
            $message->replyTo($contactEmail, $centerName);
        }
    }
}
