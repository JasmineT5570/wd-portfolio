<?php 

$hero_caption = "Hi, I'm Jasmine Thao. Scroll down to read more about me.";

$hero_class = "hero-about";

include("{$_SERVER["DOCUMENT_ROOT"]}/includes/header.php"); 

?>

    <main class="about-main">
    <div class="about-content" data-aos="fade-right">
        <h2>About me</h2>
            <p>Hi, I'm Jasmine Thao. I'm a student in Northeast Wisconsin Technical College's (NWTC)
            Web Development program. Web development wasn't a field I initially planned to pursue, 
            but I found the idea of creating websites from scratch fascinating. Clicking around on websites
            is an incredibly easy thing to do. But after entering the program and seeing how much really goes
            into creating a website, I started to appreciate the complexity and creativity involved in the process.
            </p>

        <h2>Personal Interests</h2>
        <p>In my free time, I enjoy creating art.</p>
    </div>

        <?php include("{$_SERVER["DOCUMENT_ROOT"]}/includes/cards.php"); ?>

        </div>
    </main>

<?php include("{$_SERVER["DOCUMENT_ROOT"]}/includes/footer.php"); ?>
</div>
</body>

</html>