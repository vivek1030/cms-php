$(document).ready(function(){
    CKEDITOR.replace( 'content' );
    
    // add page submit button 
    $('.addpage-admin button').on('click',function(){
        let url = $('.addpage-admin').attr('action');
        let data = $('.addpage-admin').serialize();
        
            $.ajax({
                type: 'POST',
                url: url,
                data: data,
                beforeSend: function() {
                
                },
                success: function(data) {
                    if(data == 'success')
                        alert('Page created success');
                     else
                        alert('already exist try different name and slug');   
                },
                complete: function() {
                },
            });
    });

    // Delete page 
    $('.del-page-btn').on('click',function(){
        let id = $(this).attr('data-atr');
        let url = $(this).closest('table').attr('data-url');
        ch = window.confirm('Are you sure ?');
        if(ch){
            $.ajax({
                type: 'POST',
                url: url+'/delpage',
                data: {id:id},
                beforeSend: function() {
                
                },
                success: function(data) {
                    
                    if(data == 'success')
                        window.location.reload();
                    else
                        alert('error server problem');   
                },
                complete: function() {
                },
            });
        }
           
    })
    // edit page 
    $('.editpage-admin button').on('click',function(){
        let url = $('.editpage-admin').attr('action');
        let data = $('.editpage-admin').serialize();
            $.ajax({
                type: 'POST',
                url: url,
                data: data,
                beforeSend: function() {
                
                },
                success: function(data) {
                    if(data == 'success')
                        alert('Page update success');
                     else
                        alert('Error while update');   
                },
                complete: function() {
                },
            });
    });
    // Add Menu 
    $('.addmenu-admin button').on('click',function(){
        let url = $('.addmenu-admin').attr('action');
        let data = $('.addmenu-admin').serialize();
        $.ajax({
            type: 'POST',
            url: url,
            data: data,
            beforeSend: function() {
            
            },
            success: function(data) {
                if(data == 'success'){
                    alert('Menu update success');
                    window.location.reload();
                }
                 else
                    alert('Error while update');   
            },
            complete: function() {
            },
        });
     
    });
    // Delete Menu 
    $('.delmenu-admin-btn').on('click',function(){
        
        let id = $(this).attr('data-atr');
        let url = $(this).closest('table').attr('data-url');
        ch = window.confirm('Are you sure ?');
        if(ch){
            $.ajax({
                type: 'POST',
                url: url+'/delmenu',
                data: {id:id},
                beforeSend: function() {
                
                },
                success: function(data) {
                    
                    if(data == 'success')
                        window.location.reload();
                    else
                        alert('error server problem');   
                },
                complete: function() {
                },
            });
        }
     
    });
    // Add Footer 
    $('.addfooter-admin button').on('click',function(){
        let url = $('.addfooter-admin').attr('action');
        let data = $('.addfooter-admin').serialize();
        $.ajax({
            type: 'POST',
            url: url,
            data: data,
            beforeSend: function() {
            
            },
            success: function(data) {
                if(data == 'success'){
                    alert('Footer update success');
                    window.location.reload();
                }
                 else
                    alert('Error while update');   
            },
            complete: function() {
            },
        });
     
    });

});