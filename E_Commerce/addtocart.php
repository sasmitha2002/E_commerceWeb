<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Cart</title>

  <style>
    * {
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      margin: 0;
      background: #fdf3e6;
    }

    /* HEADER */
    header {
      background: #f8efe2;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    header .logo {
      font-size: 22px;
      font-weight: bold;
    }

    header ul {
      list-style: none;
      display: flex;
      gap: 20px;
      padding: 0;
      margin: 0;
    }

    header ul li a {
      text-decoration: none;
      color: #000;
      font-weight: 500;
    }

    header ul li a.active {
      font-weight: bold;
      text-decoration: underline;
    }

    /* CART CONTAINER */
    .cart-wrapper {
      display: flex;
      justify-content: center;
      margin-top: 60px;
    }

    .cart-box {
      width: 70%;
      background: #fff;
      border: 2px solid #333;
      border-radius: 12px;
      padding: 30px;
    }

    .cart-box h1 {
      text-align: center;
      margin-bottom: 30px;
    }

    .cart-item {
      border-bottom: 1px solid #ddd;
      padding: 15px 0;
    }

    .cart-item h3 {
      margin: 0;
    }

    .cart-item input {
      width: 60px;
      padding: 5px;
      margin: 8px 0;
    }

    .cart-item button {
      background: #8b5a2b;
      color: #fff;
      border: none;
      padding: 6px 12px;
      cursor: pointer;
      border-radius: 4px;
    }

    /* TOTAL */
    .cart-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 30px;
    }

    .total {
      font-size: 36px;
      font-weight: bold;
      color: #4b2e2e;
    }

    .checkout-btn {
      background: #6f4e37;
      color: #fff;
      padding: 12px 22px;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
    }

    .empty {
      text-align: left;
      color: #555;
    }

  </style>
</head>

<body>

<header>
  <div class="logo">Coffee</div>
  <nav>
    <ul>
      <li><a href="coffee.php">Home</a></li>
      <li><a href="coffeemenu.html">Menu</a></li>
      <li><a href="addtocart.php" class="active">Add to Cart</a></li>
    </ul>
  </nav>
</header>

<div class="cart-wrapper">
  <div class="cart-box">
    <h1>Your shopping cart</h1>

    <div id="cart-container"></div>

    <div class="cart-footer">
      <div></div>
      <div class="total" id="total">Total: LKR 0.00</div>
    </div>

    <div style="text-align:center; margin-top:25px;">
      <button class="checkout-btn" onclick="checkout()">Proceed to checkout</button>
    </div>
  </div>
</div>

<script>
const cartContainer = document.getElementById("cart-container");
const totalDisplay = document.getElementById("total");
let cart = JSON.parse(localStorage.getItem("cart")) || [];

function displayCart() {
  cartContainer.innerHTML = "";
  let total = 0;

  if (cart.length === 0) {
    cartContainer.innerHTML =
      "<p class='empty'>Your cart is empty ☕</p>";
    totalDisplay.textContent = "Total: LKR 0.00";
    return;
  }

  cart.forEach((item, index) => {
    total += item.price * item.qty;

    cartContainer.innerHTML += `
      <div class="cart-item">
        <h3>${item.name}</h3>
        <p>Price: LKR ${item.price}.00</p>
        <label>Qty:</label>
        <input type="number" value="${item.qty}" min="1"
          onchange="updateQty(${index}, this.value)">
        <br>
        <button onclick="removeItem(${index})">Remove</button>
      </div>
    `;
  });

  totalDisplay.textContent = "Total: LKR " + total + ".00";
}

function updateQty(index, qty) {
  cart[index].qty = parseInt(qty);
  localStorage.setItem("cart", JSON.stringify(cart));
  displayCart();
}

function removeItem(index) {
  cart.splice(index, 1);
  localStorage.setItem("cart", JSON.stringify(cart));
  displayCart();
}

function checkout() {
  if (cart.length === 0) {
    alert("Your cart is empty!");
    return;
  }

  fetch("checkout.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(cart)
  })
  .then(res => res.text())
  .then(response => {
    if (response === "SUCCESS") {
      localStorage.removeItem("cart");
      alert("Order placed successfully ☕");
      window.location.href = "orders.php";
    } else if (response === "LOGIN_REQUIRED") {
      alert("Please login first");
      window.location.href = "coffeelogin.html";
    } else {
      alert("Order failed: " + response);
    }
  });
}



displayCart();
</script>

</body>
</html>
