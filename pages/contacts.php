<?php
include_once(dirname(__DIR__) . '/templates/tpl_common.php');

draw_header("Contact Us", array('contacts.css'));

?>
<center>
    <style>
        body {
    font-family: 'Arial', sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f0f0f0; /* Background color for the entire page */
}

.center {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.contact-us {
    background-color: #fff;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    overflow: hidden;
    width: 80%;
    max-width: 800px; /* Adjust the maximum width of the contact section */
    margin: 30px auto;
}

.contact-info,
.location-map,
.social-media {
    padding: 20px;
}

.contact-info h2,
.location-map h2,
.social-media h2 {
    color: #3498db;
}

ul {
    list-style: none;
    padding: 0;
}

ul li {
    margin-bottom: 10px;
}

a {
    color: black;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

/* Add more styles as needed */

    </style>
<div class="contact-us">


    <section class="contact-info">
        <h2>Contact Information</h2>
        <p>If you have any questions or inquiries, feel free to reach out to us:</p>
        <ul>
            <li>Email: <a href="mailto:your-email@example.com">barhatesejal@gmail.com</a></li>
            <li>Phone: +91 7620986856</li>
            <li>Address: 2H6H+R5P, Khadke Wada, Jalgaon, Maharashtra 425001</li>
        </ul>
    </section>

    

    <section class="location-map">
        <h2>Our Location</h2>
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d59594.80661719115!2d75.50841471410585!3d21.00564443319168!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bd90f091cdfa991%3A0x689813df7f88222e!2sAnimal%20Shelter!5e0!3m2!1sen!2sin!4v1704221108661!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        <!-- Include an embedded map or a link to a map service -->
    </section>

    <section class="social-media">
        <h2>Connect on Social Media</h2>
        <!-- Include links to your official social media profiles -->
        <ul>
            <li><a target="_blank" rel="noopener noreferrer" href="https://www.facebook.com/YourPage">Facebook</a></li>
            <li><a target="_blank" rel="noopener noreferrer" href="https://twitter.com/YourTwitter">Twitter</a></li>
            <li><a target="_blank" rel="noopener noreferrer" href="https://www.linkedin.com/in/your-linkedin">LinkedIn</a></li>
        </ul>
    </section>
</div>
        </center>
<?php
draw_footer();
?>
