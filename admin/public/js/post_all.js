$(document).ready(function(){
    //datatable


    var data_table=$('.data-table'),
        th_length=data_table.find('thead tr th'),
        tr_columns=[],
        order_by=[ 0, "desc" ],
        cont=data_table.data('cont'),
        type=data_table.data('type'),
        lang_total=(Boolean(data_table.data('langtotal'))) ? data_table.data('langtotal') : 0,
        sorgu=data_table.data('sorgu'),
        ajax_src=data_table.data('ajax_src'),
        cat=data_table.data('cat'),
        parent=data_table.data('parent'),
        parent2=data_table.data('parent2'),
        parent3=data_table.data('parent3'),
        ajax_append=(data_table.data('ajax_append')) ? data_table.data('ajax_append') : '';
    
    if(Boolean(data_table.data('order_by'))){
        order_by=data_table.data('order_by');
    }

    th_length.each(function() {
        tr_columns.push({ "bSortable": $(this).data('filter') });
    });

    var dataTableOptions={};

    dataTableOptions["iDisplayLength"] = 10;
    dataTableOptions["bProcessing"] = true;
    dataTableOptions["aaSorting"] = [ order_by ];
    dataTableOptions["aoColumns"] = tr_columns;
    dataTableOptions["oLanguage"] = {
        "sLengthMenu": langs.sho_row+" _MENU_",
        "sSearch": "",
        "sSearchPlaceholder" : langs.search_table,
        "sLoadingRecords" : langs.table_loading,
        "oPaginate" : {
            "sFirst" : langs.page_f,
            "sNext" : langs.pager_next,
            "sPrevious" : langs.page_prev,
            "sLast" : langs.page_l
        }
    };

    if(sorgu==true) {
        dataTableOptions["bServerSide"] = true;
        dataTableOptions["sAjaxSource"] = BASE_URL + "/ajax/"+ajax_src+".php?cont=" + cont + "&type=" + type+"&cat="+cat+"&parent="+parent+"&parent2="+parent2+"&parent3="+parent3+"&lang_total="+lang_total+ajax_append;
    }

    data_table.dataTable(dataTableOptions);

    //datatable

    /* table check all */
    var post_check=true;
    $("#check_all").click(function(){
        var check_all_prop;
        if(post_check==true){
            post_check=false;
            check_all_prop=true;
        }else{
            post_check=true;
            check_all_prop=false;
        }

        $(".post_check").prop("checked", check_all_prop);
    });

    //modal function
    function modal_func(data, id, ids, title, page){
        swal({
            title: title,
            html: true,
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#95b75d",
            confirmButtonText: langs.yes,
            cancelButtonText: langs.no,
            closeOnConfirm: false,
            closeOnCancel: true,
            allowOutsideClick: true,
            animation: 'slide-from-top'
            },
            function(isConfirm){
                if (isConfirm) {
                    $.ajax({
                        url: BASE_URL+"/ajax/"+page,
                        type: "POST",
                        dataType: "json",
                        data: data,
                        success: function(data){
                            if(data.ok){

                                if(ids){
                                    for(var i=0; i<id.length; i++){
                                        $(".table-row-"+id[i]).remove();
                                    }

                                }else{
                                    $(".table-row-"+id).remove();
                                }

                                $(".sweet-overlay").hide();
                                $(".sweet-alert").removeClass("visible").hide();
                                noty({text: langs.update_success, layout: 'topRight', type: 'success'});

                                data_table.DataTable().ajax.reload();

                                setTimeout(function(){
                                    $("#noty_topRight_layout_container").remove();
                                }, 3000);
                            }
                        }
                    });
                }

            }
        );
    }

    //delete post
    $('.delete_post').on("click", function(){
        var id=$(this).data("id"),
            type=$(this).data("type"),
            title=$(this).data('title'),
            data={
                id: id,
                type: type,
                delete_post: true,
                token: $("#token").val()
            };
        
        modal_func(data, id, false, '<span style="color:#d9534f;">"'+title+'"</span> <br/>'+langs.modal_ask, "ajax.php");
    });

    //delete all post
    $("#delete_all").on('click', function(){
        var length=$(".post_ids:checked").length,
            type=$(this).data("type"),
            data,
            ids;

        if(Boolean(length)){

            for(var i=0; i<length; i++){
                ids = $('.post_ids:checked').map(function(i,n) {
                    return $(n).val();
                }).get();
            }

            data={
                ids: ids,
                type: type,
                delete_posts: true,
                token: $("#token").val()
            };

            //console.log(data);

            modal_func(data, ids, true, langs.modal_ask_posts, "ajax.php");

        }else{
            swal({
                title: langs.post_delete_error,
                confirmButtonText: langs.close,
                type: "error"
            })
        }
    });

    //delete translate
    $(".delete_tr").on('click', function(){
        var id=$(this).data("id"),
            data={
                id: id,
                delete_post: true,
                token: $("#token").val()
            };

        modal_func(data, id, false, '<span style="color:#d9534f;">"'+$(this).data("title")+'"</span> <br/>'+langs.modal_ask, "translate.php");
    });
    
    //delete rezervasiya
    $(".delete_rezerv").on('click', function(){
        var id=$(this).data("id"),
            data={
                id: id,
                token: $("#token").val()
            };

        modal_func(data, id, false, '<span style="color:#d9534f;">"'+$(this).data("title")+'"</span> <br/> adlı sifarişçiyə aid sifarişi silmək istədiyinizdən əminsinizmi?', "rezerv.php");
    });

    //delete all post
    $("#delete_all_tr").on('click', function(){
        var length=$(".post_ids:checked").length,
            data,
            ids;

        if(Boolean(length)){

            for(var i=0; i<length; i++){
                ids = $('.post_ids:checked').map(function(i,n) {
                    return $(n).val();
                }).get();
            }

            data={
                ids: ids,
                delete_posts: true,
                token: $("#token").val()
            };

            //console.log(data);

            modal_func(data, ids, true, langs.modal_ask_posts, "translate.php");

        }else{
            swal({
                title: langs.post_delete_error,
                confirmButtonText: langs.close,
                type: "error"
            })
        }
    });
    //delete all

    


    //delete user
    $(".delete_user").on("click", function(){
        var id=$(this).data("id"),
            data={
                delete_user: true,
                user_id: id,
                token: $("#token").val()
            };

        modal_func(data, id, false, '<span style="color:#d9534f;">"'+$(this).data("title")+'"</span> <br/>'+langs.user_modal_ask, "user.php");
    });

    $("#delete_all_elan").on('click', function(){
        var length=$(".post_ids:checked").length,
            type=$(this).data("type"),
            data,
            ids;

        if(Boolean(length)){

            for(var i=0; i<length; i++){
                ids = $('.post_ids:checked').map(function(i,n) {
                    return $(n).val();
                }).get();
            }

            data={
                ids: ids,
                delete_elanlar: true,
                token: $("#token").val()
            };

            //console.log(data);

            modal_func(data, ids, true, langs.modal_ask_posts, "ajax.php");

        }else{
            swal({
                title: langs.post_delete_error,
                confirmButtonText: langs.close,
                type: "error"
            })
        }
    });



    /*
     swal({   title: "An input!",   text: "Write something interesting:",   type: "input",   showCancelButton: true,   closeOnConfirm: false,   animation: "slide-from-top",   inputPlaceholder: "Write something" }, function(inputValue){   if (inputValue === false) return false;      if (inputValue === "") {     swal.showInputError("You need to write something!");     return false   }      swal("Nice!", "You wrote: " + inputValue, "success"); });
     */
});
