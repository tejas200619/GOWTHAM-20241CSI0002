<?php
session_start();

// ------ PROTECT PAGE ------
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Support for New Generation Farmers</title>
</head>
<body style="font-family: Arial; background-color: #f5fff5; padding: 20px;">

    <h1 style="color: green; text-align: center;">Support for the New Generation of Farmers</h1>

    <p>
        Our website is designed to support the new generation of farmers by guiding them through every stage 
        of modern farming. Many young farmers today are eager to take up agriculture but may not know where to begin. 
        That’s why our platform provides clear, step-by-step information about the essential tasks to perform each month 
        — from soil preparation to harvesting — ensuring that farmers can plan their work efficiently throughout the year.
    </p>

    <p>
        We also provide detailed tutorials and practical tips on how to plant different crops effectively. 
        These guides help beginners understand the right methods of seed selection, watering, fertilizing, and pest control. 
        With this information, even those with little farming experience can confidently start their agricultural 
        journey and improve their yield quality.
    </p>

    <p>
        Beyond just information, our website creates opportunities for farmers to connect with buyers directly. 
        We offer a platform where farmers can sell their harvested crops and get the best possible price without 
        relying on middlemen. This feature empowers them to earn fair profits and encourages more youth to see 
        farming as a sustainable and rewarding career.
    </p>

    <p>
        Overall, our goal is to blend traditional farming wisdom with modern technology to build a strong agricultural 
        community. By providing knowledge, guidance, and market access in one place, we aim to make farming easier, 
        smarter, and more profitable for the new generation of farmers.
    </p>

</body>
</html>
