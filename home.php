<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE-edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>home</title>
        <link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>        <!--cdn link-->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <!--header starts-->
        <section class="header">
            <a href="home.php"> <img class="logo" src="images/logo.jpg" alt=""></a>
            <nav class="navbar">
                <a href="home.php" >Home</a>
                <a href="about.php" >About</a>
                <a href="packages.php" >Packages</a>
                <a href="Hotels & Flights .php" >Hotels & Flights</a>
                <a href="book.php" >Book</a>
                <div id="menu-btn" class="fas fa-bars"></div>
                <lidiv><a href="admin/loginform.php"  onclick="javascript:window.open('index.php#section-1','_self')">Admin</a></div>

                </nav>
        </section>

         <!--header ends-->
         
            <!--home section starts -->
            <section class="home">
                <div class="swiper home-slider">
                    <div class="swiper-wrapper">

                        <div class="swiper-slide slide" style="background:url(images/heading1.jpg)no-repeat">
                            <div class="content">
                                <span>Explore,discover,travel</span>
                                <h3>Travel arround the world</h3>
                                <a href="packages.php" class="btn">Discover more</a>
                            </div>
                        </div>

                        <div class="swiper-slide slide" style="background:url(images/heading2.jpg)no-repeat">
                            <div class="content">
                                <span>Explore,discover,travel</span>
                                <h3>Discover the new places</h3>
                                <a href="packages.php" class="btn">Discover more</a>
                            </div>
                        </div>

                        <div class="swiper-slide slide" style="background:url(images/heading3.jpg)no-repeat">
                            <div class="content">
                                <span>Explore,discover,travel</span>
                                <h3>Make your tour worthwile</h3>
                                <a href="packages.php" class="btn">Discover more</a>
                            </div>
                        </div>
                    </div>
    
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                        </div>
            </section>
            <div></div>
                    <!--home section ends -->
                    
            <!--services section starts-->

            <section class="services">
                <h1 class="heading-title">Our services</h1>
                <div class="box-container">
                    <div class="box">
                        <img class="img" src="images/adventure.png" alt="">
                        <h3>Adventure</h3>
                    </div>
                    <div class="box">
                        <img class="img" src="images/destination.png" alt="">
                        <h3>Tour guide</h3>
                    </div>

                    <div class="box">
                        <img class="img" src="images/backpack.png" alt="">
                        <h3>Trekking</h3>
                    </div>

                    <div class="box">
                        <img class="img" src="images/fire.png" alt="">
                        <h3>Camp fire</h3>
                    </div> 

                    <div class="box">
                        <img class="img" src="images/street-sign.png" alt="">
                        <h3>Off road</h3>
                    </div>
                    
                    <div class="box">
                        <img class="img" src="images/tent.png" alt="">
                        <h3>Camping</h3>
                    </div> 
                </div>
            </section>
                <!--services section ends-->
            <!--home about section starts-->
                <section class="home-about">
                    <div class="image">
                        <img src="images\pexels-nappy-1058958.jpg">
                    </div>
                    <div class="content">
                        <h3>About us</h3>
                        <p>We are a team of passionate travelers who believe in creating unforgettable experiences for our clients.
                     we have the expertise to plan and execute your dream vacation. Our mission is to provide exceptional service, personalized attention to every client. Whether you're looking for a relaxing beach getaway, or a cultural immersion, we've got you covered.
                      Let us take care of the details so you can focus on making memories that will last a lifetime. 
                            Choose us for your next travel adventure and discover the world with confidence and ease.</p>
                            <a href="about.php" alt="" class="btn">Read more</a>

                    </div>

                </section>

                    <!--home about section ends-->

            <!--home packages section starts-->
                <section class="home-packages">
                    <H1 class="heading-title">Our packages</H1>
                    <div class="box-container">

                            <div class="box">
                                <div class="image">
                                    <img src="images/packages.jpg" alt=""style="height: -webkit-fill-available; margin-left:-2rem; margin-top:2rem;width: 100%;padding-right: 2rem;">
                                </div>
                                <div class="content">
                                <h3>Découvrez le Château d'Inveraray</h3>
                                    <p>Découverte de l'histoire et de l'architecture de l'Écosse, 
                                    les paysages des West Highlands l'Angleterre.</p>
                                <a href="book.php" class="btn">Book Now</a>
                                </div>
                            </div>

                        <div class="box">
                            <div class="image">
                                    <img src="images/packages 1 (1).jpg" alt="" style="height: -webkit-fill-available; margin-left:-2rem; margin-top:2rem;width: 100%;padding-right: 2rem;">
                            </div>
                            <div class="content">
                                <h3>Découvrez le Château de Brissac en France</h3>
                                <p>un magnifique château français. Avec ses sept étages,
                                     ce château est réputé pour son histoire riche en légendes.</p>
                                <a href="book.php" class="btn">Book Now</a>
                            </div>
                         </div>

                            <div class="box">
                                <div class="image">
                                    <img src="images/packages 1 (2).jpg" alt="" style="height: -webkit-fill-available; margin-left:-2rem; margin-top:2rem;width: 100%;padding-right: 2rem;">
                                </div>
                                <div class="content">
                                    <h3>Séjour à Édimbourg et le Château d'Édimbourg</h3>
                                    <p>Profitez d'un séjour inoubliable dans ville d'Édimbourg,
                                         la Galerie nationale d'Écosse et le Palais de Holyrood.</p>
                                    <a href="book.php" class="btn">Book Now</a>
                                 </div>
                            </div>

                    </div>
                    <div class="load-more"><a href="packages.php" class="btn"> load more</a></div>

                </section>




            <!--home packages section ends-->
            <!--home offer section starts-->
            <section class="home-offer">
                <div class="content">

                <h3>Profitez jusqu'à 50% de réduction sur des séjours à Paris</h3>
                    <p>Ne manquez pas cette offre exceptionnelle pour découvrir la Ville Lumière à prix réduit. 
                    Séjournez dans des hôtels de charme au cœur de Paris et explorez les sites emblématiques tels que la Tour Eiffel, 
                    le Musée du Louvre et l'Arc de Triomphe. Profitez de nos visites guidées exclusives et dégustez la cuisine française
                     dans des restaurants étoilés. Réservez dès maintenant et bénéficiez jusqu'à 50% de réduction sur votre séjour à Paris.</p>
                     <a href="book.php" class="btn">Reserve now</a>
                </div>
            </section>

            <!--home offer section ends-->

        <!--footer section starts-->
        <section class="footer" >


            <div class="box-container">

                <div class="box">
                    <h3> quick links</h3>
                    <a href="home.php" > <i class="fas fa-angle-right"></i> Home</a>
                    <a href="about.php" > <i class="fas fa-angle-right"></i> About</a>
                    <a href="packages.php" > <i class="fas fa-angle-right"></i> packages</a>
                   <a href="book.php" > <i class="fas fa-angle-right"></i> Book</a>
                </div>

                <div class="box">
                    <h3> extra links</h3>
                    <a href="#" > <i class="fas fa-angle-right"></i> Ask questions</a>
                    <a href="#" > <i class="fas fa-angle-right"></i>  About us</a>
                    <a href="#" > <i class="fas fa-angle-right"></i> Privacy policy</a>
                    <a href="#" > <i class="fas fa-angle-right"></i>Terms of use</a>
                </div>

                <div class="box">
                  <h3> Contact info</h3>
                    <a href="#" > <i class="fas fa-phone"></i> 55309605</a>
                    <a href="#" > <i class="fas fa-envelope"></i> wanderlust@gmail.com</a>
                    <a href="#" > <i class="fas fa-map"></i> Faculté de sciences economiques et de gestion</a>
                </div> 
                
                <div class="box">
                    <h3> Follow us</h3>
                    <a href="#" > <i class="fab fa-facebook"></i> Wanderlust</a>
                    <a href="#" > <i class="fab fa-instagram"></i> Wanderlust</a>
                </div>
                
            </div>
             
            <div class="credit">created by <span> Wanderlust</span>| all rights reserved</div>
        </section>

                <!--footer section ends-->


                <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

        <script src="script.js"></script>

    </body>
</html>