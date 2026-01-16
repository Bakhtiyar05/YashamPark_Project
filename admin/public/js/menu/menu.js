$(document).ready(function(){

    //nestable
    $('#nestable, #menu_nestable, #meta_nestable').nestable();

    //menu page js
    $(".menu_type").on("change", function(){

        var val=$(this).val();

        if(val!=3 && val!=0){
            ajax_func();

            $.ajax({
                url: BASE_URL+"/ajax/menu.php",
                type: "POST",
                dataType: "json",
                data: {type: val,  token: $("#token").val()},
                success: function(data){
                    if(data.ok){
                        $(".menu_rel_box").show();
                        $(".menu_rel_label").html(langs.label_text[data.ok.num]+": <small class='help-block'>"+langs.label_small_text[data.ok.num]+" </small>");

                        $(".menu_rel:not(.bootstrap-select)").html(data.ok.options).selectpicker({
                            liveSearch: true
                        }).selectpicker("refresh");
                    }
                }
            });

        }else if(val==3 || val==0){
            $(".menu_rel_box").hide();
        }

    });

    //menu nestable order
    $('#menu_nestable').change(function(){
        ajax_func();
        $.ajax({
            url: BASE_URL+"/ajax/menu.php",
            type: "POST",
            dataType: "json",
            data: {jsondata: $('#menu_nestable').nestable('serialize'), nestable: 1,  token: $("#token").val()},
            success: function(data){
                if(data.ok){

                }
            }
        });

        //console.log(jsondata);
    });

    //delete menu
    $(".delete_menu").on("click", function(){
        var bu=$(this),
            loc_type=bu.data('type');

        swal({
                title: '<span style="color:#d9534f;">"'+bu.data('title')+'"</span> <br/>'+langs.modal_ask,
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
                        url: BASE_URL+"/ajax/menu.php",
                        type: "POST",
                        dataType: "json",
                        data: { id: bu.data("id"), delete_menu: 1, token: $("#token").val()},
                        success : function(data){
                            if(data.ok){
                                window.location=BASE_URL+"/?cont=menu&act=all&type="+loc_type;
                            }
                        }
                    });
                }

            });

        return false;
    });

    $('.menu_form').submit(function () {

        if($('#choose_rel').val()==0){
            alert_func('Menyu növünü seçin!', 'Error', 'error')

            return false;
        }
    });

    /*Meta*/
    $('#meta_nestable').change(function(){
        ajax_func();
        $.ajax({
            url: BASE_URL+"/ajax/meta.php",
            type: "POST",
            dataType: "json",
            data: {jsondata: $('#meta_nestable').nestable('serialize'), nestable: 1,  token: $("#token").val(), type: $('#type').val()},
            success: function(data){
                if(data.ok){

                }
            }
        });

    });

    $(".delete_meta").on("click", function(){
        var bu=$(this),
            loc_type=bu.data('type');

        swal({
                title: '<span style="color:#d9534f;">"'+bu.data('title')+'"</span> <br/>'+langs.modal_ask,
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
                        url: BASE_URL+"/ajax/meta.php",
                        type: "POST",
                        dataType: "json",
                        data: { id: bu.data("id"), delete_meta: 1, token: $("#token").val(), type: $('#type').val()},
                        success : function(data){
                            if(data.ok){
                                window.location=BASE_URL+"/?cont=meta&act=all&type="+loc_type;
                            }
                        }
                    });
                }

            });

        return false;
    });


});