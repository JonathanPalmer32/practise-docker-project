<x-mail::message>
# {{ $reminder->title }}

@if ($reminder->body)
{{ $reminder->body }}

@endif
This reminder was set for {{ $reminder->remind_at->toDayDateTimeString() }} (UTC).

<x-mail::button :url="''">
Button Text
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
