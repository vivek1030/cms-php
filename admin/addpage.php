<div class="content-wrapper">
    <div class="row">
    <div class="col-md-10 grid-margin stretch-card">
        <div class="card">
        <div class="card-body">
            <h4 class="card-title">ADD PAGE</h4>
            <p class="card-description">
                Create Page
            </p>
            <form class="forms-sample addpage-admin" method="post" action="<?php echo ROOT; ?>/addpage" onsubmit="return false;">
            <div class="form-group">
                <label for="Name">Name</label>
                <input type="text" class="form-control" name="pname" placeholder="Name" autocomplete="off" required>
            </div>
            <div class="form-group">
                <label for="Slug">Slug</label>
                <input type="text" class="form-control" name='slug' placeholder="Slug" autocomplete="off" required>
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

    </div>
</div>