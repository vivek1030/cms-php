<div class="content-wrapper">
          <div class="row">
            <div class="col-lg-8 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Page</h4>
                  <p class="card-description">
                     Page List
                  </p>
                  <div class="table-responsive">
                    <table class="table table-hover" data-url='<?php echo ROOT; ?>'>
                      <thead>
                        <tr>
                          <th>Name</th>
                          <th>Slug</th>
                          <th>Address</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if(all_page()): $row = all_page();?>
                            <?php foreach($row as $item):?>
                                <tr>
                                    <td><?php echo $item['name']; ?></td>
                                    <td><?php echo $item['slug']; ?></td>
                                    <td><a href="<?php $url = ROOT.'/'.$item['slug']; echo $url?>" target='_blank'><?php echo $url;?></a></td>
                                    <td>
                                      <button class="btn btn-danger del-page-btn" data-atr="<?php echo $item['id']; ?>">Delete</button>
                                      <a href="<?php echo ROOT.'/cms-admin/editpage/?id='.$item['id']; ?>" class="btn btn-primary">Edit</a>
                                    </td>
                                </tr>
                            <?php endforeach;?>
                        <?php endif; ?>
                      
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>