<p>
    Le {{ $site->nom_plateforme }} (Comité d'Organisation des Foulées des Forces Armées de Côte d'Ivoire) attache une grande
    importance à la protection de vos données personnelles. Cette page explique quelles données nous collectons,
    pourquoi, combien de temps nous les gardons et quels sont vos droits, conformément à la loi ivoirienne
    n° 2013-450 du 19 juin 2013 relative à la protection des données à caractère personnel.
</p>

<h2>Responsable du traitement</h2>
<p>
    Le {{ $site->nom_plateforme }}@if ($site->adresse_postale), {{ $site->adresse_postale }}@endif.
    @if ($site->email_contact) Contact : <a href="mailto:{{ $site->email_contact }}">{{ $site->email_contact }}</a>.@endif
</p>

<h2>Données collectées et finalités</h2>
<h3>Inscription à la course</h3>
<p>
    Nom, prénom, numéro WhatsApp, sexe, nationalité, parcours choisi et, si vous les indiquez, e-mail, date de naissance
    et numéro de CNI. Ces données servent à enregistrer votre inscription, attribuer votre numéro et votre languette,
    vous envoyer votre reçu, organiser la course (sécurité, logistique, classements) et vous contacter au sujet de votre participation.
    Base : votre consentement, donné en cochant la case prévue à cet effet.
</p>
<p>
    Si vous utilisez le scan de la CNI, la photo sert uniquement à pré-remplir le formulaire : elle n'est pas conservée
    avec votre inscription.
</p>
<h3>Annonces des prochaines éditions</h3>
<p>
    Si vous l'avez accepté lors de votre inscription, ou si vous vous êtes inscrit(e) aux annonces par e-mail,
    nous vous prévenons de l'ouverture des inscriptions des éditions suivantes (e-mail ou WhatsApp).
    Chaque message contient un lien pour ne plus en recevoir.
</p>
<h3>Formulaire de contact</h3>
<p>Nom, e-mail et message, utilisés uniquement pour vous répondre.</p>

<h2>Destinataires</h2>
<p>
    Les données sont destinées aux membres habilités du comité d'organisation. Elles peuvent être transmises, pour ce
    seul besoin, à des prestataires techniques qui agissent pour notre compte (hébergement du site, envoi des e-mails et
    des messages WhatsApp). Elles ne sont jamais vendues.
</p>

<h2>Durée de conservation</h2>
<p>
    Les données d'inscription sont conservées le temps nécessaire à l'organisation de l'édition et à l'information des
    participants sur les éditions suivantes. Vous pouvez à tout moment demander leur suppression.
    Les messages de contact sont supprimés une fois la demande traitée.
</p>

<h2>Vos droits</h2>
<p>
    Vous disposez d'un droit d'accès, de rectification, d'opposition et de suppression de vos données.
    Pour l'exercer, écrivez-nous via la <a href="{{ route('contact') }}">page Contact</a>@if ($site->email_contact) ou à
    <a href="mailto:{{ $site->email_contact }}">{{ $site->email_contact }}</a>@endif.
    Vous pouvez également saisir l'Autorité de Régulation des Télécommunications/TIC de Côte d'Ivoire (ARTCI).
</p>

<h2>Sécurité</h2>
<p>
    L'accès à l'espace d'administration est protégé par identifiant et mot de passe et réservé aux personnes habilitées.
</p>

<h2>Cookies</h2>
<p>Voir la <a href="{{ route('legal', 'cookies') }}">politique de cookies</a>.</p>
