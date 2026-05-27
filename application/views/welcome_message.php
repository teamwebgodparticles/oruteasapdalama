<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="google-site-verification" content="cWN8WTRPe6cnYpL1ZMBiwaIpbmm8QHG8CMi_JwNqM0g" />
	<title>Oru Tea Sapdalama</title>
	<meta name="description" content="Oru Tea Sapdalama is a safe space for conversations that matter. Join us for events that foster connection, understanding, and personal growth.">
	<meta name="keywords" content="Oru Tea Sapdalama, OTS, Tea Events, Safe Space, Conversations, Community, Personal Growth">
	<meta name="author" content="Oru Tea Sapdalama">

	<meta property="og:title" content="Oru Tea Sapdalama">
	<meta property="og:description" content="Oru Tea Sapdalama is a safe space for conversations that matter. Join us for events that foster connection, understanding, and personal growth.">
	<meta property="og:image" content="<?= base_url(); ?>assets/images/favicon.png">
	<meta property="og:url" content="<?= base_url(); ?>">
	<meta property="og:type" content="website">

	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

	<link rel="icon" href="<?= base_url(); ?>assets/images/favicon.png">

	<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/wikki-devops/godparticles@main/css/vendors.min.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/wikki-devops/godparticles@main/css/icon.min.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/wikki-devops/godparticles@main/css/style.min.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/wikki-devops/godparticles@main/css/responsive.min.css">
	<link rel="stylesheet" href="<?= base_url(); ?>assets/css/ots.css">
	<link rel="stylesheet" href="<?= base_url(); ?>assets/css/custom.css">
	<link rel="stylesheet" href="<?= base_url(); ?>assets/css/coupon.css">
	<link rel="stylesheet" href="<?= base_url(); ?>assets/css/snackbar.css">
	<link rel="stylesheet" href="<?= base_url(); ?>assets/css/member.css">
	
    <!-- Meta Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '1641709030549495');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=1641709030549495&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Meta Pixel Code -->
    </head>
    
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-MTXRZDCB');</script>
    <!-- End Google Tag Manager -->
    
<body data-mobile-nav-style="classic" style="background: url(<?= base_url(); ?>assets/images/pattern.png)">
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MTXRZDCB"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
	<div id="global-cart-config" style="display:none;"
		data-csrf-name="<?php echo $this->security->get_csrf_token_name(); ?>"
		data-csrf-hash="<?php echo $this->security->get_csrf_hash(); ?>"
		data-add-cart-url="<?php echo site_url('shop/add_to_cart'); ?>"
		data-remove-item-url="<?php echo site_url('shop/remove_item'); ?>"
		data-clear-cart-url="<?php echo site_url('shop/clear_cart'); ?>"
		data-update-qty-url="<?php echo site_url('shop/update_cart_qty'); ?>"></div>
	<header>
		<nav class="navbar navbar-expand-lg header-light fixed-header bg-white border-bottom">
			<div class="container-fluid">
				<div class="col-6 col-md-4 col-xxl-2 col-lg-2 justify-content-end">
					<a class="navbar-brand" href="<?= base_url(); ?>">
						<img src="<?= base_url(); ?>assets/images/logo-dark.png" alt="" class="default-logo">
						<img src="<?= base_url(); ?>assets/images/logo-dark.png" alt="" class="alt-logo">
						<img src="<?= base_url(); ?>assets/images/logo-dark.png" alt="" class="mobile-logo">
					</a>
				</div>
				<div class="col-2 col-md-4 col-xxl-8 col-lg-8 position-static justify-content-end">
					<button class="navbar-toggler float-start" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-label="Toggle navigation">
						<span class="navbar-toggler-line"></span>
						<span class="navbar-toggler-line"></span>
						<span class="navbar-toggler-line"></span>
						<span class="navbar-toggler-line"></span>
					</button>
					<div class="collapse navbar-collapse justify-content-center" id="navbarNav">
						<ul class="navbar-nav alt-font">
							<li class="nav-item"><a href="<?= base_url(); ?>" class="nav-link p-15px">Home</a></li>
							<li class="nav-item"><a href="<?= base_url(); ?>about" class="nav-link p-15px">About us</a></li>
							<li class="nav-item dropdown submenu">
								<a href="javascript:void(0)" class="nav-link p-15px">Events</a>
								<ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink6">
									<li class="dropdown">
										<a href="<?= base_url(); ?>events">Book Event</a>
									</li>
									<li class="dropdown">
										<a href="<?= base_url(); ?>ots-2026-calendar">OTS 2026 Calendar</a>
									</li>
								</ul>
							</li>
							<li class="nav-item"><a href="<?= base_url(); ?>shop" class="nav-link p-15px">Shop</a></li>
							<li class="nav-item"><a href="<?= base_url(); ?>news-and-articles" class="nav-link p-15px">News and Articles</a></li>
							<li class="nav-item"><a href="<?= base_url(); ?>gallery" class="nav-link p-15px">Gallery</a></li>
							<li class="nav-item"><a href="<?= base_url(); ?>membership-registration" class="nav-link p-15px">Membership Registration</a></li>
							<!-- <li class="nav-item">
								<?php if ($this->session->userdata('user_id')): ?>
									<a href="<?= site_url('dashboard'); ?>" class="nav-link p-15px">
										<i class="feather icon-feather-user me-2"></i> Dashboard
									</a>
								<?php else: ?>
									<a href="<?= site_url('login'); ?>" class="nav-link p-15px">
										<i class="feather icon-feather-log-in me-2"></i> Login
									</a>
								<?php endif; ?>
							</li> -->
						</ul>
					</div>
				</div>
				<div class="col-4 col-md-4 col-xxl-2 col-lg-3  justify-content-end">
					<div class="header-icon d-flex align-items-center">
						<a class="position-relative me-20px" data-bs-toggle="offcanvas" href="#cartCanvas" role="button" aria-controls="cartCanvas">
							<i class="feather icon-feather-shopping-bag fs-20"></i>
							<span class="cart-count alt-font text-danger position-absolute top-0 start-100 translate-middle badge rounded-pill bg-white border border-light text-dark">
								<?= $this->cart->total_items(); ?>
							</span>
						</a>
						<div class="header-button login-button">
							<?php if ($this->session->userdata('user_id')): ?>
								<a href="<?= site_url('dashboard'); ?>" class="btn btn-small btn-rounded btn-box-shadow bg-red text-white">
									Dashboard <i class="feather icon-feather-user"></i>
								</a>
							<?php else: ?>
								<a href="<?= site_url('login'); ?>" class="btn btn-small btn-rounded btn-box-shadow bg-red text-white">
									Login <i class="feather icon-feather-log-in"></i>
								</a>
							<?php endif; ?>
						</div>
					</div>
				</div>

			</div>
		</nav>
	</header>

	<?php if (isset($viewpage)) { $this->load->view($viewpage); } ?>

	<footer class="footer pt-60px pb-10px bg-very-light-gray">
		<div class="container">
			<div class="row d-flex justify-content-center align-items-center pb-4 border-bottom border-color-light-gray">
				<div class="col-xl-4 col-lg-4 col-md-4 col-12 text-center">
					<h3 class="fw-600 alt-font fs-22 mb-10px text-base-color">
						Contact Us
					</h3>
					<a class="alt-font text-base-color fs-18" href="mailto:bookings@oruteasapdalama.com">
						bookings@oruteasapdalama.com
					</a>
				</div>
				<div class="col-xl-4 col-lg-4 col-md-4 col-12 text-center">
					<a href="<?= base_url(); ?>" class="footer-logo">
						<img src="<?= base_url(); ?>assets/images/logo-white.png" alt="" class="mb-20px">
					</a>
				</div>
				<div class="col-xl-4 col-lg-4 col-md-4 col-12 text-center elements-social social-icon-style-04">
					<h3 class="fw-600 alt-font fs-22 mb-10px text-base-color">
						Stay Updated With Us
					</h3>
					<ul class="extra-small-icon dark d-flex justify-content-center">
						<li class="bg-base-color border-radius-50px">
							<a class="facebook" href="https://www.facebook.com/oruteasapdalama/" target="_blank">
								<i class="fa-brands fa-facebook-f"></i><span></span>
							</a>
						</li>
						<li class="bg-base-color border-radius-50px">
							<a class="instagram" href="https://www.instagram.com/oruteasapdalama/" target="_blank">
								<i class="fa-brands fa-instagram"></i><span></span>
							</a>
						</li>
						<li class="bg-base-color border-radius-50px">
							<a class="youtube" href="https://www.youtube.com/@OruTeaSapdalama/" target="_blank">
								<i class="fa-brands fa-youtube"></i><span></span>
							</a>
						</li>
					</ul>
				</div>
			</div>
			<div class="row justify-content-center mt-2">
				<div class="col-12 text-center">
					<p class="fs-16 text-base-color mb-20px fw-600 alt-font"> Copyright 2026 © Oru Tea Sapdalama </p>
					<ul class="footer-navbar fs-13 fw-500 alt-font">
						<li><a href="<?= base_url(); ?>terms-and-conditions" class="nav-link">Terms of Use</a></li>
						<li><a href="<?= base_url(); ?>shipping-and-delivery-policy" class="nav-link">Shipping & Delivery Policy</a></li>
						<li><a href="<?= base_url(); ?>cancellation-and-refund-policy" class="nav-link">Cancellation & Refund Policy</a></li>
						<li><a href="<?= base_url(); ?>privacy-policy" class="nav-link">Privacy Policy</a></li>
						<li><a href="<?= base_url(); ?>cookies-policy" class="nav-link">Cookies Policy</a></li>
						<li><a href="<?= base_url(); ?>pricing-policy" class="nav-link">Pricing Policy</a></li>
					</ul>
				</div>
			</div>
		</div>
	</footer>
	<div class="offcanvas offcanvas-end" tabindex="-1" id="cartCanvas" aria-labelledby="cartCanvasLabel">
		<div class="offcanvas-header border-bottom">
			<h5 class="offcanvas-title alt-font font-weight-bold" id="cartCanvasLabel">Your Cart</h5>
			<button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
		</div>
		<div class="offcanvas-body d-flex flex-column" id="cartBodyContent">
			<?php $this->load->view('shop/cart_items_partial', ['available_coupons' => $available_coupons ?? []]); ?>
		</div>
	</div>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/gh/wikki-devops/godparticles@main/js/jquery.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/gh/wikki-devops/godparticles@main/js/vendors.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/gh/wikki-devops/godparticles@main/js/main.js"></script>
	<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

	<script type="text/javascript" src="<?= base_url(); ?>assets/js/custom.js"></script>
	<script type="text/javascript" src="<?= base_url(); ?>assets/js/booking.js"></script>
	<script type="text/javascript" src="<?= base_url(); ?>assets/js/checkout.js"></script>
	<script type="text/javascript" src="<?= base_url(); ?>assets/js/shop.js"></script>
	<script>
		$(window).on('load', function() {
			var $grid = $('.portfolio-wrapper').isotope({
				itemSelector: '.grid-item',
				percentPosition: true,
				layoutMode: 'masonry'
			});
			$grid.imagesLoaded().progress(function() {
				$grid.isotope('layout');
			});
			$('#eventFilterSelect').on('change', function() {
				var filterValue = $(this).val();
				$grid.isotope({
					filter: filterValue
				});
			});
		});
	</script>
	<script>
		$(document).ready(function() {

			var csrfName = $('#form-container').data('csrf-name');
			var csrfHash = $('#form-container').data('csrf-hash');

			function showToast(msg, isError = false) {
				var x = document.getElementById("snackbar");
				x.innerText = msg;
				x.style.backgroundColor = isError ? "#dc3545" : "#28a745";
				x.className = "show";
				setTimeout(function() {
					x.className = x.className.replace("show", "");
				}, 3000);
			}
			$('#show-password-login').click(function() {
				$('.login-form-section').addClass('d-none');
				$('#password-login-section').removeClass('d-none');
			});

			$('#show-otp-login').click(function() {
				$('.login-form-section').addClass('d-none');
				$('#otp-login-section').removeClass('d-none');
			});

			$('#show-forget-login').click(function() {
				$('.login-form-section').addClass('d-none');
				$('#forget-password-section').removeClass('d-none');
			});

			$('#back-to-password-login').click(function() {
				$('.login-form-section').addClass('d-none');
				$('#password-login-section').removeClass('d-none');
			});
			$('#send-otp-btn, #resend-otp-btn').click(function() {

				var email = $('#otp_email').val();

				if (email === '') {
					showToast("Please enter email", true);
					return;
				}

				var btn = $('#send-otp-btn');
				btn.prop("disabled", true).text("Sending...");

				var data = {
					email: email
				};
				data[csrfName] = csrfHash;

				$.ajax({
					url: '<?php echo site_url("user/ajax_send_otp"); ?>',
					type: 'POST',
					data: data,
					dataType: 'json',
					success: function(res) {
						if (res.status === 'success') {

							showToast("OTP Sent!");
							$('#otp-group').removeClass("d-none");

							// hide send button and show verify
							$('#send-otp-btn').addClass('d-none');
							$('#verify-otp-btn').removeClass('d-none');

							$('#otp_email').prop("readonly", true);
						} else {
							showToast(res.message, true);
							btn.prop("disabled", false).text("Get OTP");
						}
					},
					error: function(xhr) {
						showToast("Server Error (" + xhr.status + ")", true);
						btn.prop("disabled", false).text("Get OTP");
					}
				});

			});
			$('#otp-form').submit(function(e) {
				e.preventDefault();

				var data = $(this).serializeArray();
				var postData = {};

				data.forEach(function(item) {
					postData[item.name] = item.value;
				});

				postData[csrfName] = csrfHash;

				$.ajax({
					url: '<?php echo site_url("user/ajax_verify_otp"); ?>',
					type: 'POST',
					data: postData,
					dataType: 'json',
					success: function(res) {
						if (res.status === 'success') {
							window.location.href = res.redirect;
						} else {
							showToast(res.message, true);
						}
					},
					error: function() {
						showToast("Something went wrong!", true);
					}
				});

			});
			$('#password-form').submit(function(e) {
				e.preventDefault();

				var data = $(this).serializeArray();
				var postData = {};

				data.forEach(function(item) {
					postData[item.name] = item.value;
				});

				postData[csrfName] = csrfHash;

				$.ajax({
					url: '<?php echo site_url("user/ajax_password_login"); ?>',
					type: 'POST',
					data: postData,
					dataType: 'json',
					success: function(res) {
						if (res.status === 'success') {
							window.location.href = res.redirect;
						} else {
							showToast(res.message, true);
						}
					},
					error: function() {
						showToast("Error occurred", true);
					}
				});
			});
			$('#forget-form').submit(function(e) {
				e.preventDefault();

				var data = $(this).serializeArray();
				var postData = {};

				data.forEach(function(item) {
					postData[item.name] = item.value;
				});

				postData[csrfName] = csrfHash;

				$.ajax({
					url: '<?php echo site_url("user/ajax_forgot_password"); ?>',
					type: 'POST',
					data: postData,
					dataType: 'json',
					success: function(res) {
						showToast(res.message, res.status != "success");
					},
					error: function() {
						showToast("Error sending request", true);
					}
				});

			});

		});
	</script>
	<script>
		function showToast(msg, isError = false) {
			var x = document.getElementById("snackbar");
			if (!x) {
				alert(msg);
				return;
			}

			x.innerText = msg;
			x.style.backgroundColor = isError ? "#dc3545" : "#28a745";
			x.className = "show";

			setTimeout(function() {
				x.className = x.className.replace("show", "");
			}, 3000);
		}
	</script>

	<script>
		const MEMBER_CREATE_ORDER_URL = "<?= site_url('members/create_order'); ?>";
		const MEMBER_PROCESS_PAYMENT_URL = "<?= site_url('members/process_payment'); ?>";
	</script>
	<script src="<?= base_url(); ?>assets/js/members.js"></script>
	<script>
		const BASE_URL = "<?= base_url(); ?>";
		const CSRF_NAME = "<?= $this->security->get_csrf_token_name(); ?>";
		let CSRF_HASH = "<?= $this->security->get_csrf_hash(); ?>";
	</script>
	<script src="<?= base_url(); ?>assets/js/ots-booking.js"></script>
	
</body>

</html>