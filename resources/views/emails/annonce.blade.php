<x-mail::message>
{!! nl2br(e($contenu)) !!}

<x-mail::button :url="$urlInscription">
Je m'inscris
</x-mail::button>

@if ($urlGroupe)
Rejoignez aussi notre groupe WhatsApp d'information : [{{ $urlGroupe }}]({{ $urlGroupe }})
@endif

{{ $site->nom_plateforme }}

<small>Vous recevez ce message car vous avez participé aux Foulées des Forces Armées de Côte d'Ivoire ou vous êtes inscrit(e) à nos annonces. [Ne plus recevoir ces messages]({{ $urlDesinscription }})</small>
</x-mail::message>
