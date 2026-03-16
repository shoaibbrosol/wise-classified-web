<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Notify Email</title>
</head>

<body>

<div style="background-color: white;
            min-width: 320px;
            max-width: 671px;
            margin: auto;
            font-family: 'Inter', sans-serif;">

    <div class="main"
         style="display: block !important; text-align:center; padding-top: 1rem; padding-bottom: 1rem; justify-content: center;margin:auto ;background-color: #008000;">
        <p class="sub-heading" style="color:#fff; font-size:29px; padding-left: 20px; line-height:35px;">
            Auction Sheet Payment Rejection!</p>
    </div>

    <div style="padding: 10px 30px;">
        <div>
            <h2>Dear {{$data['name']}}</h2>
            <p class="desc" style=" padding-bottom: 1rem;">
                The transaction slip record don’t match with our records that’s
                why your request has been cancelled
                kindly contact support for more details.
                <br/>
                <br/>
                <br/>
                <br/>
                <br/>
                Thank you,
            </p>
        </div>
    </div>
</div>
</body>


</html>
