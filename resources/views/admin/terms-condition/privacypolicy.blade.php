{{-- <!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{$data->name ??''}}</title>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f2f2f2;
    }
    
    .container {
        max-width: 800px;
        margin: 20px auto;
        padding: 20px;
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    }
    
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
    
    @media screen and (max-width: 600px) {
        .container {
            padding: 10px;
        }
    }
</style>
</head>
<body>
    {!! $data->content ??'' !!}
</body>
</html> --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$data->name ?? ''}}</title>
    <style>
        /* Your existing styles here */
    </style>
</head>
<body dir="auto" lang="ar">
    <div class="container">
        <h1>{{$data->name ?? ''}}</h1>
        <div>
            <!-- English Content -->
            {!! $data->content ?? '' !!}
        </div>
        {{-- <div>
            <!-- Arabic Content -->
            {!! $data->arab_content ?? '' !!}
        </div> --}}
    </div>
</body>
</html>
