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
            Ad Posted on Your Behalf by Support Team!</p>
    </div>
    <div style="padding: 10px 30px;">
        <div>
            <h2>Hi,</h2>
            <p class="desc" style=" padding-bottom: 1rem;">
                This is to inform you that an advertisement has been successfully posted on your behalf by our customer support team. Below are the details:
                <br/>
                <br/>
                <b>Ad Title:</b> {{$data['title']}}
                <br/>
                <b>Posted By:</b> {{$data['agent_name']}}
                <br/>
                <b>Date & Time:</b> {{$data['date']}}
                <br/>
                <b>Link:</b> {{$data['url']}}
                <br/>
                <br/>
                If you did not request this action or have any concerns, please contact our support 042 1111 09473 team immediately.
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