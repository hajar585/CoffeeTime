<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CoffeeTime - Your page</title>
    <link rel="stylesheet" href="style3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <!----------------------------------PHP CODE------------------------------------------------->
<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>

<!----------------------------------HTML CODE------------------------------------------------->

<nav class="navbar">
        
            <div class="logo">
                <span class="icon">
                    <svg  xmlns="http://www.w3.org/2000/svg" width="24" height="24"  
                    fill="#b07e13" viewBox="0 0 24 24" >
                    <!--Boxicons v3.0.8 https://boxicons.com | License  https://docs.boxicons.com/free-->
                    <path d="m17.55,7.17c-.29-.19-.65-.22-.97-.08-.31.14-.53.44-.58.78,0,.01-.08.57-.38,1.28-.06-.81-.27-1.69-.73-2.6-1.07-2.14-4.2-4.29-4.33-4.38-.31-.21-.71-.22-1.04-.04-.33.18-.53.54-.52.92,0,.02.02,1.83-2.48,4.33-2.3,2.3-3.52,4.81-3.52,7.26,0,3.48,2.46,7.36,6,7.36.38,0,.73-.21.89-.55s.13-.74-.09-1.05c-1.2-1.6-1.04-3.09-.55-4.21.7,3.56,2.84,5.81,5.75,5.81s6-1.96,6-7.5c0-4.98-3.31-7.24-3.45-7.33Zm-2.55,12.83c-2.39,0-4-2.61-4-6.5,0-.39-.23-.75-.59-.91-.13-.06-.27-.09-.41-.09-.24,0-.47.08-.66.25-1.28,1.12-2.99,3.64-2.3,6.49-1.23-1.02-2.05-2.9-2.05-4.59,0-1.9,1.02-3.93,2.94-5.85,1.59-1.59,2.36-2.99,2.73-4.03.91.76,1.99,1.78,2.44,2.69.72,1.43.71,2.87-.03,4.66-.16.39-.06.85.26,1.13.32.28.78.33,1.15.12,1.65-.93,2.53-2.36,3-3.49.71.9,1.51,2.42,1.51,4.62,0,5.1-3.06,5.5-4,5.5Z"/>
                </svg>
                </span>
                <span class="name">CoffeeTime</span>
            </div>
    

    <div class="right">
        <div class="search-container">
            <input type="text" placeholder="Search..." class="search-bar">
            <span class="search-icon"><svg  xmlns="http://www.w3.org/2000/svg" width="24" height="24"  
fill="#545454" viewBox="0 0 24 24" >
<!--Boxicons v3.0.8 https://boxicons.com | License  https://docs.boxicons.com/free-->
<path d="m17.06 14.94-2.8-1.34A6.96 6.96 0 0 0 16 9c0-3.86-3.14-7-7-7S2 5.14 2 9s3.14 7 7 7c1.76 0 3.37-.66 4.6-1.74l1.34 2.8 5 5 2.12-2.12zM9 14c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5"></path>
</svg></span>
        </div>
        <a href="register.php"><button type="button" class="btn-rgst">Sign up</button></a>
        <a href="logout.php"><button type="button" class="btn-out">Lougout</button></a>
    </div>
</nav>

<div class="welcome">
    <h1>Welcome <?php echo $_SESSION['user']; ?></h1>
    <p class="desc">
        Enjoy your coffee experience with us. <br>
        Discover special offers and warm moments every day.
    </p>
</div>

<div class="menu-section">

    <!-- BUTTONS -->
    <div class="filters">
        <button class="filter active" data-type="coffee">Coffee</button>
        <button class="filter" data-type="tea">Tea</button>
        <button class="filter" data-type="desserts">Desserts</button>
        <button class="filter" data-type="noncoffee">Non-Coffee</button>
    </div>

    <!-- CARDS -->
    <div class="cards">

        <div class="card coffee">
            <img src="images/espresso.jpeg" alt="">
            <div class="card-body">
                <h4>Espresso</h4>
                <p>Strong and rich coffee</p>
            </div>
        </div>


        <div class="card coffee">
            <img src="images/double-espresso.jpeg" alt="">
            <div class="card-body">
                <h4>Double Espresso</h4>
                <p>Extra strong concentrated coffee</p>
            </div>
        </div>

        <div class="card coffee">
            <img src="images/americano.jpeg" alt="">
            <div class="card-body">
                <h4>Americano</h4>
                <p>Smooth diluted espresso coffee</p>
            </div>
        </div>

        <div class="card coffee">
            <img src="images/cappuccino.jpeg">
            <div class="card-body">
                <h4>Cappuccino</h4>
                <p>Coffee with milk foam</p>
            </div>
        </div>

        <div class="card coffee">
            <img src="images/latte-macchiato.jpeg">
            <div class="card-body">
                <h4>Latte Macchiato</h4>
                <p>Milky coffee with light espresso</p>
            </div>
        </div>

        <div class="card coffee">
            <img src="images/mocha.jpeg">
            <div class="card-body">
                <h4>Mocha</h4>
                <p>Chocolate flavored coffee drink</p>
            </div>
        </div>
        <div class="card coffee">
            <img src="images/affogato.jpeg">
            <div class="card-body">
                <h4>Affogato</h4>
                <p>Espresso over vanilla ice cream</p>
            </div>
        </div>

        <div class="card tea">
            <img src="images/lemon-tea.jpeg">
            <div class="card-body">
                <h4>Lemon Tea</h4>
                <p>Refreshing tea with lemon</p>
            </div>
        </div>
        <div class="card tea">
            <img src="images/jasmine.jpeg">
            <div class="card-body">
                <h4>Jasmine Tea</h4>
                <p>Fragrant floral green tea</p>
            </div>
        </div>

        <div class="card tea">
            <img src="images/green-tea.jpeg">
            <div class="card-body">
                <h4>Green Tea</h4>
                <p>Light and healthy tea</p>
            </div>
        </div>

        <div class="card tea">
            <img src="images/mint-tea.jpeg">
            <div class="card-body">
                <h4>Mint Tea</h4>
                <p>Fresh mint flavored tea</p>
            
            </div>
        </div>

        <div class="card desserts">
            <img src="images/Pistachio-crepe.jpeg">
            <div class="card-body">
                <h4>Pistachio Crepe</h4>
                <p>Sweet crepe with pistachio</p>
            </div>
        </div>

        <div class="card desserts">
            <img src="images/Chocolate-crepe.jpeg">
            <div class="card-body">
                <h4>Chocolate Crepe</h4>
                <p>Crepe filled with chocolate</p>
            </div>
        </div>

        <div class="card desserts">
            <img src="images/Strawberry-waffle.jpeg">
            <div class="card-body">
                <h4>Strawberry Waffle</h4>
                <p>Waffle with fresh strawberries</p>
            </div>
        </div>

        <div class="card desserts">
            <img src="images/Lemon-pie.jpeg">
            <div class="card-body">
                <h4>Lemon Pie</h4>
                <p>Tangy and sweet lemon dessert</p>
            </div>
        </div>

        <div class="card desserts">
            <img src="images/Croissant.jpeg">
            <div class="card-body">
                <h4>Croissant</h4>
                <p>Flaky buttery French pastry</p>
            </div>
        </div>

        <div class="card desserts">
            <img src="images/Chocolate-muffin.jpeg">
            <div class="card-body">
                <h4>Chocolate Muffin</h4>
                <p>Soft cake with chocolate chips</p>
            </div>
        </div>

        <div class="card desserts">
            <img src="images/Cheesecake.jpeg">
            <div class="card-body">
                <h4>Cheesecake</h4>
                <p>Creamy smooth cheese dessert</p>
            </div>
        </div>

        <div class="card noncoffee">
            <img src="images/Hot-chocolate.jpeg" alt="">
            <div class="card-body">
                <h4>Hot Chocolate</h4>
                <p>Warm rich chocolate drink</p>
            </div>
        </div>

        <div class="card noncoffee">
            <img src="images/Milkshake.jpeg" alt="">
            <div class="card-body">
                <h4>Milkshake</h4>
                <p>Creamy blended milk drink</p>
            </div>
        </div>

        <div class="card noncoffee">
            <img src="images/Smoothie.jpeg" alt="">
            <div class="card-body">
                <h4>Smoothie</h4>
                <p>Fresh fruit blended drink</p>
            </div>
        </div>

        <div class="card noncoffee">
            <img src="images/Lemonade.jpeg" alt="">
            <div class="card-body">
                <h4>Lemonade</h4>
                <p>Cold refreshing lemon drink</p>
            </div>
        </div>

    </div>

</div>

<script>
const buttons = document.querySelectorAll(".filter");
const cards = document.querySelectorAll(".card");

buttons.forEach(btn => {
    btn.addEventListener("click", () => {

        let type = btn.dataset.type;


        buttons.forEach(b => b.classList.remove("active"));


        btn.classList.add("active");


        cards.forEach(card => {
            if (card.classList.contains(type)) {
                card.style.display = "block";
            } else {
                card.style.display = "none";
            }
        });

    });
});
</script>
</body>
</html>



