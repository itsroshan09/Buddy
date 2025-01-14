<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms and Conditions</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
        }
        .terms {
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
        .terms p {
            margin-bottom: 10px;
        }
        .btn {
            display: block;
            width: 100%;
            padding: 10px;
            margin-top: 20px;
            text-align: center;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Terms and Conditions</h1>
        <div class="terms">
            <h2>1. Eligibility</h2>
            <p>In order to adopt a pet, you must be at least 18 years old and possess the legal capacity to enter into a contract.</p>

            <h2>2. Adoption Process</h2>
            <p>To adopt a pet, you must complete our adoption application form and agree to a home visit by one of our representatives. We reserve the right to refuse any adoption application at our discretion.</p>

            <h2>3. Care and Responsibility</h2>
            <p>By adopting a pet, you agree to provide proper care, including regular veterinary check-ups, vaccinations, and appropriate nutrition. You also agree to provide a safe and loving environment for the pet.</p>

            <h2>4. Adoption Fee</h2>
            <p>A non-refundable adoption fee may apply. This fee helps cover the cost of veterinary care, vaccinations, and other expenses incurred by the rescue organization.</p>

            <h2>5. Return Policy</h2>
            <p>If, for any reason, you are unable to keep the adopted pet, you agree to return the pet to us rather than rehoming or surrendering it elsewhere.</p>

            <h2>6. Legal Compliance</h2>
            <p>You agree to comply with all applicable laws and regulations related to pet ownership, including licensing and leash laws.</p>

            <h2>7. Liability</h2>
            <p>We are not liable for any injury, damage, or loss caused by the adopted pet. You assume full responsibility for the actions and behavior of the pet.</p>
        </div>
        <a href="#" class="btn" onclick="agree()">Agree and Continue</a>
    </div>

    <script>
        function agree() {
            // You can perform additional actions here if needed
            alert("Thank you for agreeing to the terms and conditions. You can proceed with pet adoption.");
            // Redirect the user to the pet adoption form or any other desired page
            window.location.href = document.referrer;
        }
    </script>
</body>
</html>
