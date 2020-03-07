<?php $footerlist = all_footer();?>
  <!-- Footer Section  -->
    <footer class="footer-nc">
      <div class="container">
        <div class="row">
            <?php if($footerlist):?>
                <?php foreach($footerlist as $x):?>
                    <div class="col-md-4">
                      <h3><?php echo $x['heading'];?></h3>
                      <div><?php echo html_entity_decode($x['content']);?></div>
                    </div>
                <?php endforeach;?>
            <?php endif;?>
        </div>
        <p class="footer-copyright">Copyright ©2020 All rights reserved</p>
      </div>
    </footer>

    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="<?php echo ROOT;?>/view/theme1/public/js/jquery.min.js"></script>
    <script src="<?php echo ROOT;?>/view/theme1/public/js/popper.min.js"></script>
    <script src="<?php echo ROOT;?>/view/theme1/public/js/bootstrap.min.js"></script>
    <script src="<?php echo ROOT;?>/view/theme1/public/js/script.js"></script>
  </body>
</html>