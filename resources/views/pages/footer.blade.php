<footer>
    <div class="container">
        <div class="row text-center">
            <div class="col-md-12 segment">
                <a href="#" title="Hallooou - HTML5 Template">
                    <h2>
                        <!-- replace with your brand logo/text -->
                        <img src="assets/images/logo.png" style="width: 300px;" onerror="this.src='assets/images/logo.png'; this.onerror=null;" alt="impactafricagence" title="impactafricagence" class="img-responsive">
                    </h2>
                </a>
                <p class="white" style="font-size: 20px;">Nous croyons aux normes de conceptions simples, créatives et flexibles.</p>
            </div><!-- /.col-md-12 -->
        </div><!-- /.row -->

        <div class="row text-center">
            <div class="col-md-12 social">
                <h4 class="">Restez connecté</h4>
                <ul class="list-inline social-buttons-bar">
                    <li class="facebook"><a href="https://www.facebook.com/Impactafricagence/"><i class="fa fa-facebook"></i></a></li>
                    <li class="instagram"><a href="https://www.instagram.com/Impactafric_Agence/"><i class="fa fa-instagram"></i></a></li>
                    <li class="linkedin"><a href="https://www.linkedin.com/company/impactafric/about/"><i class="fa fa-linkedin"></i></a></li>
                </ul>
            </div><!-- /.col-md-12 -->
        </div><!-- /.row -->

    </div><!-- /.container -->

    <div class="copynote">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    &copy; 2016. Impact<em>Afric</em>.
                </div><!-- /.col-md-12 -->

            </div><!-- /.row -->
        </div><!-- /.container -->
    </div><!-- /.copynote -->

    <div class="nav pull-right scroll-top">
        <a href="#home" title="Scroll to top"><i class="fa fa-angle-up"></i></a>
    </div>
</footer>

<div  id = "myModal"  class = "fondu modal" >
    <div class="container" style="margin-top: 50px;">
        <div class="row">
            <div class="col-lg-12">
                <div data-component="cta-newsletter-modal">
                    <div class="" id="">

                        <div class="" role="document" style="margin-top: 100px">
                            <div class="modal-content rounded-0 border-0">
                                <button type="button" class="close ml-1" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true" style="padding: 90px; color: #fff">&times;</span>
                                </button>
                                <div class="">
                                    <div class="row">
                                        <!--<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 p-0">
                                          <div class="p-3 wrap">
                                            <div class="pl-3 py-3">
                                              <div style="padding-left: 20px;">
                                                <h4 class="modal-subtitle mb-3" style="font-size: 20px;">TON SITE ECOMMERCE</h4>
                                                <h2 class="modal-title" style="font-size: 40px;">Souscrire Maintenant</h2>
                                                <hr>
                                                <p class="modal-text">Tu fais de la vente en ligne mais pas de site internet? Tu as un commerce mais pas de site internet? Tu souhaite vendre mais pas de site internet? E-commerce pour tous est là pour te permettre d'accroître ta productivité par la vente en ligne quelque soit ton budget.</p>

                                                <div class="hide">
                                                  <button class="btn btn-block rounded-0 border-0 btn-secondary" id="btn-form">
                                                   <span>SUBSCRIBE PAS EMAIL</span></button>
                                                </div>

                                                <div class="show">
                                                  <<form>
                                                    <div class="form-group mb-2">
                                                      <input type="email" class="form-control rounded-0 border-0" placeholder="Entree votre nom" style="font-size: 30px; padding:30px 35px;"><br>
                                                      <input type="email" class="form-control rounded-0 border-0" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Entree votre adresse electronique" style="font-size: 30px; padding:30px 35px;">
                                                    </div>
                                                    <button class="btn btn-block btn-success rounded-0 border-0" data-dismiss="modal" id="btn-block" style="font-size: 15px;">Souscrire</button>
                                                  </form>
                                                  <a href="https://docs.google.com/forms/d/e/1FAIpQLSdEMZMUo-4N5jKBmagy8d9Zh0nBCS1nDZXdJnWvZY3Qf4EAIQ/viewform?usp=pp_url" class="btn btn-block btn-success rounded-0 border-0" style="font-size: 15px;">Souscrire</a>
                                                </div>
                                                 /.show
                                              </div>
                                            </div>
                                          </div>-->
                                    </div>
                                    <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12 pr-0">
                                        <img src="{{ env('IMAGES_SITE_PATH') }}/8mars.jpg">
                                    </div>
                                </div>
                                <!-- /.row -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>

</div>
</div>

<script  src = "https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js" > </script>
<script  src = "https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js" > </script>

<script> new WOW().init(); </script>
<script >
    $(window).load(function(){
        $('#myModal').modal('show');
    });
    $('#btn-form').on('click', function() {
        $('.show').show();
        $('.hide').hide();
    });
</script>

<!-- jQuery -->
<script src="assets/js/jquery.min.js"></script>
<!-- Bootstrap Core JavaScript -->
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/wow.js"></script>
<!-- Custom JavaScript -->
<script src="assets/js/hallooou.js"></script>




</script>



</body>

</html>

