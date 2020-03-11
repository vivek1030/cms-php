<?php $all_img = all_image(); ?>
<div class="row p-2">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Image Upload</h4>
                <form class="forms-sample" action="<?php echo ROOT;?>/imgupload" method="post" enctype="multipart/form-data">
                    <div class="form-group" style="max-width:400px;">
                    <input type="file" name="image" class="m-2">
                    <input type="submit" value="Upload Image" name="submit">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row p-2" data-url="<?php echo ROOT; ?>">
<?php if(all_image()): $all_img = all_image();?>
    <?php foreach($all_img as $item):?>
        <div class="col-md-4">
            <div class="p-4 border">
                <img class="img-fluid admin-imgview" src="<?php echo ROOT.'/upload/'.$item['name'];?>">
                <p><?php echo ROOT.'/upload/'.$item['name']; ?></p>
                <button class="del-admin-img" data-id="<?php echo $item['id'];?>" data-name="<?php echo $item['name'];?>">Delete</button>
            </div>
        </div>
    <?php endforeach;?>
<?php endif; ?>
</div>