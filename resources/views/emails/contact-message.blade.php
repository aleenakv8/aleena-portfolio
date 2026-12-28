
<h2>New Contact Message - Aleena's Portfolio</h2>

<p><strong>Name:</strong> {{ $contactMessage->name }}</p>

<p><strong>Email:</strong> {{ $contactMessage->email }}</p>

<p><strong>Subject:</strong> {{ $contactMessage->subject ?? 'No subject' }}</p>

<p><strong>Message:</strong></p>

<p>{{ $contactMessage->message }}</p>

<hr>

<p>Sent from your portfolio contact form.</p>
