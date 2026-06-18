<?php include("header1.html")
?>

<head>
    <style>
        * {
            padding: 0px;
            margin: 0px;
        }

        about {
            height: 700px;
            width: 100%;
        }

        .r26 {
            height: 700px;
            width: 100%;
            background-color: green;
        }

        .c43 {
            background-color: black;
            height: 700px;
            width: 700px;
            float: left;
        }

        .c44 {
            height: 700px;
            width: calc(100% - 700px);
            float: right;
            background-color: blue;

        }

        .c44 p {
            top: 8%;
            position: relative;
            text-transform: capitalize;
            font-size: 20px;
            color: white;

        }

        .c44 h3 {
            top: 4%;
            position: relative;
            font-size: 25px;
            text-align: center;
            text-transform: uppercase;
            color: yellow;
        }
    </style>

</head>

<body>
    <about>
        <div class="r26">
            <div class="c43">
                <img src="aboutromato.jpg" height="700px" width="700px" alt="company_image" style="border-radius:50%;">
            </div>
            <div class="c44">
                <br>
                <h3>About</h3>
                <br>
                <p align="left" style="color:white;">Romato is a popular online food delivery and restaurant discovery
                    platform that connects users with restaurants and food outlets in their area. Founded in 2008 by
                    Deepinder Goyal and Pankaj Chaddah in India, the company started as a restaurant listing and review
                    website. Over the years, it has evolved into a comprehensive food services platform, offering
                    restaurant menus, user reviews, and online ordering services. Romato operates in multiple countries
                    and has expanded its services to include food delivery, table reservations, and even grocery
                    delivery in some regions.
                </p><br>

                <p align="left">One of Romato’s biggest strengths is its vast restaurant database, which allows users to
                    search for eateries based on cuisine, location, pricing, and ratings. Users can also leave reviews
                    and upload photos, helping others make informed dining choices. The platform uses AI-driven
                    algorithms to personalize recommendations based on a user’s preferences and browsing history. This
                    feature has helped Romato build a loyal customer base and remain competitive in the growing food
                    tech industry.
                </p><br>

                <p align="left">Romato’s food delivery service has been a game-changer, especially with the increasing
                    demand for online food ordering. The company partners with thousands of restaurants and has a
                    network of delivery executives who ensure fast and efficient deliveries. The introduction of Romato
                    Gold, a premium subscription service, provided additional benefits such as discounts and
                    complimentary dishes, further attracting customers. Over time, Romato has also integrated cloud
                    kitchens, allowing restaurants to expand their reach without opening physical outlets.Apart from
                    food delivery, Romato has ventured into sustainability initiatives, such as reducing plastic waste
                    and promoting eco-friendly packaging. The company has also introduced initiatives like "Feeding
                    India," which aims to combat hunger by redistributing surplus food to those in need.
                </p>

            </div>
        </div>
    </about>

</body>

<?php include("footer1.html")
?>