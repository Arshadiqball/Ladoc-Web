<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form Submission</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #1a1a1a; color: #d4af37; padding: 20px; text-align: center; }
        .content { background: #f9f9f9; padding: 20px; }
        .field { margin-bottom: 15px; }
        .field strong { display: inline-block; min-width: 100px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>New Contact Form Submission</h2>
        </div>
        <div class="content">
            <div class="field">
                <strong>Name:</strong> {{ $data['name'] }}
            </div>
            <div class="field">
                <strong>Email:</strong> {{ $data['email'] }}
            </div>
            @if(isset($data['phone']))
                <div class="field">
                    <strong>Phone:</strong> {{ $data['phone'] }}
                </div>
            @endif
            <div class="field">
                <strong>Subject:</strong> {{ $data['subject'] }}
            </div>
            <div class="field">
                <strong>Message:</strong><br>
                {{ $data['message'] }}
            </div>
        </div>
    </div>
</body>
</html>
