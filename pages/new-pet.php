<?php
    include_once(dirname(__DIR__) . '/templates/tpl_common.php');

    if (!isset($_SESSION['email']))
        die(header('Location: ./login.php'));

    draw_header("Send New Pet For Adoption", array('new_pet.css'), array('new-pet.js'));
?>
<style>
    body {
    margin: 0;
    padding: 0;
    font-family: 'Arial', sans-serif;
   
}

.pet-container {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh; /* Adjust the height to your liking */
    background: #F6F6F6;
}

form {
    background-color: #fff;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    overflow: hidden;
    width: 80%;
    max-width: 600px; /* Adjust the maximum width of the form */
}

.add-pet-image {
    padding: 20px;
    margin-left:-50px;
}

.pet-info {
    padding: 20px;
    margin-left:-40px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}

input[type="text"],
input[type="file"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    box-sizing: border-box;
    border: 1px solid #ccc;
    border-radius: 4px;
}

input[type="submit"] {
    background-color: #3498db;
    color: #fff;
    padding: 10px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
}

.input-error {
    border-color: #e74c3c !important;
}

.large-text {
    font-size: 18px;
}

/* Add more styles as needed */

/* Add an attractive background */
body::before {
    content: "";
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    
    z-index: -1;
}
.check {
            display: flex;
            width: auto;
            white-space: nowrap; /* Prevent wrapping to next line */
            margin-left: -70px;
            margin-top: 10px; /* Adjust as needed */
        }
        .check input[type="checkbox"] {
            margin-right: 8px; /* Add some spacing between checkbox and label */
            display: inline;
        }


</style>
<section class="pet-container" >    
<form id="petForm" method="post" action="../actions/pet/action_new_pet.php" enctype="multipart/form-data">

        <input hidden name="csrf" value="<?= $_SESSION['csrf'] ?>">
        <section class="add-pet-image">
            <h2 class="large-text">Pet Images</h2>
            <section id="images-preview"></section>
            <label for="pet-image" class="custom-file-upload"></label>
            <input type="file" name="pet-image[]" id="pet-image" onchange="previewImages(this);" multiple>
        </section>

        <section class="pet-info">
            <label for="name">Name:</label>
            <input type="text" name="name" placeholder="Max, Kitty, Sky, Nemo..." pattern="^[a-zA-Z-'À-ú ]+$" onkeyup="checkName()" onBlur="checkName()" oninvalid="invalidName(this);" required>
            <label for="species">Species:</label>
            <input type="text" name="species" placeholder="Dog, Cat, Bird, Fish..." pattern="^[a-zA-Z-'À-ú ]+$" onkeyup="checkSpecies()" onBlur="checkSpecies()" oninvalid="invalidSpecies(this);" required>
            <label for="age">Age:</label>
            <input type="text" name="age" placeholder="10 years, 4 months, 2 weeks..." pattern="^[a-zA-ZÀ-ú\d' ]+$" onkeyup="checkAge()" onBlur="checkAge()" oninvalid="invalidAge(this);">
            <label for="color">Color:</label>
            <input type="text" name="color" placeholder="Brown, Black, Yellow, Orange..." pattern="^[a-zA-Z-'À-ú ]+$" onkeyup="checkColor()" onBlur="checkColor()" oninvalid="invalidColor(this);">
            <label for="location">Location:</label>
            <input type="text" name="location" placeholder="Pick up address" pattern="^[a-zA-ZÀ-ú\d' ]+$$" onkeyup="checkLocation()" onBlur="checkLocation()" oninvalid="invalidLocation(this);" required>
            <div class="check" >

<input type="checkbox" id="agreeCheckbox" name="agreeCheckbox">
<label for="agreeCheckbox" style="font-size:15px;margin-top:10px;">I Agree To The<a href="terms_and_conditions.php" style="color:blue;">Terms and Conditions</a></label>


</div> <button type="submit" class="large-text"> Submit </button>
        </section>

       
       
    </form>
</section><script>
    // Function to check if the checkbox is ticked before form submission
    var checkbox = document.getElementById('agreeCheckbox');

    function checkForm() {
        if (!checkbox.checked) {
            alert('Please agree to the terms and conditions.');
            return false;
        }
        return true;
    }

    // Add event listener to the form submission
    document.getElementById('petForm').addEventListener('submit', function (event) {
        if (!checkForm()) {
            event.preventDefault(); // Prevent form submission if checkbox is not checked
        } else {
            // Capture form data
            var formData = {
                name: document.getElementsByName('name')[0].value,
                species: document.getElementsByName('species')[0].value,
                age: document.getElementsByName('age')[0].value,
                color: document.getElementsByName('color')[0].value,
                location: document.getElementsByName('location')[0].value
            };

            // Store form data in session storage
            sessionStorage.setItem('formData', JSON.stringify(formData));
        }
    });
</script>


<?php
    draw_footer();
?>