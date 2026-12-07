<x-mail::message>
Bonjour {{ $messageContact->nom }},

{!! nl2br(e($messageContact->reponse)) !!}

Cordialement,<br>
{{ $site->nom_plateforme }}

<x-mail::panel>
**Votre message du {{ $messageContact->created_at->translatedFormat('j F Y') }}**@if ($messageContact->sujet) ({{ $messageContact->sujet }})@endif :

{!! nl2br(e(\Illuminate\Support\Str::limit($messageContact->message, 1200))) !!}
</x-mail::panel>
</x-mail::message>
