{{-- Admin Invoice PDF View --}}
{{-- Reuses the shared emails/invoice.blade.php template --}}
@include('emails.invoice', ['order' => $order])
