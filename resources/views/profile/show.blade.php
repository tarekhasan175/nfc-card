<!DOCTYPE html>
<html>

<head>
    <title>{{ $profile->first_name }} {{ $profile->last_name }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            text-align: center;
        }

        .card {
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 10px;
            display: inline-block;
        }

        .btn {
            padding: 10px 20px;
            background: #3490dc;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="card">
        <h1>{{ $profile->first_name }} {{ $profile->last_name }}</h1>
        <p>{{ $profile->job_title }} @ {{ $profile->company }}</p>
        <p>Email: {{ $profile->email }}</p>
        <p>Phone: {{ $profile->phone }}</p>
        <a href="{{ route('profile.vcard', $profile->slug) }}" class="btn">Save Contact</a>
    </div>
</body>

</html>