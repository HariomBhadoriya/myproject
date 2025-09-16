<?php include('header.php') ;

// Database connection credentials


// Create connection
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    // Prepare an SQL statement to insert the data
    $stmt = $conn->prepare( "INSERT INTO contact(name, email, subject, message) VALUES ('$name' , '$email' , '$subject' , '$message')");
    $stmt->bind_param("ssss", $name,$email, $subject, $message);

    // Execute the statement and check for errors
    if ($stmt->execute()) {
        echo "Message sent successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}

?>

<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ecommerce-Website </title>
        <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />

        <link rel="stylesheet" href="style.css">
    </head>

    <body>

        
        <section id="page-header" class="about-header">
      
            <h2>#let's_talk</h2>
            <p>LEAVE A MESSAGE.We love to hear from you! </p>
        </section>

        <section id="contact-details" class="section-p1">
            <div class="details">
                <span>GET IN TOUCH</span>
                <h2>Visit one of our agency location or contact us today</h2>
                <h3>Head Office</h3>
                <div>
                    <li>
                        <i class="fal fa-map"></i>
                        <p>30 Bhind Shivaji Nagar G1 Madhya Pradesh</p>
                    </li>
                    <li>
                        <i class="far fa-envelope"></i>
                        <p>contact@example.com</p>
                    </li>
                    <li>
                        <i class="fas fa-phone-alt"></i>
                        <p>9098504799</p>
                    </li>
                    <li>
                        <i class="far fa-clock"></i>
                        <p>Monday to Saturday: 9.00am to 4pm</p>
                    </li>
                </div>
            </div>

            <div class="Map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3579.3924307010557!2d78.1824420748712!3d26.21643558966673!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3976c7aeea20b01b%3A0x44022b7eb0fa13a5!2sDB%20City%20Mall!5e0!3m2!1sen!2sin!4v1728415171716!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </section>
        
        <section id="form-details">
            <form action="contact.php" method="POST">
                <span>LEAVE A MESSAGE</span>
                <h2>We love to hear from you</h2>
                <input type="text" placeholder="Your Name" name="name">
                <input type="text" placeholder="E-mail" name="email">
                <input type="text" placeholder="Subject" name="subject">
                <textarea  id="" cols="30" rows="10" placeholder="Your Message" name="message"></textarea>
                <button class="normal">Submit</button>
            </form>

            <div class="people">
                <div>
                    <img src="img/people/1.png" alt="">
                    <p><span>Lokendra Pratap Singh Rathoud</span>Senior Marketing Manager <br> Phone: 9098504799
                    <br> Email: contact@email.com</p>
                </div>
                <div>
                    <img src="img/people/2.png" alt="">
                    <p><span>Hariom Singh Bhadouriya</span>Senior Marketing Manager <br> Phone: 9098504799
                    <br> Email: contact@email.com</p>
                </div>
                <div>
                    <img src="img/people/3.png" alt="">
                    <p><span>Vidhi Dixit</span>Senior Marketing Manager <br> Phone: 9098504799
                    <br> Email: contact@email.com</p>
                </div>
            </div>
        </section>

        
        <section id="newsletter" class="section-p1 section-m1">
            <div class="newstext">
                <h4>Sign Up For Newsletters</h4>
                <p>Get E-mail updates about our latest shop and <span> special offers.</span>
                </p>
            </div>
            <div class="form">
                <input type="text" placeholder="Your email address">
                <button class="normal">Sign up </button>
            </div>
        </section>


        <?php include('footer.php')  ?>

        <script src="script.js"></script>
    </body>

</html>