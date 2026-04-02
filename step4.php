<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Watchwise - Payment</title>

    <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    /* FULL BACKGROUND IMAGE */
    body {
        background: url("img/Screenshot 2026-01-01 184050.png") center center / cover no-repeat fixed;
        min-height: 100vh;
        color: #fff;
        position: relative;
        display: flex;
        flex-direction: column;
    }

    /* ડાર્ક નેવી બ્લુ ઓવરલે */
    body::before {
        content: "";
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.9) 0%, rgba(2, 6, 23, 0.8) 100%);
        z-index: -1;
    }

    header {
        padding: 25px 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: transparent;
    }

    .logo {
        color: #0ea5e9;
        font-size: 32px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        text-shadow: 0 2px 10px rgba(14, 165, 233, 0.3);
    }

    .signout {
        background: rgba(255, 255, 255, 0.05);
        color: #fff;
        padding: 10px 20px;
        border-radius: 10px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        border: 1px solid rgba(255, 255, 255, 0.15);
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .signout:hover {
        background: rgba(255, 255, 255, 0.15);
        border-color: rgba(255, 255, 255, 0.3);
    }

    /* સેન્ટર બોક્સ (Glassmorphism) */
    .container {
        width: 100%;
        max-width: 480px;
        margin: 40px auto;
        background: rgba(30, 41, 59, 0.65);
        padding: 40px;
        border-radius: 20px;
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
    }

    .back {
        color: #0ea5e9;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 25px;
        display: inline-block;
        transition: color 0.3s;
    }

    .back:hover {
        color: #38bdf8;
    }

    .step {
        color: #0ea5e9;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 12px;
    }

    h1 {
        font-size: 26px;
        font-weight: 600;
        margin-bottom: 20px;
        color: #ffffff;
    }

    p {
        color: #94a3b8;
        font-size: 15px;
        margin-bottom: 15px;
    }

    input,
    select {
        width: 100%;
        padding: 16px 20px;
        font-size: 15px;
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 12px;
        background: rgba(15, 23, 42, 0.5);
        color: #fff;
        margin-bottom: 6px;
        transition: all 0.3s ease;
    }

    select option {
        background: #0f172a;
        color: #fff;
    }

    input:focus,
    select:focus {
        outline: none;
        border-color: #0ea5e9;
        background: rgba(15, 23, 42, 0.8);
        box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.15);
    }

    .row {
        display: flex;
        gap: 15px;
    }

    .plan {
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.1), rgba(2, 132, 199, 0.1));
        border: 1px solid rgba(14, 165, 233, 0.3);
        padding: 18px;
        border-radius: 12px;
        display: flex;
        justify-content: space-between;
        margin: 20px 0;
        color: #e0f2fe;
    }

    .checkbox {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        margin-top: 15px;
        color: #cbd5e1;
    }

    .checkbox input {
        width: 18px;
        height: 18px;
        margin: 0;
        cursor: pointer;
    }

    .checkbox p {
        margin: 0;
        color: #cbd5e1;
    }

    button {
        width: 100%;
        background: linear-gradient(to right, #0ea5e9, #0284c7);
        color: #fff;
        border: none;
        padding: 16px;
        font-size: 18px;
        font-weight: 600;
        border-radius: 12px;
        margin-top: 25px;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
        box-shadow: 0 4px 15px rgba(14, 165, 233, 0.3);
    }

    button:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(14, 165, 233, 0.4);
    }

    .pay-box {
        border: 1px solid rgba(255, 255, 255, 0.15);
        background: rgba(15, 23, 42, 0.5);
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 15px;
        cursor: pointer;
        transition: all 0.3s;
        font-weight: 500;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .pay-box:hover {
        border-color: #0ea5e9;
        background: rgba(14, 165, 233, 0.1);
        transform: translateX(5px);
    }

    .wrapper {
        text-align: center;
    }

    .error {
        color: #f43f5e;
        font-size: 13px;
        margin-bottom: 10px;
        padding-left: 5px;
        text-align: left;
    }

    .encrypt {
        font-size: 13px;
        color: #10b981;
        /* Green for secure */
        margin: 15px 0 30px;
        font-weight: 500;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    @media(max-width:600px) {
        .container {
            margin: 20px;
            padding: 30px 20px;
        }

        header {
            padding: 20px;
        }
    }
    </style>
</head>

<body>

    <header>
        <div class="logo">Watchwise</div>
        <div onclick="logout()" class="signout">Sign Out</div>
    </header>

    <div class="container">
        <div id="page"></div>
    </div>

    <script>
    const page = document.getElementById("page");

    function choosePayment() {
        page.innerHTML = `
        <div class="wrapper">
            <div style="font-size:45px; margin-bottom: 10px;">🛡️</div>
            <div class="step">Step 3 of 3</div>
            <h1>Choose how to pay</h1>
            <p>Your payment is encrypted and you can change how you pay anytime.</p>
            <div class="encrypt">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/></svg> 
                End-to-end encrypted
            </div>
            <div class="pay-box" onclick="cardPage()">
                <span>Credit or Debit Card</span>
                <span style="color: #0ea5e9;">❯</span>
            </div>
            <div class="pay-box" onclick="upiPage()">
                <span>UPI AutoPay</span>
                <span style="color: #0ea5e9;">❯</span>
            </div>
        </div>`;
    }

    function cardPage() {
        page.innerHTML = `
        <div class="back" onclick="choosePayment()">‹ Change payment method</div>
        <div class="step">Step 3 of 3</div>
        <h1>Set up your card</h1>

        <input id="cardNumber" placeholder="Card number" maxlength="19">
        <div id="cardErr" class="error"></div>

        <div class="row">
            <div style="width:100%">
                <input id="expiry" placeholder="MM/YY" maxlength="5">
                <div id="expiryErr" class="error"></div>
            </div>
            <div style="width:100%">
                <input id="cvv" placeholder="CVV" maxlength="3" type="password">
                <div id="cvvErr" class="error"></div>
            </div>
        </div>

        <input id="cardName" placeholder="Name on card">
        <div id="nameErr" class="error"></div>

        <div class="plan">
            <div>
                <strong style="font-size: 18px; color: #fff;">₹499/month</strong><br>
                <span style="font-size: 14px;">Standard Plan</span>
            </div>
        </div>

        <div class="checkbox">
            <input type="checkbox" id="terms">
            <p>I agree to Terms & Privacy Policy</p>
        </div>
        <div id="termsErr" class="error"></div>

        <button onclick="validateCard()">Start Membership</button>
        `;
        formatCardInput();
    }

    function upiPage() {
        page.innerHTML = `
        <div class="back" onclick="choosePayment()">‹ Change payment method</div>
        <div class="step">Step 3 of 3</div>
        <h1>Set up UPI AutoPay</h1>

        <select id="upiApp">
            <option value="">Select UPI app</option>
            <option>Google Pay</option>
            <option>PhonePe</option>
            <option>Paytm</option>
            <option>Amazon Pay</option>
        </select>
        <div id="upiAppErr" class="error"></div>

        <input id="upiId" placeholder="example@upi">
        <div id="upiErr" class="error"></div>

        <button onclick="validateUPI()">Next</button>
        `;
    }

    function formatCardInput() {
        const cardInput = document.getElementById("cardNumber");
        if (cardInput) {
            cardInput.addEventListener("input", function() {
                this.value = this.value.replace(/\D/g, '')
                    .replace(/(\d{4})(?=\d)/g, '$1 ');
            });
        }

        const expiryInput = document.getElementById("expiry");
        if (expiryInput) {
            expiryInput.addEventListener("input", function() {
                this.value = this.value.replace(/\D/g, '');
                if (this.value.length > 2) {
                    this.value = this.value.substring(0, 2) + '/' + this.value.substring(2, 4);
                }
            });
        }
    }

    function validateCard() {
        document.getElementById("cardErr").innerText = "";
        document.getElementById("expiryErr").innerText = "";
        document.getElementById("cvvErr").innerText = "";
        document.getElementById("nameErr").innerText = "";
        document.getElementById("termsErr").innerText = "";

        const cardNumber = document.getElementById("cardNumber");
        const expiry = document.getElementById("expiry");
        const cvv = document.getElementById("cvv");
        const cardName = document.getElementById("cardName");
        const terms = document.getElementById("terms");

        if (!/^\d{4} \d{4} \d{4} \d{4}$/.test(cardNumber.value)) {
            document.getElementById("cardErr").innerText = "Enter valid 16-digit card number.";
            return;
        }
        if (!/^\d{2}\/\d{2}$/.test(expiry.value)) {
            document.getElementById("expiryErr").innerText = "Use MM/YY format.";
            return;
        }
        if (!/^\d{3}$/.test(cvv.value)) {
            document.getElementById("cvvErr").innerText = "Enter 3-digit CVV.";
            return;
        }
        if (cardName.value.trim() === "") {
            document.getElementById("nameErr").innerText = "Enter name on card.";
            return;
        }
        if (!terms.checked) {
            document.getElementById("termsErr").innerText = "Please accept terms.";
            return;
        }
        successPage();
    }

    function validateUPI() {
        document.getElementById("upiAppErr").innerText = "";
        document.getElementById("upiErr").innerText = "";

        const upiApp = document.getElementById("upiApp");
        const upiId = document.getElementById("upiId");

        if (upiApp.value === "") {
            document.getElementById("upiAppErr").innerText = "Select UPI app.";
            return;
        }
        if (!/^[\w.-]+@[\w.-]+$/.test(upiId.value)) {
            document.getElementById("upiErr").innerText = "Enter valid UPI ID.";
            return;
        }
        successPage();
    }

    function successPage() {
        page.innerHTML = `
        <div class="wrapper">
            <div style="font-size:65px; margin-bottom: 20px; animation: popIn 0.5s ease;">🎉</div>
            <h1 style="color:#0ea5e9; font-size: 32px;">Welcome to Watchwise</h1>
            <p style="color: #e2e8f0; font-size: 16px;">Your premium membership is active now.</p>
            <button onclick="location.href='Signup.php'" style="margin-top: 30px;">Start Watching</button>
        </div>
        <style>
            @keyframes popIn {
                0% { transform: scale(0); }
                80% { transform: scale(1.2); }
                100% { transform: scale(1); }
            }
        </style>`;
    }

    function logout() {
        localStorage.clear();
        sessionStorage.clear();
        window.location.href = "index.php";
    }

    // Initialize Page
    choosePayment();
    </script>

</body>

</html>