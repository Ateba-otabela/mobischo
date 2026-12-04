<h1>Nouveau message via le formulaire de contact Mobischo</h1>
<p><strong>Nom :</strong> {{ $visitorName }}</p>
<p><strong>Adresse e-mail :</strong> {{ $visitorEmail }}</p>
<p><strong>Objet :</strong> {{ $visitorSubject ?: 'Non renseigné' }}</p>
<p><strong>Message :</strong></p>
<pre style="font: inherit; white-space: pre-wrap;">{{ $visitorMessage }}</pre>
