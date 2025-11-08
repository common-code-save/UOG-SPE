<!-- footer.php -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<footer style="background-color:#005f66; color:#fff; padding:30px 0; font-family:Arial, sans-serif;">
    <div style="max-width:1200px; margin:auto; display:flex; flex-wrap:wrap; justify-content:space-between;">

        <!-- Left Column (Map + Address) -->
        <div style="flex:1; min-width:250px; margin:10px;">
            <img src="map.jpg" alt="Map Location" style="width:100%; max-width:250px; border-radius:5px;">
            <p style="margin-top:15px; line-height:1.5;">
                3rd Floor University Centre, Granta Pl, Mill Lane,<br>
                
            </p>
            <p><strong>Reception and Services Opening Times:</strong></p>
        </div>

        <!-- Governance Links -->
        <div style="flex:1; min-width:180px; margin:10px;">
            <h4 style="margin-bottom:10px;">GOVERNANCE</h4>
            <ul style="list-style:none; padding:0;">
                <li><a href="#">Trustee Board</a></li>
                <li><a href="#">Student Council</a></li>
                <li><a href="#">Articles of Association & By-Laws</a></li>
                <li><a href="#">Policy</a></li>
                <li><a href="#">Officer Remuneration</a></li>
            </ul>
        </div>

        <!-- Useful Links -->
        <div style="flex:1; min-width:180px; margin:10px;">
            <h4 style="margin-bottom:10px;">USEFUL LINKS</h4>
            <ul style="list-style:none; padding:0;">
                <li><a href="#">Safeguarding</a></li>
                <li><a href="#">Advertise with us</a></li>
                <li><a href="#">Advice Service</a></li>
                <li><a href="#">Privacy & Data</a></li>
                <li><a href="#">Complaints</a></li>
                <li><a href="#">Jobs</a></li>
            </ul>
        </div>

        <!-- Contact & Logo -->
        <div style="flex:1; min-width:200px; margin:10px; text-align:center;">
            <h2 style="margin:0;">connection</h2>
            <p>Charity no: 1189287</p>
            <p>
                <a href="mailto:enquiries@cambridgesu.co.uk">uog@tame.com</a><br>
                <a href="mailto:press@cambridgesu.co.uk">uog@group2.com</a>
            </p>
            <p>Advertise with us<br>0941164122</p>

            <!-- Social Icons -->
            <div style="margin-top:10px; font-size:20px;">
                <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" class="social"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </div>

    <!-- Bottom Row -->
    <div style="text-align:center; margin-top:20px; font-size:13px;">
        <p>Powered by Group two © <?php echo date("Y"); ?></p>
    </div>
</footer>

<style>
    footer a {
        color: #fff;
        text-decoration: none;
        transition: color 0.3s, transform 0.2s;
    }
    footer a:hover {
        color: #ffcc00; /* yellow highlight */
        transform: scale(1.05);
    }
    .social {
        margin: 0 8px;
        display: inline-block;
    }
    .social:hover {
        color: #ffcc00;
    }
</style>
