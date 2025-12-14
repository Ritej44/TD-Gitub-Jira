
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE-edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Packages</title>
        <link  rel="stylesheet"href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
      
        <!--cdn link-->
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
            <a href="packages.php" >packages</a>
             <a href="Hotels & Flights .php" >Hotels & Flights</a>
            <a href="book.php" >Book</a>
        </nav>
<div id="menu-btn" class="fas fa-bars"></div>
        </section>

         <!--header ends-->
        <div class="heading" style="background:url(images/book.jpg)">;
        <h1>Book now</h1>
        </div>

        <!--booking section starts-->
        
    <section class="booking">
        <h1 class="heading-title"> Book your trip! </h1>
       
        <form action= book_form.php method="post" class="book-form"enctype="multipart/form-data">
        <div class="flex">
          
                <div class="inputBox">
                    <span>name :</span>
                    <input type="text" placeholder="enter your name" name="name">
                </div>
                <div class="inputBox">
                    <span>email :</span>
                    <input type="email" placeholder="enter your email" name="email">
                </div>
                <div class="inputBox">
                    <span>phone :</span>
                    <input type="number" placeholder="enter your phone" name="phone">
                </div>
                <div class="inputBox">
                   <span>adress:</span>
                  <input type="text" placeholder="enter your address" name="adress">   
                </div>
                <div class="inputBox">
                        <label for="destination">Where to :</label>
                        <br><br><br>
                        <select id="destination" name="destination" class="select" style="width:100%; height: 30px;  text-align:left;">
                            <option value="">Pays</option>
                            <option value="Canada-Toronto">Canada - Toronto</option>
                            <option value="France-Paris">France - Paris </option>
                            <option value="Corée du sud-Gegu">Corée du sud - Gegu</option>
                            <option value="United states-Miami">United States - Miami</option>
                            <option value="Turquie-Istanbul">Turquie - Istanbul</option>
                            <option value="Rome">Rome</option>
                            <option value="Italy-Venice">Italy - Venice</option>
                            <option value="Germany-Berlin">Germany - Berlin</option>
                            <option value="Amsterdam">Amsterdam</option>
                            <option value="Algeria-Annaba">Algeria - Annaba</option>
                            <option value="Australie-Sydney">Australia - Sydney</option>
                        </select> 
                </div>
                <div class="inputBox">
                    <span>how many :</span>
                    <input type="number" placeholder="number of guests" name="guests">
                </div>
                <div class="inputBox">
                    <label for="flightclass">Flight Class:</label><br><br>
                    <select id="flightclass" name="flightclass"  style="width:100%; height: 30px;  text-align:left;">
                    <option value="">Flight Class</option>
                    <option value="economy">Economy</option>
                    <option value="business">Business</option>
                    <option value="first">First Class</option>
                    </select><br>
                </div><br><br>
            <div class="inputBox">
                <label for="hotelname">Hotel Name:</label><br><br>
                <select id="hotelname" name="hotelname"style="width:100%; height: 30px; text-align:left;">
                <option value="">All</option>
                <option value="hotel1">Hotel Plaza Athénée</option>
                <option value="hotel2">Hotel Hassler Roma</option>
                <option value="hotel3">The Plaza Hotel</option>
                <option value="hotel4">Marbella Club Hotel</option>
                <option value="hotel5">Fairmont Banff Springs</option>
                <option value="hotel6">Four Seasons Hotel Firenze</option>
                <option value="hotel7">The Ritz London</option>
                <option value="hotel8">Park Hyatt Tokyo</option>
                <option value="hotel9">Australian Hotel</option>
                </select>
          
             </div>
                <div class="inputBox">
                     <span>arrivals :</span>
                     <input type="date"  name="arrivals">
                 </div>
                <div class="inputBox">
                 <span>leaving :</span>
                 <input type="date"  name="leaving">
                </div>
</div>
            <input type="submit" value="submit" class="btn"name="send">
        </form>
    </section>







        <!--footer section starts-->
        <section class="footer">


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
