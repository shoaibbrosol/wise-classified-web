<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            background-color: #F8FAFB;
            font-family: calibri;
        }

        .card1 {
            background-color: white;
            width: 500px;
            /* height: 800px; */
            border: 1px solid gray;
            margin: auto;
            border-radius: 10px;
        }

        h1,
        h3 {
            text-align: center;
            /* font-family: calibri; */
        }

        .congrats {
            text-align: left;
            /* font-family: calibri; */
            padding-left: 30px;
            padding-right: 30px;
            font-weight: 500;
        }

        .thanks {
            text-align: center;
            /* font-family: calibri; */
            padding-left: 30px;
            padding-right: 30px;
            font-weight: 500;
            background-color: #1bab6e;
            color: white;
        }

        .coupon h1 {
            background-color: #39f;
            margin-left: 70px;
            margin-right: 70px;
            color: white;
            /* font-family: calibri; */
            padding-top: 10px;
            padding-bottom: 10px;
            border-radius: 20px;
        }

        p a {
            text-align: center;
            text-decoration: none;
            color: #39f;
            padding-left: 5px;
            text-align: left;
            font-weight: 400;
        }

        .rev-btn {
            margin-left: 40px;
        }

        .rev-btn a {
            background-color: #39f;
            padding-left: 20px;
            padding-right: 20px;
            padding-top: 5px;
            padding-bottom: 5px;
            text-decoration: none;
            color: white;
            font-weight: 600;
            margin: 1rem;
            border-radius: 5px;
        }

        .rev-text {
            margin-left: 30px;
            margin-top: 10px;
        }

        .rev-text a {
            padding-left: 12px;
            padding-top: 5px;
            padding-bottom: 5px;
            text-decoration: none;
            color: #39f;
            font-weight: 600;
            margin: 1rem;
            border-radius: 5px;
        }

        .sm-icons img {
            width: 25px;
            padding-left: 10px;
        }

        .sm-icons li {
            display: inline-block;
            list-style: none;
        }
    </style>
</head>


<body>
<div class="card1">
    <h1>
        Notification for your request !
    </h1>
    <br>

    <p class="congrats">
        {{$data}}
    </p>

    <div>

    </div>


</div>


</body>

</html>
