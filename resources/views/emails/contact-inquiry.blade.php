<!doctype html>
<html lang="en">
<body>
    @php($isTrialRequest = $contact['request_type'] === 'free_trial')
    <h1>{{ $isTrialRequest ? 'New free trial request' : 'New website enquiry' }}</h1>
    <p><strong>Name:</strong> {{ $contact['name'] }}</p>
    <p><strong>Email:</strong> {{ $contact['email'] }}</p>
    <p><strong>Phone:</strong> {{ $contact['phone'] ?? 'Not provided' }}</p>
    <p><strong>Programme:</strong> {{ $contact['programme'] }}</p>
    <p><strong>Message:</strong></p>
    <p style="white-space: pre-wrap">{{ $contact['message'] }}</p>
</body>
</html>
