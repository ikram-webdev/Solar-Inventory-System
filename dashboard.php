<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Dashboard | Solar Inventory</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <style>
    form {
      align-items: center;
    }

    #plansOutput {
      padding-top: 20px;
      width: 100%;
      display: flex;
      gap: 50px;
      flex-wrap: wrap;
      justify-content: center;
    }

    #plansOutput .blocked {
      max-width: 350px;
      width: 30%;
      min-width: 300px;
      border: 1px solid #000;
      display: flex;
      flex-direction: column;
      gap: 20px;
      /* align-items: center; */
      background-color: #fff;
      box-shadow: 5px 5px 15px #001f3f;
      border-radius: 10px;
      overflow: hidden;

    }

    #plansOutput .blocked img {
      width: 100%;
      max-width: 350px;
      min-width: 300px;
    }

    #plansOutput .blocked h2 {
      color: #ffa500;
    }

    .package-items {
      width: 70%;
      margin: 0 auto;
      text-align: left;
    }

    .package-items p {
      margin: 10px 0;
    }

    .simple {
      display: block;
      /* Add this line */
      padding: 10px 15px;
      border: none;
      outline: none;
      color: #fff;
      background-color: #ffa500;
      border-radius: 10px;
      margin: 10px auto;
      align-items: center;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .simple:active {
      transform: scale(0.8);
    }

    .blocked {
      max-width: 350px;
      width: 30%;
      min-width: 300px;
      border: 1px solid #000;
      display: flex;
      flex-direction: column;
      gap: 20px;
      background-color: #fff;
      box-shadow: 5px 5px 15px #001f3f;
      border-radius: 10px;
      overflow: hidden;
      margin: 10px;
    }

    .blocked img {
      width: 100%;
    }

    .blocked h2 {
      color: #ffa500;
      text-align: center;
    }

    .package-items {
      width: 70%;
      margin: 0 auto;
      text-align: left;
    }

    .package-items p {
      margin: 10px 0;
    }

    .simple {
      display: block;
      padding: 10px 15px;
      border: none;
      outline: none;
      color: #fff;
      background-color: #ffa500;
      border-radius: 10px;
      margin: 10px auto;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .simple:active {
      transform: scale(0.9);
    }

    .plans-wrapper {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
    }

    .btn {
      padding: 10px 15px;
      margin: 10px 5px;
      background: #007BFF;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    .btn:hover {
      background: #0056b3;
    }

    form {
      text-align: center;
      margin: 20px;
    }

    input[type=number] {
      padding: 10px;
      margin-right: 10px;
    }

    .payment-method {
      width: 80%;
      min-width: 300px;
      max-width: 600px;
      padding: 10px 10px;
      background-color: #fff;
      position: fixed;
      left: 50%;
      top: 50%;
      transform: translate(-50%, -50%);
      z-index: 999;
      display: none;
      flex-direction: row;
      flex-wrap: wrap;
      align-items: center;
      gap: 20px;
      border-radius: 10px;
    }

    .payment-method .payment-gateway {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 15px;
      justify-content: space-around;
      width: 150px;
      max-height: fit-content;
      padding: 20px;
      border: 2px solid #ccc;
      border-radius: 10px;
      cursor: pointer;
      transition: all 0.3s ease;
      text-align: center;
    }

    .payment-gateway:active {
      transform: scale(0.9);
    }

    .selected-payment {
      border-color: #000;
      background-color: #001F3F;
    }

    .merchants-details {
      width: 100%;
      margin-top: 20px;
      display: flex;
      flex-direction: column;
    }

    .merchants-details .merchants-name {
      width: 100%;

      display: flex;
      flex-direction: row;
      justify-content: space-between;
    }

    .merchants-name h3 {
      font-size: 16px;
    }

    .block {
      width: 60%;
      margin: 0 auto;
    }

    .merchants-details button {
      padding: 10px 15px;
      text-align: center;
      margin: 0 auto;
      background-color: #001F3E;
      color: #fff;
      border: none;
      outline: none;
      border-radius: 10px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .merchants-details button:active {
      transform: scale(0.9);
    }

    @media (max-width: 731px) {
      .payment-method {
        flex-direction: column;
        justify-content: center;
        /* align-items: center; */
      }

      .payment-method .payment-gateway {
        margin: 0 auto;
      }

      .block {
        width: 90%;
      }
    }
  </style>

</head>

<body class="dashboard-page">

  <header>
    <h1>Solar Inventory System</h1>
  </header>

  <main>
    <div class="payment-method">

      <div class="payment-gateway selected-payment" id="jazzcashselect">
        <img src="images/jazzcash.png" alt="jazzcash">
        <p style="font-size: 22px;color:#fff">JazzCash</p>
      </div>
      <div class="block">
        <h2 style="font-size: 22px;">Buy with JazzCash</h2>
        <p style="font-size: 16px; margin: -13px auto;">send money to this below address</p>
        <div class="merchants-details">
          <div class="merchants-name">
            <h3>Merchant Account :</h3>
            <h3>030000000000</h3>
          </div>
          <div class="merchants-name" style="margin-top: -25px;">
            <h3>Account Holder Name :</h3>
            <h3>Unknown Users</h3>
          </div>
          <input type="text" name="plantype" id="plantype" disabled value="Premium Plan">
          <input type="text" value="90" disabled id="amountjz">
          <input type="number" name="numberjz" id="numberjz" placeholder="Please Enter JazzCash Number">
          <input type="text" name="usernamejz" id="usernamejz" placeholder="Enter Account Holder Name">
          <input type="text" name="tidjz" id="tidjz" placeholder="Enter TID Number">
          <button id="jzsubmit">Submit</button>
        </div>
      </div>

    </div>
    <section class="requirements">
      <h2>Enter Your Monthly Energy Use</h2>
      <form id="energyForm">
        <input type="number" name="energy" id="energy" placeholder="Monthly Energy (kWh)" required>
        <button type="submit" class="btn">Suggest Plan</button>

        <a href="index.html" class="btn">Go to Home</a>
      </form>
      <div id="plansOutput">
        <!-- <div class="blocked">
          <img src="gallery-1.jpg" alt="gallery-1">
          <h2>Basic Plans</h2>
          <div class="package-items">
            <p>Prices : 50$</p>
            <p>Generate Units : 100 kWh</p>
            <p>Plates : 5 items</p>
            <p>Battery : not included</p>
            <p>Invertor : Small</p>
            <p>Cables : included</p>
            <p>Sun : Required</p>
            <button class="simple">Book Now</button>
          </div>
        </div>
        <div class="blocked">
          <img src="gallery-2.jpg" alt="gallery-2">
          <h2>Standard Plans</h2>
          <div class="package-items">
            <p>Prices : 100$</p>
            <p>Generate Units : 150 kWh</p>
            <p>Plates : 7 items</p>
            <p>Battery : not included</p>
            <p>Invertor : Normal</p>
            <p>Cables : included</p>
            <p>Sun : Required</p>
            <button class="simple">Book Now</button>
          </div>
        </div>
        <div class="blocked">
          <img src="gallery-3.jpg" alt="gallery-2">
          <h2>Premium Plans</h2>
          <div class="package-items">
            <p>Prices : 150$</p>
            <p>Generate Units : 200 kWh</p>
            <p>Plates : 10 items</p>
            <p>Battery : not included</p>
            <p>Invertor : Big</p>
            <p>Cables : included</p>
            <p>Sun : Required</p>
            <button class="simple">Book Now</button>
          </div>
        </div> -->
      </div>
      <!-- <div id="plansOutput" class="plans-wrapper"></div> -->
    </section>

    <section class="model">
      <h2>3D Solar Panel Model</h2>
      <div class="model-viewer">
        <p>[Placeholder for 3D Model Integration]</p>
      </div>
    </section>
  </main>

  <footer>
    <p>&copy; 2025 Solar Inventory System</p>
  </footer>

  <!-- <script src="scripts/script.js"></script>
  <script src=""></script> -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    // Define plans in global scope so both scripts can access
    let plans = {};

    document.getElementById('energyForm').addEventListener('submit', async function(e) {
      e.preventDefault();

      const formData = new FormData(this);

      const response = await fetch('php/package.php', {
        method: 'POST',
        body: formData
      });

      plans = await response.json(); // assign globally
      console.log(plans);

      const output = document.getElementById('plansOutput');
      output.innerHTML = ''; // Clear previous output

      ["basic", "standard", "premium"].forEach(type => {
        const plan = plans[type];
        output.innerHTML += `
      <div class="blocked">
        <img src="${plan.image}" alt="${plan.name}">
        <h2>${plan.name}</h2>
        <div class="package-items">
          <p>Prices : $${plan.price}</p>
          <p>Generate Units : ${plan.units} kWh</p>
          <p>Plates : ${plan.plates}</p>
          <p>Battery : ${plan.battery}</p>
          <p>Invertor : ${plan.invertor}</p>
          <p>Cables : included</p>
          <p>Sun : Required</p>
          <button class="simple book-now" data-type="${type}" data-name="${plan.name}">Book Now</button>
        </div>
      </div>
    `;
      });
    });
  </script>
  <script>
    let formData; // Declare globally so it can be reused

    document.getElementById('plansOutput').addEventListener('click', function(e) {
      if (e.target && e.target.classList.contains('book-now')) {
        const button = e.target;
        const planType = button.dataset.type;
        const planName = button.dataset.name;
        const selectedPlan = plans[planType];

        formData = new FormData();
        formData.append("type", planType);
        formData.append("name", planName);
        formData.append("price", selectedPlan.price);
        formData.append("units", selectedPlan.units);
        formData.append("plates", selectedPlan.plates);
        formData.append("battery", selectedPlan.battery);
        formData.append("invertor", selectedPlan.invertor);

        document.querySelector("#plantype").value = "Package : " + planName;
        document.querySelector("#amountjz").value = 'PKR : ' + selectedPlan.price;

        document.querySelector(".payment-method").style.display = "flex";
      }
    });

    document.querySelector("#jzsubmit").addEventListener("click", function() {
      const number = document.querySelector('#numberjz').value.trim();
      const username = document.querySelector('#usernamejz').value.trim();
      const tid = document.querySelector('#tidjz').value.trim();

      if (!number || !username || !tid) {
        alert("Please fill in all required fields.");
        return;
      }

      formData.append("numberjz", number);
      formData.append("usernamejz", username);
      formData.append("tidjz", tid);

      // Log properly
      for (let [key, value] of formData.entries()) {
        console.log(`${key}: ${value}`);
      }

      // Example fetch (uncomment when ready)
      // Submit to server
      fetch("php/plans.php", {
          method: "POST",
          body: formData
        })
        .then(response => response.json()) // Parse JSON response
        .then(result => {
          alert(result.message); // Show only the message from server
          console.log(result); // Optional: log the full response
          document.querySelector(".payment-method").style.display = "none";
        })
        .catch(error => {
          alert("Error Submit Form")
          console.error("Error submitting form:", error);
        });

    });
  </script>


  <!-- script of API -->



</body>

</html>