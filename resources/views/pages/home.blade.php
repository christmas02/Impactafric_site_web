@extends('pages.header')
@section('content')

    <!-- Intro Header -->
    <!-- Full Page Image Background Carousel Header -->
    <header id="intrl" class="carousel slide">
        <!-- Wrapper for slides -->
        <div class="carousel-inner">
            <div class="item video-section active">
                <!-- Video from YouTube. Have Questions? How To: https://github.com/pupunzi/jquery.mb.YTPlayer/wiki -->
                <video muted autoplay loop poster="assets/images/" id="html5-video" class="fill">
                    <source src="https://cdn2.hubspot.net/hubfs/439788/intechnic_2017/assets/videos/intro/intechnic.webm" type="video/mp4">
                </video>
                <div class="carousel-caption text-left">
                    <div class="col-md-11">
                        <h1 class="animated slideInDown titre-g">Un Besoin <br> Une Solution</h1>
                        <p class="intro-text animated slideInUp s-titre">Positionnez-vous <br>au sommet dans votre domaine </p>
                        <ul class="list-inline animated slideInUp h-btn">
                            <li><a href="document/presentation.pdf" target="_blank">Telecharger notre plaquette</a></li>
                        </ul>
                    </div>
                </div>
                <div class="overlay-detail"></div>
            </div><!-- /.item -->
        </div>
    </header>



    <!-- About Section -->
    <section id="about" class="about content-section alt-bg-light">
        <div class="container wow animated fadeInRightBig" style="visibility: visible; animation-name: fadeInRightBig;">
            <div class="row">
                <div class="col-md-12 col-sm-12 hidden-xs" data-wow-delay="">
                    <h2 class="titre text-center">BIENVENUE CHEZ <span style="font-weight:200;"> IMPACTAFRIC</span></h2>
                    <h3 class="caption text-center gray">Votre agence web</h3>
                    <p>
                        <strong>IMPACTAFRIC</strong> est une agence de communication digitale à Abidjan, spécialisée dans la création de sites internet,
                        de logiciels de gestion en ligne, de CRM sur mesure, les sites en responsive design,
                        de communication digitale, de conception de visuelle, etc. <br>
                        Nous vous accompagnons tout au long de votre projet web, de l'étude à la mise en service en passant
                        par l'hébergement et le référencement ; également pour votre projet digital, de l’idée au print en passant par la conception visuelle.
                    </p>

                </div><!-- /.col-md-6 -->
            </div><!-- /.row -->
            <div class="row">
                <div class="col-md-10 col-md-offset-1" data-wow-delay="0.4s">
                    <blockquote>
                        <h3 class="gray light"></h3>
                         Il y a trois réactions possibles à tout design : oui, non, et
                        WAHOU ! WAHOU est la réaction que vous devez rechercher. 
                        <span>Milton Glaser</span>
                    </blockquote>
                </div><!-- /.col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.section -->

    <!--<section class="cta-logo-section content-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-12">
                    <h2>ILS NOUS FONT CONFIANCE</h2>
                </div><br><br>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <ul class="list-inline img-client">
                        <li><img src="assets/images/electro.png"></li>
                        <li><img src="assets/images/logo/amen.png"></li>
                        <li><img src="assets/images/logo/yjn.png"></li>
                        <li><img src="assets/images/logo/eco.png"></li>
                        <li><img src="assets/images/logo/alty.png"></li>
                        <li><img src="assets/images/logo/robit.png"></li>
                    </ul>
                </div>
            </div>
        </div>
    </section> -->
    <style type="text/css">
        .img-client li{
            border: 1px solid rgba(6,3,36,.1);
            width: 170px;
            height: 80px;
            margin: 10px 15px;
            padding: 10px 5px;
        }
        .img-client li img{
            width: 100%;
        }
    </style>


    <!-- Call to action - two section -->
    <section class="cta-two-section">
        <div class="container">
            <div class="row">
                <div class="col-sm-9">
                    <h3>Vous avez un projet ?</h3>
                    <p>Nous sommes là pour vous aider à le réaliser.</p>
                </div>
                <div class="col-sm-3">
                    <a href="document/presentation.pdf" class="btn btn-overcolor">LIRE NOTRE PLAQUETTE</a>
                </div>
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.cta-two-section -->




@endsection
