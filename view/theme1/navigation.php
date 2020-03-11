<?php $menu = all_menu();?>
<!-- Navigation bar  -->
 <nav class="navbar sticky-top navbar-expand-md nav-nc-bar">
      <div class="container">
      <?php $logo = get_option('setlogo');?>
      <a class="navbar-brand" href="<?php echo ROOT; ?>"><img class="img-fluid logo" src="<?php if($logo) echo $logo['value']; ?>"></a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar01" aria-controls="navbar01" aria-expanded="false" aria-label="Toggle navigation">
        <span style="width:35px;"></span>
        <span style="width:30px;margin-left:5px;"></span>
        <span style="width:35px;"></span>
      </button>
  
      <div class="collapse navbar-collapse" id="navbar01">
        <ul class="navbar-nav ml-auto">
              <?php if($menu):?>
                  <?php foreach($menu as $x):?>
                        <li class="nav-item">
                          <a class="nav-link" href="<?php echo $x['slug'];?>"><?php echo $x['name']; ?></a>
                        </li>
                  <?php endforeach; ?>
              <?php endif; ?>
        </ul>
      </div>
    </div>
    </nav>