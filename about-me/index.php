<?php 

$hero_caption = "Hi, I'm Jasmine Thao. Scroll down to read more about me.";

$hero_class = "hero-about";

include("{$_SERVER["DOCUMENT_ROOT"]}/includes/header.php"); 

?>

    <main class="about-main">
        <div class="about-card" data-aos="fade-right">
        <img src="/css/images/headshot.webp" alt="Jasmine Thao">

        <div class="about-cards">
        <h2>About me</h2>
            <p>Hi, I'm Jasmine Thao. I'm a student in Northeast Wisconsin Technical College's (NWTC)
            Web Development program. Web development wasn't a field I initially planned to pursue, 
            but I found the idea of creating websites from scratch fascinating. Clicking around on websites
            is an incredibly easy thing to do. But after entering the program and seeing how much really goes
            into creating a website, I started to appreciate the complexity and creativity involved in the process.
            </p>
        </div>

        </div>



        <div class="about-card" data-aos="fade-right">
        <img src="/css/images/future.webp" alt="Art of">

        <div class="about-cards">
        <h2>Future Aspirations</h2>
        <p>"What do I want to do for the future?" Honestly, does anyone have a perfectly clear picture?
        I'd love to say I have mine set in stone, but it's not... <strong>YET!</strong> Here's what I
        do know: I want to work somewhere that values clear communication and real teamwork. And
        if that doesn't pan out, I'll be off building my own art brand.</p>
        </div>

        </div>



        <div class="about-card" data-aos="fade-right">
        <img src="/css/images/art.webp" alt="Art of">

        <div class="about-cards">
        <h2>Personal Interests</h2>
        <p>In my free time, I enjoy creating art. Since childhood, I've always loved
        creating things from hand. Over time, I would switch over from traditional art
        to digital art. Currently, I use an iPad Air 5th generation and an apple pen 
        to draw my pieces on the app, "Procreate."</p>
        </div>

        </div>



        <?php include("{$_SERVER["DOCUMENT_ROOT"]}/includes/cards.php"); ?>

        </div>
    </main>

<?php include("{$_SERVER["DOCUMENT_ROOT"]}/includes/footer.php"); ?>
</div>
</body>

</html>