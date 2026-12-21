<style>
    *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    .site-footer {
        background-color: #102b3f;
        color: white;
        padding: 40px 6% 0;
        font-family: Arial, sans-serif;
    }

    .footer-container {
        display: grid;
        grid-template-columns: 1.3fr 1fr 1fr 1.2fr;
        gap: 35px;
    }

    .footer-section h2 {
        color: #5ed4df;
        font-size: 28px;
        margin-bottom: 15px;
    }

    .footer-brand {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        background-color: #ffffff;
        padding: 10px 16px;
        border-radius: 10px;
        margin-bottom: 16px;
        text-decoration: none;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.16);
    }

    .footer-brand img {
        display: block;
        height: 58px;
        width: auto;
        max-width: 210px;
        object-fit: contain;
    }

    .footer-section h3 {
        color: white;
        font-size: 18px;
        margin-bottom: 20px;
    }

    .footer-section h3::after {
        content: "";
        display: block;
        width: 35px;
        height: 2px;
        background-color: #5ed4df;
        margin-top: 10px;
    }

    .footer-section p {
        color: #CFDCE3;
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 10px;
    }

    .footer-section .tagline {
        color: #5ed4df;
        margin-top: 20px;
    }

    .footer-section ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-section ul li {
        margin-bottom: 12px;
    }

    .footer-section ul li a {
        text-decoration: none;
        color: #CFDCE3;
        font-size: 14px;
        transition: 0.3s;
    }

    .footer-section ul li a:hover {
        color: #5ed4df;
    }

    .footer-bottom {
        border-top: 1px solid #365263;
        margin-top: 30px;
        padding: 20px 0;
        text-align: center;
    }

    .footer-bottom p {
        color: #CFDCE3;
        font-size: 14px;
        margin: 0;
    }

    /* Responsive Design */

    @media (max-width: 900px) {
        .footer-container {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 500px) {
        .footer-container {
            grid-template-columns: 1fr;
        }
    }
</style>

<footer class="site-footer">

    <div class="footer-container">

        <!-- Hospital Information -->

        <div class="footer-section">

            <a href="/hospital/index.php" class="footer-brand" aria-label="<?php echo $hospital_name; ?>">
                <img src="<?php echo $hospital_logo; ?>" alt="<?php echo $hospital_name; ?>">
            </a>

            <p>
                Providing quality healthcare
                with experienced doctors
                and modern medical facilities.
            </p>

            <p class="tagline">
                Your Health, Our Priority
            </p>

        </div>


        <!-- Quick Links -->

        <div class="footer-section">

            <h3>Quick Links</h3>

            <ul>
                <li>
                    <a href="/hospital/index.php">Home</a>
                </li>

                <li>
                    <a href="/hospital/pages/doctor.php">Doctors</a>
                </li>

                <li>
                    <a href="/hospital/pages/about.php">About</a>
                </li>

                <li>
                    <a href="/hospital/pages/contact.php">Contact</a>
                </li>

                <li>
                    <a href="/hospital/pages/status.php">Status</a>
                </li>

                <li>
                    <a href="/hospital/pages/appointment.php">
                        Book Appointment
                    </a>
                </li>
            </ul>

        </div>


        <!-- Our Services -->

        <div class="footer-section">

            <h3>Our Services</h3>
            <ul>
                <?php foreach ($departments as $department) { ?>
                    <li><a href="/hospital/pages/doctor.php"><?php echo htmlspecialchars($department['name']); ?></a></li>
                <?php } ?>
            </ul>

        </div>


        <!-- Contact Information -->

        <div class="footer-section">

            <h3>Contact Us</h3>

            <p><?php echo htmlspecialchars($hospital['address']); ?></p>

            <p><?php echo htmlspecialchars($hospital['phone']); ?></p>

            <p><?php echo htmlspecialchars($hospital['email']); ?></p>

            <p><?php echo htmlspecialchars($hospital['opening_hours']); ?></p>

        </div>

    </div>


    <!-- Copyright Section -->

    <div class="footer-bottom">

        <p>
            &copy; <?php echo date("Y"); ?>
            <?php echo $hospital_name; ?>. All Rights Reserved.
        </p>

    </div>

</footer>

</body>
</html>
