<?php 

$hero_caption = "Scroll down to view my past and current projects.";

$hero_class = "hero-portfolio";

include("{$_SERVER["DOCUMENT_ROOT"]}/includes/header.php"); 

?>

    <main class="portfolio-main">
        <h2>Character Showcase Portfolio</h2>
        <p>This was my final project for my Web Emerging Technologies course. The main focus was 
        to display my character designs and create different page layouts for each character. 
        I created a cohesive color palette using oklch colors and worked with adjusting values 
        along with importing different fonts.</p>

        <h2>Butterfly Species Card</h2>
        <p>This project was my final project for my Web Front End Design 1 course. The main focus
        was to create 6 different butterfly species cards, which included: an image, figcaption, 
        a description of each species, and a link related to the species. In addition, hover
        effects were added to the cards and buttons to enhance the user experience.</p>

        <h2>Art Website</h2>
        <p>This project is my capstone the Web Development Career Experience course. It is
        also meant to provide a platform for potential clients to view my work. On the website,
        visitors can explore my art portfolio, contact me through gmail using a form, and 
        commission me for art.</p>

        <?php include("{$_SERVER["DOCUMENT_ROOT"]}/includes/cards.php"); ?>
    </main>

<?php include("{$_SERVER["DOCUMENT_ROOT"]}/includes/footer.php"); ?>
</div>
</body>

</html>