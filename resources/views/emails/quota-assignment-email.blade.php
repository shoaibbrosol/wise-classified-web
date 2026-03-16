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
            Quota Assignment Email!</p>
    </div>

    <div style="padding: 10px 30px;">
        <div>
            <h2>Dear {{$data['name']}}</h2>
            <p class="desc" style=" padding-bottom: 1rem;">
                We’re pleased to inform you that your account has been successfully assigned a new <br/>
                <b>Auction Sheet Verification quota bundle.</b>
                <br/>
                <br/>
                Here are the details of your allocation:
                <br/>
                <br/>
                <b>Quota Summary:</b>
                <br/>
                <br/>
                <b>Dealer Name:</b>{{$data['name']}}
                <br/>
                <br/>
                <b>Quota Assigned:</b> {{$data['quota']}} Verifications
                <br/>
                <br/>
                <b>Expiry Date:</b>{{$data['valid_date']}}
                <br/>
                <br/>
                <b>Transaction Number:</b>{{$data['transaction_number']}}
                <br/>
                <br/>
                <b>Attached Payment Receipt:</b>
                <br><br>
                <img src="{{ asset( $data['image1']) }}" alt="Payment Receipt" width="300" height="auto">

            </p>
        </div>
    </div>
</div>
</body>


</html>
