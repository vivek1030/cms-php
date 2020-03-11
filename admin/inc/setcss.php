<?php $c_css = get_option('customcss');?>
<div class="content-wrapper">
    <div class="row">
    <div class="col-md-10 grid-margin stretch-card">
        <div class="card">
        <div class="card-body">
            <h4 class="card-title">CSS Styling</h4>
            <form class="forms-sample customss-admin" method="post" action="<?php echo ROOT; ?>/customcss" onsubmit="return false;">
            <div class="form-group">
                <label for="content">Css</label>
                <textarea id='content' name="content"><?php echo $c_css['value'];?></textarea>
            </div>
            <button type="submit" class="btn btn-primary mr-2">Submit</button>
            </form>
        </div>
        </div>
    </div>

    </div>
</div>