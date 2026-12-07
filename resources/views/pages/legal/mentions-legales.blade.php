<h2>Éditeur du site</h2>
<p>
    Le présent site est édité par le {{ $site->nom_plateforme }}, Comité d'Organisation des Foulées des Forces Armées de Côte d'Ivoire,
    organisation à but non lucratif.
</p>
<ul>
    @if ($site->adresse_postale)<li>Adresse : {{ $site->adresse_postale }}</li>@endif
    @if ($site->email_contact)<li>E-mail : <a href="mailto:{{ $site->email_contact }}">{{ $site->email_contact }}</a></li>@endif
    @if ($site->telephone_contact)<li>Téléphone : {{ $site->telephone_contact }}</li>@endif
    @if ($site->responsable_publication)<li>Responsable de la publication : {{ $site->responsable_publication }}</li>@endif
</ul>

@if ($site->hebergeur)
    <h2>Hébergement</h2>
    <p>{!! nl2br(e($site->hebergeur)) !!}</p>
@endif

<h2>Propriété intellectuelle</h2>
<p>
    Les textes, photographies, logos et éléments graphiques publiés sur ce site sont la propriété du {{ $site->nom_plateforme }}
    ou de leurs auteurs respectifs. Toute reproduction sans autorisation préalable est interdite. Les logos des partenaires
    restent la propriété de leurs titulaires.
</p>

<h2>Photographies</h2>
<p>
    Les photos des éditions sont prises lors d'événements publics. Toute personne qui souhaite le retrait d'une photo
    sur laquelle elle apparaît peut en faire la demande via la <a href="{{ route('contact') }}">page Contact</a> ; la photo sera retirée dans les meilleurs délais.
</p>

<h2>Liens externes</h2>
<p>
    Le site peut contenir des liens vers d'autres sites (partenaires, réseaux sociaux). Le comité n'est pas responsable de leur contenu.
</p>

<h2>Données personnelles et cookies</h2>
<p>
    Voir la <a href="{{ route('legal', 'confidentialite') }}">politique de confidentialité</a>
    et la <a href="{{ route('legal', 'cookies') }}">politique de cookies</a>.
</p>
