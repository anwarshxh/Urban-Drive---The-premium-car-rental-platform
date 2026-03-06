<?php
include("header.php");
?>
<!-- Add: small CSS to prevent overlap and ensure proper spacing -->
<style>
	/* Ensure images in the about column behave and the leader card clears them */
	.about-img img { display: block; width: 100%; height: auto; }
	.leader-card { margin-top: 1rem; clear: both; position: relative; z-index: 2; }
	@media (max-width: 767px) { .leader-card { margin-top: 0.75rem; } }

	/* New: enlarged logo pop-up on hover/focus (centered) */
	.ud-logo { display: flex; justify-content: center; align-items: center; margin: 0 auto 1.25rem; }
	.ud-logo img {
		width: 220px;
		max-width: 60%;
		transition: transform .18s ease, box-shadow .18s ease;
		transform-origin: center;
		cursor: pointer;
		border-radius: 8px;
		display: block;
	}
	.ud-logo img:hover,
	.ud-logo img:focus {
		transform: scale(1.08) translateY(-8px);
		box-shadow: 0 26px 50px rgba(13,110,253,0.16);
	}
	@media (max-width: 992px) { .ud-logo img { width: 180px; max-width: 55%; } }
	@media (max-width: 576px) { .ud-logo img { width: 140px; max-width: 70%; } }

	/* top-strip spacing - center everything */
	.top-strip { padding: 1rem 0 1.5rem; text-align: center; }
	.top-strip .intro { color: #555; margin-top: 0.5rem; }
</style>

<!-- About Start -->
<div class="container-fluid overflow-hidden about py-5">
    <div class="container py-5">
		<!-- New: Top centered logo strip with nearby content (enlarged, centered) -->
		<div class="row top-strip">
			<div class="col-12 text-center">
				<a href="index.php"><div class="ud-logo" role="img" aria-label="Urban Drive logo">
					<img src="../uploads/ud_logo.png" alt="Urban Drive logo" title="Urban Drive" loading="lazy">
				</div></a>
				<!-- Prominent main heading placed next to / above logo -->
				<h1 class="display-5 text-capitalize mb-2">About <span class="text-primary">Urban Drive</span></h1>
				<p class="mb-0 small text-muted">Premium fleet · Transparent pricing · 24/7 support. Explore our mission, team and partners below. Contact: <span class="text-muted">info@urbandrive.example</span></p>
			</div>
		</div>

        <div class="row g-5">
            <!-- Intro / Mission -->
            <div class="col-xl-7 wow fadeInLeft" data-wow-delay="0.2s">
                <div class="about-item">
                    <div class="pb-3">
                        <!-- heading moved to top strip; keep a concise lead here -->
                        <p class="mb-0 lead text-muted">Urban Drive reimagines car rental for modern travellers — premium vehicles, transparent pricing and people-first service. We focus on operational excellence and trust to deliver consistent journeys.</p>
                    </div>

                    <div class="row g-4 mt-4">
                        <div class="col-md-6">
                            <div class="about-item-inner border p-4 h-100">
                                <div class="about-icon mb-3">
                                    <img src="img/about-icon-1.png" class="img-fluid" alt="Vision icon" style="width:48px;height:48px;">
                                </div>
                                <h5 class="mb-2">Our Vision</h5>
                                <p class="mb-0 text-muted">To be the most trusted mobility partner, enabling effortless travel with safety, choice and exceptional service.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="about-item-inner border p-4 h-100">
                                <div class="about-icon mb-3">
                                    <img src="img/about-icon-2.png" class="img-fluid" alt="Mission icon" style="width:48px;height:48px;">
                                </div>
                                <h5 class="mb-2">Our Mission</h5>
                                <p class="mb-0 text-muted">Deliver high-quality, reliable vehicles and seamless booking experiences, backed by transparent policies and 24/7 support.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Core values -->
                    <div class="mt-4">
                        <h5 class="mb-3">Core Values</h5>
                        <div class="row g-3">
                            <div class="col-6 col-sm-3">
                                <div class="p-3 border rounded text-muted text-center">
                                    <strong>Safety</strong>
                                    <div class="small">Rigorous checks</div>
                                </div>
                            </div>
                            <div class="col-6 col-sm-3">
                                <div class="p-3 border rounded text-muted text-center">
                                    <strong>Transparency</strong>
                                    <div class="small">Clear pricing</div>
                                </div>
                            </div>
                            <div class="col-6 col-sm-3">
                                <div class="p-3 border rounded text-muted text-center">
                                    <strong>Reliability</strong>
                                    <div class="small">On-time service</div>
                                </div>
                            </div>
                            <div class="col-6 col-sm-3">
                                <div class="p-3 border rounded text-muted text-center">
                                    <strong>Service</strong>
                                    <div class="small">Customer-first</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Our Story timeline -->
                    <div class="mt-4">
                        <h5 class="mb-3">Our Story</h5>
                        <ul class="list-unstyled" style="padding-left:0;">
                            <li class="mb-3"><strong>2008</strong> <span class="text-muted">— Founded with a single-location fleet and a commitment to quality.</span></li>
                            <li class="mb-3"><strong>2015</strong> <span class="text-muted">— Expanded services to corporate clients and airport transfers.</span></li>
                            <li class="mb-3"><strong>2019</strong> <span class="text-muted">— Introduced digital booking and fleet management tools.</span></li>
                            <li class="mb-3"><strong>2022</strong> <span class="text-muted">— Platform relaunch focusing on customer experience and partner integrations.</span></li>
                        </ul>
                    </div>

                    <!-- FAQ (short) -->
                    <div class="mt-4">
                        <h5 class="mb-3">Frequently Asked Questions</h5>
                        <div class="accordion" id="aboutFaq">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faqOne">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                        What documents do I need to rent?
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="faqOne" data-bs-parent="#aboutFaq">
                                    <div class="accordion-body text-muted">A valid government ID, driving licence and a payment method in the renter’s name. International travellers may need an IDP — check local requirements.</div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faqTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        Do you offer corporate leasing?
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="faqTwo" data-bs-parent="#aboutFaq">
                                    <div class="accordion-body text-muted">Yes — flexible corporate contracts, consolidated billing and priority access are available. Contact our partnerships team for details.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Images / Leadership -->
            <div class="col-xl-5 wow fadeInRight" data-wow-delay="0.2s">
                <!-- leader-card moved up so it appears just under upper content -->
                <div class="card mb-3 leader-card">
                    <div class="card-body d-flex gap-3 align-items-center">
                        <img src="../uploads/anwarsha.jpg" class="rounded-circle" style="width:80px;height:80px;object-fit:cover;" loading="lazy" alt="Anwarsha N S">
                        <div>
                            <h6 class="mb-0">Anwarsha N S</h6>
                            <small class="text-muted">Founder &amp; CEO</small>
                            <p class="mb-0 mt-2 text-muted" style="font-size:0.95rem;">Leads strategy, partnerships and product direction focused on operational excellence and customer experience.</p>
                        </div>
                    </div>
                </div>

                <div class="about-img mb-4">
                    <img src="img/about-img.jpg" class="img-fluid rounded w-100 mb-3" style="max-height:360px; object-fit:cover;" alt="About image 1" loading="lazy">
                    <img src="img/about-img-1.jpg" class="img-fluid rounded w-100" style="max-height:180px; object-fit:cover;" alt="About image 2" loading="lazy">
                </div>

            </div>
        </div>

        <!-- Awards, partners, sustainability -->
        <div class="row mt-5 g-4">
            <div class="col-md-6">
                <h5 class="mb-3">Awards & Recognitions</h5>
                <ul class="list-unstyled text-muted">
                    <li class="mb-2"><strong>Best Regional Fleet</strong> — Transport Awards 2023</li>
                    <li class="mb-2"><strong>Customer Service Excellence</strong> — Mobility Guild 2021</li>
                    <li class="mb-2"><strong>Top Safety Practices</strong> — RoadSafe 2020</li>
                </ul>
            </div>
            <div class="col-md-6">
                <h5 class="mb-3">Sustainability & Safety</h5>
                <p class="text-muted mb-1">We prioritise low-emission vehicle additions, scheduled maintenance and driver training to reduce environmental impact while ensuring passenger safety.</p>
                <p class="text-muted small mb-0">Regular vehicle inspections, documented maintenance logs and a transparent incident reporting process are standard across our operations.</p>
            </div>
        </div>

		<!-- Stats + Careers + Contact -->
        <div class="row mt-5 align-items-center">
            <div class="col-lg-8">
                <div class="row g-3 text-center">
                    <div class="col-6 col-md-3">
                        <div>
                            <h3 class="mb-0">829+</h3>
                            <small class="text-muted">Happy Clients</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div>
                            <h3 class="mb-0">56+</h3>
                            <small class="text-muted">Vehicles</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div>
                            <h3 class="mb-0">127+</h3>
                            <small class="text-muted">Car Centers</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div>
                            <h3 class="mb-0">589+</h3>
                            <small class="text-muted">Kilometers</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <h6 class="mb-1">Careers & Partnerships</h6>
                <p class="small text-muted mb-2">We're growing. Interested in joining the team or exploring a corporate partnership? Learn about open roles and leasing options on our Careers & Partnerships page.</p>
                <a href="careers.php" class="text-muted" title="Careers and partnerships">View opportunities &rarr;</a>
                <div class="mt-3 small text-muted">Contact: <a href="mailto:info@urbandrive.example" class="text-muted">info@urbandrive.example</a> • Phone: +91 111 222 3334</div>
            </div>
        </div>

    </div>
</div>
<!-- About End -->

<?php
include("footer.php");
?>