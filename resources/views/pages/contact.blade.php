@extends('pages.headerPage')
@section('content')
    <!-- Full Page Image Background Carousel Header -->
    <header id="Home" class="parallax-section">
        <div class="container" id="home">
            <div id="web" class="header_bg">
                <div style="background: rgb();"></div>
            </div>
            <div class="intro-text">
                <div class="col-md-10">
                    <div class="items">
                        <div class="intro-lead-in wow animated fadeIn text-left" data-wow-delay="0.2s"><h1 class="titre"><span class="cta-red"><span style="font-weight:200;"> UNE AGENCE</span> À VOTRE ECOUTE</span> </h1><br>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Contact section -->
    <section id="contact" class="contact no-bottom-pad">
        <div style="background: rgba(255, 255, 255, .8) !important; padding: 100px 0; color:;">
            <div class="container">
                <div class="row contact-address text-center">
                    <div class="col-md-4">
                        <i class="fa fa-map-marker" aria-hidden="true"></i>
                        <p>Cocody route de bingerville, Abidjan, COTE D'IVOIRE</p>
                    </div>
                    <div class="col-md-4">
                        <i class="fa fa-envelope" aria-hidden="true"></i><p> infos@impactafric.ci</p>
                    </div>
                    <div class="col-md-4">
                        <i class="fa fa-phone" aria-hidden="true"></i> <p>+225 20 39 80 70</br>+225 49 37 93 82</p>
                    </div>
                </div>
                <div class="row text-center">
                    <div class="col-md-12">
                        <h2 class="titre"></h2>
                        <h3 class="caption black text-left" style="color: #">N’hésitez pas à nous contacter, nous sommes à votre écoute</h3>
                    </div><!-- /.col-md-12 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
            <div class="container">
                <div class="row form-container">
                    <form class="" id="" method="Post" action="assets/php/contact.php">
                        <div class="col-md-6 contact-form">
                            <h3>Écrivez-nous</h3>
                            <div class="form-group">
                                <input type="text" class="form-control" name="name" placeholder="Votre Nom..." value="" required>
                            </div>
                            <div class="form-group">
                                <input type="email" class="form-control" name="email" placeholder="Votre email..." value="" required>
                            </div>
                            <div class="form-group">
                                <input type="phone" class="form-control" name="phone" placeholder="Votre numero de telephone..." value="" required>
                            </div>

                        </div><!-- /.contact-form -->
                        <div class="col-md-6 contact-form" style="padding-top: 90px;">
                            <div class="form-group">
                                <textarea class="form-control" rows="4" name="message" placeholder="Votre message..." required></textarea>
                            </div>
                            <div class="form-group">
                                <button type="submit" name="submit" class="btn btn-default"><i class="fa fa-paper-plane fa-fw"></i> Envoyer</button>
                            </div>
                        </div><!-- /.contact-form -->
                    </form>
                </div><!-- /.row -->
            </div><!-- /.container -->
        </div>
    </section>



@endsection
