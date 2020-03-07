<?php include "navigation.php";?>
<!-- Hero section  -->
 <div id="herocorousel" class="carousel slide" data-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img class="d-block w-100" src="<?php echo ROOT;?>/view/theme1//public/img/dog-1.jpg" alt="First slide">
        </div>
        <div class="carousel-item">
          <img class="d-block w-100" src="<?php echo ROOT;?>/view/theme1//public/img/dog-2.jpg" alt="Second slide">
        </div>
        <div class="carousel-item">
          <img class="d-block w-100" src="<?php echo ROOT;?>/view/theme1//public/img/dog-3.jpg" alt="Third slide">
        </div>
      </div>
      <a class="carousel-control-prev" href="#herocorousel" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
      </a>
      <a class="carousel-control-next" href="#herocorousel" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
      </a>
    </div>
    <div class="section-main-wrap">
      <div class="container">
            <?php 
              echo html_entity_decode($row['content']);
            ?>
      </div>
    </div>