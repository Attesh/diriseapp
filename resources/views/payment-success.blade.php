<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
</head>
<body>
<div class="screen un">
            <div class="border-top">
            </div>
            <div style="border-radius: 200px;height: 200px;width: 200px;background: #F8FAF5;margin: 0 auto;margin: 16px 3px 1px 96px;">
        <i class="checkmark"style="font-size: 134px;color: #54db00;">✓</i>
      </div>
            
            <h3>SUCCESS!</h3>
            <p>You have successfully payment of  <b>{{$currency}} {{$amount}}.</b>
            Transaction Id: {{$id ?? '-'}}</p>
            
            <!-- <a href="https://diriseapp.com/"><button id="btnClick" style="opacity: 1; transform: matrix(1, 0, 0, 1, -93, -96); box-shadow: rgba(90, 233, 186, 0.6) 0px 3px 20px 0px;margin-bottom:25px;">Home </button></a> -->
            <a href="{{$callback_url ?? '#'}}"><button id="btnClick" style="opacity: 1; transform: matrix(1, 0, 0, 1, -93, -96); box-shadow: rgba(90, 233, 186, 0.6) 0px 3px 20px 0px;margin-bottom:25px;">Home </button></a>

        </div>
        
       
</body>
<style>
    @import url('https://fonts.googleapis.com/css?family=Quicksand:300,400,500,700');

body{
    font-family: 'Quicksand', sans-serif;
    background-color: #E4F6FA;
}

.screen{
    cursor: pointer;
    position: absolute;
    left: 50%;
    top: 50%;
    -webkit-transform: translate(-50%, -50%);
    transform: translate(-50%, -50%);
    overflow: hidden;
    width: 378px;
    height: 487px;
    background-color: #fff;
    border-radius: 15px;
    box-shadow: 0 2 12px 0 rgba(0,0,0,0.1);
    text-align: center;
}

.screen #topIcon{
    position: absolute;
    left: 50%;
    top: 30%;
    -webkit-transform: translate(-50%, -50%);
    transform: translate(-50%, -50%);
}

.screen .border-top{
    position: absolute;
    top: 0;
    height: 10px;
    width: 100%;
    background-color: #5AE9BA;
}

.screen h3{
    font-weight: 700;
    font-size: 24px;
    color: #606060;
    letter-spacing: 0;
    position: absolute;
    left: 50%;
    top: 55%;
    -webkit-transform: translate(-50%, -50%);
    transform: translate(-50%, -50%);
}

.screen p{
    font-weight: 400;
    font-size: 16px;
    color: #616161;
    letter-spacing: 0.18px;
    position: absolute;
    left: 50%;
    top: 68%;
    width: 90%;
    -webkit-transform: translate(-50%, -50%);
    transform: translate(-50%, -50%);
}

.screen button{
    background: #5AE9BA;
    border: 1px solid #34E2A9;
    box-shadow: 0 3px 20px 0 rgba(90,233,186,0.60);
    border-radius: 100px;
    letter-spacing: 1.5px;
    font-weight: 500;
    color: #fff;
    padding-top: 2px;
    width: 186px;
    height: 40px;
    position: absolute;
    -webkit-transform: translate(-50%, -50%);
    transform: translate(-50%, -50%);
    bottom: -20%;
    opacity: 0;
    font-size: 13px;
  cursor: pointer;
}

.screen button:focus{
    outline:0;
  
  : pointer;
}
#Bubbles{
    visibility: hidden;
}

.un{
    -webkit-user-select: none; /* Safari */        
    -moz-user-select: none; /* Firefox */
    -ms-user-select: none; /* IE10+/Edge */
    user-select: none; /* Standard */
}

.tr{
    -webkit-transition: all 0.2s ease-in;
    -moz-transition: all 0.2s ease-in;
    -ms-transition: all 0.2s ease-in;
    -o-transition: all 0.2s ease-in;
    transition: all 0.2s ease-in;
}

.btn-overlay{
    
    background-color: #43d0f1;
    border: 0;
    color: #fff;
    opacity: 0.6;
    padding: 10px 15px;
    border-radius: 100px;
    font-size: 12px;
    letter-spacing: 0.8px;
    z-index: 999;
    width: 100px
}

.btn-overlay:hover{
    opacity: 1;
}

#restart{
    position: fixed;
    right: 10px;
    top: 10px;
}

#invert{
    position: fixed;
    right: 10px;
    top: 55px;
}
</style>
</html>