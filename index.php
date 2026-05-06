<?php
include 'head.php';
?>
<!-- Topbar Start -->
<div class="container-fluid topbar bg-secondary d-none d-xl-block w-100">
    <div id="home" class="container">
        <div class="row gx-0 align-items-center" style="height: 45px;">
            <div class="col-lg-6 text-center text-lg-start mb-lg-0">
                <div class="d-flex flex-wrap">
                    <a class="text-light me-4">
                        <i class="fas fa-map-marker-alt text-primary me-2"></i>Paris, France
                    </a>
                    <a href="tel:+33699314215" class="text-light me-4">
                        <i class="fas fa-phone text-primary me-2"></i>+33 6 99 31 42 15
                    </a>
                    <a href="mailto:contact@centraald.fr" class="text-light">
                        <i class="fas fa-envelope text-primary me-2"></i>contact@centraald.fr
                    </a>

                </div>
            </div>
            <div class="col-lg-6 text-center text-lg-end">
                <div class="d-flex align-items-center justify-content-end">
                    <a href="https://facebook.com/centralcars" class="btn btn-light btn-sm-square rounded-circle me-3"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://tiktok.com/@centralcars" class="btn btn-light btn-sm-square rounded-circle me-3"><i class="fab fa-tiktok"></i></a>
                    <a href="https://instagram.com/centralcars" class="btn btn-light btn-sm-square rounded-circle me-3"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Topbar End -->

<!-- Navbar & Hero Start -->
<div class="container-fluid nav-bar sticky-top px-0 px-lg-4 py-2 py-lg-0">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light">
            <a href="" class="navbar-brand p-0">
                <h1 class="display-6 text-primary text-uppercase">Centaald <span class="text-dark">VTC</span></h1>
                <!-- <img src="img/logo.png" alt="Logo"> -->
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav mx-auto py-0">
                    <a href="#home" class="nav-link" data-section="home">Accueil</a>
                    <a href="#about" class="nav-link" data-section="about">À propos</a>
                    <a href="#vehicules" class="nav-link" data-section="vehicules">Véhicules</a>
                    <a href="#booking" class="nav-link" data-section="booking">Réserver</a>
                    <a href="#contact" class="nav-link" data-section="contact">Contact</a>
                </div>

                <style>
                    /* Animation douce pour l'activation */
                    .nav-link {
                        transition: all 0.3s ease;
                        position: relative;
                    }

                    .nav-link.active {
                        color: #BD0113 !important;
                        font-weight: 600;
                    }

                    .nav-link.active::after {
                        content: '';
                        position: absolute;
                        bottom: -2px;
                        left: 10%;
                        width: 80%;
                        height: 2px;
                        background: linear-gradient(90deg, transparent, #BD0113, #BD0113, transparent);
                        border-radius: 2px;
                        animation: fadeInLine 0.3s ease-out;
                    }

                    @keyframes fadeInLine {
                        from {
                            width: 0;
                            left: 50%;
                            transform: translateX(-50%);
                        }

                        to {
                            width: 80%;
                            left: 10%;
                            transform: translateX(0);
                        }
                    }

                    /* Masquer l'indicateur sur mobile */
                    @media (max-width: 991px) {
                        .nav-link.active::after {
                            display: none;
                        }
                    }
                </style>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        // Récupération de tous les liens de navigation
                        const navLinks = document.querySelectorAll('.navbar-nav .nav-link');

                        // Fonction pour mettre à jour le lien actif
                        function updateActiveLink() {
                            const scrollPosition = window.scrollY + 120; // Offset pour la navbar fixe
                            let currentSection = '';

                            // Définir l'ordre des sections
                            const sections = [{
                                    id: 'home',
                                    offset: 0
                                },
                                {
                                    id: 'about',
                                    offset: 50
                                },
                                {
                                    id: 'vehicules',
                                    offset: 50
                                },
                                {
                                    id: 'booking',
                                    offset: 50
                                },
                                {
                                    id: 'contact',
                                    offset: 50
                                }
                            ];

                            // Vérifier quelle section est visible
                            for (let i = sections.length - 1; i >= 0; i--) {
                                const section = document.getElementById(sections[i].id);
                                if (section) {
                                    const sectionTop = section.offsetTop - sections[i].offset;
                                    if (scrollPosition >= sectionTop) {
                                        currentSection = sections[i].id;
                                        break;
                                    }
                                }
                            }

                            // Si aucune section n'est trouvée, utiliser 'home'
                            if (!currentSection && document.getElementById('home')) {
                                currentSection = 'home';
                            }

                            // Mettre à jour les classes active
                            navLinks.forEach(link => {
                                const href = link.getAttribute('href');
                                const sectionId = href ? href.replace('#', '') : '';

                                if (sectionId === currentSection) {
                                    link.classList.add('active');
                                } else {
                                    link.classList.remove('active');
                                }
                            });
                        }

                        // Smooth scroll au clic
                        navLinks.forEach(link => {
                            link.addEventListener('click', function(e) {
                                e.preventDefault();
                                const targetId = this.getAttribute('href');
                                const targetElement = document.querySelector(targetId);

                                if (targetElement) {
                                    // Fermer le menu mobile si ouvert
                                    const navbarToggler = document.querySelector('.navbar-toggler');
                                    const navbarCollapse = document.querySelector('.navbar-collapse');
                                    if (navbarCollapse && navbarCollapse.classList.contains('show')) {
                                        navbarToggler.click();
                                    }

                                    // Scroll fluide
                                    targetElement.scrollIntoView({
                                        behavior: 'smooth',
                                        block: 'start'
                                    });

                                    // Mettre à jour l'URL sans rechargement
                                    history.pushState(null, null, targetId);

                                    // Mettre à jour le lien actif
                                    navLinks.forEach(navLink => {
                                        navLink.classList.remove('active');
                                    });
                                    this.classList.add('active');
                                }
                            });
                        });

                        // Écouter le scroll
                        window.addEventListener('scroll', function() {
                            requestAnimationFrame(updateActiveLink);
                        });

                        // Écouter le redimensionnement
                        window.addEventListener('resize', function() {
                            requestAnimationFrame(updateActiveLink);
                        });

                        // Déclencher une fois au chargement
                        setTimeout(updateActiveLink, 100);

                        // Gestion du hash dans l'URL au chargement
                        if (window.location.hash) {
                            const targetElement = document.querySelector(window.location.hash);
                            if (targetElement) {
                                setTimeout(() => {
                                    targetElement.scrollIntoView({
                                        behavior: 'smooth',
                                        block: 'start'
                                    });
                                }, 200);
                            }
                        }
                    });

                    // Optionnel : Ajouter un observateur d'intersection pour plus de précision
                    if ('IntersectionObserver' in window) {
                        const sections = document.querySelectorAll('#home, #about, #vehicules, #booking, #contact');
                        const navLinks = document.querySelectorAll('.navbar-nav .nav-link');

                        const observerOptions = {
                            threshold: 0.3,
                            rootMargin: '-80px 0px 0px 0px'
                        };

                        const observer = new IntersectionObserver((entries) => {
                            entries.forEach(entry => {
                                if (entry.isIntersecting) {
                                    const sectionId = entry.target.getAttribute('id');
                                    navLinks.forEach(link => {
                                        const href = link.getAttribute('href');
                                        if (href === `#${sectionId}`) {
                                            link.classList.add('active');
                                        } else {
                                            link.classList.remove('active');
                                        }
                                    });
                                }
                            });
                        }, observerOptions);

                        sections.forEach(section => {
                            if (section) observer.observe(section);
                        });
                    }
                </script>
                <a href="#booking" class="btn btn-primary rounded-pill py-2 px-4">Réserver Maintenant </a>
            </div>
        </nav>
    </div>
</div>
<!-- Navbar & Hero End -->

<!-- Carousel Start -->
<div class="header-carousel mb-5">
    <div id="carouselId" class="carousel slide" data-bs-ride="carousel" data-bs-interval="false">
        <ol class="carousel-indicators">
            <li data-bs-target="#carouselId" data-bs-slide-to="0" class="active" aria-current="true" aria-label="First slide"></li>
            <li data-bs-target="#carouselId" data-bs-slide-to="1" aria-label="Second slide"></li>
        </ol>
        <div class="carousel-inner" role="listbox">
            <!-- Slide 1 - Service VTC Premium -->
            <div class="carousel-item active">
                <img src="img/carousel-2.png" class="img-fluid w-100" alt="Service VTC de luxe" />
                <div class="carousel-caption">
                    <div class="container py-4">
                        <div class="row g-5 align-items-center">
                            <!-- Contenu principal -->
                            <div class="col-lg-7 fadeInLeft animated" data-animation="fadeInLeft" data-delay="1s" style="animation-delay: 1s;">
                                <div class="bg-dark bg-opacity-50 rounded-4 p-5 backdrop-blur">
                                    <h1 class="display-4 text-white fw-bold mb-3">Voyagez en toute sérénité</h1>
                                    <p class="text-white fs-5 mb-4">Service VTC professionnel disponible 24h/24 et 7j/7. Tarif unique de 1,60€/km TTC, 20€ Frais d'Approche inclus.</p>
                                    <div class="d-flex flex-wrap gap-3 mb-4">
                                        <div class="d-flex align-items-center text-white">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            <span>Chauffeur professionnel</span>
                                        </div>
                                        <div class="d-flex align-items-center text-white">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            <span>Véhicules récents</span>
                                        </div>
                                        <div class="d-flex align-items-center text-white">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            <span>Paiement sécurisé</span>
                                        </div>
                                    </div>
                                    <a href="#booking" class="btn btn-light rounded-pill px-5 py-3 fw-semibold shadow-sm">
                                        <i class="fas fa-calendar-check me-2"></i>Réserver
                                    </a>
                                </div>
                            </div>
                            <!-- Côté droit - informations -->
                            <div class="col-lg-5 d-none d-lg-block fadeInRight animated" data-animation="fadeInRight" data-delay="1s" style="animation-delay: 1s;">
                                <div class="bg-secondary bg-opacity-10 rounded-4 p-4 backdrop-blur-sm">
                                    <div class="text-center mb-3">
                                        <i class="fas fa-euro-sign text-warning fs-1"></i>
                                    </div>
                                    <h3 class="text-white text-center mb-3">Tarif unique</h3>
                                    <p class="text-white text-center mb-0">
                                        <span class="display-6 fw-bold text-warning">1,60€</span><br>
                                        <span class="small">par kilomètre TTC</span><br>
                                        <span class="small text-white-50">Péages inclus, 20€ frais d'approche</span>
                                    </p>
                                    <hr class="bg-white-50 my-3">
                                    <div class="text-center">
                                        <small class="text-white-50">
                                            <i class="fas fa-clock me-1"></i>Réservation instantanée<br>
                                            <i class="fas fa-credit-card me-1"></i>Frais d'Approche 20€ seulement
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2 - Destinations -->
            <div class="carousel-item">
                <img src="img/carousel-1.png" class="img-fluid w-100" alt="Trajets France" />
                <div class="carousel-caption">
                    <div class="container py-4">
                        <div class="row g-5 align-items-center">
                            <div class="col-lg-7 fadeInLeft animated" data-animation="fadeInLeft" data-delay="1s" style="animation-delay: 1s;">
                                <div class="bg-secondary bg-opacity-50 rounded-4 p-5 backdrop-blur">
                                    <h1 class="display-4 text-white fw-bold mb-3">Vos trajets vers toute la France</h1>
                                    <p class="text-white fs-5 mb-4">Transferts aéroports (Orly, CDG, Beauvais) et liaisons inter-villes : Paris, Lille, Reims, Rouen, Le Havre, Nantes, Orléans, Deauville.</p>
                                    <div class="d-flex flex-wrap gap-2 mb-4">
                                        <span class="badge bg-light text-dark rounded-pill px-3 py-2">Paris ↔ Orly</span>
                                        <span class="badge bg-light text-dark rounded-pill px-3 py-2">Paris ↔ CDG</span>
                                        <span class="badge bg-light text-dark rounded-pill px-3 py-2">Lille ↔ Paris</span>
                                        <span class="badge bg-light text-dark rounded-pill px-3 py-2">Nantes ↔ Paris</span>
                                        <span class="badge bg-light text-dark rounded-pill px-3 py-2">Reims ↔ Paris</span>
                                    </div>
                                    <a href="#booking" class="btn btn-outline-light rounded-pill px-5 py-3 fw-semibold">
                                        <i class="fas fa-map-marked-alt me-2"></i>Voir tous les trajets
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-5 d-none d-lg-block fadeInRight animated" data-animation="fadeInRight" data-delay="1s" style="animation-delay: 1s;">
                                <div class="bg-dark bg-opacity-10 rounded-4 p-4 backdrop-blur-sm">
                                    <div class="text-center mb-3">
                                        <i class="fas fa-car-side text-warning fs-1"></i>
                                    </div>
                                    <h3 class="text-white text-center mb-3">Notre flotte</h3>
                                    <div class="row text-center">
                                        <div class="col-4">
                                            <i class="fas fa-leaf text-success fs-3"></i>
                                            <p class="text-white small mb-0 mt-2">Éco</p>
                                            <span class="text-white-50 small">4 places</span>
                                        </div>
                                        <div class="col-4">
                                            <i class="fas fa-gem text-warning fs-3"></i>
                                            <p class="text-white small mb-0 mt-2">Confort</p>
                                            <span class="text-white-50 small">4 places</span>
                                        </div>
                                        <div class="col-4">
                                            <i class="fas fa-car text-light fs-3"></i>
                                            <p class="text-white small mb-0 mt-2">Grand Coffre</p>
                                            <span class="text-white-50 small">6-7 places</span>
                                        </div>
                                    </div>
                                    <hr class="bg-white-50 my-3">
                                    <div class="text-center">
                                        <small class="text-white-50">
                                            <i class="fas fa-wifi me-1"></i>Wi-Fi à bord<br>
                                            <i class="fas fa-charging-station me-1"></i>Chargeurs USB
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <style>
            /* Effet de flou pour le fond */
            .backdrop-blur {
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
            }

            .backdrop-blur-sm {
                backdrop-filter: blur(8px);
                -webkit-backdrop-filter: blur(8px);
            }

            /* Animation plus fluide */
            .fadeInLeft,
            .fadeInRight {
                animation-duration: 0.8s;
                animation-fill-mode: both;
            }

            @keyframes fadeInLeft {
                from {
                    opacity: 0;
                    transform: translateX(-30px);
                }

                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }

            @keyframes fadeInRight {
                from {
                    opacity: 0;
                    transform: translateX(30px);
                }

                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }

            .fadeInLeft {
                animation-name: fadeInLeft;
            }

            .fadeInRight {
                animation-name: fadeInRight;
            }

            /* Responsive */
            @media (max-width: 768px) {
                .carousel-caption {
                    position: relative;
                    left: 0;
                    top: 0;
                    right: 0;
                    bottom: 0;
                    padding: 20px;
                }

                .display-4 {
                    font-size: 1.8rem;
                }

                .backdrop-blur {
                    backdrop-filter: blur(16px);
                }
            }
        </style>
    </div>
</div>
<!-- Carousel End -->

<!-- About Start -->
<div class="container-fluid overflow-hidden about py-5">
    <div id="about" class="container">
        <div class="row g-5">
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                <div class="about-item">
                    <div class="pb-5">
                        <h1 class="display-5 text-capitalize">À Propos de <span class="text-primary">Cental</span></h1>
                        <p class="mb-0">Expert en transport VTC depuis plus de 6 ans, nous desservons Paris, sa région et les grandes villes du nord et de l'ouest de la France. Notre flotte de véhicules adaptée à tous vos besoins vous garantit un service de qualité, ponctuel et professionnel.</p>
                    </div>
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="about-item-inner border p-4">
                                <div class="about-icon mb-4">
                                    <img src="img/about-icon-1.png" class="img-fluid w-50 h-50" alt="Icon">
                                </div>
                                <h5 class="mb-3">Notre Vision</h5>
                                <p class="mb-0">Devenir le leader du transport VTC en France en offrant un service d'excellence accessible à tous, avec des trajets 20€ frais d'approche et une transparence totale sur les prix, pour votre satisfaction complète.</p>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="about-item-inner border p-4">
                                <div class="about-icon mb-4">
                                    <img src="img/about-icon-2.png" class="img-fluid h-50 w-50" alt="Icon">
                                </div>
                                <h5 class="mb-3">Notre Mission</h5>
                                <p class="mb-0">Assurer vos déplacements avec confort et sérénité, que ce soit pour les transferts aéroports, les trajets professionnels ou les voyages personnels, avec une ponctualité irréprochable.</p>
                            </div>
                        </div>
                    </div>
                    <p class="text-item my-4">Nous couvrons l'ensemble de vos besoins de mobilité : transferts depuis les aéroports Paris-Orly et Paris-Charles de Gaulle vers Orléans, Lille, Reims, Le Havre, Rouen, Nantes et Beauvais. Nous assurons également les départs depuis Paris ville vers les mêmes destinations ainsi que vers Deauville. Nos véhicules sont classés en trois catégories : Éco (économique), Confort (premium) et Grand Coffre (spacieux pour bagages).</p>
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="text-center rounded bg-secondary p-4">
                                <h1 class="display-6 text-white">6</h1>
                                <h5 class="text-light mb-0">Années d'Expérience</h5>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="rounded">
                                <p class="mb-2"><i class="fa fa-check-circle text-primary me-1"></i> Transferts aéroport Orly et CDG</p>
                                <p class="mb-2"><i class="fa fa-check-circle text-primary me-1"></i> Trajets Paris vers Orléans, Lille, Reims</p>
                                <p class="mb-2"><i class="fa fa-check-circle text-primary me-1"></i> Desserte Le Havre, Rouen, Nantes</p>
                                <p class="mb-0"><i class="fa fa-check-circle text-primary me-1"></i> Départs Paris ville vers Deauville</p>
                            </div>
                        </div>
                        <div class="col-lg-5 d-flex align-items-center">
                            <a href="https://wa.me/33699314215" class="btn btn-primary rounded py-3 px-5">En savoir plus</a>
                        </div>
                        <!-- <div class="col-lg-7">
                            <div class="d-flex align-items-center">
                                <img src="img/attachment-img.jpg" class="img-fluid rounded-circle border border-4 border-secondary" style="width: 100px; height: 100px;" alt="Image">
                                <div class="ms-4">
                                    <h4>William Burgess</h4>
                                    <p class="mb-0">Fondateur de Cental</p>
                                </div>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
            <div class="col-xl-6 wow fadeInRight" data-wow-delay="0.2s">
                <div class="about-img">
                    <div class="img-1">
                        <img src="img/about-img.png" class="img-fluid rounded h-100 w-100" alt="Flotte de véhicules Cental">
                    </div>
                    <div class="img-2">
                        <img src="img/about-img-1.png" class="img-fluid rounded w-100" alt="Service VTC professionnel">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About End -->

<!-- Car categories Start -->
<div class="container-fluid categories py-5">
    <div id="vehicules" class="container">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
            <h1 class="display-5 text-capitalize mb-3">Nos <span class="text-primary">Véhicules</span></h1>
            <p class="mb-0">Découvrez notre flotte de véhicules adaptée à tous vos besoins. Deux catégories pour répondre à vos exigences : Éco pour les trajets économiques, Confort pour un voyage premium. Tous nos véhicules disposent d'un grand coffre et sont climatisés et entretenus régulièrement.</p>
        </div>
        <div class="row g-4 justify-content-center wow fadeInUp" data-wow-delay="0.1s">

            <!-- Catégorie Éco -->
            <div class="col-lg-6 col-md-12">
                <div class="bg-primary rounded-4 h-100">
                    <div class="categories-item-inner h-100 d-flex flex-column">
                        <div class="categories-img rounded-top">
                            <img src="img/car-eco.png" class="img-fluid w-100 rounded-top" alt="Véhicule Éco" style="height: 250px; object-fit: cover;">
                        </div>
                        <div class="categories-content rounded-bottom p-4 flex-grow-1">
                            <h4 class="text-center">Éco</h4>
                            <div class="categories-review mb-4 text-center">
                                <div class="badge bg-success text-white px-3 py-2">Économique & Pratique</div>
                            </div>
                            <div class="mb-4 text-center">
                                <h4 class="bg-white text-primary rounded-pill py-2 px-4 mb-0 d-inline-block">1,60 €/km + 20€</h4>
                            </div>
                            <div class="row gy-2 gx-0 text-center mb-4">
                                <div class="col-4 border-end border-white">
                                    <i class="fa fa-users text-dark"></i> <span class="text-body ms-1">4 places</span>
                                </div>
                                <div class="col-4 border-end border-white">
                                    <i class="fa fa-suitcase text-dark"></i> <span class="text-body ms-1">2 bagages</span>
                                </div>
                                <div class="col-4">
                                    <i class="fa fa-leaf text-dark"></i> <span class="text-body ms-1">Éco</span>
                                </div>
                                <div class="col-4 border-end border-white mt-2">
                                    <i class="fa fa-car text-dark"></i> <span class="text-body ms-1">Climatisé</span>
                                </div>
                                <div class="col-4 border-end border-white mt-2">
                                    <i class="fa fa-wifi text-dark"></i> <span class="text-body ms-1">Wi-Fi</span>
                                </div>
                                <div class="col-4 mt-2">
                                    <i class="fa fa-charging-station text-dark"></i> <span class="text-body ms-1">USB</span>
                                </div>
                                <div class="col-4 border-end border-white mt-2">
                                    <i class="fa fa-trash-alt text-dark"></i> <span class="text-body ms-1">Grand coffre</span>
                                </div>
                                <div class="col-4 border-end border-white mt-2">
                                    <i class="fa fa-child text-dark"></i> <span class="text-body ms-1">Siège bébé</span>
                                </div>
                                <div class="col-4 mt-2">
                                    <i class="fa fa-smile text-dark"></i> <span class="text-body ms-1">Service pro</span>
                                </div>
                            </div>
                            <a href="#booking" class="btn btn-primary rounded-pill d-flex justify-content-center py-3 mt-auto">Réserver Éco</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Catégorie Confort -->
            <div class="col-lg-6 col-md-12">
                <div class="bg-primary rounded-4 h-100">
                    <div class="categories-item-inner h-100 d-flex flex-column">
                        <div class="categories-img rounded-top">
                            <img src="img/car-confort.png" class="img-fluid w-100 rounded-top" alt="Véhicule Confort" style="height: 250px; object-fit: cover;">
                        </div>
                        <div class="categories-content rounded-bottom p-4 flex-grow-1">
                            <h4 class="text-center">Confort</h4>
                            <div class="categories-review mb-4 text-center">
                                <div class="badge bg-warning text-dark px-3 py-2">Premium & Luxe</div>
                            </div>
                            <div class="mb-4 text-center">
                                <h4 class="bg-white text-primary rounded-pill py-2 px-4 mb-0 d-inline-block">1,60 €/km + 20€</h4>
                            </div>
                            <div class="row gy-2 gx-0 text-center mb-4">
                                <div class="col-4 border-end border-white">
                                    <i class="fa fa-users text-dark"></i> <span class="text-body ms-1">4 places</span>
                                </div>
                                <div class="col-4 border-end border-white">
                                    <i class="fa fa-suitcase text-dark"></i> <span class="text-body ms-1">3 bagages</span>
                                </div>
                                <div class="col-4">
                                    <i class="fa fa-gem text-dark"></i> <span class="text-body ms-1">Premium</span>
                                </div>
                                <div class="col-4 border-end border-white mt-2">
                                    <i class="fa fa-car text-dark"></i> <span class="text-body ms-1">Climatisé</span>
                                </div>
                                <div class="col-4 border-end border-white mt-2">
                                    <i class="fa fa-wifi text-dark"></i> <span class="text-body ms-1">Wi-Fi</span>
                                </div>
                                <div class="col-4 mt-2">
                                    <i class="fa fa-water text-dark"></i> <span class="text-body ms-1">Eau offerte</span>
                                </div>
                                <div class="col-4 border-end border-white mt-2">
                                    <i class="fa fa-trash-alt text-dark"></i> <span class="text-body ms-1">Grand coffre</span>
                                </div>
                                <div class="col-4 border-end border-white mt-2">
                                    <i class="fa fa-child text-dark"></i> <span class="text-body ms-1">Siège bébé</span>
                                </div>
                                <div class="col-4 mt-2">
                                    <i class="fa fa-headset text-dark"></i> <span class="text-body ms-1">Support pro</span>
                                </div>
                            </div>
                            <a href="#booking" class="btn btn-primary rounded-pill d-flex justify-content-center py-3 mt-auto">Réserver Confort</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Car categories End -->

<style>
    @media (max-width: 768px) {
        .categories-img img {
            height: 200px !important;
        }
    }

    .categories-item-inner {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .categories-item-inner:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }
</style>

<!-- booking -->
<div class="container categories py-3 py-md-5" style="max-width: 900px;">
    <div id="booking" class="container px-2 px-md-0">
        <div class="text-center mx-auto pb-3 pb-md-5" style="max-width: 800px;">
            <h1 class="display-5 text-capitalize mb-2 mb-md-3">FAIRE <span class="text-primary">UNE RÉSERVATION</span></h1>
            <p class="mb-0 text-muted small small-md">Tarif unique de 1,60€/km TTC • Frais d'approche 20€</p>
        </div>

        <div class="bg-white rounded-4 shadow-sm p-3 p-sm-4 p-md-5">
            <h4 class="text-dark mb-3 mb-md-4 text-center fw-semibold fs-5 fs-md-4">RÉSERVER UN VÉHICULE</h4>

            <form id="bookingForm" method="POST" action="process-booking.php">
                <div class="row g-3 g-md-4">

                    <!-- CATEGORIE VEHICULE -->
                    <div class="col-12">
                        <label class="form-label text-dark fw-medium mb-2">Catégorie de véhicule</label>
                        <select name="car_type" id="car_type" class="form-select rounded-3 border-0 bg-light py-2 py-md-3" required>
                            <option value="">Choisissez votre catégorie</option>
                            <option value="eco">Éco - 4 places + Grand coffre</option>
                            <option value="confort">Confort - 4 places premium + Grand coffre</option>
                        </select>
                        <small class="text-muted mt-1 d-block small">Les deux catégories disposent d'un grand coffre pour vos bagages</small>
                    </div>

                    <!-- LIEU DE PRISE EN CHARGE -->
                    <div class="col-12">
                        <label class="form-label text-dark fw-medium mb-2">Lieu de prise en charge</label>
                        <div class="row g-2">
                            <div class="col-12 col-md-5">
                                <select id="pickup_city" class="form-select rounded-3 border-0 bg-light" required>
                                    <option value="">Sélectionnez une ville</option>
                                    <option value="Paris">Paris</option>
                                    <option value="Orly Airport">Aéroport Orly</option>
                                    <option value="Charles de Gaulle Airport">Aéroport CDG</option>
                                    <option value="Lille">Lille</option>
                                    <option value="Reims">Reims</option>
                                    <option value="Rouen">Rouen</option>
                                    <option value="Le Havre">Le Havre</option>
                                    <option value="Nantes">Nantes</option>
                                    <option value="Orléans">Orléans</option>
                                    <option value="Deauville">Deauville</option>
                                    <option value="Beauvais">Beauvais</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-7">
                                <input type="text" id="pickup_address" name="pickup_address" class="form-control rounded-3 border-0 bg-light" placeholder="Adresse précise, numéro et rue" required>
                            </div>
                        </div>
                    </div>

                    <!-- DESTINATION -->
                    <div class="col-12">
                        <label class="form-label text-dark fw-medium mb-2">Destination</label>
                        <div class="row g-2">
                            <div class="col-12 col-md-5">
                                <select id="dropoff_city" class="form-select rounded-3 border-0 bg-light" required>
                                    <option value="">Sélectionnez une ville</option>
                                    <option value="Paris">Paris</option>
                                    <option value="Orly Airport">Aéroport Orly</option>
                                    <option value="Charles de Gaulle Airport">Aéroport CDG</option>
                                    <option value="Orléans">Orléans</option>
                                    <option value="Lille">Lille</option>
                                    <option value="Reims">Reims</option>
                                    <option value="Rouen">Rouen</option>
                                    <option value="Le Havre">Le Havre</option>
                                    <option value="Nantes">Nantes</option>
                                    <option value="Deauville">Deauville</option>
                                    <option value="Beauvais">Beauvais</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-7">
                                <input type="text" id="dropoff_address" name="dropoff_address" class="form-control rounded-3 border-0 bg-light" placeholder="Adresse précise, numéro et rue" required>
                            </div>
                        </div>
                    </div>

                    <!-- DATE ET HEURE -->
                    <div class="col-12">
                        <label class="form-label text-dark fw-medium mb-2">Date et heure de prise en charge</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0 rounded-start-3 text-muted">
                                <i class="fas fa-calendar-alt"></i>
                            </span>
                            <input type="datetime-local" name="pickup_datetime" id="pickup_datetime" class="form-control border-0 bg-light rounded-end-3" required>
                        </div>
                    </div>

                    <!-- CONTACT CLIENT -->
                    <div class="col-12">
                        <label class="form-label text-dark fw-medium mb-2">Email</label>
                        <input type="email" name="client_email" id="client_email" class="form-control rounded-3 border-0 bg-light" placeholder="votre@email.com" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label text-dark fw-medium mb-2">Téléphone</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0 rounded-start-3" style="padding: 0.75rem 1rem;">
                                <img src="https://flagcdn.com/w40/fr.png"
                                    srcset="https://flagcdn.com/w80/fr.png 2x"
                                    width="20"
                                    height="15"
                                    alt="France"
                                    style="border-radius: 2px; margin-right: 6px;">
                                <span class="fw-semibold text-dark small">+33</span>
                            </span>
                            <input type="tel"
                                name="client_phone"
                                id="client_phone"
                                class="form-control rounded-end-3 border-0 bg-light"
                                placeholder="7 12 34 56 78"
                                style="border-top-left-radius: 0 !important; border-bottom-left-radius: 0 !important;"
                                required>
                        </div>
                        <small class="text-muted mt-1 d-block small">Format: 7 12 34 56 78 (sans le 0)</small>
                    </div>

                    <div class="col-12">
                        <label class="form-label text-dark fw-medium mb-2">Informations complémentaires</label>
                        <textarea name="message" id="message" class="form-control rounded-3 border-0 bg-light" rows="2" placeholder="Siège bébé, bagages, etc."></textarea>
                    </div>

                    <!-- AFFICHAGE PRIX - RESPONSIVE -->
                    <div class="col-12">
                        <div class="bg-gradient-primary rounded-4 p-3 p-sm-4 text-center" id="priceCalculator" style="background: linear-gradient(135deg, #1e2a3a 0%, #0f1724 100%);">
                            <div class="row align-items-center g-2 g-md-0">
                                <div class="col-12 col-sm-5 mb-2 mb-sm-0">
                                    <p class="text-white-50 mb-1 small">Distance estimée</p>
                                    <h3 class="text-warning mb-0 fw-bold fs-4 fs-md-3" id="distance_display">-- km</h3>
                                </div>
                                <div class="col-6 col-sm-4">
                                    <p class="text-white-50 mb-1 small">Prix km</p>
                                    <h3 class="text-info mb-0 fw-bold fs-5 fs-md-3" id="km_price">0,00 €</h3>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <p class="text-white-50 mb-1 small">Total trajet</p>
                                    <h2 class="text-success mb-0 fw-bold fs-4 fs-md-3" id="total_price">0,00 €</h2>
                                    <small class="text-white-50 small d-block">+20€</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BOUTON VALIDATION -->
                    <div class="col-12 mt-3 mt-md-4">
                        <button type="submit" class="btn btn-primary text-center w-100 py-2 py-md-3 rounded-pill fw-semibold shadow-sm" id="submitBtn" style="background: linear-gradient(135deg, #BD0113 0%, #8B0000 100%); border: none; font-size: 0.9rem; font-size-md: 1rem;">
                            <i class="fas fa-lock me-2"></i>Payer les Frais d'Approche 20€ et réserver
                        </button>
                    </div>

                    <!-- Champs cachés pour les données -->
                    <input type="hidden" name="pickup_city" id="hidden_pickup_city" value="">
                    <input type="hidden" name="dropoff_city" id="hidden_dropoff_city" value="">

                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Styles responsive supplémentaires */
    .form-control,
    .form-select {
        transition: all 0.2s ease;
        box-shadow: none !important;
        font-size: 0.9rem;
    }

    .form-control:focus,
    .form-select:focus {
        background-color: #fff !important;
        box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.15) !important;
        border-color: transparent !important;
    }

    .bg-light {
        background-color: #f8f9fa !important;
    }

    .input-group-text {
        background-color: #f8f9fa;
        border: none;
    }

    .rounded-3 {
        border-radius: 16px !important;
    }

    .rounded-4 {
        border-radius: 24px !important;
    }

    .shadow-sm {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05) !important;
    }

    .btn-primary {
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(189, 1, 19, 0.3) !important;
    }

    .btn-primary:active {
        transform: translateY(0);
    }

    input[type="datetime-local"] {
        color: #495057;
        font-size: 0.85rem;
    }

    input[type="datetime-local"]::-webkit-calendar-picker-indicator {
        cursor: pointer;
        opacity: 0.6;
    }

    input[type="datetime-local"]::-webkit-calendar-picker-indicator:hover {
        opacity: 1;
    }

    /* Responsive font sizes */
    @media (max-width: 768px) {
        .display-5 {
            font-size: 1.8rem !important;
        }

        .fs-md-3 {
            font-size: 1.2rem !important;
        }

        .fs-md-4 {
            font-size: 1.1rem !important;
        }

        .rounded-4 {
            border-radius: 20px !important;
        }

        .p-md-5 {
            padding: 1.5rem !important;
        }

        label {
            font-size: 0.85rem;
        }

        .small-md {
            font-size: 0.8rem;
        }
    }

    @media (max-width: 576px) {
        .display-5 {
            font-size: 1.5rem !important;
        }

        .rounded-4 {
            border-radius: 16px !important;
        }

        .rounded-3 {
            border-radius: 12px !important;
        }

        .p-4 {
            padding: 1rem !important;
        }

        .g-4 {
            gap: 0.75rem !important;
        }

        .btn-primary {
            font-size: 0.85rem !important;
            padding: 10px !important;
        }

        h4 {
            font-size: 1.1rem !important;
        }

        .text-white-50 small {
            font-size: 0.7rem;
        }
    }

    @media (max-width: 400px) {
        .input-group-text {
            padding: 0.5rem 0.75rem !important;
        }

        .input-group-text img {
            width: 16px;
            height: 12px;
            margin-right: 4px !important;
        }

        .input-group-text span {
            font-size: 0.75rem;
        }

        #priceCalculator h3,
        #priceCalculator h2 {
            font-size: 1rem !important;
        }

        #priceCalculator .small {
            font-size: 0.65rem !important;
        }
    }

    /* Ajustement pour les écrans très larges */
    @media (min-width: 1400px) {
        .container.categories {
            max-width: 1000px !important;
        }
    }

    /* Amélioration touch pour mobile */
    @media (hover: none) and (pointer: coarse) {

        .form-control,
        .form-select,
        .btn-primary {
            font-size: 16px !important;
            /* Empêche zoom automatique sur iOS */
        }

        .btn-primary:hover {
            transform: none;
        }
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        var calculateTimeout;
        var isCalculating = false;

        function updateCityOptions() {
            var pickupValue = $('#pickup_city').val();
            var dropoffValue = $('#dropoff_city').val();

            $('#dropoff_city option').each(function() {
                var optionValue = $(this).val();
                if (optionValue && optionValue === pickupValue && optionValue !== '') {
                    $(this).prop('disabled', true);
                } else {
                    $(this).prop('disabled', false);
                }
            });

            $('#pickup_city option').each(function() {
                var optionValue = $(this).val();
                if (optionValue && optionValue === dropoffValue && optionValue !== '') {
                    $(this).prop('disabled', true);
                } else {
                    $(this).prop('disabled', false);
                }
            });
        }

        $('#pickup_city').on('change', function() {
            var pickupVal = $(this).val();
            var dropoffVal = $('#dropoff_city').val();

            if (pickupVal === dropoffVal && pickupVal !== '') {
                alert('La ville de départ et de destination ne peuvent pas être identiques.');
                $(this).val('');
            }

            updateCityOptions();
            clearTimeout(calculateTimeout);
            calculateTimeout = setTimeout(calculatePrice, 300);
        });

        $('#dropoff_city').on('change', function() {
            var dropoffVal = $(this).val();
            var pickupVal = $('#pickup_city').val();

            if (dropoffVal === pickupVal && dropoffVal !== '') {
                alert('La ville de départ et de destination ne peuvent pas être identiques.');
                $(this).val('');
            }

            updateCityOptions();
            clearTimeout(calculateTimeout);
            calculateTimeout = setTimeout(calculatePrice, 300);
        });

        $('#pickup_address, #dropoff_address').on('input', function() {
            clearTimeout(calculateTimeout);
            calculateTimeout = setTimeout(calculatePrice, 800);
        });

        function calculatePrice() {
            var pickupCity = $('#pickup_city').val();
            var pickupAddr = $('#pickup_address').val();
            var dropoffCity = $('#dropoff_city').val();
            var dropoffAddr = $('#dropoff_address').val();

            if (!pickupCity || !dropoffCity) {
                $('#distance_display').html('-- km');
                $('#km_price').text('0,00 €');
                $('#total_price').text('0,00 €');
                $('#deposit_amount').text('20,00 €');
                return;
            }

            if (pickupCity === dropoffCity) {
                $('#distance_display').html('Villes identiques');
                $('#km_price').text('0,00 €');
                $('#total_price').text('0,00 €');
                $('#deposit_amount').text('20,00 €');
                return;
            }

            var pickup = pickupCity;
            var dropoff = dropoffCity;

            if (pickupAddr && pickupAddr.trim() !== '') {
                pickup = pickupCity + ' ' + pickupAddr;
            }
            if (dropoffAddr && dropoffAddr.trim() !== '') {
                dropoff = dropoffCity + ' ' + dropoffAddr;
            }

            if (isCalculating) return;
            isCalculating = true;

            $('#distance_display').html('<span class="spinner-border spinner-border-sm"></span>');
            $('#km_price').text('Calcul...');
            $('#total_price').text('Calcul...');

            $.ajax({
                url: 'api/get-distance.php',
                method: 'POST',
                data: {
                    pickup: pickup,
                    dropoff: dropoff
                },
                dataType: 'json',
                timeout: 10000,
                success: function(response) {
                    console.log('API Response:', response);
                    if (response.success && response.distance) {
                        var distance = parseFloat(response.distance);
                        var tarifKm = 1.90;
                        var kmPrice = distance * tarifKm;
                        var fraisApproche = 20;
                        var totalPrice = kmPrice + fraisApproche;

                        $('#distance_display').text(distance.toFixed(1) + ' km');
                        $('#km_price').text(kmPrice.toFixed(2) + ' €');
                        $('#total_price').text(totalPrice.toFixed(2) + ' €');
                        $('#deposit_amount').text(fraisApproche.toFixed(2) + ' €');

                        $('#hidden_pickup_city').val(pickupCity);
                        $('#hidden_dropoff_city').val(dropoffCity);

                        $('#bookingForm input[name="distance"]').remove();
                        $('#bookingForm input[name="km_price"]').remove();
                        $('#bookingForm input[name="total_price"]').remove();
                        $('#bookingForm input[name="deposit_amount"]').remove();

                        $('#bookingForm').append('<input type="hidden" name="distance" value="' + distance.toFixed(2) + '">');
                        $('#bookingForm').append('<input type="hidden" name="km_price" value="' + kmPrice.toFixed(2) + '">');
                        $('#bookingForm').append('<input type="hidden" name="total_price" value="' + totalPrice.toFixed(2) + '">');
                        $('#bookingForm').append('<input type="hidden" name="deposit_amount" value="' + fraisApproche + '">');

                    } else {
                        $('#distance_display').text('Erreur');
                        $('#km_price').text('0,00 €');
                        $('#total_price').text('0,00 €');
                    }
                    isCalculating = false;
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    $('#distance_display').text('Erreur réseau');
                    $('#km_price').text('0,00 €');
                    $('#total_price').text('0,00 €');
                    isCalculating = false;
                }
            });
        }

        $('#bookingForm').on('submit', function(e) {
            e.preventDefault();

            var totalPrice = $('input[name="total_price"]').val();
            var depositAmount = $('input[name="deposit_amount"]').val();
            var email = $('#client_email').val();
            var phone = $('#client_phone').val();
            var pickupCity = $('#pickup_city').val();
            var dropoffCity = $('#dropoff_city').val();
            var pickupDatetime = $('#pickup_datetime').val();
            var carType = $('#car_type').val();

            if (!carType) {
                alert('Veuillez sélectionner une catégorie de véhicule');
                return false;
            }

            if (!email) {
                alert('Veuillez entrer votre email');
                $('#client_email').focus();
                return false;
            }

            if (!email.match(/^[^\s@]+@([^\s@.,]+\.)+[^\s@.,]{2,}$/)) {
                alert('Veuillez entrer un email valide');
                $('#client_email').focus();
                return false;
            }

            if (!phone) {
                alert('Veuillez entrer votre numéro de téléphone');
                $('#client_phone').focus();
                return false;
            }

            if (!pickupCity || !dropoffCity) {
                alert('Veuillez sélectionner les villes de départ et destination');
                return false;
            }

            if (pickupCity === dropoffCity) {
                alert('La ville de départ et de destination ne peuvent pas être identiques');
                return false;
            }

            if (!pickupDatetime) {
                alert('Veuillez sélectionner la date et heure de prise en charge');
                return false;
            }

            if (!totalPrice || totalPrice <= 0 || totalPrice === '0.00') {
                alert('Veuillez patienter, le calcul du prix est en cours...');
                calculatePrice();
                return false;
            }

            if (!depositAmount || depositAmount <= 0) {
                alert('Erreur de calcul, veuillez rafraîchir la page');
                calculatePrice();
                return false;
            }

            var formData = {
                car_type: carType,
                pickup_address: $('#pickup_address').val(),
                dropoff_address: $('#dropoff_address').val(),
                pickup_city: pickupCity,
                dropoff_city: dropoffCity,
                pickup_datetime: pickupDatetime,
                client_email: email,
                client_phone: phone,
                message: $('#message').val(),
                distance: $('input[name="distance"]').val(),
                km_price: $('input[name="km_price"]').val(),
                total_price: totalPrice,
                deposit_amount: depositAmount
            };

            var $btn = $('#submitBtn');
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Création du paiement...');

            $.ajax({
                url: 'process-booking.php',
                method: 'POST',
                data: formData,
                dataType: 'json',
                timeout: 15000,
                success: function(response) {
                    console.log('Réponse serveur:', response);

                    if (response.success && response.checkout_url) {
                        window.location.href = response.checkout_url;
                    } else {
                        alert('Erreur: ' + (response.error || 'Réservation échouée'));
                        $btn.prop('disabled', false).html('<i class="fas fa-lock me-2"></i>Payer Frais d\'Approche 20€ et réserver');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Erreur AJAX:', status, error);
                    var errorMsg = 'Erreur technique, veuillez réessayer';
                    try {
                        var response = JSON.parse(xhr.responseText);
                        if (response.error) errorMsg = response.error;
                    } catch (e) {}
                    alert(errorMsg);
                    $btn.prop('disabled', false).html('<i class="fas fa-lock me-2"></i>Payer Frais d\'Approche 20€ et réserver');
                }
            });
        });

        var today = new Date();
        var yyyy = today.getFullYear();
        var mm = String(today.getMonth() + 1).padStart(2, '0');
        var dd = String(today.getDate()).padStart(2, '0');
        var minDate = yyyy + '-' + mm + '-' + dd + 'T' + '00:00';
        $('#pickup_datetime').attr('min', minDate);

        updateCityOptions();

        if (!$('#pickup_datetime').val()) {
            var defaultDate = yyyy + '-' + mm + '-' + dd + 'T' + '10:00';
            $('#pickup_datetime').val(defaultDate);
        }
    });
</script>
<!-- booking end -->

<!-- Contact Start -->
<div class="container-fluid contact py-5">
    <div id="contact" class="container">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
            <h1 class="display-5 text-capitalize text-primary mb-3">Nous Contacter</h1>
            <p class="mb-0">Une question sur nos services VTC ? Besoin d'un devis personnalisé ? Notre équipe vous répond dans les plus brefs délais.</p>
        </div>
        <div class="row g-5">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="bg-secondary p-5 rounded">
                    <h5 class="text-white lh-base mb-4 text-center">Service client disponible 24h/24</h5>

                    <!-- Affichage des messages -->
                    <div id="contact_alert" style="display: none;" class="alert mb-3"></div>

                    <form id="contactForm" method="POST" action="api/contact.php">
                        <!-- Champ honeypot anti-bot (caché) -->
                        <div style="display: none; position: absolute; left: -9999px;">
                            <label for="website">Website</label>
                            <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                        </div>

                        <!-- Token CSRF -->
                        <input type="hidden" name="csrf_token" id="csrf_token" value="">

                        <div class="row g-4">
                            <div class="col-lg-12 col-xl-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Votre nom" required>
                                    <label for="name">Votre nom</label>
                                </div>
                            </div>
                            <div class="col-lg-12 col-xl-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Votre email" required>
                                    <label for="email">Votre email</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="phone" name="phone" placeholder="Votre téléphone">
                                    <label for="phone">Téléphone (optionnel)</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="subject" name="subject" placeholder="Sujet" required>
                                    <label for="subject">Sujet</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" placeholder="Votre message" id="message_contact" name="message_contact" style="height: 160px" required></textarea>
                                    <label for="message_contact">Message</label>
                                </div>
                            </div>

                            <!-- Rate limiting caché (timestamp) -->
                            <input type="hidden" name="form_timestamp" id="form_timestamp" value="">

                            <div class="col-12">
                                <button type="submit" class="btn btn-light w-100 py-3" id="contact_submit_btn">
                                    <i class="fas fa-paper-plane me-2"></i>Envoyer le message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="rounded">
                    <iframe class="rounded w-100"
                        style="height: 640px;" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d84197.77995332568!2d2.255313264721819!3d48.740246358358625!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e674f79700899b%3A0x84914c8064f49640!2sOrly%2C%20France!5e0!3m2!1sfr!2sbr!4v1777290387745!5m2!1sfr!2sbr"
                        loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Contact End -->

<script>
    $(document).ready(function() {
        function generateCSRFToken() {
            return Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15);
        }

        $('#csrf_token').val(generateCSRFToken());
        $('#form_timestamp').val(Date.now());

        function showAlert(type, message_contact) {
            var $alert = $('#contact_alert');
            $alert.removeClass('alert-success alert-danger').addClass('alert-' + type);
            $alert.html('<i class="fas fa-' + (type === 'success' ? 'check-circle' : 'exclamation-triangle') + ' me-2"></i>' + message_contact);
            $alert.show();
            $('html, body').animate({
                scrollTop: $alert.offset().top - 100
            }, 500);
            setTimeout(function() {
                $alert.fadeOut();
            }, 5000);
        }

        $('#contactForm').on('submit', function(e) {
            e.preventDefault();

            // DEBUG - Affiche toutes les valeurs
            console.log('=== DÉBUT VALIDATION ===');
            console.log('Name:', $('#name').val());
            console.log('Email:', $('#email').val());
            console.log('Subject:', $('#subject').val());
            console.log('Message INPUT:', $('#message_contact').val());
            console.log('Message TEXTAREA:', $('textarea[name="message_contact"]').val());

            var name = $('#name').val().trim();
            var email = $('#email').val().trim();
            var subject = $('#subject').val().trim();
            var message_contact = $('textarea[name="message_contact"]').val().trim(); // Changé ici

            if (!name) {
                showAlert('danger', 'Veuillez entrer votre nom');
                $('#name').focus();
                return false;
            }

            if (!email || !email.match(/^[^\s@]+@([^\s@.,]+\.)+[^\s@.,]{2,}$/)) {
                showAlert('danger', 'Veuillez entrer un email valide');
                $('#email').focus();
                return false;
            }

            if (!subject) {
                showAlert('danger', 'Veuillez entrer un sujet');
                $('#subject').focus();
                return false;
            }

            if (!message_contact) {
                showAlert('danger', 'Veuillez entrer un message');
                $('#message_contact').focus();
                return false;
            }

            console.log('Validation OK, envoi du formulaire');

            var $btn = $('#contact_submit_btn');
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span> Envoi en cours...');
            $('#contact_alert').hide();

            var formData = {
                name: name,
                email: email,
                phone: $('#phone').val().trim(),
                subject: subject,
                message_contact: message_contact,
                csrf_token: $('#csrf_token').val(),
                form_timestamp: $('#form_timestamp').val(),
                website: $('#website').val()
            };

            $.ajax({
                url: 'api/contact.php',
                method: 'POST',
                data: formData,
                dataType: 'json',
                timeout: 15000,
                // Dans la fonction success, remplace par :
                success: function(response) {
                    console.log('Réponse:', response);
                    if (response.success) {
                        showAlert('success', response.message || 'Message envoyé ! Vous allez recevoir une confirmation par email.');
                        $('#contactForm')[0].reset();
                        $('#csrf_token').val(generateCSRFToken());
                        $('#form_timestamp').val(Date.now());
                    } else {
                        showAlert('danger', response.error || 'Erreur lors de l\'envoi');
                    }
                    $btn.prop('disabled', false).html('<i class="fas fa-paper-plane me-2"></i>Envoyer le message');
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                    showAlert('danger', 'Erreur technique, veuillez réessayer');
                    $btn.prop('disabled', false).html('<i class="fas fa-paper-plane me-2"></i>Envoyer le message');
                }
            });
        });
    });
</script>



<!-- Footer Start -->
<div class="container-fluid footer py-5 mt-5 wow fadeIn" data-wow-delay="0.2s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <div class="footer-item">
                        <h4 class="text-white mb-4">À Propos de Centraald</h4>
                        <p class="mb-3">Service VTC professionnel disponible 24h/24 et 7j/7. Tarif unique de 1,60€/km avec 20€ Frais d'Approche inclus. Transferts aéroports, trajets ville et déplacements professionnels en France.</p>
                    </div>
                    <div class="position-relative">
                        <input class="form-control rounded-pill w-100 py-3 ps-4 pe-5"
                            type="text"
                            placeholder="Votre email"
                            id="newsletter_email"
                            autocomplete="off">
                        <button type="button"
                            class="btn btn-secondary rounded-pill position-absolute top-0 end-0 py-2 mt-2 me-2"
                            id="newsletter_btn">
                            S'abonner
                        </button>
                        <!-- Zone de message pour les retours -->
                        <div id="newsletter_message" style="display: none; margin-top: 10px; font-size: 13px;"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <h4 class="text-white mb-4">Liens Rapides</h4>
                    <a href="#about"><i class="fas fa-angle-right me-2"></i> À propos</a>
                    <a href="#vehicules"><i class="fas fa-angle-right me-2"></i> Nos véhicules</a>
                    <a href="#booking"><i class="fas fa-angle-right me-2"></i> Réservation</a>
                    <a href="#contact"><i class="fas fa-angle-right me-2"></i> Nous contacter</a>
                    <a href="#"><i class="fas fa-angle-right me-2"></i> Conditions générales</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <h4 class="text-white mb-4">Horaires d'ouverture</h4>
                    <div class="mb-3">
                        <h6 class="text-muted mb-0">Lundi - Dimanche :</h6>
                        <p class="text-white mb-0"><strong>24h/24 - 7j/7</strong></p>
                        <small class="text-white-50">Service disponible toute l'année</small>
                    </div>
                    <div class="mb-3">
                        <h6 class="text-muted mb-0">Réservation :</h6>
                        <p class="text-white mb-0">En ligne 24h/24</p>
                    </div>
                    <div class="mb-3">
                        <h6 class="text-muted mb-0">Support client :</h6>
                        <p class="text-white mb-0">6h - 22h (7j/7)</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <h4 class="text-white mb-4">Coordonnées</h4>
                    <a href="#"><i class="fa fa-map-marker-alt me-2"></i> Paris, France</a>
                    <a href="mailto:contact@centraald.fr"><i class="fas fa-envelope me-2"></i> contact@centraald.fr</a>
                    <a href="tel:+33699314215"><i class="fas fa-phone me-2"></i> +33 6 99 31 42 15</a>
                    <a href="https://wa.me/33699314215" class="mb-3"><i class="fab fa-whatsapp me-2"></i> +33 6 99 31 42 15 (WhatsApp)</a>
                    <div class="d-flex">
                        <a class="btn btn-secondary btn-md-square rounded-circle me-3" href="https://facebook.com/centralcars" target="_blank"><i class="fab fa-facebook-f text-white"></i></a>
                        <a class="btn btn-secondary btn-md-square rounded-circle me-3" href="https://tiktok.com/@centralcars" target="_blank"><i class="fab fa-tiktok text-white"></i></a>
                        <a class="btn btn-secondary btn-md-square rounded-circle me-3" href="https://instagram.com/centralcars" target="_blank"><i class="fab fa-instagram text-white"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Footer End -->

<!-- Copyright Start -->
<div class="container-fluid copyright py-4">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-md-6 text-center text-md-start mb-md-0">
                <span class="text-body"><a href="#" class="border-bottom text-white"><i class="fas fa-copyright text-light me-2"></i>Centraald VTC</a>, Tous droits réservés.</span>
            </div>
            <div class="col-md-6 text-center text-md-end text-body">
                Réalisé par <a class="border-bottom text-white" href="https://www.moseraigc.com" target="_blank">MOSERAI GC</a>
            </div>
        </div>
    </div>
</div>
<!-- Copyright End -->

<script>
    $(document).ready(function() {
        // Fonction pour afficher les messages soft
        function showNewsletterMessage(type, message, duration = 4000) {
            var $messageDiv = $('#newsletter_message');
            $messageDiv.removeClass('alert-success alert-danger alert-warning');

            if (type === 'success') {
                $messageDiv.addClass('alert-success').css({
                    'background-color': '#d4edda',
                    'color': '#155724',
                    'border': '1px solid #c3e6cb',
                    'border-radius': '8px',
                    'padding': '10px 15px',
                    'font-size': '13px',
                    'display': 'block'
                });
                $messageDiv.html('<i class="fas fa-check-circle me-2"></i>' + message);
            } else if (type === 'error') {
                $messageDiv.addClass('alert-danger').css({
                    'background-color': '#f8d7da',
                    'color': '#721c24',
                    'border': '1px solid #f5c6cb',
                    'border-radius': '8px',
                    'padding': '10px 15px',
                    'font-size': '13px',
                    'display': 'block'
                });
                $messageDiv.html('<i class="fas fa-exclamation-triangle me-2"></i>' + message);
            } else if (type === 'warning') {
                $messageDiv.addClass('alert-warning').css({
                    'background-color': '#fff3cd',
                    'color': '#856404',
                    'border': '1px solid #ffeeba',
                    'border-radius': '8px',
                    'padding': '10px 15px',
                    'font-size': '13px',
                    'display': 'block'
                });
                $messageDiv.html('<i class="fas fa-info-circle me-2"></i>' + message);
            }

            $messageDiv.fadeIn(300);
            setTimeout(function() {
                $messageDiv.fadeOut(500);
            }, duration);
        }

        // Fonction pour réinitialiser le bouton
        function resetNewsletterButton() {
            var $btn = $('#newsletter_btn');
            $btn.prop('disabled', false);
            $btn.removeClass('opacity-50');
            $btn.html('S\'abonner');
        }

        // Gestionnaire d'inscription
        $('#newsletter_btn').on('click', function() {
            var $btn = $(this);
            var email = $('#newsletter_email').val().trim();

            // Validation de l'email
            if (!email) {
                showNewsletterMessage('warning', 'Veuillez entrer votre adresse email');
                $('#newsletter_email').focus();
                return false;
            }

            var emailPattern = /^[^\s@]+@([^\s@.,]+\.)+[^\s@.,]{2,}$/;
            if (!emailPattern.test(email)) {
                showNewsletterMessage('error', 'Email invalide. Exemple: nom@domaine.com');
                $('#newsletter_email').focus();
                return false;
            }

            // Désactiver le bouton pendant l'envoi
            $btn.prop('disabled', true);
            $btn.addClass('opacity-50');
            $btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Envoi...');

            // Envoi AJAX
            $.ajax({
                url: 'api/newsletter.php',
                method: 'POST',
                data: {
                    email: email,
                    csrf_token: $('#csrf_token').val() || generateToken(),
                    timestamp: Date.now()
                },
                dataType: 'json',
                timeout: 10000,
                success: function(response) {
                    console.log('Newsletter response:', response);

                    if (response.success) {
                        showNewsletterMessage('success', response.message || '✓ Inscription confirmée ! Vous recevrez nos actualités.');
                        $('#newsletter_email').val('');
                        // Réinitialiser le token CSRF
                        if (typeof generateToken === 'function') {
                            $('#csrf_token').val(generateToken());
                        }
                    } else {
                        showNewsletterMessage('error', response.error || 'Erreur lors de l\'inscription');
                    }
                    resetNewsletterButton();
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    var errorMsg = 'Erreur technique, veuillez réessayer';
                    try {
                        var response = JSON.parse(xhr.responseText);
                        if (response.error) errorMsg = response.error;
                    } catch (e) {}
                    showNewsletterMessage('error', errorMsg);
                    resetNewsletterButton();
                }
            });
        });

        // Générer un token CSRF si nécessaire
        function generateToken() {
            return Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15);
        }

        // Validation en temps réel (feedback soft)
        $('#newsletter_email').on('input', function() {
            var email = $(this).val().trim();
            var emailPattern = /^[^\s@]+@([^\s@.,]+\.)+[^\s@.,]{2,}$/;

            if (email && emailPattern.test(email)) {
                $(this).css({
                    'border-color': '#28a745',
                    'box-shadow': '0 0 0 3px rgba(40,167,69,0.1)'
                });
            } else if (email && !emailPattern.test(email)) {
                $(this).css({
                    'border-color': '#dc3545',
                    'box-shadow': '0 0 0 3px rgba(220,53,69,0.1)'
                });
            } else {
                $(this).css({
                    'border-color': '#ced4da',
                    'box-shadow': 'none'
                });
            }
        });

        // Animation au focus
        $('#newsletter_email').on('focus', function() {
            $(this).css('transition', 'all 0.2s ease');
        });
    });
</script>

<style>
    /* Styles pour les animations soft */
    #newsletter_message {
        animation: slideDown 0.3s ease-out;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .alert-success,
    .alert-danger,
    .alert-warning {
        animation: slideDown 0.3s ease-out;
    }
</style>

<!-- Back to Top -->
<a href="#" class="btn btn-secondary btn-lg-square rounded-circle back-to-top"><i class="fa fa-arrow-up"></i></a>


<!-- JavaScript Libraries -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="lib/wow/wow.min.js"></script>
<script src="lib/easing/easing.min.js"></script>
<script src="lib/waypoints/waypoints.min.js"></script>
<script src="lib/owlcarousel/owl.carousel.min.js"></script>


<!-- Template Javascript -->
<script src="js/main.js"></script>
</body>

</html>