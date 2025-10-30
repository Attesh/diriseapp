<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{$data->name ??''}}</title>
<style>
    /* body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f2f2f2;
    } */

    .container {
        width: 21cm; /* A4 width */
        height: 29.7cm; /* A4 height */
        margin: 0 auto; /* Center the container horizontally */
        padding: 20px;
        background-color: #fff;
        border-radius: 10px;
        /* box-shadow: 0 0 20px rgba(0, 0, 0, 0.1); */
    }
    
    /* .container {
        max-width: 350px;
        margin: 20px auto;
        padding: 20px;
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    } */
    
    h1 {
        text-align: center;
        color: #333;
    }
    
    h2 {
        color: #555;
    }
    
    p {
        line-height: 1.6;
        color: #666;
    }
    
    ul {
        padding-left: 20px;
    }
    
    .footer {
        text-align: center;
        color: #888;
        margin-top: 20px;
    }
    
    @media screen and (max-width: 150px) {
        .container {
            padding: 10px;
        }
    }
</style>
</head>
<body>
    <div class="container">
        {!! $data->content ??'' !!}
    </div>
</body>
</html>

