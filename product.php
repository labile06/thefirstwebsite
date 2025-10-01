<?php
include 'dbcon.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Car Products</title>
  <style>
    body {
  font-family: Arial, sans-serif;
  margin: 0;
  padding: 20px;
  background: #f4f4f4;
}

header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px 0;
}

h1 {
  font-size: 2rem;
}

.cart-icon {
  font-size: 1.8rem;
  cursor: pointer;
  position: relative;
}

#cart-count {
  position: absolute;
  top: -10px;
  right: -10px;
  background: red;
  color: white;
  font-size: 0.9rem;
  padding: 2px 6px;
  border-radius: 50%;
}

/* Container to hold product cards */
.product-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
  padding: 20px;
  background-color: #f7f7f7;
}

/* Product card styling */
.product-card {
  background-color: #fff;
  border-radius: 12px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
  padding: 16px;
  text-align: center;
  transition: transform 0.3s ease;
}

.product-card:hover {
  transform: translateY(-5px);
}

/* Product image */
.product-card img {
  width: 90%;
  height: auto;
  border-radius: 8px;
  filter: drop-shadow(0 50px 20px #0009);
}

/* Title */
.product-card h2 {
  margin: 12px 0 8px;
  font-size: 1.2rem;
  color: #333;
}

/* Description */
.product-card .description {
  font-size: 0.95rem;
  color: #555;
  margin-bottom: 10px;
}

/* Price */
.product-card .price {
  font-weight: bold;
  color: #000;
  margin-bottom: 12px;
}

/* Add to Cart button */
.product-card .add-to-cart {
  background-color: #ff6600;
  color: #fff;
  padding: 10px 16px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  margin-right: 8px;
  transition: background-color 0.3s ease;
}

.product-card .add-to-cart:hover {
  background-color: #e65c00;
}

/* Buy Now link styled as a button */
.product-card a {
  display: inline-block;
  background-color: #007bff;
  color: white;
  padding: 10px 16px;
  text-decoration: none;
  border-radius: 8px;
  transition: background-color 0.3s ease;
}

.product-card a:hover {
  background-color: #0056b3;
}

.cartTab{
  width: 400px;
  background: #353432;
  color: #eee;
  position: fixed;
  inset: 0 -400px 0 auto;
  grid-template-rows: 70px 1fr 70px;
  transition: transform .5s;
}
body.showCart .cartTab{
  inset: 0 0 0 auto;
}
body.showCart .product-container{
  transform: translateX(-250px);
}
.cartTab h1{
  padding: 20px;
  margin: 0;
  font-weight: 300;
}
.cartTab .btn{
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  position: absolute;
  bottom: 0;
  width: 100%;
  height: 8%;
}
.cartTab .btn button{
  background-color: #E8BC0E;
  border: none;
  font-family: Poppins;
  font-weight: 500;
  cursor: pointer;
}
.cartTab .btn .close{
  background: #fff;
}
.cartTab .listCart .item img{
  width: 100%;
}
.cartTab .listCart .item{
  display: grid;
  grid-template-columns: 70px 150px 50px 1fr;
  gap: 10px;
  text-align: center;
  align-items: center;
}
.listCart .quantity span{
  display: inline-block;
  width: 25px;
  height: 25px;
  background-color: #eee;
  color: #555;
  border-radius: 50%;
  cursor: pointer;
}
.listCart .quantity span:nth-child(2){
  background: transparent;
  color: #eee;
}
.listCart .quantity span:nth-child(even){
  background-color: #eee1;
}
.listCart{
  overflow: auto;
}
  </style>
</head>
<body class="">
  <header>
    <h1>Available Cars</h1>
    <div class="cart-icon" id="cart-icon">🛒<span id="cart-count">0</span></div>
  </header>

  <div class="product-container">
    <div class="product-card" data-name="Audi" data-price="135000" data-img="images/audi.webp">
      <img src="image/audi.webp" alt="Audi">
      <h2>Audi</h2>
      <p class="description">A luxury car combining style and performance.</p>
      <p class="price">$135,000</p>
      <button class="add-to-cart">Add to Cart</button>
      <a href="orderNow.php">Buy Now</a>
    </div>
    <div class="product-card" data-name="BMW" data-price="140000" data-img="images/bmw.webp">
      <img src="image/bmw.webp" alt="BMW">
      <h2>BMW</h2>
      <p class="description">Iconic design and unmatched power.</p>
      <p class="price">$140,000</p>
      <button class="add-to-cart">Add to Cart</button>
      <a href="orderNow.php">Buy Now</a>
    </div>
    <div class="product-card" data-name="Mercedes Benz" data-price="150000" data-img="image/marcedes.webp">
      <img src="image/marcedes.webp" alt="Benz">
      <h2>Mercedes Benz</h2>
      <p class="description">Innovation and elegance in one.</p>
      <p class="price">$150,000</p>
      <button class="add-to-cart">Add to Cart</button>
      <a href="orderNow.php">Buy Now</a>
    </div>
    <div class="product-card" data-name="Ford" data-price="135000" data-img="image/ford.webp">
      <img src="image/ford.webp" alt="Ford">
      <h2>Ford</h2>
      <p class="description">A luxury car combining style and performance.</p>
      <p class="price">$135,000</p>
      <button class="add-to-cart">Add to Cart</button>
      <a href="orderNow.php">Buy Now</a>
    </div>
    <div class="product-card" data-name="Honda" data-price="135000" data-img="image/honda.webp">
      <img src="image/honda.webp" alt="Honda">
      <h2>Honda</h2>
      <p class="description">A luxury car combining style and performance.</p>
      <p class="price">$135,000</p>
      <button class="add-to-cart">Add to Cart</button>
      <a href="orderNow.php">Buy Now</a>
    </div>
    <div class="product-card" data-name="Jeep" data-price="135000" data-img="image/jeep.webp">
      <img src="image/jeep.webp" alt="Jeep">
      <h2>Jeep</h2>
      <p class="description">A luxury car combining style and performance.</p>
      <p class="price">$135,000</p>
      <button class="add-to-cart">Add to Cart</button>
      <a href="orderNow.php">Buy Now</a>
    </div>
    <div class="product-card" data-name="Lamborghini" data-price="135000" data-img="image/lamborghini.webp">
      <img src="image/lamborghini.webp" alt="Lamborghini">
      <h2>Lamborghini</h2>
      <p class="description">A luxury car combining style and performance.</p>
      <p class="price">$135,000</p>
      <button class="add-to-cart">Add to Cart</button>
      <a href="orderNow.php">Buy Now</a>
    </div>
    <div class="product-card" data-name="Lexus" data-price="135000" data-img="image/lexus.webp">
      <img src="image/lexus.webp" alt="Lexus">
      <h2>Lexus</h2>
      <p class="description">A luxury car combining style and performance.</p>
      <p class="price">$135,000</p>
      <button class="add-to-cart">Add to Cart</button>
      <a href="orderNow.php">Buy Now</a>
    </div>
    <div class="product-card" data-name="Porsche" data-price="135000" data-img="image/porsche.webp">
      <img src="image/porsche.webp" alt="porsche">
      <h2>Porsche</h2>
      <p class="description">A luxury car combining style and performance.</p>
      <p class="price">$135,000</p>
      <button class="add-to-cart">Add to Cart</button>
      <a href="orderNow.php">Buy Now</a>
    </div>
    <div class="product-card" data-name="Subaru" data-price="135000" data-img="image/subaru.webp">
      <img src="image/subaru.webp" alt="subaru">
      <h2>Subaru</h2>
      <p class="description">A luxury car combining style and performance.</p>
      <p class="price">$135,000</p>
      <button class="add-to-cart">Add to Cart</button>
      <a href="orderNow.php">Buy Now</a>
    </div>
    <div class="product-card" data-name="Toyota" data-price="135000" data-img="image/toyota.jpeg">
      <img src="image/toyota.jpeg" alt="toyota">
      <h2>Toyota</h2>
      <p class="description">A luxury car combining style and performance.</p>
      <p class="price">$135,000</p>
      <button class="add-to-cart">Add to Cart</button>
      <a href="orderNow.php">Buy Now</a>
    </div>
    <div class="product-card" data-name="Chevrolet" data-price="135000" data-img="image/chevrolet.webp">
      <img src="image/chevrolet.webp" alt="Chevrolet">
      <h2>Chevrolet</h2>
      <p class="description">A luxury car combining style and performance.</p>
      <p class="price">$135,000</p>
      <button class="add-to-cart" onclick="addToCart()">Add to Cart</button>
      <a href="orderNow.php">Buy Now </a>
    </div>
  </div>

  <div class="cartTab">
    <h1>Shopping Cart</h1>
    <div class="listCart">
      <div class="item">
        <div class="image">
          <img src="image/chevrolet.webp" alt="">
        </div>
        <div class="name">
          name
        </div>
        <div class="totalprice">
          $135,000
        </div>
        <div class="quantity">
          <span class="minus"><</span>
          <span>1</span>
          <span class="plus">></span>
        </div>
      </div>
    </div>
    <div class="btn">
      <button class="close">CLOSE</button>
      <button class="checkout">CHECK OUT</button>
    </div>
  </div>
  <script src="script.js"></script>
</body>
</html>
