<?php $row = all_menu();?>
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
        <div class="col-lg-8 grid-margin stretch-card">
            <div class="card">
            <div class="card-body">
                <h4 class="card-title">Add Menu</h4>
                 <form class="form-inline addmenu-admin" action="<?php echo ROOT;?>/addmenu" method="post" onsubmit="return false;">
                    <input type="text" class="form-control form-control-sm mb-2 mr-3" autocomplete="off" name="name" placeholder="name">
                    <select name="slug" class="form-control form-control-sm mb-2 mr-3">
                        <option value="#" selected>none</option>
                        <option value="/">/</option>
                        <?php 
                        $m = all_page();
                         foreach($m as $x){
                             echo "<option value=".$x['slug'].">".$x['slug']."</option>";
                         }
                        ?>
                    </select>
              
                    <button type="button" class="btn btn-primary mb-2">Submit</button>
                 </form>
                <div class="table-responsive">
                <table class="table" data-url=<?php echo ROOT;?>>
                    <thead>
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>parent</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                         <?php if($row): ?>
                            <?php foreach($row as $x): ?>
                            <tr>
                                <td><?php echo $x['name']; ?></td>
                                <td><?php echo $x['slug']; ?></td>
                                <td>no</td>
                                <td>
                                    <button data-atr="<?php echo $x['id'];?>" class="btn btn-danger delmenu-admin-btn">Delete</button>
                                    <a href="#" class="btn btn-primary">Edit</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                         <?php endif; ?>
                    </tbody>
                </table>
                </div>
            </div>
            </div>
        </div>
        </div>
    </div>
</div>