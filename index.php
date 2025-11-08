<?php 
session_start();  
?>
<?php include 'header.php'; ?>  

<style>
    main {
        padding: 40px;
        text-align: center;
        background-color: #f9f9f9;
        color: #333;
        min-height: 80vh;
    }

    main h1 {
        font-size: 32px;
        margin-bottom: 25px;
        color: #004d4d;
    }

    /* Slideshow styling */
    .slideshow-container {
        position: relative;
        max-width: 800px;
        margin: 20px auto;
        border-radius: 12px;
        box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    .slideshow-container img {
        width: 100%;
        height: 450px;       /* fixed height for uniform slideshow */
        object-fit: cover;   /* crop instead of stretching */
        display: none;
    }

    .slideshow-container img.active {
        display: block;
    }

    /* ✅ Overlay text on slideshow */
    .overlay-text {
        position: absolute;
        top: 30%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
    }

    .overlay-text h1 {
        font-size: 32px;
        margin-bottom: 10px;
        color: #fff;
    }

    .overlay-text p {
        font-size: 18px;
        color: #f1f1f1;
    }

    /* ✅ Officers Section */
    .officers-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 30px;
        margin-top: 40px;
    }

    .officer-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
        padding: 20px;
        max-width: 250px;
        text-align: center;
        transition: transform 0.3s;
    }

    .officer-card:hover {
        transform: translateY(-5px);
    }

    .officer-card img {
        width: 100%;
        height: auto;
        border-radius: 12px;
        margin-bottom: 15px;
    }

    .officer-card h3 {
        margin: 10px 0 5px;
        color: #004d4d;
    }

    .officer-card p {
        font-size: 14px;
        color: #555;
    }

    /* ✅ Upcoming Events */
    .events-section {
        margin-top: 60px;
        text-align: center;
    }

    .events-section h2 {
        font-size: 28px;
        color: #004d4d;
        margin-bottom: 20px;
    }

    .events-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
    }

    .event-card {
        position: relative;  /* important for overlay */
        border-radius: 10px;
        overflow: hidden;
        max-width: 280px;
        box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
        transition: transform 0.3s;
    }

    .event-card:hover {
        transform: translateY(-5px);
    }

    .event-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        display: block;
    }

    /* ✅ Overlay event info */
    .event-info {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        padding: 12px;
        background: rgba(0,0,0,0.6);
        color: #fff;
    }

    .event-info span {
        display: block;
        font-size: 12px;
        font-weight: bold;
        color: #ffd700;
        margin-bottom: 3px;
    }

    .event-info h4 {
        font-size: 16px;
        font-weight: bold;
        margin: 5px 0;
        color: #fff;
    }

    .event-info p {
        font-size: 13px;
        margin: 3px 0 0;
        color: #ddd;
    }
</style>

<main>
    <!-- ✅ Slideshow with overlay text -->
    <div class="slideshow-container">
        <img src="image/image8.jpg" class="active">
        <img src="image/peter_olexa.jpg">
        <img src="image/image4.jpg">

        <div class="overlay-text">
            <h1>University of Gondar Election Portal</h1>
            <p>Vote for the next UoG President. Login or register to participate.</p>
        </div>
    </div>

    <h1>🎓 Your Elected Sabbatical Officers 2024–2025</h1>
    <div class="officers-container">
        <!-- Officer 1 -->
        <div class="officer-card">
            <img src="uploads/1758876077_WIN_20241124_07_25_09_Pro.jpg" alt="Officer 1">
            <h3>Tame</h3>
            <p>President</p>
        </div>

        <!-- Officer 2 -->
        <div class="officer-card">
            <img src="uploads/pn.jpg" alt="Officer 2">
            <h3>Henok</h3>
            <p>Vice President</p>
        </div>

        <!-- Officer 3 -->
        <div class="officer-card">
            <img src="uploads/pn.jpg" alt="Officer 3">
            <h3>Abenezer</h3>
            <p>General Secretary</p>
        </div>
    </div>

    <!-- ✅ Upcoming Events Section -->
    <!-- ✅ Upcoming Events Section -->
<div class="events-section">
    <h2>CHECK OUT WHAT'S HAPPENING<br>UPCOMING EVENTS</h2>
    <div class="events-container">
        <!-- Event 1 -->
        <a href="events.php?event_id=1" class="event-card">
            <img src="image/image5.jpg" alt="Event 1">
            <div class="event-info">
                <span>8TH-8TH MAY</span>
                <h4>CUCOL GRAD TALK</h4>
                <p class="location">📍 Alison Richard Building</p>
            </div>
        </a>

        <!-- Event 2 -->
        <a href="events.php?event_id=2" class="event-card">
            <img src="image/image2.jpg" alt="Event 2">
            <div class="event-info">
                <span>28TH SEPTEMBER</span>
                <h4>TRIP TO JACK’S</h4>
                <p class="location">📍 Jack’s Gelato, St Benet Street</p>
            </div>
        </a>

        <!-- Event 3 -->
        <a href="events.php?event_id=3" class="event-card">
            <img src="image/image4.jpg" alt="Event 3">
            <div class="event-info">
                <span>29TH SEPTEMBER</span>
                <h4>SHOPPING TRIP</h4>
                <p class="location">📍 Market Square</p>
            </div>
        </a>
    </div>
</div><br><br><br><br><br><br><br><br>
<a href="events.php?event_id=2" class="event-card">View All Events</a>
</main>

<script>
    let slideIndex = 0;
    const slides = document.querySelectorAll(".slideshow-container img");

    function showSlides() {
        slides.forEach((img, i) => {
            img.classList.remove("active");
            if (i === slideIndex) {
                img.classList.add("active");
            }
        });
        slideIndex = (slideIndex + 1) % slides.length;
    }

    setInterval(showSlides, 3000); // change every 3 sec
</script>

<?php include 'footer.php'; ?>  
