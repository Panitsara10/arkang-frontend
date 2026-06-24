<!DOCTYPE html>

<html>

<head>

    <title>Ar-Kang Collection Email Confirm.</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</head>

<body>
    <style>
         .email-button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        } 


        .email-button:hover {
            background-color: #0056b3;
        } 
    </style>

    <h1>{{ $mailData['title'] }}</h1>

    @if( isset($mailData['body_th_1']) )
        <div style="padding: 30px;
                    border: solid 1px black;
                    border-radius: 20px;
                    font-size: 18px;
                    background-color: rgb(246, 246, 246);
                    opacity: 0.8;
                    color: black;
                    text-align: center;
                    max-width: 60%;">

            <h4>{{ $mailData['body_th_1'] ?? ''}}</h4>

            <p>
                <a href="{{ url('confirmmail').'/'.$mailData['enc_val'] }}" class="btn btn-primary " role="button" data-bs-toggle="button" style="display: inline-block;
                    padding: 10px 20px;
                    background-color: #007bff;
                    color: #fff;
                    text-decoration: none;
                    border-radius: 5px;
                    font-weight: bold;
                    transition: background-color 0.3s ease;" >{{ $mailData['btn_th'] ?? 'ยืนยันอีเมล'}}</a>
            </p>

            <h4>{{ $mailData['body_th_2'] ?? '' }}</h4>
        </div>
    @endif

    @if( isset($mailData['body_th_1']) && isset($mailData['body_en_1']) )
        <hr style="border-top: 1px dashed black; margin-top: 50px;"/>
    @endif

    @if( isset($mailData['body_en_1']) )
        <div style="padding: 30px;
                    border: solid 1px black;
                    border-radius: 20px;
                    font-size: 18px;
                    background-color: rgb(246, 246, 246);
                    opacity: 0.8;
                    color: black;
                    text-align: center;
                    max-width: 60%; {{ isset($mailData['body_th_1'])?'margin-top: 50px;':'' }}">

            <h4>{{ $mailData['body_en_1'] ?? ''}}</h4>

            <p>
                <a href="{{ url('confirmmail').'/'.$mailData['enc_val'] }}" class="btn btn-primary " role="button" data-bs-toggle="button" style="display: inline-block;
                    padding: 10px 20px;
                    background-color: #007bff;
                    color: #fff;
                    text-decoration: none;
                    border-radius: 5px;
                    font-weight: bold;
                    transition: background-color 0.3s ease;" >{{ $mailData['btn_en'] ?? 'Confirm Email'}}</a>
            </p>

            <h4>{{ $mailData['body_en_2'] ?? '' }}</h4>
        </div>    
    @endif

    <br/>
    <br/>
    <br/>

    <p style="margin-bottom:0px;">Best regards,</p>
    <p style="margin-top:0px;">AR-KANG Collection Team</p>

 
    <br/>

    <img src="{{ url('').'/template/img/logo-dark-2.png' }}" width="170" alt="Arkangcollection">
    <!--<img src="https://www.arkangcollection.com/template/img/logo-dark-2.png" width="170" alt="Arkangcollection">-->
    <h5 style="margin-top:2px; margin-bottom:0px;">7 Ramkhamhaeng Soi 81/1, Huamark</h5>
    <h5 style="margin-top:2px; margin-bottom:0px;">Bangkapi, Bangkok 10240 Thailand</h5>
    <h5 style="margin-top:2px; margin-bottom:0px;">Tel : (66) 098 289 4869</h5>
    <h5 style="margin-top:2px; margin-bottom:0px;"><a href="{{ url('').'/' }}" target="_blank">{{ url('').'/' }}</a></h5>
    <!-- <h5 style="margin-top:2px; margin-bottom:0px;"><a href="http://www.arkangcollection.com" target="_blank">www.arkangcollection.com</a></h5>-->

</body>

</html>
