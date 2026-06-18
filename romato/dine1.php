<?php include("header1.html")
?>
<head>
    <style>
        *{
            padding:0px;
            margin:0px;
        }
        .dine{
            height:1200px;
            width:100%;
            background-color:pink;
        }
        .r5{
            height:270px;
            width:100%;
            background-color:blue;
        }
        .r5 img{
            height:270px;
            width:100%;
            float:left;
        }
        .r6 h1{
            height:80px;
            width:100%;
            text-align:center;
            text-transform:uppercase;
            font-size:70px;
            color:white;
            background-color:green;}
        .r7{
            height:500px;
            width:100%;
        }
        .c6 img{
            height:500px;
            width:50%;
            float:left;
        }
        .c7 img{
            height:500px;
            width:50%;
            float:right;
        }
        .r8 h1{
            height:80px;
            width:100%;
            text-align:center;
            text-transform:uppercase;
            font-size:70px;
            color:white;
            background-color:orange;
        }
        .r9{
            height:270px;
            width:100%;
            background-color:red;
        }
        .c8 img{
            height:270px;
            width:33%;
            float:left;
        }
        .c9 img{
            height:270px;
            width:34%;
            float:left;
        }
        .c10 img{
            height:270px;
            width:33%;
            float:right;
        }
    </style>
</head>

<body>
    <div class="dine">
        <div class="r5">
            <img src="sunday1.jpg" height="270px" width="270px" alt="sunday damakka">
        </div>
        <div class="r6">
            <h1>category</h1>
        </div>
        <div class="r7">
            <div class="c6">
                <a href="foodie1.php"><img src="food.jpg" height="350px" width="350px" alt="foodie"></a>
            </div>
            <div class="c7">
                <a href="snacks.php"><img src="snack.jpg" height="350px" width="350px" alt="snacks"></a>
            </div>
        </div>
        <div class="r8">
            <h1>our partners</h1>  
        </div>
        <div class="r9">
            <div class="c8">
                <a href="https://mcdelivery.co.in/?dsrcode=0001&businessmodelid=18&gad_source=1&gclid=CjwKCAiA2JG9BhAuEiwAH_zf3lUXIA-y_bGq6YXPsZ6OT3mc62lQH_2GxzBLoXQ_1t4ernY7_MI1xBoCnsYQAvD_BwE">
                <img src="mc.jpg" height="270px" width="270px" alt=""></a>
            </div>
            <div class="c9">
            <a href="https://online.kfc.co.in/"><img src="kfc.jpg" height="270px" width="270px" alt=""></a>
            </div>
            <div class="c10">
            <a href="https://meatandeat.in/"><img src="eat.jpg" height="270px" width="270px" alt=""></a>
            </div>
        </div>
    </div>
</body>

<?php include("footer1.html")
?>