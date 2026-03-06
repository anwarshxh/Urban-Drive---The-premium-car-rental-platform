<!-- Footer Start -->
<style>
/* footer: uses header CSS variables if present for consistent branding */
.site-footer {
	background: linear-gradient(180deg, rgba(3,10,18,0.72), rgba(6,26,35,0.88));
	color: rgba(230,238,242,0.95);
	padding: 28px 16px;
	border-top: 1px solid rgba(255,255,255,0.03);
	font-size: 14px;
}
.site-footer a { color: rgba(191,238,246,0.9); text-decoration: none; }
.site-footer a:hover { color: var(--accent, #06b6d4); text-decoration: underline; }

.site-footer .footer-inner {
	max-width: 1200px;
	margin: 0 auto;
	display: flex;
	flex-wrap: wrap;
	justify-content: space-between;
	gap: 12px;
	align-items: center;
}

.site-footer .left,
.site-footer .center,
.site-footer .right { display:flex; align-items:center; gap:12px; }

.site-footer .brand {
	display:flex;
	align-items:center;
	gap:10px;
}
.site-footer .brand img { width:36px; height:36px; object-fit:contain; border-radius:6px; box-shadow:0 6px 18px rgba(6,182,212,0.04); }
.site-footer .brand .name { font-weight:700; letter-spacing:0.6px; color:rgba(255,255,255,0.95); }

.site-footer .links { gap:10px; flex-wrap:wrap; }
.site-footer .links a { color: rgba(255,255,255,0.72); padding:6px 8px; border-radius:6px; }
.site-footer .links a:hover { background: rgba(255,255,255,0.02); }

.site-footer .social a {
	display:inline-flex;
	align-items:center;
	justify-content:center;
	width:36px;
	height:36px;
	border-radius:8px;
	background: rgba(255,255,255,0.02);
	color: rgba(255,255,255,0.9);
	margin-left:6px;
	transition: transform .12s ease, background .12s ease;
}
.site-footer .social a:hover { transform: translateY(-3px); background: rgba(6,182,212,0.12); color:var(--accent); }

.site-footer .meta { color: rgba(255,255,255,0.55); font-size:13px; }

@media (max-width: 767px) {
	.site-footer .footer-inner { flex-direction: column; align-items: flex-start; }
	.site-footer .right { margin-top:8px; }
}
</style>

<footer class="site-footer" role="contentinfo" aria-label="Site footer">
	<div class="footer-inner">
		<div class="left">
			<div class="brand" aria-hidden="false">
				<img src="img/ud_logo.png" alt="Urban Drive logo">
				<div>
					<div class="name">URBAN DRIVE</div>
					<div class="meta">Admin Panel</div>
				</div>
			</div>
		</div>

		<div class="center links" role="navigation" aria-label="Footer links">
			<a href="#" aria-label="Privacy policy">Privacy</a>
			<a href="#" aria-label="Terms of service">Terms</a>
			<a href="bookingbarchart.php" aria-label="Booking reports">Booking Reports</a>
			<a href="datewisebookingreport.php" aria-label="Datewise bookings">Datewise Bookings</a>
		</div>

		<div class="right" aria-hidden="false">
			
			<div class="meta" style="margin-left:12px;">
				<span>&copy; <strong>URBAN DRIVE</strong></span>
				<span style="margin:0 6px;color:rgba(255,255,255,0.12)">•</span>
				<small class="meta">All Rights Reserved</small>
			</div>
		</div>
	</div>
</footer>
<!-- Footer End -->

<!-- Back to Top -->
<a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top" aria-label="Back to top"><i class="bi bi-arrow-up" aria-hidden="true"></i></a>

<!-- ...existing code for closing content wrapper ... -->

    <!-- JavaScript Libraries (deferred for performance) -->
    <script defer src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script defer src="lib/chart/chart.min.js"></script>
    <script defer src="lib/easing/easing.min.js"></script>
    <script defer src="lib/waypoints/waypoints.min.js"></script>
    <script defer src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script defer src="lib/tempusdominus/js/moment.min.js"></script>
    <script defer src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script defer src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script defer src="js/main.js"></script>
</body>

</html>