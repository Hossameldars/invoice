<x-mail::message>
# اهلا بك

اضافة فاتورة جديدة

<x-mail::button :url="route('invoice_details', $invoice)">
عرض الفاتورة
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>