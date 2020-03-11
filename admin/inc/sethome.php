
<div class="row">
    <div class="col-md-6 p-4">
        <div class="form-group row" data-url="<?php echo ROOT; ?>">
           
            <div class="col-sm-9">
            <label class="col-sm-3 col-form-label">Set Homepage</label>
            <select class="form-control select-homepageinp m-2 p-2">
            <?php if(all_page()): $row = all_page();?>
                    <?php foreach($row as $item):?>
                        <option value="<?php echo $item['id'];?>"><?php echo $item['name']?></option>
                    <?php endforeach;?>
                <?php endif; ?>
            </select>

            <button class="btn btn-primary sethomepage-admin-btn" > Set</button>
            </div>
        </div>
    </div>
</div>
