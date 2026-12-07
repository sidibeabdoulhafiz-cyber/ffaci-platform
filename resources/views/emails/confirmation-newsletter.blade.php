<x-mail::message>
# Merci de votre intérêt

Pour recevoir les nouvelles du {{ $site->nom_plateforme }}, confirmez votre adresse en cliquant sur le bouton ci-dessous.

<x-mail::button :url="$urlConfirmation">
Confirmer mon inscription
</x-mail::button>

Si vous n'êtes pas à l'origine de cette demande, ignorez simplement ce message : vous ne recevrez rien.

{{ $site->nom_plateforme }}

<small>[Ne plus recevoir de messages]({{ $urlDesinscription }})</small>
</x-mail::message>
