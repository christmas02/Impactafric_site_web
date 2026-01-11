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

<!-- jQuery -->
<script src="assets/js/jquery.min.js"></script>
<!-- Bootstrap Core JavaScript -->
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/wow.js"></script>

<script> new WOW().init(); </script>

<!-- Custom JavaScript -->
<script src="assets/js/hallooou.js"></script>
<script type="text/javascript">
    $(document).ready(function(){

        loadGallery(true, 'a.villas');

//This function disables buttons when needed
        function disableButtons(counter_max, counter_current){
            $('#show-previous-image, #show-next-image').show();
            if(counter_max == counter_current){
                $('#show-next-image').hide();
            } else if (counter_current == 1){
                $('#show-previous-image').hide();
            }
        }

        /**
         *
         * @param setIDs        Sets IDs when DOM is loaded. If using a PHP counter, set to false.
         * @param setClickAttr  Sets the attribute for the click handler.
         */

        function loadGallery(setIDs, setClickAttr){
            var current_image,
                selector,
                counter = 0;

            $('#show-next-image, #show-previous-image').click(function(){
                if($(this).attr('id') == 'show-previous-image'){
                    current_image--;
                } else {
                    current_image++;
                }

                selector = $('[data-image-id="' + current_image + '"]');
                updateGallery(selector);
            });

            function updateGallery(selector) {
                var $sel = selector;
                current_image = $sel.data('image-id');
                $('#image-gallery-caption').text($sel.data('caption'));
                $('#image-gallery-title').text($sel.data('title'));
                $('#image-gallery-image').attr('src', $sel.data('image'));
                disableButtons(counter, $sel.data('image-id'));
            }

            if(setIDs == true){
                $('[data-image-id]').each(function(){
                    counter++;
                    $(this).attr('data-image-id',counter);
                });
            }
            $(setClickAttr).on('click',function(){
                updateGallery($(this));
            });
        }
    });

</script>

<!-- Plugin JavaScript -->
<script src="assets/js/plugins/wow.min.js"></script>
<script src="assets/js/plugins/owl.carousel.min.js"></script>
<script src="assets/js/plugins/jquery.parallax-1.1.3.js"></script>
<script src="assets/js/plugins/jquery.magnific-popup.min.js"></script>
<script src="assets/js/plugins/jquery.countTo.js"></script>
<script src="assets/js/plugins/jquery.inview.min.js"></script>
<script src="assets/js/plugins/pace.min.js"></script>
<script src="assets/js/plugins/jquery.easing.min.js"></script>
<script src="assets/js/plugins/jquery.validate.min.js"></script>
<script src="assets/js/plugins/additional-methods.min.js"></script>



</body>

</html>

















