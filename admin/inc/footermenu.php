<?php $allfooter = all_footer(); ?>
<div class="content-wrapper">
    <div class="row">
    <div class="col-md-8 grid-margin stretch-card">
        <div class="card">
        <div class="card-body">
            <h4 class="card-title">Add Footer</h4>
            <form class="forms-sample addfooter-admin" method="post" action="<?php echo ROOT; ?>/addfooter" onsubmit="return false;">
            <div class="form-group">
                <label for="heading">Name</label>
                <input type="text" class="form-control" name="heading" placeholder="Heading" autocomplete="off">
            </div>
            <div class="form-group">
                <label for="content">Content</label>
                <textarea id='content' name="content"></textarea>
            </div>
            <button type="submit" class="btn btn-primary mr-2">Submit</button>
            </form>
        </div>
        </div>
    </div>


    <div class="col-lg-4 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Footer list</h4>
                 
                  <div class="table-responsive">
                    <table class="table" data-url="<?php echo ROOT;?>">
                      <thead>
                        <tr>
                          <th>ID</th>
                          <th>Name</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if($allfooter):?>
                            <?php foreach($allfooter as $x):?>
                                <tr>
                                    <td><?php echo $x['id'];?></td>
                                    <td><?php echo $x['heading'];?></td>
                                    <td>
                                        <a href="#" class="del-footer mr-2" data-id="<?php echo $x['id'];?>">Delete</a>
                                        <a href="#" class="edit-footer" data-id="<?php echo $x['id'];?>">Edit</a>
                                    </td>
                                </tr>
                            <?php endforeach;?>
                        <?php endif;?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>

    </div>
</div>