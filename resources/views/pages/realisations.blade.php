@extends('pages.headerPage')
@section('content')
    <!-- Full Page Image Background Carousel Header -->
    <header id="Home" class="parallax-section">
        <div class="container" id="home">
            <div id="realisation" class="header_bg">
                <div style="background: rgb();"></div>
            </div>
            <div class="intro-text">
                <div class="col-md-10">
                    <div class="items">
                        <div class="intro-lead-in wow animated fadeIn text-left" data-wow-delay="0.2s"><h1 class="titre"><span class="cta-red"><span style="font-weight:200;"> Un besoin,  </span> une solution</span></h1><br>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Portfolio/Gallery Section -->
    <section id="portfolio" class="portfolio" style="visibility: visible; animation-name: fadeInBig;">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-sm-12 hidden-xs" data-wow-delay=""><h2 class="titre text-center">L'experience digitale​</h3><br>
                </div>
                <p class="">Toujours à la recherche de la perfection et du détail différenciant,
                    chefs de projets, créatifs et développeurs interagissent pour réaliser vos projets et expériences digitales.</p>
            </div>
            <div class="row">
                <div class="col-md-10 col-md-offset-1" data-wow-delay="0.4s">
                    <blockquote>
                        <h3 class="gray light"></h3>
                         Les détails ne sont pas des détails, ils font la différence !!
                        <span>IMPACTAFRIC AGENCE </span>
                    </blockquote>
                </div><!-- /.col-md-12 -->
            </div><!-- /.row -->
            <br>
            <br>
            <br>
            <div class="row">
                <div align="center">
                    <!--<button class="btn btn-default filter-button active" data-filter="all">
                      <i class="fa fa-home fa-1x"></i>
                    </button>-->
                    <button class="btn btn-default filter-button" data-filter="hdpe">Site internet</button>
                    <button class="btn btn-default filter-button" data-filter="sprinkle">Application web & mobile</button>
                    <button class="btn btn-default filter-button" data-filter="spray">Conception de visuelle</button>
                    <button class="btn btn-default filter-button" data-filter="spray">Communication digitale</button>
                </div>
                <br/><br/><br/>
                <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter hdpe">
                    <div class="team-member boxe">
                        <figure>
                            <img src="assets/images/gallery/site.jpg" alt="" class="img-responsive">
                            <figcaption>
                                <p></p>
                                <ul>
                                    <li><a href="">lienduprojet.com</a></li>
                                </ul>
                            </figcaption>
                        </figure>
                    </div><!-- /.team-member -->
                </div><!-- /.col-md-4 -->
                <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter sprinkle">
                    <div class="team-member boxe">
                        <figure>
                            <img src="assets/images/gallery/blog.png" alt="" class="img-responsive">
                            <figcaption>
                                <p></p>
                                <ul>
                                    <li><a href="">lienduprojet.com</a></li>
                                </ul>
                            </figcaption>
                        </figure>
                    </div><!-- /.team-member -->
                </div><!-- /.col-md-4 -->
                <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter spray">
                    <div class="team-member boxe">
                        <figure>
                            <img src="assets/images/gallery/vitrine.png" alt="" class="img-responsive">
                            <figcaption>
                                <p></p>
                                <ul>
                                    <li><a href="">lienduprojet.com</a></li>
                                </ul>
                            </figcaption>
                        </figure>
                    </div><!-- /.team-member -->
                </div><!-- /.col-md-4 -->


            </div>
            <br/><br/><br/>
        </div><!-- /.container -->
    </section><!-- /.portfolio -->


@endsection
