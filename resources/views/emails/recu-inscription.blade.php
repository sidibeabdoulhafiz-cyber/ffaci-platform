<x-mail::message>
# Bonjour {{ $p->prenom }},

Votre inscription à la {{ $p->edition?->nom }} édition des Foulées des Forces Armées de Côte d'Ivoire est bien enregistrée.

<x-mail::panel>
**Numéro d'inscription : {{ $p->numero_inscription }}**<br>
Parcours : {{ $p->parcours?->nom }}<br>
@if ($p->edition?->date_debut)
Date : {{ $p->edition->date_debut->translatedFormat('d F Y') }}@if ($p->edition->horaires), {{ $p->edition->horaires }}@endif<br>
@endif
@if ($p->edition?->lieu)
Lieu : {{ $p->edition->lieu }}
@endif
</x-mail::panel>

<x-mail::button :url="$urlRecu">
Voir et imprimer mon reçu
</x-mail::button>

@if ($site->whatsapp_groupe_url)
Pour suivre toutes les annonces, rejoignez notre groupe WhatsApp : [{{ $site->whatsapp_groupe_url }}]({{ $site->whatsapp_groupe_url }})
@endif

À très vite sur la ligne de départ,<br>
{{ $site->nom_plateforme }}
</x-mail::message>
