@extends('pages.headerPage')
@section('content')
    <!-- Full Page Image Background Carousel Header -->
    <header id="Home" class="parallax-section">
        <div class="container" id="home">
            <div id="services" class="header_bg">
                <div style="background: rgb();"></div>
            </div>
            <div class="intro-text">
                <div class="col-md-10">
                    <div class="items">
                        <div class="intro-lead-in wow animated fadeIn text-left" data-wow-delay="0.2s">
                            <h1 class="titre"><span class="cta-red">SITE <span style="font-weight:200;">WEB</span></span></h1>
                            <small class="cta-small" style="font-weight:bold;">Un bon site Web est toujours “en construction”</small><br>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Portfolio/Gallery Section -->
    <section class="services">
        <div class="container wow animated fadeInLeftBig" style="visibility: visible; animation-name: fadeInBig;">
            <div class="row">
                <div class="col-md-12 col-sm-12 hidden-xs" data-wow-delay=""><h2 class="titre text-center">la necessite d'un site web</h2>
                </div>
            </div>
            <br> <br> <br> <br>
            <div class="row text-center">
                <a href="" class="col-md-4 wow animated fadeInRightBig" data-wow-delay="0.2s">
                    <div class="row services-item sans-shadow text-center">
                        <i class="fa fa-mobile fa-5x"></i>
                        <h4>RESPONSIVE</h4>
                        <p>Site adapté <br>à tous les supports</p>
                    </div><!-- /.row -->
                </a><!-- /.col-md-4 -->
                <a href="" class="col-md-4 wow animated fadeInRightBig" data-wow-delay="0.4s">
                    <div class="row services-item sans-shadow text-center">
                        <i class="fa fa-coffee fa-5x"></i>
                        <h4>ADMINISTRABLE</h4>
                        <p>Modifiez <br>vos contenus 24 h/24</p>
                    </div><!-- /.row -->
                </a><!-- /.col-md-4 -->
                <a href="" class="col-md-4 wow animated fadeInRightBig" data-wow-delay="0.6s">
                    <div class="row services-item sans-shadow text-center">
                        <i class="fa fa-pencil-square-o fa-5x"></i>
                        <h4>SUR-MESURE</h4>
                        <p>Votre site  <br>à votre image</p>
                    </div><!-- /.row -->
                </a><!-- /.col-md-4 -->
            </div><!-- /.row -->

        </div><!-- /.container -->
        <br> <br> <br> <br> <br> <br>
        <div class="container wow animated fadeInLeftBig" style="visibility: visible; animation-name: fadeInBig;">
            <div class="row boxe">
                <div class="col-md-4">
                    <img src="assets/images/gallery/vitrine.png" alt="" class="img-responsive">
                    <br>
                    <h3 class="caption black"> 	Le site vitrine </h3>
                    <br>
                    <p>Vous souhaitez être présent sur le web pour valoriser votre activité et accroitre votre notoriété ?
                        Le site vitrine est idéale pour vous. Grâce à votre présence en ligne vous pourrez avoir
                        une base de données à partie de la collecte de données de vos prospects et de vos clients. </p>
                </div>

                <div class="col-md-4">
                    <h3 class="caption black"> Le site e-commerce </h3>
                    <br>
                    <p>Vous rapprocher de vos clients, améliorer votre expérience client,
                        étendre votre portée, cela est possible grâce à votre site e-commerce.
                        Fini les problèmes de déplacements ou d’horaires vous êtes connectés
                        en H24 à vos clients. </p>
                    <br>
                    <img src="assets/images/gallery/site.jpg" alt="" class="img-responsive">
                </div>

                <div class="col-md-4">
                    <img src="assets/images/gallery/blog.png" alt="" class="img-responsive">
                    <br>
                    <h3 class="caption black"> Le Blog  </h3>
                    <br>
                    <p>Publier des articles, créer un référencement naturel, partager avec un public cible
                        sa passion, accroître sa notoriété le blog site vous offre ces avantages. . </p>
                </div>
            </div>
        </div><!-- /.container -->
    </section><!-- /.portfolio -->

@endsection
