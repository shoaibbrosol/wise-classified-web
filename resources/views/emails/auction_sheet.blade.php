<!DOCTYPE html>
<html>

<head>
    <title>Auction Sheet</title>
</head>

<body>
    <h2>Dear {{ $data['name'] }},</h2>
    <p>
        Thank you for choosing Wise Wheels. Please find the link below to get your requested Auction Sheet.
    </p>
    <p>
        <a href="{{ url('/auction-sheet-pdf/' . $data['chassis_number'] . '/' . $data['id']) }}" target="_blank"
            style="display: inline-block; padding: 10px 20px; color: green; text-decoration: none; border: 1px solid green; border-radius: 5px; font-weight: bold;">
            Download Your Auction Sheet
        </a>
    </p>


    <p>Thank you!</p>
</body>

</html>