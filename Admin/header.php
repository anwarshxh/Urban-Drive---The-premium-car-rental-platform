<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<title>Urban Drive - Admin Panel</title>
	<meta content="Admin panel for Urban Drive. Manage companies, models, locations and reports." name="description">
	<meta content="width=device-width, initial-scale=1.0" name="viewport">

	<link href="img/favicon.ico" rel="icon">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">

	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

	<link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
	<link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

	<link href="css/bootstrap.min.css" rel="stylesheet">
	<link href="css/style.css" rel="stylesheet">

	<style>
		:root{
			/* Refined professional palette + size tokens */
			--bg: #0f1724;
			--sidebar-1: #071926;
			--sidebar-2: #0a2f36;
			--accent: #06b6d4;
			--muted: #9aa6b2;
			--card: #0b1220;
			--link-hover: rgba(255,255,255,0.06);
			--glass: rgba(255,255,255,0.03);

			/* Sizing tokens for banner */
			--topbar-height: 72px;        /* primary banner height */
			--topbar-padding-y: 10px;
			--logo-size: 64px;           /* increased logo image size */
			--title-font-size: 22px;     /* enlarged app title font-size */
			--avatar-size: 44px;         /* user avatar size */
			--breadcrumb-font: 13px;
		}

		html,body { height:100%; }
		body {
			font-family: 'Heebo', system-ui, -apple-system, 'Segoe UI', Roboto, Arial;
			background: var(--bg);
			color: #e6eef2;
			margin:0;
		}

		.app { display:flex; min-height:100vh; }

		/* Sidebar */
		.sidebar {
			width:240px;
			background: linear-gradient(180deg,var(--sidebar-1),var(--sidebar-2));
			color:#e6eef2;
			transition: width .24s ease, transform .18s ease;
			border-right:1px solid rgba(255,255,255,0.03);
			overflow:hidden;
		}
		.sidebar.collapsed { width:72px; }
		.sidebar .brand { padding:14px 16px; display:flex; align-items:center; gap:12px; }
		.sidebar .brand img { width:48px; height:48px; object-fit:contain; } /* enlarged sidebar logo */
		.sidebar .brand h4 { margin:0; font-size:17px; letter-spacing:.6px; color:#fff; } /* slightly larger label */
		.sidebar .profile { padding:12px 16px; display:flex; gap:12px; align-items:center; }
		.sidebar .profile img { width:44px; height:44px; border-radius:8px; object-fit:cover; box-shadow: 0 6px 18px rgba(3,10,18,0.55); }
		.sidebar .nav { padding:10px 12px 24px; }

		.sidebar .nav a,
		.nav .menu-toggle {
			display:flex; align-items:center; gap:12px;
			padding:10px 12px; color:var(--muted); border-radius:8px;
			text-decoration:none; background:transparent; border:0; cursor:pointer;
		}
		.sidebar .nav a.active { background: rgba(6,182,212,0.12); color:#fff; box-shadow: inset 4px 0 0 var(--accent); }
		.sidebar .nav a:hover, .nav .menu-toggle:hover { background: var(--link-hover); color:#fff; }

		.sidebar .nav i { width:20px; text-align:center; color:var(--accent); }

		/* Submenu styling (hidden by collapse until opened) */
		.nav .submenu { padding-left: 6px; margin-top:6px; }
		.nav .submenu a { display:block; padding:8px 14px; color:var(--muted); text-decoration:none; border-radius:6px; margin-bottom:6px; }
		.nav .submenu a:hover { background: rgba(255,255,255,0.03); color:#fff; }

		.nav .menu-toggle { width:100%; background:transparent; color:var(--muted); border-radius:8px; }
		.nav .menu-toggle .chev { margin-left:auto; transition:transform .18s ease, color .12s ease; color:var(--muted); }
		.nav .menu-toggle[aria-expanded="true"] .chev { transform:rotate(180deg); color:#fff; }

		/* Topbar / Banner */
		.topbar {
			background: rgba(255,255,255,0.03);
			padding: var(--topbar-padding-y) 20px;
			display:flex;
			align-items:center;
			justify-content:space-between;
			border-bottom: 1px solid rgba(255,255,255,0.02);
			box-shadow: 0 3px 12px rgba(2,6,23,0.20);
			backdrop-filter: blur(6px);
			min-height: var(--topbar-height);
		}
		.topbar .left { display:flex; align-items:center; gap:14px; }
		.topbar .brand { display:flex; align-items:center; gap:12px; }
		.topbar .brand img { width: var(--logo-size); height: var(--logo-size); object-fit:contain; }
		.topbar .brand .title { font-size: var(--title-font-size); font-weight:700; color:#e6eef2; letter-spacing:0.3px; }
		.topbar .actions { display:flex; gap:12px; align-items:center; }
		.topbar .user img { width:var(--avatar-size); height:var(--avatar-size); border-radius:8px; object-fit:cover; box-shadow:0 6px 18px rgba(0,0,0,0.45); }

		/* tighter spacing for compact view */
		@media (max-width: 992px) {
			:root{
				--topbar-height: 64px;
				--logo-size: 38px;
				--avatar-size: 38px;
				--title-font-size: 16px;
				--breadcrumb-font: 12px;
			}
		}
		@media (max-width: 576px) {
			:root{
				--topbar-height: 56px;
				--logo-size: 32px;
				--avatar-size: 32px;
				--title-font-size: 14px;
				--breadcrumb-font: 11px;
			}
			.topbar .center { display:none; } /* hide center on very small screens */
		}
	</style>

	<!-- NEW: stronger topbar text colors and subtle accents -->
	<style>
		/* filepath: c:\wamp64\www\Urban Drive\Admin\header.php
		   Added CSS overrides to make banner texts more vivid and impressive */
		:root{
			--title-accent: linear-gradient(90deg, #06b6d4, #60f0ff);
			--title-color: #06b6d4;
			--user-name-color: #ffffff;
			--user-role-color: #bfeef6;
		}

		/* Emphasize app title in topbar */
		.topbar .brand .title {
			color: var(--title-color);
			font-weight: 800;
			letter-spacing: 0.6px;
			text-shadow: 0 6px 18px rgba(6,182,212,0.08);
			background: -webkit-linear-gradient(90deg, #000000ff 0%, #20c3d5ff 100%);
			-webkit-background-clip: text;
			-webkit-text-fill-color: transparent;
			/* ensure the enlarged token is applied */
			font-size: var(--title-font-size);
		}

		/* Make user name pop and role slightly tinted */
		.topbar .user .name {
			color: var(--user-name-color);
			font-weight: 700;
			letter-spacing: 0.2px;
		}
		.topbar .user .role {
			color: var(--user-role-color);
			font-size: 13px;
		}

		/* Subtle glow and lift for avatar to match the accent */
		.topbar .user img {
			box-shadow: 0 10px 30px rgba(6,182,212,0.06);
			border-radius: 8px;
		}
	</style>
</head>

<body>
	<div class="app">
		<!-- Sidebar -->
		<aside id="sidebar" class="sidebar" aria-label="Main navigation">
			<div class="brand">
				<!-- use new logo -->
				<img src="img/ud_logo white.png" alt="Urban Drive logo" style="width:36px;height:36px;">
				<div>
					<h4>URBAN DRIVE</h4>
					<small style="opacity:.9">Admin Panel</small>
				</div>
			</div>

			<div class="profile">
				<!-- use admin avatar -->
				<img src="img/admin.jpg" alt="Admin" style="width:46px;height:46px;border-radius:8px;object-fit:cover;">
				<div>
					<div style="font-weight:600">Administrator</div>
					<small style="opacity:.9">Manage system</small>
				</div>
			</div>

			<nav class="nav" role="navigation" aria-label="Sidebar menu">
				<!-- Dashboard -->
				<a href="index.php" class="active"><i class="fa fa-tachometer-alt"></i><span class="d-none d-sm-inline">Dashboard</span></a>

				<!-- Company menu -->
				<button class="menu-toggle" data-bs-toggle="collapse" data-bs-target="#companyMenu" aria-expanded="false" aria-controls="companyMenu">
					<i class="fa fa-building"></i><span class="d-none d-sm-inline">Company</span>
					<i class="fa fa-chevron-down chev"></i>
				</button>
				<div class="collapse submenu" id="companyMenu">
					<a href="company.php">Company Registration</a>
					<a href="company_view.php">Company View</a>
				</div>

				<!-- Model menu -->
				<button class="menu-toggle" data-bs-toggle="collapse" data-bs-target="#modelMenu" aria-expanded="false" aria-controls="modelMenu">
					<i class="fa fa-car"></i><span class="d-none d-sm-inline">Model</span>
					<i class="fa fa-chevron-down chev"></i>
				</button>
				<div class="collapse submenu" id="modelMenu">
					<a href="model.php">Model Registration</a>
					<a href="model_view.php">Model View</a>
				</div>

				<!-- Location menu -->
				<button class="menu-toggle" data-bs-toggle="collapse" data-bs-target="#locationMenu" aria-expanded="false" aria-controls="locationMenu">
					<i class="fa fa-map-marker-alt"></i><span class="d-none d-sm-inline">Location</span>
					<i class="fa fa-chevron-down chev"></i>
				</button>
				<div class="collapse submenu" id="locationMenu">
					<a href="location.php">Location Registration</a>
					<a href="location_view.php">Location View</a>
				</div>

				<!-- District menu -->
				<button class="menu-toggle" data-bs-toggle="collapse" data-bs-target="#districtMenu" aria-expanded="false" aria-controls="districtMenu">
					<i class="fa fa-city"></i><span class="d-none d-sm-inline">District</span>
					<i class="fa fa-chevron-down chev"></i>
				</button>
				<div class="collapse submenu" id="districtMenu">
					<a href="district.php">District Registration</a>
					<a href="districtview.php">District View</a>
				</div>

				<!-- Reports menu -->
				<button class="menu-toggle" data-bs-toggle="collapse" data-bs-target="#reportsMenu" aria-expanded="false" aria-controls="reportsMenu">
					<i class="fa fa-chart-bar"></i><span class="d-none d-sm-inline">Reports</span>
					<i class="fa fa-chevron-down chev"></i>
				</button>
				<div class="collapse submenu" id="reportsMenu">
					<a href="bookingbarchart.php">Booking Pie Chart</a>
					<a href="datewisebookingreport.php">Datewise Booking</a>
				</div>
			</nav>
		</aside>

		<!-- Main content -->
		<div class="content" role="main">
			<header class="topbar" role="banner">
				<div class="left">
					
					<div class="brand" aria-hidden="false">
						<img src="img/ud_logo.png" alt="Urban Drive">
						<div class="title">URBAN DRIVE</div>
					</div>
				</div>

				<div class="actions">
					<!-- user dropdown -->
					<div class="user dropdown">
						<a class="d-flex align-items-center" href="#" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
							<img src="img/admin.jpg" alt="Admin user">
							
						</a>
						<ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
							
							<li><a class="dropdown-item text-danger" href="../Guest/login.php">Log out</a></li>
						</ul>
					</div>
				</div>
			</header>

			<!-- ...existing page content continues ... -->

<script>
	// Sidebar + submenu behaviour (improved)
	(function(){
		const sidebar = document.getElementById('sidebar');
		const toggle = document.getElementById('toggleBtn');

		// toggle sidebar (desktop collapse / mobile open)
		toggle && toggle.addEventListener('click', function(e){
			e.preventDefault();
			if(window.innerWidth < 992){
				sidebar.classList.toggle('open');
			} else {
				sidebar.classList.toggle('collapsed');
			}
		});

		// accordion for submenus: open clicked, close others
		document.querySelectorAll('.menu-toggle').forEach(function(btn){
			btn.addEventListener('click', function(){
				const targetSelector = btn.getAttribute('data-bs-target') || btn.dataset.bsTarget;
				if(!targetSelector) return;
				const target = document.querySelector(targetSelector);
				if(!target) return;

				// use Bootstrap Collapse instances; close others
				document.querySelectorAll('.submenu.collapse.show').forEach(function(open){
					if(open !== target){
						const inst = bootstrap.Collapse.getInstance(open) || new bootstrap.Collapse(open, {toggle:false});
						inst.hide();
					}
				});
				// Bootstrap will toggle the clicked submenu; chevron rotates via CSS [aria-expanded]
			});
		});

		// close mobile sidebar when clicking outside
		document.addEventListener('click', function(e){
			if(window.innerWidth < 992 && sidebar.classList.contains('open')){
				if(!sidebar.contains(e.target) && !toggle.contains(e.target)){
					sidebar.classList.remove('open');
				}
			}
		});
	})();
</script>
</body>
</html>