<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Type" content=""/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Impact est une agence web qui excel dans le domaine
    de la conception de site internet, d'application mobile et desktop..." />
    <meta name="keywords" content="web, mobile, site internet, "/>
    <meta name="Mot-clé" content="agence web" />
    <meta name="author" content="team impact"/>
    <meta name="copyright" content="© impactafric"/>
    <meta name="Content-Language" content="fr-CA" />
    <meta name="Cache-Control" content="max-age=600"/>
    <meta name="robots" content="Agence Web Cote d'ivoire" />
    <meta name="robots" content="Nos services, ontactez nous" />
    <meta name="robots" content="all"/>
    <meta name="Googlebot" content="Agence Web en Cote d'ivoire" />
    <meta name="Slurp" content="Agence Web Cote d'ivoire" />
    <meta name="MSNbot" content="Agence Web Cote d'ivoire" />
    <title>Impact | Agence web | Conception de site web</title>
    <!-- Bootstrap Core CSS -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <!-- Main stylesheet -->
    <link href="assets/css/hallooou.css" rel="stylesheet">
    <link href="assets/css/seconde-page.css" rel="stylesheet">

    <link href="assets/css/plugins/owl.carousel.css" rel="stylesheet">
    <link href="assets/css/plugins/owl.theme.css" rel="stylesheet">

    <link href="assets/css/animate.css" rel="stylesheet">

    <link href="assets/css/plugins/jquery.mb.YTPlayer.min.css" rel="stylesheet">
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/logos.png">
    <!-- Custom Fonts -->
    <link href="assets/css/font-awesome.min.css" rel="stylesheet">
    <link href='http://fonts.googleapis.com/css?family=Raleway:400,900' rel='stylesheet' type='text/css'>
    <link href='http://fonts.googleapis.com/css?family=Open+Sans:300' rel='stylesheet' type='text/css'>

</head>
<style type="text/css">
    .overlaydevis {
        position: fixed;
        z-index: 1;
        right: 0;
        top: 20%;
        text-transform: uppercase;
        background: rgba(6,3,36,0.8);
        color: #fff;
        padding: 10px 20px;
        border-radius: 5px 0 0 5px;
    }
</style>
<div class="overlaydevis"><a href="devis">Demandez un<br><span>devis gratuit</span></a></div>

<body id="home">
<!-- Navigation -->
<nav class="navbar navbar-custom custom-second navbar-fixed-top">
    <div class="container">
        <div class="navbar-header pull-left">
            <a class="navbar-brand page-scroll" href="index.php">
                <!-- replace with your brand logo/text -->
                <span class="brand-logo"><img src="assets/images/logo.png" onerror="this.src='assets/images/logo.png'; this.onerror=null;" alt="impact - agences - web" title="impact - agences - web" class="img-responsive"></span>
            </a>
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
        </div>

        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
            <ul class="nav navbar-nav navbar-right">
                @include('pages.navogation')
            </ul>
        </div>
    </div><!-- /.container -->
    <div class="container-fluid" style="background: rgba(254,82,76, 1);">
        <div class="navbar-header pull-left">
            <h4 style="color: #fff; line-height: 2; margin-right: 40px;">NOS SERVICES</h4>
        </div>
        <div>
            <ul class="nav navbar-nav serv">
                <li><a class="" style="padding-bottom: 10px !important;padding-top: 10px !important; background: rgba(0,0,0,0.3);" href="services">Site web</a></li>
                <li><a class="" style="padding-bottom: 10px !important;padding-top: 10px !important;" href="application">Application web et mobile</a></li>
                <li><a class="" style="padding-bottom: 10px !important;padding-top: 10px !important;" href="conception">Conception de visuelle</a></li>
                <li><a class="" style="padding-bottom: 10px !important;padding-top: 10px !important;" href="communication">Communication digitale</a></li>
            </ul>
        </div>
        <style type="text/css">
            navbar-nav .serv{ padding-top: 10px }
        </style>
    </div><!-- /.container -->
</nav>
<!-- Intro Header -->
@yield('content')

@include('pages.footerPage')
